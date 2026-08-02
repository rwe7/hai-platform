<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var string $versionLabel */
/* @var string $pdfUrl */

$this->title = 'About this prototype · Community Platform';

$homeUrl = Url::to(['/prototype/home/index']);
$walkUrl = Url::to(['/prototype/journey/index']);
?>
<div class="proto-app proto-app--home">
    <header class="proto-topbar">
        <div class="proto-topbar__inner">
            <p class="proto-brand">Community Platform</p>
            <a class="proto-topbar__meta" href="<?= Html::encode($homeUrl) ?>">Home</a>
        </div>
    </header>

    <main class="proto-home proto-home--about">
        <p class="proto-home__version"><?= Html::encode($versionLabel) ?></p>
        <h1 class="proto-home__title">About this prototype</h1>
        <p class="proto-home__lede">
            Thank you for exploring. Your feedback shapes what we build next.
        </p>

        <section class="proto-about-block" aria-labelledby="about-what">
            <h2 id="about-what">What is this?</h2>
            <p>
                This prototype demonstrates the vision of a future Community Platform
                for HAI workshops. It is not yet a finished application. Its purpose
                is to explore and validate the overall product concept and user experience.
            </p>
        </section>

        <section class="proto-about-block" aria-labelledby="about-can">
            <h2 id="about-can">What can already be experienced?</h2>
            <ul>
                <li>discovering a workshop</li>
                <li>registration</li>
                <li>reusable participant profile</li>
                <li>Event Home</li>
                <li>preparation before the workshop</li>
                <li>information during the workshop</li>
                <li>information after the workshop</li>
                <li>organizer perspective</li>
                <li>administrator perspective</li>
            </ul>
        </section>

        <section class="proto-about-block" aria-labelledby="about-not">
            <h2 id="about-not">What is intentionally not implemented yet?</h2>
            <ul>
                <li>real login</li>
                <li>persistent storage</li>
                <li>messaging</li>
                <li>email notifications</li>
                <li>payment processing</li>
                <li>calendar synchronization</li>
                <li>complete administration</li>
                <li>additional community functionality</li>
            </ul>
            <p>These will be added during future development.</p>
        </section>

        <section class="proto-about-block" aria-labelledby="about-feedback">
            <h2 id="about-feedback">What kind of feedback are we looking for?</h2>
            <ul>
                <li>What did you particularly like?</li>
                <li>What confused you?</li>
                <li>Which information was difficult to find?</li>
                <li>Did the platform feel easy to understand?</li>
                <li>Did you always know where you were?</li>
                <li>Did the workshop feel like one consistent experience?</li>
                <li>Which parts felt especially valuable?</li>
            </ul>
        </section>

        <section class="proto-about-block" aria-labelledby="about-perspectives">
            <h2 id="about-perspectives">Different perspectives</h2>
            <p>If possible, review from one or more perspectives:</p>
            <ul>
                <li>Interested visitor</li>
                <li>First-time participant</li>
                <li>Returning participant</li>
                <li>Organizer</li>
                <li>Facilitator</li>
                <li>Administrator</li>
            </ul>
            <p>Every perspective is valuable.</p>
        </section>

        <section class="proto-about-block proto-about-block--reflect" aria-labelledby="about-reflect">
            <h2 id="about-reflect">Imagine this platform already existed and was available for your next HAI workshop.</h2>
            <p class="proto-about-reflect__q"><strong>Would you choose to use it?</strong></p>
            <p>Why? Why not?</p>
            <p>
                Please answer honestly. Critical feedback is much more valuable than polite praise.
                We are not primarily looking for feature ideas — we want to know whether the product
                feels valuable, whether you would return to it, whether it fits the HAI workshop
                experience, and whether you would voluntarily choose it for future workshops.
            </p>
            <p>Suggestions are welcome. Understanding whether the concept is convincing comes first.</p>
            <p><strong>Thank you</strong> for your time and for sharing your experience with us.</p>
        </section>

        <section class="proto-about-block" aria-labelledby="about-contact">
            <h2 id="about-contact">Contact &amp; feedback</h2>
            <p>
                <a href="https://github.com/rwe7/hai-platform/issues">Share feedback on GitHub</a>
                — open a new issue with a short title such as “Prototype feedback”.
            </p>
            <?php if ($pdfUrl !== ''): ?>
                <p>
                    <a href="<?= Html::encode($pdfUrl) ?>">Download this information as PDF</a>
                </p>
            <?php endif; ?>
        </section>

        <div class="proto-reg__actions">
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode($walkUrl) ?>">
                Start the walkthrough
            </a>
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode($homeUrl) ?>">
                Back to Home
            </a>
        </div>
    </main>
</div>
