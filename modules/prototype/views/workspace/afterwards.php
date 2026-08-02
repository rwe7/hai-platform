<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\EventPageEnrichments;
use humhub\modules\prototype\event\EventPageFocus;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var string $scenarioId */

$this->title = $event->title . ' · Afterwards · Community Platform';

$homeUrl = Url::to([
    '/prototype/workspace/home',
    'id' => $event->id,
    'scenario' => $scenarioId,
]);
$myEventsUrl = Url::to(['/prototype/workspace/my-events', 'scenario' => $scenarioId]);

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
?>
<div class="proto-app proto-app--discover" data-scenario="<?= Html::encode($scenarioId) ?>" data-focus="afterwards">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($myEventsUrl) ?>">My Events</a>
        </div>
    </header>
    <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenarioId]) ?>

    <?= $this->render('/event/_discover_content', [
        'event' => $event,
        'registerUrl' => '#proto-register',
        'startingPriceLabel' => $startingPriceLabel,
        'heroRegister' => false,
        'context' => 'participant',
        'relationshipStatus' => null,
        'enrichments' => EventPageEnrichments::forParticipant(),
        'participation' => EventPageEnrichments::participationSummaries(),
        'organizerAreas' => [],
        'showRegisterSection' => true,
        'showFooterCta' => false,
        'focus' => EventPageFocus::afterwards(),
    ]) ?>

    <div class="proto-main">
        <div class="proto-reg__actions">
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($homeUrl) ?>">
                Back to Prepare Event Home
            </a>
        </div>
    </div>
</div>
