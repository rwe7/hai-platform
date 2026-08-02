<?php

use humhub\modules\prototype\domain\EventDetails;
use yii\helpers\Html;

/* @var EventDetails $event */
/* @var callable $downloadIcon */
?>
<dl class="proto-defs proto-defs--stacked">
    <div>
        <dt>Language</dt>
        <dd><?= Html::encode($event->language) ?></dd>
    </div>
</dl>

<?php if ($event->accommodation !== null): ?>
    <h3 class="proto-subheading">Accommodation</h3>
    <ul class="proto-stack">
        <?php foreach ($event->accommodation['options'] as $option): ?>
            <li class="proto-stack__item">
                <div class="proto-stack__title-row">
                    <strong><?= Html::encode($option['name']) ?></strong>
                    <span class="proto-price-list__amount"><?= Html::encode($option['price']) ?></span>
                </div>
                <p><?= Html::encode($option['description']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
    <dl class="proto-defs proto-defs--stacked">
        <div>
            <dt>General pricing</dt>
            <dd><?= Html::encode($event->accommodation['generalPricing']) ?></dd>
        </div>
        <div>
            <dt>Special information</dt>
            <dd><?= Html::encode($event->accommodation['specialInformation']) ?></dd>
        </div>
        <div>
            <dt>Assignment process</dt>
            <dd><?= Html::encode($event->accommodation['assignmentProcess']) ?></dd>
        </div>
    </dl>
<?php endif; ?>

<?php if ($event->agreements !== []): ?>
    <h3 class="proto-subheading">Agreements</h3>
    <ul class="proto-stack">
        <?php foreach ($event->agreements as $agreement): ?>
            <li class="proto-stack__item">
                <div class="proto-stack__title-row">
                    <strong><?= Html::encode($agreement['title']) ?></strong>
                    <span class="proto-chip">v<?= Html::encode($agreement['version']) ?></span>
                </div>
                <p><?= Html::encode($agreement['summary']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($event->downloads !== []): ?>
    <details class="proto-disclose">
        <summary class="proto-disclose__summary">
            <span class="proto-disclose__title">Downloads</span>
            <span class="proto-disclose__hint"><?= count($event->downloads) ?> files</span>
        </summary>
        <div class="proto-disclose__body">
            <ul class="proto-downloads">
                <?php foreach ($event->downloads as $download): ?>
                    <?php $icon = (string) ($download['icon'] ?? 'pdf'); ?>
                    <li>
                        <a class="proto-download" href="<?= Html::encode($download['href']) ?>">
                            <span class="proto-download__icon proto-download__icon--<?= Html::encode($icon) ?>" aria-hidden="true">
                                <?= Html::encode($downloadIcon($icon)) ?>
                            </span>
                            <span class="proto-download__meta">
                                <span class="proto-download__title"><?= Html::encode($download['title']) ?></span>
                                <span class="proto-download__type"><?= Html::encode($download['type']) ?></span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </details>
<?php endif; ?>
