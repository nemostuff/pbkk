<option value="">Semua kategori</option>
<?php foreach ($categories as $category): ?>
    <option value="<?= esc($category['id'], 'attr') ?>" <?= (string) ($query['category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['category_name']) ?></option>
<?php endforeach ?>
