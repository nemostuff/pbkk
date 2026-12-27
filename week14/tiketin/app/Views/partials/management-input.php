<?php
[$label, $type] = $field;
$limit = $field[2] ?? null;
$value = $row[$key] ?? '';
$required = !in_array($type, ['file', 'tel'], true) && !($type === 'password' && $id);
if ($type === 'datetime-local' && $value) {
    $value = str_replace(' ', 'T', $value);
}
?>
<label>
    <?= esc($label) ?><?= $type === 'password' && $id ? ' (kosongkan jika tetap)' : '' ?>
    <?php if (is_array($type)): ?>
        <select class="form-select" name="<?= esc($key, 'attr') ?>" required>
            <option value="">Pilih <?= esc(mb_strtolower($label)) ?></option>
            <?php foreach ($type as $option => $text): ?>
                <option value="<?= esc((string) $option, 'attr') ?>" <?= (string) $value === (string) $option ? 'selected' : '' ?>><?= esc($text) ?></option>
            <?php endforeach ?>
        </select>
    <?php elseif ($type === 'textarea'): ?>
        <textarea class="form-control" name="<?= esc($key, 'attr') ?>" rows="4" maxlength="<?= (int) $limit ?>" required><?= esc($value) ?></textarea>
    <?php else: ?>
        <input class="form-control" type="<?= esc($type, 'attr') ?>" name="<?= esc($key, 'attr') ?>"
            <?php if (!in_array($type, ['password', 'file'], true)): ?> value="<?= esc($value, 'attr') ?>"<?php endif ?>
            <?php if ($type === 'file'): ?> accept="image/jpeg,image/png,image/webp"<?php endif ?>
            <?php if ($type === 'number'): ?> min="<?= $key === 'max_per_order' ? 1 : 0 ?>" max="<?= (int) $limit ?>"<?php elseif ($limit): ?> maxlength="<?= (int) $limit ?>"<?php endif ?>
            <?php if (in_array($type, ['time', 'datetime-local'], true)): ?> step="1"<?php endif ?>
            <?php if ($type === 'password'): ?> minlength="8" autocomplete="new-password"<?php endif ?>
            <?= $required ? 'required' : '' ?>>
    <?php endif ?>
</label>
<?php if ($type === 'file' && $value): ?><img class="poster-preview" src="<?= esc(poster($value), 'attr') ?>" width="240" alt="Poster saat ini"><?php endif ?>
