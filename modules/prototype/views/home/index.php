<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var string $versionLabel */

$this->title = 'Community Platform';

$walkUrl = Url::to(['/prototype/journey/index']);
$adaptUrl = Url::to([
    '/prototype/event/adapt',
    'id' => 'hai-workshop-l1-autumn-2026',
    'as' => 'visitor',
]);
?>
<div class="proto-app proto-app--home">
    <main class="proto-home">
        <p class="proto-home__version"><?= Html::encode($versionLabel) ?></p>
        <h1 class="proto-home__title">Community Platform</h1>
        <p class="proto-home__lede">
            One workshop. Before, during, and after.
        </p>

        <section class="proto-home__primary" aria-labelledby="proto-walk-heading">
            <h2 id="proto-walk-heading" class="proto-home__primary-title">Walk through one workshop</h2>
            <p class="proto-home__primary-lede">
                Follow HAI Workshop Level 1 — Autumn from discovery through afterwards —
                then organizer, the next workshop, and the cycle again.
            </p>
            <ol class="proto-home__primary-steps">
                <li>Visitor discovers &amp; decides</li>
                <li>Alex registers &amp; creates a profile</li>
                <li>Alex opens Event Home</li>
                <li>Diana — same workshop, profile reused</li>
                <li>Diana prepares · on-site · afterwards</li>
                <li>Morgan organizes</li>
                <li>Taylor opens the next workshop</li>
            </ol>
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode($walkUrl) ?>">
                Start the walkthrough
            </a>
        </section>

        <h2 class="proto-home__walk-title">Explore further</h2>
        <p class="proto-home__walk-lede">
            Optional. The walkthrough is the main story.
        </p>

        <a class="proto-home__secondary" href="<?= Html::encode($adaptUrl) ?>">
            <span class="proto-home__card-persona">Optional</span>
            <span class="proto-home__card-label">Adaptive Event lenses</span>
            <span class="proto-home__card-desc">
                One Event Page — Visitor, Alex, or Morgan. Same workshop; relationship changes what appears.
            </span>
            <span class="proto-home__card-cta">Open Adaptive Event</span>
        </a>

        <?php
        $aboutUrl = Url::to(['/prototype/home/about']);
        ?>
        <p class="proto-home__about">
            <a href="<?= Html::encode($aboutUrl) ?>">About this prototype</a>
            <span>· purpose, feedback &amp; what is not built yet</span>
        </p>
    </main>
</div>
