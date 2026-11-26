<?php
$name = $field['name'];
$value = catalog_old($name, $field['value'] ?? '');
$error = session()->getFlashdata('errors')[$name] ?? null;
$type = $field['type'] ?? 'text';
$id = 'catalog-' . $name;
$attributes = [
    'name' => $name,
    'id' => $id,
    'class' => $type === 'select' ? 'form-select' : 'form-control',
] + ($field['attributes'] ?? []);
if ($error) {
    $attributes['aria-invalid'] = 'true';
    $attributes['aria-describedby'] = trim(($attributes['aria-describedby'] ?? '') . ' ' . $id . '-error');
}
?>
<div class="form-field">
    <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($field['label']) ?></label>
    <?php if ($type === 'textarea'): ?>
        <textarea <?= stringify_attributes($attributes) ?> rows="4"><?= esc($value) ?></textarea>
    <?php elseif ($type === 'select'): ?>
        <select <?= stringify_attributes($attributes) ?>>
            <?php foreach ($field['options'] as $key => $label): ?>
                <option value="<?= esc($key, 'attr') ?>"<?= $value === (string) $key ? ' selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach ?>
        </select>
    <?php elseif ($type === 'file'): ?>
        <input type="file" <?= stringify_attributes(array_replace($attributes, ['name' => $name . '[]'])) ?>>
    <?php else: ?>
        <input type="<?= esc($type, 'attr') ?>" <?= stringify_attributes($attributes) ?> value="<?= esc($value, 'attr') ?>">
    <?php endif ?>
    <?php if ($error): ?>
        <p class="form-error" id="<?= esc($id, 'attr') ?>-error"><?= esc($error) ?></p>
    <?php endif ?>
</div>
