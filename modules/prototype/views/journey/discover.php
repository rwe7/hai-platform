<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\EventPageFocus;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array $step */
/* @var list $steps */
/* @var int $stepIndex */
/* @var string|null $nextStepId */
/* @var string|null $previousStepId */
/* @var string $stepId */

$startingCents = 0;
foreach ($event->pricingComponents as $component) {
    if (!empty($component['optional'])) {
        continue;
    }
    if (preg_match('/(\d+)/', (string) $component['amount'], $matches)) {
        $startingCents += (int) $matches[1];
    }
}
$startingPriceLabel = '€' . number_format($startingCents, 0, ',', '.');

$registerUrl = $nextStepId !== null
    ? Url::to(['/prototype/journey/step', 'step' => $nextStepId])
    : Url::to(['/prototype/registration/start', 'eventId' => $event->id, 'scenario' => 'participant-first-time']);
?>
<div class="proto-app proto-app--journey proto-app--discover" data-step="discover">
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

    <?= $this->render('/event/_discover_content', [
        'event' => $event,
        'registerUrl' => $registerUrl,
        'startingPriceLabel' => $startingPriceLabel,
        'heroRegister' => false,
        'focus' => EventPageFocus::discover(),
    ]) ?>

    <?php if ($previousStepId !== null): ?>
        <nav class="proto-walk-nav proto-walk-nav--prev-only" aria-label="Walkthrough navigation">
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode(Url::to(['/prototype/journey/step', 'step' => $previousStepId])) ?>">
                Previous
            </a>
        </nav>
    <?php endif; ?>
</div>
