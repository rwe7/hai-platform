<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\event\EventPageEnrichments;
use humhub\modules\prototype\event\EventPageFocus;
use yii\helpers\Html;

/**
 * Canonical Event Page — one layout; focus changes by relationship / lifecycle.
 *
 * Rhythm (stable):
 * 1 Hero · 2 Status / Context · 3 What's important now ·
 * 4 Event information · 5 Practical information · 6 Downloads ·
 * 7 People · 8 Related workshops / Community · 9 Actions
 *
 * @var EventDetails $event
 * @var string $registerUrl
 * @var string $startingPriceLabel
 * @var bool $heroRegister
 * @var string $context  visitor|participant|organizer|public
 * @var array{title: string, detail: string}|null $relationshipStatus
 * @var array<string, list<array{label: string, text: string, updated?: bool}>>|null $enrichments
 * @var array<string, list<array{when: string, text: string}>>|null $changes
 * @var array<string, array{title?: string, primary?: string, intro?: string, rows?: list<array{label: string, text: string, tone?: string}>}>|null $participation
 * @var list<array{label: string, stat: string, note: string}>|null $organizerAreas
 * @var bool|null $showRegisterSection
 * @var bool|null $showFooterCta
 * @var array<string, mixed>|null $focus  EventPageFocus::* payload
 */

$heroRegister = $heroRegister ?? false;
$context = $context ?? 'public';
$relationshipStatus = $relationshipStatus ?? null;
$enrichments = is_array($enrichments ?? null) ? $enrichments : [];
$participation = is_array($participation ?? null) ? $participation : [];
$changes = is_array($changes ?? null) ? $changes : (
    ($context === 'participant' && $enrichments !== [])
        ? EventPageEnrichments::changes()
        : []
);
$organizerAreas = is_array($organizerAreas ?? null) ? $organizerAreas : [];
$focus = is_array($focus ?? null) ? $focus : EventPageFocus::discover();
$focusId = (string) ($focus['id'] ?? EventPageFocus::DISCOVER);
$highlighted = is_array($focus['highlighted'] ?? null) ? $focus['highlighted'] : [];
$collapsed = is_array($focus['collapsed'] ?? null) ? $focus['collapsed'] : [];
$markers = is_array($focus['markers'] ?? null) ? $focus['markers'] : [];
$summaryMode = (string) ($focus['summaryMode'] ?? 'default');
$isVisitorContext = in_array($context, ['public', 'visitor'], true);
$showFocusAgreements = array_key_exists('showAgreements', $focus)
    ? (bool) $focus['showAgreements']
    : $isVisitorContext;
$showRegisterSection = $showRegisterSection ?? true;
$showFooterCta = $showFooterCta ?? ($isVisitorContext && $focusId === EventPageFocus::DISCOVER);
$showCommunity = (bool) ($focus['showCommunity'] ?? true);
$communityCollapsed = (bool) ($focus['communityCollapsed'] ?? true);
$relatedWorkshop = (string) ($focus['relatedWorkshop'] ?? 'HAI Workshop Level 2 — Spring');
$view = $this;

$statusTone = $event->participation['statusTone'] ?? 'open';

$organizerNames = array_map(
    static fn(array $organizer): string => (string) $organizer['name'],
    $event->organizers,
);

$requirementStatus = static function (?bool $fulfilled): array {
    if ($fulfilled === true) {
        return ['class' => 'is-fulfilled', 'label' => 'Fulfilled', 'symbol' => '✓'];
    }
    if ($fulfilled === false) {
        return ['class' => 'is-missing', 'label' => 'Missing', 'symbol' => '!'];
    }

    return ['class' => 'is-pending', 'label' => 'Checked during registration', 'symbol' => '·'];
};

$downloadIcon = static function (string $icon): string {
    return match ($icon) {
        'map' => 'MAP',
        'list' => 'LIST',
        'notes' => 'NOTE',
        default => 'PDF',
    };
};

$badges = $event->badges;
if (!empty($focus['badge']) && is_array($focus['badge'])) {
    array_unshift($badges, $focus['badge']);
} elseif ($context === 'participant' && $focusId === EventPageFocus::PREPARE) {
    array_unshift($badges, ['label' => 'Registered', 'tone' => 'open']);
}
if ($context === 'organizer') {
    array_unshift($badges, ['label' => 'Organizing', 'tone' => 'series']);
}

