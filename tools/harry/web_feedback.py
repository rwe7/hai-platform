"""Direct web feedback pilot: no mailbox, public writes or message storage."""
import hmac
import json
import re
from reply_core import Rejected
from bedrock_adapter import draft_for_message

MAX_MESSAGE = 2000
ORIGIN = "https://rwe7.github.io"
# Deliberately conservative obvious identifiers only. Not a complete
# sensitive-data detector; the explicit notice and human review remain needed.
SENSITIVE = re.compile(r"\b[^\s<>@]+@[^\s<>@]+\.[a-z]{2,}\b|"
                       r"\b(?:password|passwort|api[ -]?key|iban)\s*[:=]|"
                       r"(?<!\w)\+\d[\d ()-]{7,}\d", re.I)

def response(status, data):
    return {"statusCode":status,"headers":{"Content-Type":"application/json",
            "Cache-Control":"no-store"},"body":json.dumps(data,ensure_ascii=False)}

def handle(event, get_secret, claim_quota, draft):
    # CORS is not authentication. Reject absent/mismatched authorization
    # before doing any work with submitted text.
    headers = {str(k).lower():v for k,v in (event.get("headers") or {}).items()}
    token = headers.get("authorization","")
    if not isinstance(token,str) or not token.startswith("Bearer ") or len(token)>110:
        return response(401,{"error":"unauthorized"})
    try:
        secret = get_secret()
        if not isinstance(secret,str) or not secret or not hmac.compare_digest(token.encode(),("Bearer "+secret).encode()):
            return response(401,{"error":"unauthorized"})
    except Exception:
        return response(503,{"error":"unavailable"})
    if headers.get("origin") != ORIGIN:
        return response(403,{"error":"origin"})
    raw=event.get("body")
    if event.get("isBase64Encoded") or not isinstance(raw,str) or len(raw)>15000:
        return response(400,{"error":"invalid_input"})
    try:
        data=json.loads(raw)
    except (ValueError,RecursionError):
        return response(400,{"error":"invalid_input"})
    if not isinstance(data,dict) or set(data)!={"message","acknowledged"} or data["acknowledged"] is not True:
        return response(400,{"error":"acknowledgment_required"})
    message=data["message"]
    if not isinstance(message,str) or not message.strip() or len(message)>MAX_MESSAGE or SENSITIVE.search(message):
        return response(400,{"error":"invalid_or_sensitive_input"})
    try:
        if not claim_quota():
            return response(429,{"error":"pilot_limit"})
        language, result=draft(message.strip())
        if result.classification=="needs_review":
            return response(422,{"error":"review_required"})
        return response(200,{"language":language,"classification":result.classification,
            "reply":result.reply,"sources":list(result.source_ids),"topic":result.topic_candidate,
            "published":False})
    except Rejected:
        return response(422,{"error":"review_required"})
    except Exception:
        return response(503,{"error":"unavailable"})
