<?php

use humhub\modules\activities\models\Activity;
use yii\helpers\Html;

/* @var Activity[] $activities */
?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <strong><?= Yii::t('ActivitiesModule.base', 'Activities') ?></strong>
                </div>
                <div class="panel-body">
                    <?php foreach ($activities as $activity): ?>
                        <div class="media">
                            <div class="media-left">
                                <i class="fa <?= Html::encode($activity->icon) ?> fa-2x text-muted"></i>
                            </div>
                            <div class="media-body">
                                <h4 class="media-heading"><?= Html::encode($activity->title) ?></h4>
                                <p><?= Html::encode($activity->description) ?></p>
                                <small class="text-muted">
                                    <i class="fa fa-calendar"></i> <?= Html::encode($activity->date) ?>
                                </small>
                            </div>
                        </div>
                        <hr>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
