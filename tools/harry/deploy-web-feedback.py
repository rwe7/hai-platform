#!/usr/bin/env python3
"""Deploy the access-code protected direct web pilot; no email or Git writes."""
import argparse, base64, gzip, json, pathlib, re, subprocess, tempfile
import urllib.request
from urllib.error import URLError
from reply_core import DOCUMENTS, MAX_DOC_CHARS
from bedrock_adapter import MODEL

REGION="eu-central-1"
STACK="community-project-ai-pilot"
ROOT=pathlib.Path(__file__).resolve().parent
def aws(*args):
    return subprocess.check_output(["aws","--region",REGION,*args,"--no-cli-pager"],text=True).strip()
def ref(s): return {"Ref":s}
def att(s,a): return {"Fn::GetAtt":[s,a]}
def sub(s): return {"Fn::Sub":s}

def build(revision, arns, docs):
    # All embedded material is public. Combine modules without their local
    # imports for CloudFormation's single-file inline Python Lambda.
    files=["reply_core.py","bedrock_adapter.py","web_feedback.py"]
    code="\n\n".join("\n".join(l for l in (ROOT/p).read_text().splitlines()
                               if not l.startswith(("from reply_core import","from bedrock_adapter import")))
                      for p in files)
    data=base64.b64encode(gzip.compress(json.dumps(docs,ensure_ascii=False).encode(),mtime=0)).decode()
    code += "\n\n"+'''import os
import time
import base64
import gzip
from datetime import datetime, timezone
import boto3
from botocore.config import Config
from botocore.exceptions import ClientError
config=Config(connect_timeout=3, read_timeout=12, retries={"total_max_attempts":1})
bedrock=boto3.client("bedrock-runtime",config=config)
secrets=boto3.client("secretsmanager",config=config)
db=boto3.client("dynamodb",config=config)
docs=json.loads(gzip.decompress(base64.b64decode(DOC_BUNDLE)))
def get_secret():
    return secrets.get_secret_value(SecretId=os.environ["SECRET_ARN"])["SecretString"]
def quota():
    day=datetime.now(timezone.utc).date().isoformat()
    try:
        db.update_item(TableName=os.environ["QUOTA_TABLE"],Key={"day":{"S":day}},
            UpdateExpression="SET expires = :expiry ADD #used :one",
            ConditionExpression="attribute_not_exists(#used) OR #used < :limit",
            ExpressionAttributeNames={"#used":"used"},
            ExpressionAttributeValues={":expiry":{"N":str(int(time.time())+172800)},
                                       ":one":{"N":"1"},":limit":{"N":"10"}})
        return True
    except ClientError as exc:
        if exc.response.get("Error",{}).get("Code")=="ConditionalCheckFailedException":
            return False
        raise
def handler(event, context):
    return handle(event,get_secret,quota,lambda text:
                  draft_for_message(bedrock,"[HAI-Platform] Web feedback",text,docs))
'''.replace("DOC_BUNDLE",repr(data))
    compile(code,"index.py","exec")
    role={"Type":"AWS::IAM::Role","Properties":{"AssumeRolePolicyDocument":{"Version":"2012-10-17","Statement":[{"Effect":"Allow","Principal":{"Service":"lambda.amazonaws.com"},"Action":"sts:AssumeRole"}]},"Policies":[{"PolicyName":"PilotOnly","PolicyDocument":{"Version":"2012-10-17","Statement":[
        {"Effect":"Allow","Action":"secretsmanager:GetSecretValue","Resource":ref("Secret")},
        {"Effect":"Allow","Action":"dynamodb:UpdateItem","Resource":att("Quota","Arn")},
        {"Effect":"Allow","Action":"bedrock:InvokeModel","Resource":arns},
        {"Effect":"Allow","Action":["logs:CreateLogStream","logs:PutLogEvents"],"Resource":att("Logs","Arn")} ]}}]}}
    resources={
      "Secret":{"Type":"AWS::SecretsManager::Secret","Properties":{"Description":"Controlled project AI pilot access code","GenerateSecretString":{"PasswordLength":40,"ExcludePunctuation":True}}},
      "Quota":{"Type":"AWS::DynamoDB::Table","Properties":{"BillingMode":"PAY_PER_REQUEST","AttributeDefinitions":[{"AttributeName":"day","AttributeType":"S"}],"KeySchema":[{"AttributeName":"day","KeyType":"HASH"}],"TimeToLiveSpecification":{"AttributeName":"expires","Enabled":True},"SSESpecification":{"SSEEnabled":True}}},
      "Logs":{"Type":"AWS::Logs::LogGroup","Properties":{"RetentionInDays":1}},
      "Role":role,
      "Function":{"Type":"AWS::Lambda::Function","Properties":{"Runtime":"python3.13","Handler":"index.handler","Role":att("Role","Arn"),"Timeout":28,"MemorySize":256,"ReservedConcurrentExecutions":1,"LoggingConfig":{"LogGroup":ref("Logs")},"Environment":{"Variables":{"SECRET_ARN":ref("Secret"),"QUOTA_TABLE":ref("Quota")}},"Code":{"ZipFile":code}}},
      "Api":{"Type":"AWS::ApiGatewayV2::Api","Properties":{"Name":STACK,"ProtocolType":"HTTP","CorsConfiguration":{"AllowOrigins":["https://rwe7.github.io"],"AllowMethods":["POST"],"AllowHeaders":["authorization","content-type"],"MaxAge":300}}},
      "Integration":{"Type":"AWS::ApiGatewayV2::Integration","Properties":{"ApiId":ref("Api"),"IntegrationType":"AWS_PROXY","IntegrationUri":att("Function","Arn"),"PayloadFormatVersion":"2.0","TimeoutInMillis":29000}},
      "Route":{"Type":"AWS::ApiGatewayV2::Route","Properties":{"ApiId":ref("Api"),"RouteKey":"POST /ask","Target":sub("integrations/${Integration}")}},
      "Permission":{"Type":"AWS::Lambda::Permission","Properties":{"FunctionName":ref("Function"),"Action":"lambda:InvokeFunction","Principal":"apigateway.amazonaws.com","SourceArn":sub("arn:${AWS::Partition}:execute-api:${AWS::Region}:${AWS::AccountId}:${Api}/*/POST/ask")}},
      "Stage":{"Type":"AWS::ApiGatewayV2::Stage","DependsOn":["Route","Permission"],"Properties":{"ApiId":ref("Api"),"StageName":"$default","AutoDeploy":True,"DefaultRouteSettings":{"ThrottlingRateLimit":1,"ThrottlingBurstLimit":2}}}
    }
    template={"AWSTemplateFormatVersion":"2010-09-09","Description":"Access-code protected Community Platform AI pilot (no publication)","Resources":resources,"Outputs":{"Endpoint":{"Value":sub("${Api.ApiEndpoint}/ask")},"SecretArn":{"Value":ref("Secret")},"DocumentationRevision":{"Value":revision}}}
    return template

