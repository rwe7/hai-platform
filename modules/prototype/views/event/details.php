<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\EventPageFocus;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var string $scenarioId */

$this->title = $event->title . ' · Community Platform';
$scenarioId = $scenarioId ?? 'participant-first-time';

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

$registerUrl = Url::to([
    '/prototype/registration/start',
    'eventId' => $event->id,
    'scenario' => $scenarioId,
]);
?>
<a class="proto-skip" href="#proto-main">Skip to content</a>
<div class="proto-app proto-app--discover" data-scenario="<?= Html::encode($scenarioId) ?>">

    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <p class="proto-topbar__meta"><?= Html::encode($event->seriesName) ?></p>
        </div>
    </header>
    <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenarioId]) ?>

    <?= $this->render('_discover_content', [
        'event' => $event,
        'registerUrl' => $registerUrl,
        'startingPriceLabel' => $startingPriceLabel,
        'heroRegister' => false,
        'focus' => EventPageFocus::discover(),
    ]) ?>

    <div id="proto-live" class="proto-live" role="status" aria-live="polite"></div>
</div>
