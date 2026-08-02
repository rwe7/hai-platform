<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var array{id: string, label: string, phase: string, persona: string, title: string, blurb: string} $step */
/* @var list<array{id: string, label: string, phase: string, persona: string, title: string, blurb: string}> $steps */
/* @var int $stepIndex */
/* @var string|null $nextStepId */
/* @var string|null $previousStepId */
/* @var string $eventTitle */

$total = count($steps);
$number = $stepIndex + 1;
$blurb = trim((string) ($step['blurb'] ?? ''));
?>
<div class="proto-walk" aria-label="Workshop walkthrough">
    <div class="proto-walk__bar">
        <p class="proto-walk__meta">
            <?= Html::encode($eventTitle) ?> · <?= (int) $number ?>/<?= (int) $total ?>
        </p>
        <p class="proto-walk__persona">
            <?= Html::encode($step['persona']) ?> · <?= Html::encode($step['phase']) ?>
        </p>
    </div>

    <ol class="proto-walk__steps">
        <?php foreach ($steps as $index => $item): ?>
            <?php
            $isCurrent = $index === $stepIndex;
            $isPast = $index < $stepIndex;
            $href = Url::to(['/prototype/journey/step', 'step' => $item['id']]);
            $class = 'proto-walk__step';
            if ($isCurrent) {
                $class .= ' is-current';
            } elseif ($isPast) {
                $class .= ' is-past';
            }
            ?>
            <li>
                <a class="<?= $class ?>" href="<?= Html::encode($href) ?>" <?= $isCurrent ? 'aria-current="step"' : '' ?>>
                    <?= Html::encode($item['label']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ol>

    <div class="proto-walk__intro">
        <h2 class="proto-walk__title"><?= Html::encode($step['title']) ?></h2>
        <?php if ($blurb !== ''): ?>
            <p class="proto-walk__blurb"><?= Html::encode($blurb) ?></p>
        <?php endif; ?>
    </div>
</div>