$e = static function (array $enrichments, string $key): array {
    $items = $enrichments[$key] ?? [];

    return is_array($items) ? $items : [];
};

$mine = static function (array $participation, string $key): ?array {
    $summary = $participation[$key] ?? null;

    return is_array($summary) ? $summary : null;
};

$chg = static function (array $changes, string $key): array {
    $items = $changes[$key] ?? [];

    return is_array($items) ? $items : [];
};

$sectionClass = static function (string $id) use ($highlighted, $collapsed): string {
    $classes = ['proto-section'];
    if (in_array($id, $highlighted, true)) {
        $classes[] = 'is-focus';
    }
    if (in_array($id, $collapsed, true)) {
        $classes[] = 'is-quiet';
    }

    return implode(' ', $classes);
};

$isCollapsed = static fn(string $id): bool => in_array($id, $collapsed, true);

$markerFor = static function (string $id) use ($markers, $changes, $chg): ?string {
    if (isset($markers[$id]) && is_string($markers[$id])) {
        return $markers[$id];
    }
    if ($chg($changes, $id) !== []) {
        return 'updated';
    }

    return null;
};

$heroLede = (string) ($focus['heroLede'] ?? $event->shortDescription);
$focusStatus = is_array($focus['status'] ?? null) ? $focus['status'] : null;
$displayStatus = $focusStatus ?? $relationshipStatus;
$next = is_array($focus['nextSession'] ?? null) ? $focus['nextSession'] : null;
$hasFocusPanel = in_array($focusId, [EventPageFocus::ONSITE, EventPageFocus::AFTERWARDS], true)
    || ($focusId === EventPageFocus::PREPARE && (
        $chg($changes, 'date-location') !== []
        || $chg($changes, 'downloads') !== []
        || $chg($changes, 'meals') !== []
        || $mine($participation, 'price') !== null
        || $mine($participation, 'meals') !== null
        || $mine($participation, 'requirements') !== null
        || $mine($participation, 'accommodation') !== null
        || $mine($participation, 'date-location') !== null
    ));

