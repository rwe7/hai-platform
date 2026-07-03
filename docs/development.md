# Development Rules

## Framework

- Never modify HumHub core code.
- All custom functionality lives in modules.
- Prefer extension points over patches.

## AI Workflow

- ChatGPT designs.
- Kiro implements.
- ChatGPT reviews.

## Git

- One feature branch per feature.
- One logical commit per completed step.

## Quality

- Smallest working solution first.
- No duplicated code.
- Follow HumHub conventions.

## HumHub Module Convention

Custom modules follow the same namespace convention as official HumHub marketplace modules.

Example:

namespace humhub\modules\community

config.php must contain

'namespace' => 'humhub\modules\community'

Never use flat namespaces such as

namespace community;