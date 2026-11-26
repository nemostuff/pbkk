<?php
$id = 'auth-' . $field;
$message = $errors[$field] ?? null;
$description = [];
if ($message) {
    $description[] = $id . '-error';
}
if (! empty($hint)) {
    $description[] = $id . '-hint';
}
$attributes = [
    'class' => 'form-control',
    'name' => $field,
    'id' => $id,
    'autocomplete' => $autocomplete,
];
if (! empty($maxLength)) {
    $attributes['maxlength'] = $maxLength;
}
if (! empty($required)) {
    $attributes['required'] = 'required';
}
if ($message) {
    $attributes['aria-invalid'] = 'true';
}
if ($description !== []) {
    $attributes['aria-describedby'] = implode(' ', $description);
}
$value = $values[$field] ?? '';
?>
<div class="form-field">
    <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
    <?php if ($type === 'textarea'): ?>
        <textarea <?= stringify_attributes($attributes) ?> rows="3"><?= esc($value) ?></textarea>
    <?php elseif ($type === 'password'): ?>
        <div class="password-row">
            <input <?= stringify_attributes($attributes) ?> type="password">
            <button class="button button-outline" type="button" data-password-toggle
                    aria-controls="<?= esc($id, 'attr') ?>"
                    data-field-label="<?= esc($label, 'attr') ?>" hidden>Tampilkan</button>
        </div>
    <?php else: ?>
        <input <?= stringify_attributes($attributes) ?> type="<?= esc($type, 'attr') ?>" value="<?= esc($value, 'attr') ?>">
    <?php endif ?>
    <?php if ($message): ?>
        <p class="form-error" id="<?= esc($id, 'attr') ?>-error"><?= esc($message) ?></p>
    <?php endif ?>
    <?php if (! empty($hint)): ?>
        <p class="form-text muted mb-0" id="<?= esc($id, 'attr') ?>-hint"><?= esc($hint) ?></p>
    <?php endif ?>
</div>
