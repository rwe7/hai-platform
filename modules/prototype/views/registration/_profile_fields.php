<?php

use yii\helpers\Html;

/* @var array<string, string> $profile */
/* @var list<string> $reusedKeys */
/* @var bool $readonly */

$reused = array_fill_keys($reusedKeys, true);
$readonly = !empty($readonly);

$field = static function (
    string $name,
    string $label,
    string $value,
    bool $required,
    bool $reusedField,
    string $hint = '',
    string $type = 'text',
    bool $readonly = false,
): void {
    $id = 'profile-' . $name;
    $classes = 'proto-field';
    if ($reusedField && $value !== '') {
        $classes .= ' is-reused';
    }
    ?>
    <div class="<?= $classes ?>">
        <div class="proto-field__label-row">
            <label for="<?= Html::encode($id) ?>"><?= Html::encode($label) ?></label>
            <span class="proto-field__flag <?= $required ? 'is-required' : 'is-optional' ?>">
                <?= $required ? 'Required' : 'Optional' ?>
            </span>
        </div>
        <?php if ($reusedField && $value !== ''): ?>
            <p class="proto-field__reuse">From your profile</p>
        <?php endif; ?>
        <?php if ($type === 'textarea'): ?>
            <textarea
                class="proto-input"
                id="<?= Html::encode($id) ?>"
                name="Profile[<?= Html::encode($name) ?>]"
                rows="3"
                <?= $required ? 'required' : '' ?>
                <?= $readonly ? 'readonly' : '' ?>
            ><?= Html::encode($value) ?></textarea>
        <?php else: ?>
            <input
                class="proto-input"
                id="<?= Html::encode($id) ?>"
                type="<?= Html::encode($type) ?>"
                name="Profile[<?= Html::encode($name) ?>]"
                value="<?= Html::encode($value) ?>"
                <?= $required ? 'required' : '' ?>
                <?= $readonly ? 'readonly' : '' ?>
                <?= ($value === '' && !$readonly) ? 'placeholder="Enter…"' : '' ?>
            >
        <?php endif; ?>
        <?php if ($hint !== ''): ?>
            <p class="proto-field__hint"><?= Html::encode($hint) ?></p>
        <?php endif; ?>
    </div>
    <?php
};
?>
<fieldset class="proto-fieldset">
    <legend>Identity <span class="proto-fieldset__tag">Profile</span></legend>
    <?php
    $field('preferredName', 'Preferred name', $profile['preferredName'] ?? '', true, isset($reused['preferredName']), 'How facilitators should address you.', 'text', $readonly);
    $field('legalName', 'Legal name', $profile['legalName'] ?? '', true, isset($reused['legalName']), 'As it should appear on official lists.', 'text', $readonly);
    ?>
</fieldset>

<fieldset class="proto-fieldset">
    <legend>Contact <span class="proto-fieldset__tag">Profile</span></legend>
    <?php
    $field('email', 'Email address', $profile['email'] ?? '', true, isset($reused['email']), '', 'email', $readonly);
    $field('phone', 'Phone number', $profile['phone'] ?? '', true, isset($reused['phone']), '', 'tel', $readonly);
    $field('homeLocation', 'Home location', $profile['homeLocation'] ?? '', false, isset($reused['homeLocation']), 'City and country are enough.', 'text', $readonly);
    ?>
</fieldset>

<fieldset class="proto-fieldset">
    <legend>Emergency contact <span class="proto-fieldset__tag">Profile</span></legend>
    <?php
    $field('emergencyContactName', 'Emergency contact name', $profile['emergencyContactName'] ?? '', true, isset($reused['emergencyContactName']), '', 'text', $readonly);
    $field('emergencyContactPhone', 'Emergency contact phone', $profile['emergencyContactPhone'] ?? '', true, isset($reused['emergencyContactPhone']), '', 'tel', $readonly);
    ?>
</fieldset>

<fieldset class="proto-fieldset">
    <legend>Preferences <span class="proto-fieldset__tag">Profile</span></legend>
    <?php
    $field('dietaryPreferences', 'Dietary preferences', $profile['dietaryPreferences'] ?? '', false, isset($reused['dietaryPreferences']), 'e.g. vegetarian, allergies — or leave blank.', 'text', $readonly);
    $field('accessibilityRequirements', 'Accessibility requirements', $profile['accessibilityRequirements'] ?? '', false, isset($reused['accessibilityRequirements']), 'Anything organizers should prepare for.', 'textarea', $readonly);
    $field('spokenLanguages', 'Spoken languages', $profile['spokenLanguages'] ?? '', false, isset($reused['spokenLanguages']), 'e.g. German, English', 'text', $readonly);
    ?>
</fieldset>
