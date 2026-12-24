#!/usr/bin/env bash
# Stage 2 shape-only: synthetic event envelope, no mail retrieval or AI.
set -euo pipefail
set +x
export AWS_PAGER=""
region=eu-central-1
stack=harry-feedback-shape
work=$(mktemp -d)
trap 'rm -rf "$work"; unset token' EXIT
case "${1:-}" in
  deploy) ;;
  *) echo "Usage: bash deploy-webhook-shape.sh deploy"; exit 2 ;;
esac
cat > "$work/template.yaml" <<'YAML'
AWSTemplateFormatVersion: '2010-09-09'
Description: Harry synthetic event shape probe; never stores mail contents.
Resources:
  ProbeSecret:
    Type: AWS::SecretsManager::Secret
    Properties:
      Description: Harry probe bearer token (not a Mailopoly credential)
      GenerateSecretString:
        PasswordLength: 48
        ExcludePunctuation: true
  ProbeLogs:
    Type: AWS::Logs::LogGroup
    Properties:
      RetentionInDays: 1
  Role:
    Type: AWS::IAM::Role
    Properties:
      AssumeRolePolicyDocument:
        Version: '2012-10-17'
        Statement:
          - Effect: Allow
            Principal:
              Service: lambda.amazonaws.com
            Action: sts:AssumeRole
      Policies:
        - PolicyName: ReadOnlyProbeSecret
          PolicyDocument:
            Version: '2012-10-17'
            Statement:
              - Effect: Allow
                Action: secretsmanager:GetSecretValue
                Resource: !Ref ProbeSecret
              - Effect: Allow
                Action: [logs:CreateLogStream, logs:PutLogEvents]
                Resource: !GetAtt ProbeLogs.Arn
  Function:
    Type: AWS::Lambda::Function
    Properties:
      Runtime: python3.13
      Handler: index.handler
      Role: !GetAtt Role.Arn
      Timeout: 5
      MemorySize: 128
      LoggingConfig:
        LogGroup: !Ref ProbeLogs
      ReservedConcurrentExecutions: 1
      Environment:
        Variables:
          SECRET_ARN: !Ref ProbeSecret
      Code:
        ZipFile: |
          import os
          import hmac
          import time
          import boto3
          import base64
          import json
          
          # Only this fixed vocabulary can be reported. Arbitrary JSON keys may contain
          # private data, so unknown keys are counted, never printed.
          FIELDS = frozenset("""
              event type event_type kind topic source channel action data payload
              message mail email event_id id message_id email_id thread_id trigger_id
              trigger trigger_name name assigned_agent agent sender from from_address
              sender_email sender_name recipient recipients to to_address
              account account_id mailbox mailbox_id provider provider_id
              subject body text body_text plain_text body_plain content snippet preview
              summary timestamp created_at fired_at received_at email_type direction
              runbook guardrail_tier task metadata headers auto_submitted
              email_address address value result details event_data html body_html
              source_account source_email mailbox_email account_email mail_id
              trigger_event trigger_alert sender_address from_email to_email
          """.split())
          
          def structure(value, depth=0):
              if depth >= 7:
                  return "limit"
              if isinstance(value, dict):
                  out = {k: structure(value[k], depth + 1)
                         for k in sorted(value.keys() & FIELDS)}
                  unknown = len(value.keys() - FIELDS)
                  if unknown:
                      out["_unknown_fields"] = unknown
                  return out
              if isinstance(value, list):
                  return {"_array": [structure(x, depth + 1) for x in value[:2]],
                          "_length": min(len(value), 999)}
              if isinstance(value, str):
                  # Some envelopes use a JSON string containing an event. Do not log
                  # the string itself; recursively describe recognised nested fields.
                  if len(value) <= 32768 and value.lstrip().startswith(("{", "[")):
                      try:
                          return {"_json_string": structure(json.loads(value), depth + 1)}
                      except (ValueError, RecursionError):
                          pass
                  return "string"
              if value is None:
                  return "null"
              if isinstance(value, bool):
                  return "boolean"
              if isinstance(value, (int, float)):
                  return "number"
              return "unknown"
          
          def describe(event):
              body = event.get("body")
              if body is None or body == "":
                  return {"body": "empty"}
              if not isinstance(body, str) or len(body) > 65536:
                  return {"body": "unsupported_size_or_type"}
              try:
                  if event.get("isBase64Encoded"):
                      body = base64.b64decode(body, validate=True).decode("utf-8")
                  return {"body": structure(json.loads(body))}
              except (ValueError, UnicodeError, RecursionError):
                  return {"body": "invalid_json"}
          

          client = boto3.client("secretsmanager")
          cached_token = None
          expires = 0

          def handler(event, context):
              global cached_token, expires
              headers = {k.lower(): v for k, v in (event.get("headers") or {}).items()}
              given = headers.get("authorization", "")
              if not isinstance(given, str) or not given.startswith("Bearer "):
                  return {"statusCode": 401, "body": ""}
              try:
                  now = time.monotonic()
                  if cached_token is None or now >= expires:
                      cached_token = client.get_secret_value(SecretId=os.environ["SECRET_ARN"])["SecretString"]
                      expires = now + 60
                  valid = hmac.compare_digest(given.encode(), ("Bearer " + cached_token).encode())
              except Exception:
                  return {"statusCode": 503, "body": ""}
              if not valid:
                  return {"statusCode": 401, "body": ""}
              # Never log headers, body, credentials or other input.
              print("HARRY_AUTHENTICATED_PROBE")
              shape = json.dumps(describe(event), separators=(",", ":"))
              print("HARRY_EVENT_SHAPE " + (shape if len(shape) <= 12000 else '{"body":"shape_too_large"}'))
              return {"statusCode": 204, "body": ""}
  Api:
    Type: AWS::ApiGatewayV2::Api
    Properties:
      Name: harry-feedback-shape
      ProtocolType: HTTP
  Integration:
    Type: AWS::ApiGatewayV2::Integration
    Properties:
      ApiId: !Ref Api
      IntegrationType: AWS_PROXY
      IntegrationUri: !GetAtt Function.Arn
      PayloadFormatVersion: '2.0'
  Route:
    Type: AWS::ApiGatewayV2::Route
    Properties:
      ApiId: !Ref Api
      RouteKey: POST /probe
      Target: !Sub integrations/${Integration}
  InvokePermission:
    Type: AWS::Lambda::Permission
    Properties:
      FunctionName: !Ref Function
      Action: lambda:InvokeFunction
      Principal: apigateway.amazonaws.com
      SourceArn: !Sub arn:${AWS::Partition}:execute-api:${AWS::Region}:${AWS::AccountId}:${Api}/*/POST/probe
  Stage:
    Type: AWS::ApiGatewayV2::Stage
    DependsOn: [Route, InvokePermission]
    Properties:
      ApiId: !Ref Api
      StageName: '$default'
      AutoDeploy: true
      DefaultRouteSettings:
        ThrottlingRateLimit: 1
        ThrottlingBurstLimit: 2
Outputs:
  ProbeUrl:
    Value: !Sub '${Api.ApiEndpoint}/probe'
  SecretArn:
    Value: !Ref ProbeSecret
  LogGroup:
    Value: !Ref ProbeLogs
YAML
aws cloudformation validate-template --region "$region" --template-body "file://$work/template.yaml" >/dev/null
aws cloudformation deploy --region "$region" --stack-name "$stack" --template-file "$work/template.yaml" --capabilities CAPABILITY_IAM --no-fail-on-empty-changeset --tags Project=HarryFeedback Environment=Probe
output() {
  aws cloudformation describe-stacks --region "$region" --stack-name "$stack" --query "Stacks[0].Outputs[?OutputKey=='$1'].OutputValue | [0]" --output text
}
url=$(output ProbeUrl)
secret_arn=$(output SecretArn)
token=$(aws secretsmanager get-secret-value --region "$region" --secret-id "$secret_arn" --query SecretString --output text)
# Pass the bearer token by stdin, not via a process argument or shell history.
probe() {
  printf 'header = "Authorization: Bearer %s"\n' "$1" | curl --config - --silent --show-error --max-time 15 --output /dev/null --write-out '%{http_code}' --request POST "$url"
}
# HTTP API stage activation can briefly lag CloudFormation completion.
sleep 5
bad=$(probe wrong-probe-token)
sleep 2
good=$(probe "$token")
unset token
printf 'Probe URL: %s\nWrong token: HTTP %s\nCorrect token: HTTP %s\n' "$url" "$bad" "$good"
[[ "$bad" == 401 && "$good" == 204 ]] || { echo "Probe failed; do not connect a mailbox."; exit 1; }
echo "PASS: authenticated endpoint; shape-only diagnostic, no mailbox access or automated replies configured."
