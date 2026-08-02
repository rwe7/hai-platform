<?php

use humhub\modules\prototype\domain\EventDetails;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array<string, mixed> $section */
/* @var string $scenarioId */

$homeUrl = Url::to([
    '/prototype/workspace/home',
    'id' => $event->id,
    'scenario' => $scenarioId,
]);
$label = (string) ($section['label'] ?? 'Section');
$this->title = $label . ' · Coming soon · Community Platform';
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
        <h1 class="proto-reg__title"><?= Html::encode($label) ?></h1>
        <p class="proto-reg__lede"><?= Html::encode((string) ($section['description'] ?? '')) ?></p>

        <aside class="proto-reg-banner">
            <strong><?= !empty($section['afterEvent']) ? 'After the event' : 'Coming soon' ?></strong>
            <p>
                This area is part of the Event Home information architecture.
                It is listed so facilitators can discuss the full workspace, but the screen is not built yet.
            </p>
        </aside>

        <div class="proto-reg__actions">
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode($homeUrl) ?>">
                Back to Event Home
            </a>
        </div>
    </main>
</div>
