<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\scenarios\ScenarioCatalog;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var list<array{id: string, title: string, summary: string}> $steps */
/* @var string $scenarioId */

$this->title = 'Register · ' . $event->title . ' · Community Platform';

$scenario = ScenarioCatalog::findById($scenarioId);
$persona = $scenario['persona'] ?? null;
$isReturning = $scenarioId === 'participant-returning';

$detailsUrl = Url::to([
    '/prototype/registration/details',
    'eventId' => $event->id,
    'scenario' => $scenarioId,
]);
$eventUrl = Url::to([
    '/prototype/event/details',
    'id' => $event->id,
    'scenario' => $scenarioId,
]);
?>
<div class="proto-app proto-app--registration" data-scenario="<?= Html::encode($scenarioId) ?>">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($eventUrl) ?>">Back to event</a>
        </div>
    </header>
    <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenarioId]) ?>

    <main class="proto-main proto-reg">
        <p class="proto-reg__eyebrow">Registration</p>
        <h1 class="proto-reg__title">Register for <?= Html::encode($event->title) ?></h1>
        <p class="proto-reg__lede">
            <?php if ($isReturning && $persona !== null): ?>
                Welcome back, <?= Html::encode($persona) ?>.
                Continue registration when you’re ready — you can save a draft and return later.
            <?php else: ?>
                A short journey to collect what organizers need. You can save a draft and continue later.
                Nothing is stored permanently in this prototype.
            <?php endif; ?>
        </p>

        <ol class="proto-reg-steps">
            <?php foreach ($steps as $index => $step): ?>
                <li class="proto-reg-steps__item<?= $index === 0 ? ' is-next' : '' ?>">
                    <span class="proto-reg-steps__index" aria-hidden="true"><?= $index + 1 ?></span>
                    <div>
                        <strong><?= Html::encode($step['title']) ?></strong>
                        <p><?= Html::encode($step['summary']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="proto-reg__actions">
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode($detailsUrl) ?>">
                <?= $isReturning ? 'Continue registration' : 'Continue' ?>
            </a>
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($eventUrl) ?>">
                Back to event details
            </a>
        </div>
    </main>
</div>
