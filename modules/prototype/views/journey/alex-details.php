<?php

use humhub\modules\prototype\domain\EventDetails;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var EventDetails $event */
/* @var array $step */
/* @var list $steps */
/* @var int $stepIndex */
/* @var string|null $nextStepId */
/* @var string|null $previousStepId */
/* @var string $stepId */
/* @var array<string, string> $profile */
/* @var list<string> $reusedKeys */
/* @var string $userName */
?>
<div class="proto-app proto-app--journey proto-app--registration" data-step="alex-details">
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

    <main class="proto-main proto-reg">
        <p class="proto-reg__eyebrow">Registration · Step 1 of 4</p>
        <h1 class="proto-reg__title">Your details</h1>

        <?= $this->render('/registration/_reuse_contrast', [
            'userName' => $userName,
            'returning' => false,
        ]) ?>

        <div class="proto-form">
            <?= $this->render('/registration/_profile_fields', [
                'profile' => $profile,
                'reusedKeys' => $reusedKeys,
                'readonly' => false,
            ]) ?>
        </div>

        <?= $this->render('_nav', [
            'nextStepId' => $nextStepId,
            'previousStepId' => $previousStepId,
            'steps' => $steps,
            'stepId' => $stepId,
        ]) ?>
    </main>
</div>
