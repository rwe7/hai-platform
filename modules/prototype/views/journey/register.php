<?php

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\registration\WizardSteps;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array $step */
/* @var list $steps */
/* @var int $stepIndex */
/* @var string|null $nextStepId */
/* @var string|null $previousStepId */
/* @var string $stepId */

$wizard = WizardSteps::all();
?>
<div class="proto-app proto-app--journey" data-step="register">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode(Url::to(['/prototype/home/index'])) ?>">Home</a>
        </div>
    </header>

    <?= $this->render('_chrome', [
        'step' => $step,
        'steps' => $steps,
        'stepIndex' => $stepIndex,
        'nextStepId' => $nextStepId,
        'previousStepId' => $previousStepId,
        'eventTitle' => $event->title,
    ]) ?>

    <main class="proto-main proto-ws">
        <p class="proto-reg__eyebrow">Registration</p>
        <h1 class="proto-reg__title">Register for <?= Html::encode($event->title) ?></h1>

        <ol class="proto-reg-steps">
            <?php foreach ($wizard as $index => $wizardStep): ?>
                <li class="proto-reg-steps__item<?= $index === 0 ? ' is-next' : '' ?>">
                    <span class="proto-reg-steps__index"><?= $index + 1 ?></span>
                    <div>
                        <strong><?= Html::encode($wizardStep['title']) ?></strong>
                        <p><?= Html::encode($wizardStep['summary']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>

        <?= $this->render('_nav', [
            'nextStepId' => $nextStepId,
            'previousStepId' => $previousStepId,
            'steps' => $steps,
            'stepId' => $stepId,
        ]) ?>
    </main>
</div>
