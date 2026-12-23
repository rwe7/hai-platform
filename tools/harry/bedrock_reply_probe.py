"""One model call with a fixed synthetic question and public documentation."""
import json
import re
import subprocess
import tempfile
import urllib.request
from urllib.error import URLError
from pathlib import Path
from reply_core import DOCUMENTS, MAX_DOC_CHARS, Rejected, generate_draft

REGION = "eu-central-1"
MODEL = "eu.amazon.nova-2-lite-v1:0"
REPO = "rwe7/hai-platform"
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None

def fetch(url, max_bytes):
    opener = urllib.request.build_opener(NoRedirect())
    req = urllib.request.Request(url, headers={"User-Agent":"Harry-public-docs-probe"})
    with opener.open(req, timeout=15) as result:
        data = result.read(max_bytes + 1)
    if len(data) > max_bytes:
        raise Rejected("Public document exceeds size limit")
    return data.decode("utf-8")

def snapshot():
    commit = json.loads(fetch(f"https://api.github.com/repos/{REPO}/commits/master", 250000))["sha"]
    if not re.fullmatch(r"[a-f0-9]{40}", commit):
        raise Rejected("Invalid public repository revision")
    docs = {}
    for key, (path, _) in DOCUMENTS.items():
        docs[key] = fetch(f"https://raw.githubusercontent.com/{REPO}/{commit}/{path}", MAX_DOC_CHARS * 4)
    return commit, docs

def model(system, request):
    body = {"modelId": MODEL, "system":[{"text":system}],
            "messages":[{"role":"user","content":[{"text":request}]}],
            "inferenceConfig":{"maxTokens":1600}}
    # Only public docs and the fixed synthetic question are used by this CLI.
    with tempfile.TemporaryDirectory() as folder:
        path = Path(folder) / "request.json"
        path.write_text(json.dumps(body, ensure_ascii=False), encoding="utf-8")
        result = subprocess.run(["aws","bedrock-runtime","converse","--region",REGION,
                                 "--cli-input-json","file://"+str(path),"--output","json",
                                 "--no-cli-pager"], capture_output=True, text=True, timeout=120)
    if result.returncode:
        # CLI errors may contain provider diagnostics; don't print raw output.
        reason = "AWS account verification pending" if "currently being verified" in result.stderr else "Bedrock invocation failed"
        raise Rejected(reason)
    data = json.loads(result.stdout)
    if data.get("stopReason") not in ("end_turn", "stop_sequence"):
        raise Rejected("Incomplete model response")
    return "".join(x["text"] for x in data["output"]["message"]["content"] if "text" in x)

def main():
    commit, docs = snapshot()
    print("Public documentation revision:", commit, flush=True)
    draft = generate_draft("[HAI-Platform] Synthetic question",
                           "Kann ich meine Profildaten bei künftigen Workshop-Anmeldungen wiederverwenden? Was funktioniert bereits im Prototyp, was ist geplant?",
                           docs, model)
    print("DRAFT ONLY —", draft.classification)
    print(draft.render())
    if draft.topic_candidate:
        print("Unapproved candidate:", json.dumps(draft.topic_candidate, ensure_ascii=False))
    print("No email or GitHub write performed.")

if __name__ == "__main__":
    try:
        main()
    except (Rejected, URLError, ValueError, KeyError, subprocess.TimeoutExpired) as e:
        print("STOP:",str(e) if isinstance(e,Rejected) else type(e).__name__)
        raise SystemExit(1)
