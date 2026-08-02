<?php

use yii\helpers\Html;

/* @var string $userName */
/* @var bool $returning */

$reused = [
    'Contact details',
    'Languages',
    'Dietary preferences',
    'Emergency contact',
];
$remaining = [
    'Arrival',
    'Accommodation',
    'Workshop-specific questions',
];
?>
<?php if ($returning): ?>
    <aside class="proto-reg-banner proto-reg-banner--reuse" aria-label="Profile reuse">
        <strong>Welcome back, <?= Html::encode($userName) ?></strong>
    </aside>

    <div class="proto-reuse-contrast" aria-label="What is reused versus what remains">
        <div class="proto-reuse-contrast__col proto-reuse-contrast__col--done">
            <h3 class="proto-reuse-contrast__heading">Already reused</h3>
            <ul class="proto-reuse-contrast__list">
                <?php foreach ($reused as $item): ?>
                    <li><span class="proto-reuse-contrast__mark" aria-hidden="true">✓</span> <?= Html::encode($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="proto-reuse-contrast__col proto-reuse-contrast__col--todo">
            <h3 class="proto-reuse-contrast__heading">Still needed</h3>
            <ul class="proto-reuse-contrast__list">
                <?php foreach ($remaining as $item): ?>
                    <li><span class="proto-reuse-contrast__mark" aria-hidden="true">•</span> <?= Html::encode($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php else: ?>
    <aside class="proto-reg-banner" aria-label="First-time profile">
        <strong><?= Html::encode($userName) ?> · first workshop</strong>
    </aside>
<?php endif; ?>
