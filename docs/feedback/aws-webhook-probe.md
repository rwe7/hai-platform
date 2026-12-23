# Harry AWS webhook probe

Status: First connectivity test only; not a deployed feedback assistant.

## Purpose

Prove that a small serverless HTTPS endpoint can authenticate incoming
requests in the Frankfurt region. No mailbox, real message, GitHub token,
AI credential, topic update or automated reply participates in this test.

## Deployment

Run `tools/harry/deploy-webhook-probe.sh deploy` in AWS CloudShell, after
reviewing the script and approving the AWS resources. CloudFormation creates
a dedicated Lambda role with permission to read only its generated secret,
a Lambda function, an HTTP API and a throttled POST route. The probe drops
all bodies and accepts only its generated bearer token. No payload logging
is configured. The script tests incorrect and correct tokens, without
printing the secret. Successful output is HTTP 401 and HTTP 204 respectively.

The probe incurs possible AWS usage charges, including Secrets Manager
storage. The throttle and Lambda concurrency are limited, but do not
guarantee a spending limit. Delete the probe when it is no longer needed:

```bash
aws cloudformation delete-stack --region eu-central-1 --stack-name harry-feedback-probe
aws cloudformation wait stack-delete-complete --region eu-central-1 --stack-name harry-feedback-probe
```

## Next steps / release gates

1. Verify the actual AWS deployment and synthetic authentication test.
2. Confirm Mailopoly's webhook signing protocol and mailbox/key scoping.
   Personal MCP API keys have documented read/write/send permissions, but
   mailbox and subject restrictions are not documented. Do not silently
   grant access to unrelated mailboxes; use an isolated feedback account
   or an explicitly approved alternative.
3. Build the production webhook receiver and durable worker, with
   validated events, bounded retries, deduplication and private audit
   state. A bearer-token probe is not a complete webhook verifier.
4. Store credentials in a private AWS secret store; never in Git, chat,
   logs or browser-visible prototype assets.
5. Apply the public project-only policy in harry-agent-policy.md.
   Test with synthetic/explicit self-test data and draft-only actions.
   Verify source account, sender, subject and thread; reject unrelated
   data. No arbitrary tool access or public writes from email content.
6. Only after a successful controlled end-to-end test and Ralph's approval,
   activate the event-driven replies and English open-topic updates.
   No periodic mailbox polling fallback without Ralph's agreement.

Testing to date: shell syntax, template YAML parsing, and mocked Python
authorization cases. AWS-side validation and deployment are still pending.
