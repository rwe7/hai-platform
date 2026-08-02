<?php

use humhub\modules\prototype\scenarios\ScenarioCatalog;
use yii\helpers\Html;

/* @var string $scenarioId */

$label = ScenarioCatalog::indicatorLabel($scenarioId);
?>
<p class="proto-scenario" aria-label="Active scenario"><?= Html::encode($label) ?></p>
