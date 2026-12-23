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
        return {t["name"] for t in self.rpc("tools/list")["tools"]}
    def call(self, name, args):
        result = self.rpc("tools/call", {"name": name, "arguments": args})
        if result.get("isError"):
            raise Stop("Mailopoly refused " + name + "; no additional permissions granted")
        obj = result.get("structuredContent")
        if obj is None:
            for part in result.get("content", []):
                if part.get("type") == "text":
                    try:
                        obj = json.loads(part["text"])
                        break
                    except ValueError:
                        continue
        if not isinstance(obj, dict) or obj.get("success") is False or obj.get("error"):
            raise Stop("No successful structured response from " + name)
        return obj

def aws(*args):
    return subprocess.check_output(["aws", "--region", REGION, *args], text=True, stderr=subprocess.DEVNULL).strip()

def output(name):
    value = aws("cloudformation", "describe-stacks", "--stack-name", STACK,
                "--query", "Stacks[0].Outputs[?OutputKey=='" + name + "'].OutputValue | [0]", "--output", "text")
    if not value or value == "None":
        raise Stop("Missing AWS stack output: " + name)
    return value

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
            count = aws("logs", "filter-log-events", "--log-group-name", log_group,
                        "--start-time", str(start), "--filter-pattern", '"HARRY_AUTHENTICATED_PROBE"',
                        "--query", "length(events)", "--output", "text")
            if int(count) > 0:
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
        main()
    except Stop as e:
        print("STOP:", str(e))
        sys.exit(1)
    except Exception as e:
        # Never print raw provider responses, URLs with credentials, or tracebacks.
        print("STOP: unexpected", type(e).__name__)
        sys.exit(1)
