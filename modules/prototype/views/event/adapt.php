<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\AdaptiveDemo;
use humhub\modules\prototype\event\EventPageEnrichments;
use humhub\modules\prototype\event\EventPageFocus;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var string $lensId */
/* @var array{id: string, persona: string, relationship: string, short: string} $lens */
/* @var string $scenarioId */

$this->title = $event->title . ' · ' . $lens['persona'] . ' · Community Platform';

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

$lensUrl = static function (string $as) use ($event, $scenarioId): string {
    return Url::to([
        '/prototype/event/adapt',
        'id' => $event->id,
        'as' => $as,
        'scenario' => $scenarioId,
    ]);
};

$isVisitor = $lensId === AdaptiveDemo::LENS_VISITOR;
$isParticipant = $lensId === AdaptiveDemo::LENS_PARTICIPANT;
$isOrganizer = $lensId === AdaptiveDemo::LENS_ORGANIZER;

$registerUrl = Url::to([
    '/prototype/registration/start',
    'eventId' => $event->id,
    'scenario' => 'participant-first-time',
]);

$relationshipStatus = null;
if ($isParticipant) {
    $relationshipStatus = [
        'title' => "You're registered",
        'detail' => 'Confirmed · ' . $lens['persona'],
    ];
} elseif ($isOrganizer) {
    $relationshipStatus = [
        'title' => "You're organizing",
        'detail' => $lens['persona'] . ' · Workshop lead',
    ];
}

$context = $isVisitor ? 'visitor' : ($isParticipant ? 'participant' : 'organizer');
?>
<a class="proto-skip" href="#proto-main">Skip to content</a>
<div class="proto-app proto-app--discover proto-app--adaptive" data-scenario="<?= Html::encode($scenarioId) ?>" data-lens="<?= Html::encode($lensId) ?>">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode(Url::to(['/prototype/home/index'])) ?>">Home</a>
        </div>
    </header>

    <div class="proto-adapt-switch" role="navigation" aria-label="View this Event as">
        <p class="proto-adapt-switch__label">One Event Page · focus changes</p>
        <ul class="proto-adapt-switch__list">
            <?php foreach (AdaptiveDemo::lenses() as $option): ?>
                <li>
                    <a
                        class="proto-adapt-switch__btn<?= $option['id'] === $lensId ? ' is-active' : '' ?>"
                        href="<?= Html::encode($lensUrl($option['id'])) ?>"
                        <?= $option['id'] === $lensId ? 'aria-current="page"' : '' ?>
                    >
                        <strong><?= Html::encode($option['short']) ?></strong>
                        <span><?= Html::encode($option['relationship']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <?= $this->render('_discover_content', [
        'event' => $event,
        'registerUrl' => $registerUrl,
        'startingPriceLabel' => $startingPriceLabel,
        'heroRegister' => false,
        'context' => $context,
        'relationshipStatus' => $relationshipStatus,
        'enrichments' => $isParticipant ? EventPageEnrichments::forParticipant() : [],
        'participation' => $isParticipant ? EventPageEnrichments::participationSummaries() : [],
        'organizerAreas' => $isOrganizer ? AdaptiveDemo::organizerAreas() : [],
        'showRegisterSection' => true,
        'showFooterCta' => $isVisitor,
        'focus' => $isVisitor ? EventPageFocus::discover() : EventPageFocus::prepare(),
    ]) ?>
</div>
