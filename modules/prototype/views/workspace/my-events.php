<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var list<array<string, mixed>> $events */
/* @var string $participantName */
/* @var string $scenarioId */

$this->title = 'My Events · Community Platform';
?>
<div class="proto-app proto-app--workspace" data-scenario="<?= Html::encode($scenarioId) ?>">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode(Url::to(['/prototype/home/index'])) ?>">Home</a>
        </div>
    </header>
    <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenarioId]) ?>

    <main class="proto-main proto-ws">
        <p class="proto-reg__eyebrow">Your workshops</p>
        <h1 class="proto-reg__title">My Events</h1>
        <p class="proto-reg__lede">
            Welcome back, <?= Html::encode($participantName) ?>.
            Each workshop has one home that accompanies you from preparation
            through the weekend and beyond.
        </p>

        <?php if ($events === []): ?>
            <aside class="proto-reg-banner">
                <strong>No workshops yet</strong>
                <p>When you register, they will appear here. Until then, browse Event Details to get started.</p>
            </aside>
            <div class="proto-reg__actions">
                <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode(Url::to(['/prototype/event/details', 'scenario' => $scenarioId])) ?>">
                    Browse Event Details
                </a>
            </div>
        <?php else: ?>
            <ul class="proto-ws-list">
                <?php foreach ($events as $item): ?>
                    <?php
                    $eventId = (string) ($item['eventId'] ?? '');
                    $unread = (int) ($item['unreadCount'] ?? 0);
                    $homeUrl = Url::to([
                        '/prototype/workspace/home',
                        'id' => $eventId,
                        'scenario' => $scenarioId,
                    ]);
                    ?>
                    <li>
                        <a class="proto-ws-card" href="<?= Html::encode($homeUrl) ?>">
                            <div class="proto-ws-card__top">
                                <span class="proto-ws-card__series"><?= Html::encode((string) ($item['seriesName'] ?? '')) ?></span>
                                <?php if ($unread > 0): ?>
                                    <span class="proto-ws-unread" title="Updates since your last visit">
                                        <?= $unread ?> new
                                    </span>
                                <?php endif; ?>
                            </div>
                            <strong class="proto-ws-card__title"><?= Html::encode((string) ($item['title'] ?? '')) ?></strong>
                            <span class="proto-ws-card__meta"><?= Html::encode((string) ($item['when'] ?? '')) ?></span>
                            <span class="proto-ws-card__meta"><?= Html::encode((string) ($item['location'] ?? '')) ?></span>
                            <div class="proto-ws-card__tags">
                                <span class="proto-ws-card__status proto-ws-card__status--<?= Html::encode((string) ($item['statusTone'] ?? 'open')) ?>">
                                    <?= Html::encode((string) ($item['statusLabel'] ?? '')) ?>
                                </span>
                                <?php if (!empty($item['lifecycleLabel'])): ?>
                                    <span class="proto-ws-phase"><?= Html::encode((string) $item['lifecycleLabel']) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($item['unreadSummary'])): ?>
                                <span class="proto-ws-card__change"><?= Html::encode((string) $item['unreadSummary']) ?></span>
                            <?php endif; ?>
                            <span class="proto-ws-card-cta">
                                <?= Html::encode((string) ($item['ctaLabel'] ?? 'Open Event Home')) ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</div>
