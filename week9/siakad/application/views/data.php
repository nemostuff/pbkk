<?php
$tampilNilai = static function ($key, $value) use ($options) {
    return html_escape($options[$key][$value] ?? $value);
};
$kolom = array_filter($fields, static function ($def) {
    return !in_array($def[2] ?? '', ['password','textarea','file'], true);
});
?>
<?php if ($aksi === 'daftar'): ?>
    <section class="sheet">
        <a class="btn btn-primary mb-3" href="<?= site_url($tujuan.'/tambah') ?>">Tambah <?= html_escape($judul) ?></a>
        <?php if (!$rows): ?><p>Belum ada data.</p><?php else: ?>
        <div class="table-responsive" tabindex="0" aria-label="Daftar <?= html_escape($judul) ?>">
            <table class="table">
                <thead><tr><?php foreach ($kolom as $def): ?><th scope="col"><?= html_escape($def[0]) ?></th><?php endforeach ?><th scope="col">Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $item): ?>
                    <tr>
                        <?php foreach ($kolom as $key => $def): ?><td><?= $tampilNilai($key, $item[$key]) ?></td><?php endforeach ?>
                        <td><div class="actions">
                            <a class="btn btn-outline-primary" href="<?= site_url($tujuan.'/detail/'.$item['id']) ?>">Detail</a>
                            <a class="btn btn-outline-primary" href="<?= site_url($tujuan.'/ubah/'.$item['id']) ?>">Ubah</a>
                        </div></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?php endif ?>
    </section>
<?php elseif ($aksi === 'detail'): ?>
    <section class="sheet form-sheet">
        <dl>
        <?php foreach ($fields as $key => $def): ?>
            <?php if (($def[2] ?? '') === 'password') continue; ?>
            <dt><?= html_escape($def[0]) ?></dt>
            <dd>
            <?php if ($key === 'foto' && !empty($row[$key])): ?>
                <img class="profile" src="<?= base_url('assets/foto/'.rawurlencode($row[$key])) ?>" alt="Foto mahasiswa">
            <?php else: ?>
                <?= $row[$key] === '' ? 'Belum tersedia' : nl2br($tampilNilai($key, $row[$key])) ?>
            <?php endif ?>
            </dd>
        <?php endforeach ?>
        </dl>
        <div class="actions">
            <a class="btn btn-outline-primary" href="<?= site_url($tujuan) ?>">Kembali</a>
            <a class="btn btn-primary" href="<?= site_url($tujuan.'/ubah/'.$row['id']) ?>">Ubah</a>
            <?php if ($tabel !== 'users' || $row['id'] != $this->session->userdata('admin_id')): ?>
                <?= form_open($tujuan.'/hapus/'.$row['id']) ?>
                <button class="btn btn-outline-danger" type="submit">Hapus</button>
                <?= form_close() ?>
            <?php endif ?>
        </div>
    </section>
<?php else: ?>
    <section class="sheet form-sheet">
        <?= form_open_multipart($tujuan.'/'.$aksi.($aksi === 'ubah' && empty($modul[$tabel][2]) ? '/'.$row['id'] : '')) ?>
        <?php foreach ($fields as $key => $def): ?>
            <?php
            $type = $def[2] ?? 'text';
            $value = set_value($key, $row[$key] ?? '', false);
            $required = strpos($def[1], 'required') !== false || ($type === 'password' && $aksi === 'tambah');
            ?>
            <div class="form-group">
                <label for="<?= $key ?>"><?= html_escape($def[0]) ?></label>
                <?php if (isset($options[$key])): ?>
                    <select class="form-control" id="<?= $key ?>" name="<?= $key ?>" required>
                        <option value="">Pilih <?= html_escape($def[0]) ?></option>
                        <?php foreach ($options[$key] as $id => $option): ?>
                            <option value="<?= html_escape($id) ?>" <?= (string) $value === (string) $id ? 'selected' : '' ?>><?= html_escape($option) ?></option>
                        <?php endforeach ?>
                    </select>
                <?php elseif ($type === 'textarea'): ?>
                    <textarea class="form-control" id="<?= $key ?>" name="<?= $key ?>" rows="5" required><?= html_escape($value) ?></textarea>
                <?php elseif ($type === 'file'): ?>
                    <input class="form-control" type="file" id="<?= $key ?>" name="<?= $key ?>" accept="image/jpeg,image/png">
                    <small>JPG atau PNG, maksimal 2 MB.</small>
                <?php else: ?>
                    <input class="form-control" type="<?= $type ?>" id="<?= $key ?>" name="<?= $key ?>" value="<?= $type === 'password' ? '' : html_escape($value) ?>" <?= $required ? 'required' : '' ?>>
                    <?php if ($type === 'password' && !$required): ?><small>Biarkan kosong untuk mempertahankan kata sandi.</small><?php endif ?>
                    <?php if ($key === 'tahun'): ?><small>Format: 2026/2027.</small><?php endif ?>
                <?php endif ?>
            </div>
        <?php endforeach ?>
        <div class="actions">
            <button class="btn btn-primary">Simpan</button>
            <?php if (empty($modul[$tabel][2])): ?><a class="btn btn-outline-primary" href="<?= site_url($tujuan) ?>">Batal</a><?php endif ?>
        </div>
        <?= form_close() ?>
    </section>
<?php endif ?>
