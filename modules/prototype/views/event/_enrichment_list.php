<?php

use yii\helpers\Html;

/**
 * @var list<array{label: string, text: string, updated?: bool}> $items
 * @var string $heading
 */
if ($items === []) {
    return;
}
$hasUpdate = false;
foreach ($items as $item) {
    if (!empty($item['updated'])) {
        $hasUpdate = true;
        break;
    }
}
?>
<div class="proto-enrich<?= $hasUpdate ? ' has-update' : '' ?>">
    <p class="proto-enrich__label">
        <?= Html::encode($heading) ?>
        <?php if ($hasUpdate): ?>
            <span class="proto-ws-dot" aria-label="Updated">●</span>
        <?php endif; ?>
    </p>
    <ul class="proto-enrich__list">
        <?php foreach ($items as $item): ?>
            <li class="proto-enrich__item<?= !empty($item['updated']) ? ' is-updated' : '' ?>">
                <?php if (!empty($item['updated'])): ?>
                    <span class="proto-ws-dot proto-enrich__dot" aria-hidden="true">●</span>
                <?php endif; ?>
                <div>
                    <strong><?= Html::encode((string) ($item['label'] ?? '')) ?></strong>
                    <span><?= Html::encode((string) ($item['text'] ?? '')) ?></span>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
