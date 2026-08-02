<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var array{id: string, label: string, persona: string, description: string} $scenario */
/* @var string $versionLabel */

$this->title = $scenario['persona'] . ' · Prototype';
?>
<div class="proto-app proto-app--home">
    <main class="proto-home">
        <p class="proto-home__version"><?= Html::encode($versionLabel) ?></p>
        <?= $this->render('/partials/_scenario_indicator', ['scenarioId' => $scenario['id']]) ?>
        <h1 class="proto-home__title"><?= Html::encode($scenario['persona']) ?></h1>
        <p class="proto-home__lede">
            <?= Html::encode($scenario['label']) ?>.
            <?= Html::encode($scenario['description']) ?>
        </p>

        <aside class="proto-reg-banner">
            <strong>Coming soon</strong>
            <p>
                <?= Html::encode($scenario['persona']) ?>’s screens are listed for facilitators,
                but are not built yet. Participant demos for Alex and Diana are available now.
            </p>
        </aside>

        <div class="proto-reg__actions">
            <a class="proto-btn proto-btn--primary proto-btn--block" href="<?= Html::encode(Url::to(['/prototype/home/index'])) ?>">
                Back to Home
            </a>
            <a class="proto-btn proto-btn--quiet proto-btn--quiet-dark" href="<?= Html::encode(Url::to(['/prototype/event/details', 'scenario' => 'participant-first-time'])) ?>">
                Open Alex’s demo
            </a>
        </div>
    </main>
</div>
