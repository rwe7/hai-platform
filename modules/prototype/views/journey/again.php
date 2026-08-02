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

$discoverUrl = Url::to(['/prototype/journey/step', 'step' => 'discover']);
$homeUrl = Url::to(['/prototype/home/index']);
?>
<div class="proto-app proto-app--journey" data-step="again">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($homeUrl) ?>">Home</a>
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
        <p class="proto-reg__eyebrow">HAI Workshop Level 1 — Spring</p>
        <h1 class="proto-reg__title">A visitor discovers the next workshop</h1>
        <p class="proto-reg__lede">
            Registration opens. The same journey begins — Discover, prepare, gather, continue.
        </p>

        <ul class="proto-after__list">
            <li>
                <strong>Same home</strong>
                <span>One Event Home for each workshop — before, during, and after.</span>
            </li>
            <li>
                <strong>Same community</strong>
                <span>Profiles travel with people. Organizers and participants share one Event.</span>
            </li>
        </ul>

        <nav class="proto-walk-nav" aria-label="Walkthrough navigation">
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode($discoverUrl) ?>">
                Begin again as visitor
            </a>
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($homeUrl) ?>">
                Back to Home
            </a>
            <?php if ($previousStepId !== null): ?>
                <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode(Url::to(['/prototype/journey/step', 'step' => $previousStepId])) ?>">
                    Previous
                </a>
            <?php endif; ?>
        </nav>
    </main>
</div>
