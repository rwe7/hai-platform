<?php

use yii\helpers\Html;

/**
 * Phase focus card — sits under the hero; does not replace Event sections.
 *
 * @var array<string, mixed> $focus
 */
$focusId = (string) ($focus['id'] ?? '');
?>
<?php if ($focusId === 'onsite'): ?>
    <?php
    $schedule = is_array($focus['schedule'] ?? null) ? $focus['schedule'] : [];
    $next = is_array($focus['nextSession'] ?? null) ? $focus['nextSession'] : null;
    $venue = is_array($focus['venue'] ?? null) ? $focus['venue'] : [];
    $meals = is_array($focus['meals'] ?? null) ? $focus['meals'] : [];
    $emergency = is_array($focus['emergency'] ?? null) ? $focus['emergency'] : [];
    $announcements = is_array($focus['announcements'] ?? null) ? $focus['announcements'] : [];
    ?>
    <section class="proto-section proto-section--focus" id="proto-focus" aria-labelledby="focus-heading">
        <div class="proto-section__head">
            <h2 id="focus-heading">What's important now</h2>
            <p>Today's schedule. Familiar workshop information continues below.</p>
        </div>
        <?php if ($next !== null): ?>
            <div class="proto-focus-next">
                <span class="proto-focus-next__label">Next session</span>
                <strong><?= Html::encode((string) ($next['time'] ?? '')) ?> · <?= Html::encode((string) ($next['title'] ?? '')) ?></strong>
                <?php if (!empty($next['place'])): ?>
                    <span><?= Html::encode((string) $next['place']) ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($schedule !== []): ?>
            <ol class="proto-focus-schedule">
                <?php foreach ($schedule as $item): ?>
                    <?php if (!is_array($item)) {
                        continue;
                    } ?>
                    <li>
                        <span class="proto-focus-schedule__time"><?= Html::encode((string) ($item['time'] ?? '')) ?></span>
                        <span class="proto-focus-schedule__title"><?= Html::encode((string) ($item['title'] ?? '')) ?></span>
                        <?php if (!empty($item['place'])): ?>
                            <span class="proto-focus-schedule__place"><?= Html::encode((string) $item['place']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
        <?php if ($meals !== []): ?>
            <p class="proto-focus-aside">
                <strong>Meals</strong>
                <?= Html::encode(implode(' · ', array_map('strval', $meals))) ?>
            </p>
        <?php endif; ?>
        <?php if ($venue !== []): ?>
            <p class="proto-focus-aside">
                <strong>Venue</strong>
                <?= Html::encode((string) ($venue['summary'] ?? '')) ?>
            </p>
        <?php endif; ?>
        <?php if ($emergency !== []): ?>
            <p class="proto-focus-aside proto-focus-aside--emergency">
                <strong>Emergency</strong>
                <?= Html::encode((string) ($emergency['name'] ?? '')) ?>
                · <?= Html::encode((string) ($emergency['phone'] ?? '')) ?>
            </p>
        <?php endif; ?>
        <?php if ($announcements !== []): ?>
            <p class="proto-focus-aside">
                <strong>Note</strong>
                <?= Html::encode(implode(' ', array_map('strval', $announcements))) ?>
            </p>
        <?php endif; ?>
    </section>
<?php elseif ($focusId === 'afterwards'): ?>
    <?php $actions = is_array($focus['afterActions'] ?? null) ? $focus['afterActions'] : []; ?>
    <section class="proto-section proto-section--focus" id="proto-focus" aria-labelledby="focus-heading">
        <div class="proto-section__head">
            <h2 id="focus-heading">What's important now</h2>
            <p>After the weekend. Familiar workshop information continues below.</p>
        </div>
        <ul class="proto-focus-actions">
            <?php foreach ($actions as $action): ?>
                <?php if (!is_array($action)) {
                    continue;
                } ?>
                <li>
                    <strong><?= Html::encode((string) ($action['label'] ?? '')) ?></strong>
                    <span><?= Html::encode((string) ($action['text'] ?? '')) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
