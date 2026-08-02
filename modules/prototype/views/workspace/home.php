<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\EventPageEnrichments;
use humhub\modules\prototype\event\EventPageFocus;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array<string, mixed> $home */
/* @var string $scenarioId */
/* @var string $lifecyclePhase */

$this->title = $event->title . ' · Community Platform';

$myEventsUrl = Url::to(['/prototype/workspace/my-events', 'scenario' => $scenarioId]);
$onsiteUrl = Url::to([
    '/prototype/workspace/onsite',
    'id' => $event->id,
    'scenario' => $scenarioId,
]);
$afterwardsUrl = Url::to([
    '/prototype/workspace/afterwards',
    'id' => $event->id,
    'scenario' => $scenarioId,
]);
$whatsNew = is_array($home['whatsNew'] ?? null) ? $home['whatsNew'] : [];
$lifecycleLabel = (string) ($home['lifecycleLabel'] ?? 'Prepare');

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

$activeUser = null; // name from scenario via visit label
?>
<div class="proto-app proto-app--discover proto-app--workspace" data-scenario="<?= Html::encode($scenarioId) ?>">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($myEventsUrl) ?>">My Events</a>
        </div>
    </header>
    <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenarioId]) ?>
    <p class="proto-ws-phase-bar">
        <span class="proto-ws-phase"><?= Html::encode($lifecycleLabel) ?></span>
        <span class="proto-ws-visit"><?= Html::encode((string) ($home['lastVisitLabel'] ?? '')) ?></span>
    </p>

    <?= $this->render('/event/_discover_content', [
        'event' => $event,
        'registerUrl' => '#proto-register',
        'startingPriceLabel' => $startingPriceLabel,
        'heroRegister' => false,
        'context' => 'participant',
        'relationshipStatus' => [
            'title' => "You're registered",
            'detail' => 'Confirmed · this workshop',
        ],
        'enrichments' => EventPageEnrichments::fromWhatsNew($whatsNew),
        'participation' => EventPageEnrichments::participationSummaries(),
        'organizerAreas' => [],
        'showRegisterSection' => true,
        'showFooterCta' => false,
        'focus' => EventPageFocus::prepare(),
    ]) ?>

    <div class="proto-main">
        <div class="proto-reg__actions proto-reg__actions--row">
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($onsiteUrl) ?>">
                Preview On-site
            </a>
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($afterwardsUrl) ?>">
                Preview Afterwards
            </a>
        </div>
        <p class="proto-ws-footnote">
            Same Event Page as Discover — enriched for your relationship.
            <a href="<?= Html::encode(Url::to(['/prototype/event/details', 'id' => $event->id, 'scenario' => 'participant-first-time'])) ?>">
                Visitor view
            </a>
            ·
            <a href="<?= Html::encode(Url::to(['/prototype/journey/index'])) ?>">
                Full walkthrough
            </a>
        </p>
    </div>
</div>
