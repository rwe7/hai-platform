<?php

use yii\helpers\Html;

/* @var int $stepNumber */
/* @var int $stepTotal */
/* @var string $stepTitle */

$percent = (int) round(($stepNumber / max($stepTotal, 1)) * 100);
?>
<div class="proto-progress" aria-label="Registration progress">
    <div class="proto-progress__row">
        <p class="proto-progress__label">
            Step <?= (int) $stepNumber ?> of <?= (int) $stepTotal ?>
            <span class="proto-progress__sep">·</span>
            <?= Html::encode($stepTitle) ?>
        </p>
        <p class="proto-progress__percent"><?= $percent ?>%</p>
    </div>
    <div class="proto-progress__track" aria-hidden="true">
        <div class="proto-progress__fill" style="width: <?= $percent ?>%;"></div>
    </div>
</div>
