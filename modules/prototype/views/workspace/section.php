<?php

use humhub\modules\prototype\domain\EventDetails;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array<string, mixed> $home */
/* @var array<string, mixed> $section */
/* @var array<string, mixed> $body */
/* @var list<array<string, mixed>> $whatsNew */
/* @var string $scenarioId */

$homeUrl = Url::to([
    '/prototype/workspace/home',
    'id' => $event->id,
    'scenario' => $scenarioId,
]);
$sectionId = (string) ($section['id'] ?? '');
$blocks = is_array($body['blocks'] ?? null) ? $body['blocks'] : [];
$this->title = ((string) ($body['title'] ?? $section['label'] ?? 'Section')) . ' · Community Platform';
?>
<div class="proto-app proto-app--workspace" data-scenario="<?= Html::encode($scenarioId) ?>">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($homeUrl) ?>">Event Home</a>
        </div>
    </header>
    <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenarioId]) ?>

    <main class="proto-main proto-ws">
        <p class="proto-reg__eyebrow">Event Home · <?= Html::encode($event->title) ?></p>
        <h1 class="proto-reg__title">
            <?= Html::encode((string) ($body['title'] ?? $section['label'] ?? '')) ?>
            <?php if (!empty($section['unread'])): ?>
                <span class="proto-ws-dot proto-ws-dot--title" aria-label="Updated since last visit">●</span>
            <?php endif; ?>
        </h1>
        <p class="proto-reg__lede"><?= Html::encode((string) ($body['lede'] ?? '')) ?></p>

        <?php foreach ($blocks as $block): ?>
            <?php
            if (!is_array($block)) {
                continue;
            }
            $changed = !empty($block['changed']);
            ?>
            <section class="proto-ws-block<?= $changed ? ' is-changed' : '' ?>">
                <?php if ($changed): ?>
                    <p class="proto-ws-block__badge">Changed</p>
                <?php endif; ?>
                <h2><?= Html::encode((string) ($block['heading'] ?? '')) ?></h2>
                <p><?= Html::encode((string) ($block['body'] ?? '')) ?></p>
                <?php if ($changed && !empty($block['previous'])): ?>
                    <p class="proto-ws-block__previous"><?= Html::encode((string) $block['previous']) ?></p>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>

        <?php if ($blocks === []): ?>
            <p class="proto-ws-panel__body">No content in this area yet.</p>
        <?php endif; ?>

        <div class="proto-reg__actions">
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($homeUrl) ?>">
                Back to Event Home
            </a>
        </div>
    </main>
</div>
