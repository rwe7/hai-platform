<?php

use humhub\modules\prototype\domain\EventDetails;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array $step */
/* @var list $steps */
/* @var int $stepIndex */
/* @var string|null $nextStepId */
/* @var string|null $previousStepId */
/* @var string $stepId */
?>
<div class="proto-app proto-app--journey" data-step="next">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode(Url::to(['/prototype/home/index'])) ?>">Home</a>
        </div>
    </header>

    <?= $this->render('_chrome', [
        'step' => $step,
        'steps' => $steps,
        'stepIndex' => $stepIndex,
        'nextStepId' => $nextStepId,
        'previousStepId' => $previousStepId,
        'eventTitle' => $event->title,
    ]) ?>

    <main class="proto-main proto-ws">
        <p class="proto-reg__eyebrow">Administrator · Taylor</p>
        <h1 class="proto-reg__title">Prepare the next workshop</h1>

        <ul class="proto-after__list">
            <li>
                <strong>Event details</strong>
                <span>HAI Workshop Level 1 — Spring · dates, venue.</span>
            </li>
            <li>
                <strong>Pricing & capacity</strong>
                <span>Series templates, adjusted for this occurrence.</span>
            </li>
            <li>
                <strong>Requirements & agreements</strong>
                <span>Carry forward — edit only what must change.</span>
            </li>
            <li>
                <strong>Open registration</strong>
                <span>Visitors discover it the same way.</span>
            </li>
        </ul>

        <?= $this->render('_nav', [
            'nextStepId' => $nextStepId,
            'previousStepId' => $previousStepId,
            'steps' => $steps,
            'stepId' => $stepId,
        ]) ?>
    </main>
</div>
