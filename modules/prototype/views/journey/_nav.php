<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var string|null $nextStepId */
/* @var string|null $previousStepId */
/* @var list<array{id: string, label: string}> $steps */
/* @var string $stepId */
/* @var string|null $nextLabelOverride */

$nextLabel = 'Continue';
if (!empty($nextLabelOverride) && is_string($nextLabelOverride)) {
    $nextLabel = $nextLabelOverride;
} else {
    foreach ($steps as $item) {
        if (($item['id'] ?? '') === $nextStepId) {
            $nextLabel = 'Continue · ' . $item['label'];
            break;
        }
    }
}

?>
<nav class="proto-walk-nav" aria-label="Walkthrough navigation">
    <?php if ($nextStepId !== null): ?>
        <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode(Url::to(['/prototype/journey/step', 'step' => $nextStepId])) ?>">
            <?= Html::encode($nextLabel) ?>
        </a>
    <?php else: ?>
        <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode(Url::to(['/prototype/home/index'])) ?>">
            Back to Home
        </a>
    <?php endif; ?>

    <?php if ($previousStepId !== null): ?>
        <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode(Url::to(['/prototype/journey/step', 'step' => $previousStepId])) ?>">
            Previous
        </a>
    <?php endif; ?>
</nav>
