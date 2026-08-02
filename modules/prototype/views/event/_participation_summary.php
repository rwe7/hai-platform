<?php

use yii\helpers\Html;

/**
 * Personal participant state — directly under the section heading (PDR-0009 / v1.1b).
 *
 * @var array{title?: string, primary?: string, intro?: string, rows?: list<array{label: string, text: string, tone?: string}>}|null $summary
 * @var bool|null $lead
 */
if (!is_array($summary ?? null)) {
    return;
}
$rows = is_array($summary['rows'] ?? null) ? $summary['rows'] : [];
$primary = trim((string) ($summary['primary'] ?? ''));
$intro = trim((string) ($summary['intro'] ?? ''));
$title = (string) ($summary['title'] ?? 'Your choice');
if ($primary === '' && $intro === '' && $rows === []) {
    return;
}
$lead = ($lead ?? true) !== false;
?>
<aside class="proto-mine<?= $lead ? ' proto-mine--lead' : '' ?>" aria-label="<?= Html::encode($title) ?>">
    <p class="proto-mine__label">
        <span class="proto-mine__check" aria-hidden="true">✔</span>
        <?= Html::encode($title) ?>
    </p>
    <?php if ($primary !== ''): ?>
        <p class="proto-mine__primary"><?= Html::encode($primary) ?></p>
    <?php elseif ($intro !== ''): ?>
        <p class="proto-mine__intro"><?= Html::encode($intro) ?></p>
    <?php endif; ?>
    <?php if ($rows !== []): ?>
        <dl class="proto-mine__list">
            <?php foreach ($rows as $row): ?>
                <?php
                if (!is_array($row)) {
                    continue;
                }
                $tone = (string) ($row['tone'] ?? '');
                $toneClass = $tone !== '' ? ' proto-mine__row--' . preg_replace('/[^a-z0-9-]/', '', strtolower($tone)) : '';
                ?>
                <div class="proto-mine__row<?= Html::encode($toneClass) ?>">
                    <dt><?= Html::encode((string) ($row['label'] ?? '')) ?></dt>
                    <dd><?= Html::encode((string) ($row['text'] ?? '')) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    <?php endif; ?>
</aside>
