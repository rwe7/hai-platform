<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\EventPageEnrichments;
use humhub\modules\prototype\event\EventPageFocus;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array<string, mixed> $onsite */
/* @var string $scenarioId */

$this->title = $event->title . ' · On-site · Community Platform';

$homeUrl = Url::to([
    '/prototype/workspace/home',
    'id' => $event->id,
    'scenario' => $scenarioId,
]);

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
<div class="proto-app proto-app--discover" data-scenario="<?= Html::encode($scenarioId) ?>" data-focus="onsite">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($homeUrl) ?>">Prepare view</a>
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
        'focus' => EventPageFocus::onsite(is_array($onsite) ? $onsite : []),
    ]) ?>
</div>