$generalLabel = static function (): void {
    echo '<p class="proto-section__general-label">About this workshop</p>';
};
?>
<section class="proto-hero proto-hero--focus-<?= Html::encode($focusId) ?>" aria-label="Event overview" data-focus="<?= Html::encode($focusId) ?>">
    <div class="proto-hero__media" aria-hidden="true"></div>
    <div class="proto-hero__inner">
        <?php if ($badges !== []): ?>
            <ul class="proto-badges" aria-label="Event badges">
                <?php foreach ($badges as $badge): ?>
                    <li class="proto-badge proto-badge--<?= Html::encode($badge['tone'] ?? 'series') ?>">
                        <?= Html::encode($badge['label']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <p class="proto-hero__series"><?= Html::encode($event->seriesName) ?></p>
        <h1 class="proto-hero__title"><?= Html::encode($event->title) ?></h1>
        <p class="proto-hero__lede"><?= Html::encode($heroLede) ?></p>

        <dl class="proto-summary" aria-label="Event summary">
            <?php if ($summaryMode === 'onsite'): ?>
                <div>
                    <dt>Today</dt>
                    <dd>On-site · in progress</dd>
                </div>
                <div>
                    <dt>Location</dt>
                    <dd><?= Html::encode($event->location) ?></dd>
                </div>
                <div>
                    <dt>Next</dt>
                    <dd><?= Html::encode($next !== null
                        ? trim(((string) ($next['time'] ?? '')) . ' ' . ((string) ($next['title'] ?? '')))
                        : 'See schedule') ?></dd>
                </div>
            <?php elseif ($summaryMode === 'afterwards'): ?>
                <div>
                    <dt>When</dt>
                    <dd><?= Html::encode($event->startsAt) ?></dd>
                </div>
                <div>
                    <dt>Where</dt>
                    <dd><?= Html::encode($event->location) ?></dd>
                </div>
                <div>
                    <dt>Phase</dt>
                    <dd>Afterwards</dd>
                </div>
            <?php else: ?>
                <div>
                    <dt>Date</dt>
                    <dd><?= Html::encode($event->startsAt) ?></dd>
                </div>
                <div>
                    <dt>Location</dt>
                    <dd><?= Html::encode($event->location) ?></dd>
                </div>
                <div>
                    <dt>From</dt>
                    <dd class="proto-summary__price"><?= Html::encode($startingPriceLabel) ?></dd>
                </div>
            <?php endif; ?>
        </dl>
    </div>
</section>

<main id="proto-main" class="proto-main proto-main--focus-<?= Html::encode($focusId) ?>">

    <?php /* 2 · Status / Context */ ?>
    <section class="proto-section proto-section--status" id="proto-status" aria-labelledby="status-heading">
        <div class="proto-section__head proto-section__head--compact">
            <h2 id="status-heading">Status</h2>
        </div>
        <?php if (is_array($displayStatus)): ?>
            <p class="proto-adapt-status proto-adapt-status--inline">
                <strong><?= Html::encode((string) ($displayStatus['title'] ?? '')) ?></strong>
                <span><?= Html::encode((string) ($displayStatus['detail'] ?? '')) ?></span>
            </p>
        <?php elseif ($heroRegister): ?>
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode($registerUrl) ?>">
                Register
            </a>
        <?php else: ?>
            <div class="proto-status proto-status--<?= Html::encode($statusTone) ?>">
                <?php if ($focusId === EventPageFocus::ONSITE): ?>
                    <span class="proto-status__label">You're here</span>
                    <span class="proto-status__avail">Confirmed participant · on-site</span>
                <?php elseif ($focusId === EventPageFocus::AFTERWARDS): ?>
                    <span class="proto-status__label">You participated</span>
                    <span class="proto-status__avail">Thank you · this home remains</span>
                <?php elseif ($context === 'participant'): ?>
                    <span class="proto-status__label">You're registered</span>
                    <span class="proto-status__avail">Confirmed for this workshop</span>
                <?php elseif ($context === 'organizer'): ?>
                    <span class="proto-status__label">You're organizing</span>
                    <span class="proto-status__avail"><?= Html::encode($event->participation['availabilityLabel'] ?? '') ?></span>
                <?php else: ?>
                    <span class="proto-status__label"><?= Html::encode($event->participation['statusLabel'] ?? '') ?></span>
                    <span class="proto-status__avail"><?= Html::encode($event->participation['availabilityLabel'] ?? '') ?></span>
                <?php endif; ?>
            </div>
            <?php if ($isVisitorContext): ?>
                <p class="proto-hero__scroll-hint">
                    <a href="#proto-about">Learn about this workshop</a>
                </p>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <?php /* 3 · What's important now */ ?>
    <?php if ($hasFocusPanel): ?>
        <?php if ($focusId === EventPageFocus::PREPARE): ?>
            <section class="<?= Html::encode($sectionClass('important-now')) ?> proto-section--focus" id="proto-focus" aria-labelledby="focus-heading">
                <div class="proto-section__head">
                    <h2 id="focus-heading">
                        What's important now
                        <?= $view->render('_section_marker', ['marker' => $markerFor('important-now') ?? 'updated']) ?>
                    </h2>
                    <p>Open the section — the full information lives there.</p>
                </div>
                <ul class="proto-focus-jump">
                    <?php if ($mine($participation, 'requirements') !== null): ?>
                        <li>
                            <a href="#proto-requirements">Requirements</a>
                            <span>Your status</span>
                        </li>
                    <?php endif; ?>
                    <?php if ($mine($participation, 'date-location') !== null || $chg($changes, 'date-location') !== []): ?>
                        <li>
                            <a href="#proto-date-location">
                                <?php if ($chg($changes, 'date-location') !== []): ?>
                                    <span class="proto-ws-dot" aria-hidden="true">●</span>
                                <?php endif; ?>
                                Date &amp; location
                            </a>
                            <span><?= $chg($changes, 'date-location') !== []
                                ? 'Pickup time changed'
                                : 'Your arrangements' ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if ($mine($participation, 'accommodation') !== null): ?>
                        <li>
                            <a href="#proto-accommodation">Accommodation</a>
                            <span>Room assigned yesterday</span>
                        </li>
                    <?php endif; ?>
                    <?php if ($mine($participation, 'meals') !== null || $chg($changes, 'meals') !== []): ?>
                        <li>
                            <a href="#proto-meals">
                                <?php if ($chg($changes, 'meals') !== []): ?>
                                    <span class="proto-ws-dot" aria-hidden="true">●</span>
                                <?php endif; ?>
                                Meals
                            </a>
                            <span><?= $chg($changes, 'meals') !== []
                                ? 'Dinner time changed'
                                : 'Your preference' ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if ($mine($participation, 'price') !== null): ?>
                        <li>
                            <a href="#proto-price">Price</a>
                            <span>Payment confirmed today</span>
                        </li>
                    <?php endif; ?>
                    <?php if ($chg($changes, 'downloads') !== []): ?>
                        <li>
                            <a href="#proto-downloads">
                                <span class="proto-ws-dot" aria-hidden="true">●</span>
                                Downloads
                            </a>
                            <span>Packing list changed</span>
                        </li>
                    <?php endif; ?>
                </ul>
            </section>
        <?php else: ?>
            <?= $view->render('_focus_panel', ['focus' => $focus]) ?>
        <?php endif; ?>
    <?php endif; ?>

    <?php /* 4 · Event information */ ?>
    <p class="proto-region-label" id="proto-event-info">Event information</p>

    <?php
    $descriptionBody = static function () use ($event): void {
        foreach (preg_split("/\n\n+/", trim($event->detailedDescription)) as $paragraph) {
            if (trim($paragraph) === '') {
                continue;
            }
            echo '<p>' . Html::encode($paragraph) . '</p>';
        }
    };
    ?>
    <section class="<?= Html::encode($sectionClass('description')) ?>" id="proto-about" aria-labelledby="about-heading">
        <?php if ($isCollapsed('description')): ?>
            <details class="proto-section-collapse">
                <summary>
                    <h2 id="about-heading">Description</h2>
                </summary>
                <div class="proto-prose"><?php $descriptionBody(); ?></div>
            </details>
        <?php else: ?>
            <div class="proto-section__head">
                <h2 id="about-heading">Description</h2>
                <p>What to expect during the weekend.</p>
            </div>
            <div class="proto-prose"><?php $descriptionBody(); ?></div>
        <?php endif; ?>
    </section>

    <?php if ($event->requirements !== [] || $mine($participation, 'requirements') !== null): ?>
        <section class="<?= Html::encode($sectionClass('requirements')) ?>" id="proto-requirements" aria-labelledby="requirements-heading">
            <?php
            $reqInner = function () use ($event, $requirementStatus, $participation, $mine, $view, $generalLabel): void {
                $personal = $mine($participation, 'requirements');
                echo $view->render('_participation_summary', [
                    'summary' => $personal,
                ]);
                if ($personal !== null && $event->requirements !== []) {
                    $generalLabel();
                }
                if ($event->requirements !== []) {
                    echo '<ul class="proto-req-list">';
                    foreach ($event->requirements as $requirement) {
                        if (!is_array($requirement)) {
                            continue;
                        }
                        $status = $requirementStatus($requirement['fulfilled'] ?? null);
                        echo '<li class="proto-req ' . Html::encode($status['class']) . '">';
                        echo '<span class="proto-req__mark" aria-hidden="true">' . Html::encode($status['symbol']) . '</span>';
                        echo '<div class="proto-req__body"><div class="proto-req__title-row">';
                        echo '<strong>' . Html::encode((string) ($requirement['title'] ?? '')) . '</strong>';
                        echo '<span class="proto-req__status">' . Html::encode($status['label']) . '</span></div>';
                        echo '<p>' . Html::encode((string) ($requirement['description'] ?? '')) . '</p></div></li>';
                    }
                    echo '</ul>';
                }
            };
            ?>
            <?php if ($isCollapsed('requirements')): ?>
                <details class="proto-section-collapse">
                    <summary><h2 id="requirements-heading">Requirements</h2></summary>
                    <?php $reqInner(); ?>
                </details>
            <?php else: ?>
                <div class="proto-section__head">
                    <h2 id="requirements-heading">Requirements</h2>
                    <p><?= $isVisitorContext
                        ? 'Who this workshop is for — and what is expected.'
                        : 'Participation requirements for this workshop.' ?></p>
                </div>
                <?php $reqInner(); ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php /* 5 · Practical information */ ?>
    <p class="proto-region-label" id="proto-practical">Practical information</p>

    <section class="<?= Html::encode($sectionClass('date-location')) ?>" id="proto-date-location" aria-labelledby="when-where-heading">
        <?php
        $dateMarker = $markerFor('date-location');
        $dateInner = function () use ($event, $participation, $mine, $changes, $chg, $view, $generalLabel): void {
            $personal = $mine($participation, 'date-location');
            echo $view->render('_participation_summary', [
                'summary' => $personal,
            ]);
            if ($personal !== null) {
                $generalLabel();
            }
            echo '<dl class="proto-defs proto-defs--stacked">';
            echo '<div><dt>Starts</dt><dd>' . Html::encode($event->startsAt) . '</dd></div>';
            echo '<div><dt>Ends</dt><dd>' . Html::encode($event->endsAt) . '</dd></div>';
            echo '<div><dt>Location</dt><dd>' . Html::encode($event->location) . '</dd></div>';
            echo '<div><dt>Language</dt><dd>' . Html::encode($event->language) . '</dd></div>';
            if (!empty($event->participation['deadline'])) {
                echo '<div><dt>Registration deadline</dt><dd>' . Html::encode($event->participation['deadline']) . '</dd></div>';
            }
            if (!empty($event->participation['showRemainingPlaces']) && isset($event->participation['remainingPlaces'])) {
                echo '<div><dt>Remaining places</dt><dd>' . (int) $event->participation['remainingPlaces'] . '</dd></div>';
            }
            echo '</dl>';
            if (!empty($event->participation['waitingList'])) {
                echo '<p class="proto-note">' . Html::encode($event->participation['waitingList']) . '</p>';
            }
            echo '<div class="proto-defs proto-defs--stacked proto-defs--annotated">';
            echo '<div><dt>Station pickup</dt><dd>Friday 16:30–17:30 at the main station exit.</dd></div>';
            echo '</div>';
            echo $view->render('_change_note', [
                'changes' => $chg($changes, 'date-location'),
            ]);
        };
        ?>
        <?php if ($isCollapsed('date-location')): ?>
            <details class="proto-section-collapse">
                <summary>
                    <h2 id="when-where-heading">
                        Date &amp; location
                        <?= $view->render('_section_marker', ['marker' => $dateMarker]) ?>
                    </h2>
                </summary>
                <?php $dateInner(); ?>
            </details>
        <?php else: ?>
            <div class="proto-section__head">
                <h2 id="when-where-heading">
                    Date &amp; location
                    <?= $view->render('_section_marker', ['marker' => $dateMarker]) ?>
                </h2>
            </div>
            <?php $dateInner(); ?>
        <?php endif; ?>
    </section>

    <?php if ($event->accommodation !== null || $chg($changes, 'accommodation') !== [] || $mine($participation, 'accommodation') !== null): ?>
        <section class="<?= Html::encode($sectionClass('accommodation')) ?>" id="proto-accommodation" aria-labelledby="accommodation-heading">
            <?php
            $accMarker = $markerFor('accommodation');
            $accInner = function () use ($event, $participation, $mine, $changes, $chg, $view, $generalLabel): void {
                $personal = $mine($participation, 'accommodation');
                echo $view->render('_participation_summary', [
                    'summary' => $personal,
                ]);
                if ($personal !== null && $event->accommodation !== null) {
                    $generalLabel();
                }
                if ($event->accommodation !== null) {
                    echo '<ul class="proto-stack">';
                    foreach ($event->accommodation['options'] as $option) {
                        echo '<li class="proto-stack__item"><div class="proto-stack__title-row">';
                        echo '<strong>' . Html::encode($option['name']) . '</strong>';
                        echo '<span class="proto-price-list__amount">' . Html::encode($option['price']) . '</span></div>';
                        echo '<p>' . Html::encode($option['description']) . '</p></li>';
                    }
                    echo '</ul><dl class="proto-defs proto-defs--stacked">';
                    echo '<div><dt>General pricing</dt><dd>' . Html::encode($event->accommodation['generalPricing']) . '</dd></div>';
                    echo '<div><dt>Special information</dt><dd>' . Html::encode($event->accommodation['specialInformation']) . '</dd></div>';
                    echo '<div><dt>Assignment process</dt><dd>' . Html::encode($event->accommodation['assignmentProcess']) . '</dd></div>';
                    echo '</dl>';
                }
                echo $view->render('_change_note', [
                    'changes' => $chg($changes, 'accommodation'),
                ]);
            };
            ?>
            <?php if ($isCollapsed('accommodation')): ?>
                <details class="proto-section-collapse">
                    <summary>
                        <h2 id="accommodation-heading">
                            Accommodation
                            <?= $view->render('_section_marker', ['marker' => $accMarker]) ?>
                        </h2>
                    </summary>
                    <?php $accInner(); ?>
                </details>
            <?php else: ?>
                <div class="proto-section__head">
                    <h2 id="accommodation-heading">
                        Accommodation
                        <?= $view->render('_section_marker', ['marker' => $accMarker]) ?>
                    </h2>
                    <p>Options and how rooms are assigned.</p>
                </div>
                <?php $accInner(); ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="<?= Html::encode($sectionClass('meals')) ?>" id="proto-meals" aria-labelledby="meals-heading">
        <?php
        $mealsInner = function () use ($participation, $mine, $changes, $chg, $view, $generalLabel): void {
            $personal = $mine($participation, 'meals');
            echo $view->render('_participation_summary', [
                'summary' => $personal,
            ]);
            if ($personal !== null) {
                $generalLabel();
            }
            echo '<dl class="proto-defs proto-defs--stacked">';
            echo '<div><dt>Kitchen</dt><dd>Vegetarian kitchen on site; dietary needs collected at registration.</dd></div>';
            echo '<div><dt>Meals included</dt><dd>Friday dinner through Sunday lunch (typical Level 1 weekend).</dd></div>';
            echo '<div><dt>Dinner</dt><dd>Vegetarian dinner begins at 18:30.</dd></div>';
            echo '</dl>';
            echo $view->render('_change_note', [
                'changes' => $chg($changes, 'meals'),
            ]);
        };
        ?>
        <?php if ($isCollapsed('meals')): ?>
            <details class="proto-section-collapse">
                <summary><h2 id="meals-heading">Meals</h2></summary>
                <?php $mealsInner(); ?>
            </details>
        <?php else: ?>
            <div class="proto-section__head">
                <h2 id="meals-heading">Meals</h2>
                <p>What the kitchen offers for this workshop.</p>
            </div>
            <?php $mealsInner(); ?>
        <?php endif; ?>
    </section>

    <section class="<?= Html::encode($sectionClass('price')) ?>" id="proto-price" aria-labelledby="pricing-heading">
        <?php
        $priceInner = function () use ($event, $startingPriceLabel, $participation, $mine, $view, $generalLabel): void {
            $personal = $mine($participation, 'price');
            echo $view->render('_participation_summary', [
                'summary' => $personal,
            ]);
            if ($personal !== null) {
                $generalLabel();
            }
            echo '<div class="proto-price-total" aria-label="Typical total">';
            echo '<span class="proto-price-total__label">Typical total</span>';
            echo '<strong class="proto-price-total__amount">' . Html::encode($startingPriceLabel) . '</strong>';
            echo '<span class="proto-price-total__note">Shared room, meals, and association contribution included. Optional upgrades are listed below.</span></div>';
            echo '<h3 class="proto-subheading">Price breakdown</h3><ul class="proto-price-list">';
            foreach ($event->pricingComponents as $component) {
                echo '<li class="proto-price-list__row' . (!empty($component['optional']) ? ' is-optional' : '') . '"><div>';
                echo '<strong>' . Html::encode($component['label']) . '</strong>';
                if (!empty($component['optional'])) {
                    echo '<span class="proto-chip">Optional</span>';
                }
                if (!empty($component['note'])) {
                    echo '<p>' . Html::encode($component['note']) . '</p>';
                }
                echo '</div><span class="proto-price-list__amount">' . Html::encode($component['amount']) . '</span></li>';
            }
            echo '</ul>';
        };
        ?>
        <?php if ($isCollapsed('price')): ?>
            <details class="proto-section-collapse">
                <summary><h2 id="pricing-heading">Price</h2></summary>
                <?php $priceInner(); ?>
            </details>
        <?php else: ?>
            <div class="proto-section__head">
                <h2 id="pricing-heading">Price</h2>
                <p>What participants typically pay for this event.</p>
            </div>
            <?php $priceInner(); ?>
        <?php endif; ?>
    </section>

    <?php /* 6 · Downloads */ ?>
    <section class="<?= Html::encode($sectionClass('downloads')) ?>" id="proto-downloads" aria-labelledby="downloads-heading">
        <?php
        $dlMarker = $markerFor('downloads');
        $dlInner = function () use ($event, $changes, $chg, $downloadIcon, $isVisitorContext, $showFocusAgreements, $view): void {
            if ($event->downloads !== []) {
                echo '<ul class="proto-downloads">';
                foreach ($event->downloads as $download) {
                    $icon = (string) ($download['icon'] ?? 'pdf');
                    $title = (string) ($download['title'] ?? '');
                    $isPacking = stripos($title, 'packing') !== false;
                    echo '<li class="proto-download-wrap">';
                    echo '<a class="proto-download" href="' . Html::encode($download['href']) . '">';
                    echo '<span class="proto-download__icon proto-download__icon--' . Html::encode($icon) . '" aria-hidden="true">';
                    echo Html::encode($downloadIcon($icon)) . '</span><span class="proto-download__meta">';
                    echo '<span class="proto-download__title">' . Html::encode($title) . '</span>';
                    echo '<span class="proto-download__type">' . Html::encode($download['type']) . '</span></span></a>';
                    if ($isPacking) {
                        echo $view->render('_change_note', [
                            'changes' => $chg($changes, 'downloads'),
                        ]);
                    }
                    echo '</li>';
                }
                echo '</ul>';
            } elseif ($chg($changes, 'downloads') !== []) {
                echo $view->render('_change_note', [
                    'changes' => $chg($changes, 'downloads'),
                ]);
            }
            if ($event->agreements !== [] && $isVisitorContext && $showFocusAgreements) {
                echo '<h3 class="proto-subheading">Agreements</h3><ul class="proto-stack">';
                foreach ($event->agreements as $agreement) {
                    echo '<li class="proto-stack__item"><div class="proto-stack__title-row">';
                    echo '<strong>' . Html::encode($agreement['title']) . '</strong>';
                    echo '<span class="proto-chip">v' . Html::encode($agreement['version']) . '</span></div>';
                    echo '<p>' . Html::encode($agreement['summary']) . '</p></li>';
                }
                echo '</ul>';
            }
        };
        ?>
        <?php if ($isCollapsed('downloads')): ?>
            <details class="proto-section-collapse">
                <summary>
                    <h2 id="downloads-heading">
                        Downloads
                        <?= $view->render('_section_marker', ['marker' => $dlMarker]) ?>
                    </h2>
                </summary>
                <?php $dlInner(); ?>
            </details>
        <?php else: ?>
            <div class="proto-section__head">
                <h2 id="downloads-heading">
                    Downloads
                    <?= $view->render('_section_marker', ['marker' => $dlMarker]) ?>
                </h2>
                <p>Maps, packing lists, and preparation materials.</p>
            </div>
            <?php $dlInner(); ?>
        <?php endif; ?>
    </section>

    <?php /* 7 · People */ ?>
    <p class="proto-region-label">People</p>

    <section class="<?= Html::encode($sectionClass('people')) ?> proto-section--organizers" id="proto-organizers" aria-labelledby="organizers-heading">
        <?php if ($isCollapsed('people')): ?>
            <details class="proto-section-collapse">
                <summary><h2 id="organizers-heading">Organizers</h2></summary>
                <p class="proto-organizers-lead">
                    <?= Html::encode(implode(' · ', $organizerNames)) ?>
                    · <?= Html::encode($event->language) ?>
                </p>
                <ul class="proto-organizer-list">
                    <?php foreach ($event->organizers as $organizer): ?>
                        <li>
                            <span class="proto-organizer-list__name"><?= Html::encode($organizer['name']) ?></span>
                            <span class="proto-organizer-list__role"><?= Html::encode($organizer['role']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php else: ?>
            <div class="proto-section__head proto-section__head--compact">
                <h2 id="organizers-heading">Organizers</h2>
            </div>
            <p class="proto-organizers-lead">
                <?= Html::encode(implode(' · ', $organizerNames)) ?>
                · <?= Html::encode($event->language) ?>
            </p>
            <ul class="proto-organizer-list">
                <?php foreach ($event->organizers as $organizer): ?>
                    <li>
                        <span class="proto-organizer-list__name"><?= Html::encode($organizer['name']) ?></span>
                        <span class="proto-organizer-list__role"><?= Html::encode($organizer['role']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <?php if ($organizerAreas !== []): ?>
        <section class="proto-section proto-section--organize" aria-labelledby="organize-heading">
            <div class="proto-section__head">
                <h2 id="organize-heading">Organize</h2>
                <p>Additional tools for this Event.</p>
            </div>
            <ul class="proto-adapt-ops">
                <?php foreach ($organizerAreas as $area): ?>
                    <li class="proto-adapt-ops__item">
                        <span class="proto-adapt-ops__label"><?= Html::encode($area['label']) ?></span>
                        <span class="proto-adapt-ops__stat"><?= Html::encode($area['stat']) ?></span>
                        <span class="proto-adapt-ops__note"><?= Html::encode($area['note']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php /* 8 · Related workshops / Community */ ?>
    <?php if ($showCommunity): ?>
        <section class="<?= Html::encode($sectionClass('community')) ?>" id="proto-community" aria-labelledby="community-heading">
            <?php
            $communityOpen = !$communityCollapsed && !$isCollapsed('community');
            $communityInner = static function () use ($relatedWorkshop): void {
                echo '<ul class="proto-focus-actions">';
                echo '<li><strong>Related workshops</strong><span>' . Html::encode($relatedWorkshop) . '</span></li>';
                echo '<li><strong>Stay connected</strong><span>Series updates when you want them.</span></li>';
                echo '</ul>';
            };
            ?>
            <?php if (!$communityOpen): ?>
                <details class="proto-section-collapse">
                    <summary>
                        <h2 id="community-heading">
                            Related workshops
                            <?= $view->render('_section_marker', ['marker' => $markerFor('community')]) ?>
                        </h2>
                    </summary>
                    <?php $communityInner(); ?>
                </details>
            <?php else: ?>
                <div class="proto-section__head">
                    <h2 id="community-heading">
                        Related workshops
                        <?= $view->render('_section_marker', ['marker' => $markerFor('community')]) ?>
                    </h2>
                    <p>The community continues beyond this weekend.</p>
                </div>
                <?php $communityInner(); ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php /* 9 · Actions */ ?>
    <?php if ($showRegisterSection): ?>
        <p class="proto-region-label">Actions</p>
        <section class="<?= Html::encode($sectionClass('registration')) ?> proto-section--register" id="proto-register" aria-labelledby="register-heading">
            <?php
            $regInner = function () use ($isVisitorContext, $registerUrl, $enrichments, $e, $participation, $mine, $context, $focusId, $view): void {
                if ($isVisitorContext) {
                    echo '<a class="proto-btn proto-btn--primary proto-btn--block" href="' . Html::encode($registerUrl) . '">Register</a>';
                    return;
                }
                $personal = $mine($participation, 'registration');
                if ($personal !== null) {
                    echo $view->render('_participation_summary', [
                        'summary' => $personal,
                    ]);
                    return;
                }
                $items = $e($enrichments, 'registration');
                if ($items === []) {
                    $text = match ($focusId) {
                        EventPageFocus::AFTERWARDS => 'You participated in this workshop.',
                        EventPageFocus::ONSITE => 'Confirmed · you are on-site.',
                        default => $context === 'organizer' ? 'You organize this Event.' : 'Confirmed.',
                    };
                    $items = [['label' => 'Status', 'text' => $text, 'updated' => false]];
                }
                echo $view->render('_enrichment_list', [
                    'items' => $items,
                    'heading' => 'Your status',
                ]);
            };
            ?>
            <?php if ($isCollapsed('registration')): ?>
                <details class="proto-section-collapse">
                    <summary><h2 id="register-heading">Registration</h2></summary>
                    <?php $regInner(); ?>
                </details>
            <?php else: ?>
                <div class="proto-section__head">
                    <h2 id="register-heading">Registration</h2>
                    <?php if ($context === 'participant' || $context === 'organizer'): ?>
                        <p>Your registration for this workshop.</p>
                    <?php else: ?>
                        <p>When you’re ready to join this workshop.</p>
                    <?php endif; ?>
                </div>
                <?php $regInner(); ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php if ($showFooterCta): ?>
    <aside class="proto-footer-cta" id="proto-footer-cta" data-proto-footer-cta aria-label="Register for this event">
        <div class="proto-footer-cta__inner">
            <div class="proto-footer-cta__copy">
                <strong>Typical total <?= Html::encode($startingPriceLabel) ?></strong>
                <span><?= Html::encode($event->participation['statusLabel'] ?? 'Registration open') ?></span>
            </div>
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode($registerUrl) ?>">
                Register
            </a>
        </div>
    </aside>
<?php endif; ?>
