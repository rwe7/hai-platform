<?php

use yii\helpers\Html;

/**
 * Event-timeline annotation on workshop content (PDR-0004).
 * Use only for Event changes — never for personal state transitions.
 *
 * @var list<array{when?: string, text?: string}>|array{when?: string, text?: string}|null $changes
 */
if ($changes === null) {
    return;
}
if (isset($changes['text']) || isset($changes['when'])) {
    $changes = [$changes];
}
if (!is_array($changes) || $changes === []) {
    return;
}
?>
<?php foreach ($changes as $change): ?>
    <?php
    if (!is_array($change)) {
        continue;
    }
    $when = trim((string) ($change['when'] ?? ''));
    $text = trim((string) ($change['text'] ?? ''));
    if ($text === '') {
        continue;
    }
    ?>
    <p class="proto-change">
        <span class="proto-change__mark">Updated<?= $when !== '' ? ' · ' . Html::encode($when) : '' ?></span>
        <span class="proto-change__text"><?= Html::encode($text) ?></span>
    </p>
<?php endforeach; ?>
