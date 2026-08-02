<?php

use humhub\modules\prototype\domain\EventDetails;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var string $scenarioId */
/* @var int $stepNumber */
/* @var int $stepTotal */
/* @var string $stepTitle */

$this->title = 'Event options · Register · Community Platform';

$detailsUrl = Url::to([
    '/prototype/registration/details',
    'eventId' => $event->id,
    'scenario' => $scenarioId,
]);
?>
<div class="proto-app proto-app--registration" data-scenario="<?= Html::encode($scenarioId) ?>">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($detailsUrl) ?>">Back</a>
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
        <h1 class="proto-reg__title">Event options</h1>
        <p class="proto-reg__lede">
            Step 1 is complete. This step will collect event-specific information
            (accommodation, arrival, roommate preferences, special requests).
        </p>

        <aside class="proto-reg-banner">
            <strong>Coming next in the prototype</strong>
            <p>Fields for this step are specified in the Registration Data and Event Details docs. Implementation follows Step 1.</p>
        </aside>

        <div class="proto-reg__actions">
            <button type="button" class="proto-btn proto-btn--primary proto-btn--block" data-proto-action="Continue to Agreements" disabled>
                Continue to agreements
            </button>
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($detailsUrl) ?>">
                Back to your details
            </a>
        </div>
    </main>
</div>
