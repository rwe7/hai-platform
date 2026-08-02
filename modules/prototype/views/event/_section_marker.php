<?php

use yii\helpers\Html;

/**
 * Contextual attention marker on a section title.
 *
 * @var string|null $marker  updated|today|new|null
 */
$marker = $marker ?? null;
if ($marker === null || $marker === '') {
    return;
}
$label = match ($marker) {
    'today' => 'Today',
    'new' => 'New',
    default => 'Updated',
};
?>
<span class="proto-section-marker proto-section-marker--<?= Html::encode($marker) ?>" aria-label="<?= Html::encode($label) ?>">
    <span class="proto-ws-dot" aria-hidden="true">●</span>
    <?= Html::encode($label) ?>
</span>
