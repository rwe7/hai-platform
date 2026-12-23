#!/usr/bin/env python3
"""Temporary Mailopoly agent handshake. Never call any mail tools."""
import getpass
import json
import subprocess
import sys
import time
import urllib.request
import urllib.error
import uuid

ENDPOINT = "https://fastapi.prod.aws.mailopoly.com/mcp-server/"
REGION = "eu-central-1"
STACK = "harry-feedback-probe"

class Stop(Exception):
    pass

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None

class Client:
    def __init__(self, key):
        self.key = key
        self.session = None
        self.version = "2025-03-26"
        self.i = 0
        self.opener = urllib.request.build_opener(NoRedirect())
    def rpc(self, method, params=None, notify=False):
        self.i += 1
        rid = self.i
        payload = {"jsonrpc": "2.0", "method": method}
        if not notify:
            payload["id"] = rid
        if params is not None:
            payload["params"] = params
        headers = {"Authorization": "Bearer " + self.key, "Content-Type": "application/json",
                   "Accept": "application/json, text/event-stream", "MCP-Protocol-Version": self.version}
        if self.session:
            headers["Mcp-Session-Id"] = self.session
        req = urllib.request.Request(ENDPOINT, json.dumps(payload).encode(), headers, method="POST")
        try:
            with self.opener.open(req, timeout=30) as resp:
                self.session = resp.headers.get("Mcp-Session-Id", self.session)
                if notify:
                    return None
                if "text/event-stream" in resp.headers.get("Content-Type", ""):
                    lines = []
                    for raw in resp:
                        line = raw.decode("utf-8").rstrip("\r\n")
                        if line.startswith("data:"):
                            lines.append(line[5:].lstrip())
                        elif not line and lines:
                            message = json.loads("\n".join(lines))
                            lines = []
                            if message.get("id") == rid:
                                break
                    else:
                        raise Stop("No matching MCP response")
                else:
                    message = json.load(resp)
                if "error" in message:
                    raise Stop("MCP error in " + method + " (code " + str(message["error"].get("code", "unknown")) + ")")
                return message["result"]
        except urllib.error.HTTPError as e:
            raise Stop("Mailopoly HTTP " + str(e.code) + " during " + method) from None
    def initialize(self):
        init = self.rpc("initialize", {"protocolVersion": self.version, "capabilities": {},
                        "clientInfo":{"name":"Harry AWS temporary probe","version":"0.1"}})
        self.version = init.get("protocolVersion", self.version)
        self.rpc("notifications/initialized", notify=True)
    def tools(self):
        names = set()
        cursor = None
        seen = set()
        for _ in range(100):
            page = self.rpc("tools/list", {"cursor": cursor} if cursor else None)
            names.update(t["name"] for t in page["tools"])
            cursor = page.get("nextCursor")
            if not cursor:
                return names
            if cursor in seen:
                raise Stop("Repeated tool-list cursor")
            seen.add(cursor)
        raise Stop("Tool-list pagination limit reached")
    def call(self, name, args):
        result = self.rpc("tools/call", {"name": name, "arguments": args})
        return parse_tool_result(name, result)


def parse_tool_result(name, result):
    """Unwrap known MCP response shapes; never print raw provider output."""
    def objects(value, depth=0):
        if depth > 5:
            return
        if isinstance(value, str):
            try:
                yield from objects(json.loads(value), depth + 1)
            except ValueError:
                return
        elif isinstance(value, list):
            for item in value:
                yield from objects(item, depth + 1)
        elif isinstance(value, dict):
            yield value
            for key in ("structuredContent", "content", "text", "result", "data", "message", "response"):
                if key in value:
                    yield from objects(value[key], depth + 1)

    candidates = list(objects(result))
    # Fail closed if any explicit error is present.
    failed = any(x.get("isError") or x.get("success") is False or x.get("error")
                 for x in candidates)
    if not failed:
        for obj in candidates:
            if name == "identify_agent":
                if isinstance(obj.get("agent_token"), str) and obj["agent_token"]:
                    return obj
            elif obj.get("success") is True or obj.get("ok") is True:
                return obj

    # Only emit fixed diagnostic labels, not arbitrary content or credentials.
    diagnostic = json.dumps(result, ensure_ascii=False).lower()
    if "scope_missing" in diagnostic or "required_scope" in diagnostic or "insufficient_scope" in diagnostic or "missing scope" in diagnostic or "permission" in diagnostic or "forbidden" in diagnostic or "read-only" in diagnostic:
        reason = "PERMISSION_DENIED"
        if any(x.get("required_scope") == "write" for x in candidates) or '"required_scope": "write"' in diagnostic:
            reason += " (write required)"
        elif any(x.get("required_scope") == "send" for x in candidates) or '"required_scope": "send"' in diagnostic:
            reason += " (send required)"
    elif "agent limit" in diagnostic or "agent_limit" in diagnostic or "limit reached" in diagnostic:
        reason = "AGENT_LIMIT"
    elif failed:
        reason = "PROVIDER_REJECTED"
    else:
        reason = "UNRECOGNIZED_RESPONSE_SHAPE"
    known = ("success", "ok", "error", "agent_token", "message", "detail", "required_scope", "code", "result", "data", "structuredContent", "content", "isError")
    fields = sorted({key for x in candidates for key in known if key in x})
    raise Stop(name + ": " + reason + "; response fields: " + ", ".join(fields))

