<div class="container page-space narrow">
  <a class="back-link" href="<?= site_url("admin/$type") ?>">← Kembali ke daftar</a>
  <h1><?= esc($title) ?></h1>
  <section class="surface">
    <form class="stack" method="post" enctype="multipart/form-data" action="<?= site_url("admin/$type/simpan") ?>">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $row['id'] ?? 0 ?>">
      <label>Nama<input name="name" class="form-control" value="<?= old('name', $row['name'] ?? '') ?>" required maxlength="80"></label>
      <label>Deskripsi<textarea name="description" class="form-control" maxlength="250" <?= $type === 'menu' ? 'required' : '' ?>><?= old('description', $row['description'] ?? '') ?></textarea></label>
      <?php if ($type === 'menu'): ?>
        <label>Kategori<select class="form-select" name="category_id" required>
          <option value="">Pilih kategori</option>
          <?php foreach ($categories as $category): ?><option value="<?= $category['id'] ?>" <?= (int) old('category_id', $row['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option><?php endforeach ?>
        </select></label>
        <label>Harga (Rp)<input name="price" type="number" class="form-control" value="<?= old('price', $row['price'] ?? '') ?>" required min="1" max="10000000"></label>
        <label>Stok<select name="active" class="form-select">
          <option value="1" <?= (int) old('active', $row['active'] ?? 1) === 1 ? 'selected' : '' ?>>Tersedia</option>
          <option value="0" <?= (int) old('active', $row['active'] ?? 1) === 0 ? 'selected' : '' ?>>Habis</option>
        </select></label>
        <?php if (!empty($row['image'])): ?><img class="table-photo" src="<?= esc(tea_photo($row), 'attr') ?>" alt="Foto saat ini"><?php endif ?>
        <label>Foto <span class="muted">(JPG, PNG, WebP · maks. 3 MB)</span><input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp"></label>
      <?php endif ?>
      <button class="btn btn-primary align-self-start" type="submit">Simpan</button>
    </form>
  </section>
</div>
