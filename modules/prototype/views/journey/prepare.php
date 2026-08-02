<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\EventPageEnrichments;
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
/* @var array|null $home */
/* @var list $whatsNew */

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

$persona = (string) ($step['persona'] ?? 'Participant');
$enrichments = EventPageEnrichments::fromWhatsNew(is_array($whatsNew) ? $whatsNew : []);
?>
<div class="proto-app proto-app--journey proto-app--discover" data-step="<?= Html::encode($stepId) ?>">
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
        'registerUrl' => '#proto-register',
        'startingPriceLabel' => $startingPriceLabel,
        'heroRegister' => false,
        'context' => 'participant',
        'relationshipStatus' => [
            'title' => "You're registered",
            'detail' => 'Confirmed · ' . $persona,
        ],
        'enrichments' => $enrichments,
        'participation' => EventPageEnrichments::participationSummaries(),
        'organizerAreas' => [],
        'showRegisterSection' => true,
        'showFooterCta' => false,
        'focus' => EventPageFocus::prepare(),
    ]) ?>

    <div class="proto-main">
        <?= $this->render('_nav', [
            'nextStepId' => $nextStepId,
            'previousStepId' => $previousStepId,
            'steps' => $steps,
            'stepId' => $stepId,
        ]) ?>
    </div>
</div>