def aws(*args):
    return subprocess.check_output(["aws", "--region", REGION, *args], text=True, stderr=subprocess.DEVNULL).strip()

def output(name):
    value = aws("cloudformation", "describe-stacks", "--stack-name", STACK,
                "--query", "Stacks[0].Outputs[?OutputKey=='" + name + "'].OutputValue | [0]", "--output", "text")
    if not value or value == "None":
        raise Stop("Missing AWS stack output: " + name)
    return value

def marker_count(log_group, start):
    raw = aws("logs", "filter-log-events", "--log-group-name", log_group,
              "--start-time", str(start), "--filter-pattern", '"HARRY_AUTHENTICATED_PROBE"',
              "--query", "events[].timestamp", "--output", "json")
    try:
        timestamps = json.loads(raw)
    except ValueError:
        raise Stop("CloudWatch response not valid JSON") from None
    if not isinstance(timestamps, list):
        raise Stop("CloudWatch response not a timestamp list")
    return sum(isinstance(t, int) and t >= start for t in timestamps)


def find_named_trigger(result, name):
    """Return only the temporary trigger matching our random name."""
    def walk(v, depth=0):
        if depth > 7:
            return
        if isinstance(v, str):
            try:
                yield from walk(json.loads(v), depth + 1)
            except ValueError:
                return
        elif isinstance(v, list):
            for x in v:
                yield from walk(x, depth + 1)
        elif isinstance(v, dict):
            if v.get("name") == name and isinstance(v.get("trigger_id"), str):
                yield v
            for k in ("structuredContent", "content", "text", "result", "data", "message", "response", "triggers", "trigger"):
                if k in v:
                    yield from walk(v[k], depth + 1)
    return next(walk(result), None)


def email_probe():
    """One synthetic incoming-email trigger. Never fetch or send email."""
    key = getpass.getpass("Paste temporary Mailopoly Read+Write key (hidden), then Enter: ").strip()
    if not key:
        raise Stop("No key entered")
    client = Client(key)
    client.initialize()
    names = client.tools()
    required = {"identify_agent", "create_email_trigger", "list_email_triggers",
                "delete_email_trigger", "retire_agent"}
    missing = required - names
    if missing:
        print("External MCP tools missing:", ", ".join(sorted(missing)), flush=True)
        if "identify_agent" in missing:
            raise Stop("Cannot register a temporary webhook agent")
        print("Using separate trigger-management connection.", flush=True)
    url = output("ProbeUrl")
    log_group = output("LogGroup")
    token = aws("secretsmanager", "get-secret-value", "--secret-id", output("SecretArn"),
                "--query", "SecretString", "--output", "text")
    suffix = uuid.uuid4().hex[:12]
    receiver = "harry-email-probe-" + suffix
    name = "Harry synthetic email probe " + suffix
    subject = "[HAI-Platform] TEST " + suffix
    trigger_attempted = False
    trigger_id = None
    def locate():
        result = client.rpc("tools/call", {"name":"list_email_triggers", "arguments":{}})
        if result.get("isError"):
            raise Stop("Cannot verify temporary trigger state")
        return find_named_trigger(result, name)
    try:
        client.call("identify_agent", {"name":receiver, "platform":"AWS probe",
                    "description":"Temporary synthetic email webhook test; no mail retrieval",
                    "webhook_url":url, "webhook_auth_header":"Bearer " + token,
                    "expires_after_hours":1})
        if missing:
            print("PASS: temporary webhook agent registered for connector-managed test")
            print("Agent:", receiver)
            print("Test subject:", subject)
            print("No email trigger created. Wait for the operator to confirm setup.")
            return
        trigger_attempted = True
        result = client.call("create_email_trigger", {
            "name":name, "assigned_agent":receiver, "subject_contains":subject,
            "source":"email", "email_type":"received", "guardrail_tier":"draft_only",
            "rate_cap_per_day":1, "notify_on_fire":False,
            "runbook":"Synthetic webhook test only. Do not fetch, reply, modify mail, or publish anything."
        })
        if isinstance(result.get("trigger_id"), str):
            trigger_id = result["trigger_id"]
        trigger = locate()
        if not trigger:
            raise Stop("Temporary trigger not verified")
        trigger_id = trigger["trigger_id"]
        if int(trigger.get("fire_count") or 0) != 0:
            raise Stop("Unexpected prior trigger match")
        start = int(time.time()*1000)
        print("PASS: one temporary incoming-email trigger registered.")
        print("Send a synthetic email from another account to your connected Gmail.")
        print("Subject:", subject)
        print("Body: Synthetic Harry connectivity test. No reply needed.")
        print("Keep this terminal open. Waiting up to five minutes ...", flush=True)
        for _ in range(30):
            time.sleep(10)
            state = locate()
            if state is None:
                raise Stop("Temporary trigger disappeared")
            if int(state.get("fire_count") or 0) >= 1 and marker_count(log_group, start) > 0:
                print("PASS: matching email trigger fired and authenticated webhook reached AWS.", flush=True)
                return
        raise Stop("Email event and webhook not both verified within five minutes")
    finally:
        if trigger_attempted:
            try:
                if not trigger_id:
                    trigger = locate()
                    if trigger:
                        trigger_id = trigger["trigger_id"]
                if trigger_id:
                    client.call("delete_email_trigger", {"trigger_id":trigger_id})
                if locate():
                    print("CLEANUP REQUIRED: remove named temporary trigger:", name, flush=True)
                else:
                    print("PASS: temporary trigger removed", flush=True)
            except Exception:
                print("CLEANUP REQUIRED: check/remove this temporary trigger:", name, flush=True)
        if not missing:
            try:
                client.call("retire_agent", {"name":receiver})
            except Exception:
                print("Temporary agent expires after one hour", flush=True)
        else:
            print("Temporary agent expires after one hour; operator can retire it sooner.", flush=True)


