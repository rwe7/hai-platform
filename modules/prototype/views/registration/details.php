<?php

use humhub\modules\prototype\domain\EventDetails;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array<string, string> $profile */
/* @var list<string> $reusedKeys */
/* @var array<string, mixed>|null $activeUser */
/* @var string $scenarioId */
/* @var int $stepNumber */
/* @var int $stepTotal */
/* @var string $stepTitle */

$this->title = 'Your details · Register · Community Platform';

$hasReuse = $reusedKeys !== [];
$userName = (string) ($activeUser['displayName'] ?? 'Participant');

$backUrl = Url::to([
    '/prototype/registration/start',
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
            <a class="proto-topbar__meta" href="<?= Html::encode($backUrl) ?>">Back</a>
        </div>
    </header>
    <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenarioId]) ?>

    <main class="proto-main proto-reg">
        <?= $this->render('_progress', [
            'stepNumber' => $stepNumber,
            'stepTotal' => $stepTotal,
            'stepTitle' => $stepTitle,
        ]) ?>

        <p class="proto-reg__eyebrow">Registration · <?= Html::encode($event->seriesName) ?></p>
        <h1 class="proto-reg__title">Your details</h1>
        <p class="proto-reg__lede">
            These fields belong to your reusable participant profile.
            Event-specific choices (accommodation, arrival, roommate preferences) come in the next step.
        </p>

        <?= $this->render('_reuse_contrast', [
            'userName' => $userName,
            'returning' => $hasReuse,
        ]) ?>

        <form class="proto-form" method="post" action="<?= Html::encode(Url::to([
            '/prototype/registration/details',
            'eventId' => $event->id,
            'scenario' => $scenarioId,
        ])) ?>">
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>

            <?= $this->render('_profile_fields', [
                'profile' => $profile,
                'reusedKeys' => $reusedKeys,
                'readonly' => false,
            ]) ?>

            <aside class="proto-reg-banner proto-reg-banner--next">
                <strong>Next: event-specific information</strong>
                <p>Accommodation, arrival times, roommate preferences, and special requests are collected in Step 2.</p>
            </aside>

            <div class="proto-reg__actions">
                <button type="submit" class="proto-btn proto-btn--primary proto-btn--block">
                    Continue to event options
                </button>
                <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($backUrl) ?>">
                    Back
                </a>
                <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($eventUrl) ?>">
                    Cancel to event details
                </a>
            </div>
        </form>
    </main>
</div>