def fetch_docs(revision):
    docs={}
    for key,(path,_) in DOCUMENTS.items():
        url=f"https://raw.githubusercontent.com/rwe7/hai-platform/{revision}/{path}"
        with urllib.request.urlopen(url,timeout=15) as result:
            data=result.read(MAX_DOC_CHARS*4+1)
        if len(data)>MAX_DOC_CHARS*4: raise ValueError("Document too large")
        docs[key]=data.decode("utf-8")
    if sum(map(len,docs.values()))>MAX_DOC_CHARS: raise ValueError("Snapshot too large")
    return docs

def main():
    parser=argparse.ArgumentParser()
    parser.add_argument("--revision",required=True)
    args=parser.parse_args()
    if not re.fullmatch(r"[a-f0-9]{40}",args.revision): raise ValueError("Use a full pinned Git commit SHA")
    profile=json.loads(aws("bedrock","get-inference-profile","--inference-profile-identifier",MODEL,"--output","json"))
    arns=[profile["inferenceProfileArn"]]+[m["modelArn"] for m in profile["models"]]
    if not arns or any(not re.fullmatch(r"arn:aws:bedrock:eu-[a-z]+-\d:\d*:(?:inference-profile/eu\.amazon\.nova-2-lite-v1:0|foundation-model/amazon\.nova-2-lite-v1:0)",a) for a in arns):
        raise ValueError("Unexpected inference profile permissions; stop for review")
    template=build(args.revision,arns,fetch_docs(args.revision))
    with tempfile.TemporaryDirectory() as tmp:
        path=pathlib.Path(tmp)/"template.json"
        path.write_text(json.dumps(template,separators=(",",":")),encoding="utf-8")
        if path.stat().st_size>51200: raise ValueError("Inline template too large; stop for review")
        aws("cloudformation","validate-template","--template-body","file://"+str(path))
        subprocess.run(["aws","cloudformation","deploy","--region",REGION,"--stack-name",STACK,"--template-file",str(path),"--capabilities","CAPABILITY_IAM","--no-fail-on-empty-changeset","--tags","Project=CommunityPlatformAI"],check=True)
    print("Endpoint:",aws("cloudformation","describe-stacks","--stack-name",STACK,"--query","Stacks[0].Outputs[?OutputKey=='Endpoint'].OutputValue | [0]","--output","text"))
    print("Draft-only pilot; 10 authorized AI requests per UTC day. No publication.")
    print("The access code is in Secrets Manager. Do not copy it into chat or Git.")
if __name__=="__main__":
    try: main()
    except Exception as exc:
        print("STOP:",type(exc).__name__)
        raise SystemExit(1)