def main():
    key = getpass.getpass("Paste temporary Mailopoly API key (hidden), then Enter: ").strip()
    if not key:
        raise Stop("No key entered")
    client = Client(key)
    client.initialize()
    names = client.tools()
    print("PASS: Mailopoly MCP authentication and tool discovery", flush=True)
    required = {"identify_agent", "send_agent_message"}
    if not required.issubset(names):
        raise Stop("Read-only key does not expose the required agent tools; stop here")
    if not sys.stdin.isatty():
        raise Stop("Interactive terminal required")
    url = output("ProbeUrl")
    log_group = output("LogGroup")
    token = aws("secretsmanager", "get-secret-value", "--secret-id", output("SecretArn"),
                "--query", "SecretString", "--output", "text")
    # Unique short-lived names avoid taking over any existing agent.
    suffix = uuid.uuid4().hex[:8]
    receiver = "harry-aws-probe-" + suffix
    sender = "harry-test-sender-" + suffix
    try:
        client.call("identify_agent", {"name":receiver, "platform":"AWS probe",
                    "description":"Temporary synthetic HTTPS test; no mail access",
                    "webhook_url":url, "webhook_auth_header":"Bearer " + token,
                    "expires_after_hours":1})
        print("PASS: temporary webhook registered", flush=True)
        sent = client.call("identify_agent", {"name":sender, "platform":"AWS probe",
                           "description":"Temporary internal synthetic test sender",
                           "expires_after_hours":1})
        sender_token = sent.get("agent_token")
        if not sender_token:
            raise Stop("No sender token returned; test not sent")
        start = int(time.time()*1000)
        client.call("send_agent_message", {"agent_token":sender_token, "to":receiver,
                    "topic":"connectivity-probe", "body":"Synthetic connectivity test. No email involved."})
        print("Synthetic internal message sent. Waiting for authenticated AWS request ...", flush=True)
        for _ in range(12):
            time.sleep(10)
            if marker_count(log_group, start) > 0:
                print("PASS: authenticated Mailopoly webhook reached AWS; no emails read or sent", flush=True)
                return
        raise Stop("Webhook not yet verified by CloudWatch; do not activate any trigger")
    finally:
        # Agents expire in one hour even if retirement is denied.
        if "retire_agent" in names:
            for name in (receiver,sender):
                try:
                    client.call("retire_agent", {"name":name})
                except Exception:
                    pass
        print("Temporary agents retired if allowed; otherwise expire within one hour. Revoke test API key in Mailopoly.", flush=True)

if __name__ == "__main__":
    try:
        email_probe() if sys.argv[1:] == ["--email-test"] else main()
    except Stop as e:
        print("STOP:", str(e))
        sys.exit(1)
    except Exception as e:
        # Never print raw provider responses, URLs with credentials, or tracebacks.
        print("STOP: unexpected", type(e).__name__)
        sys.exit(1)
