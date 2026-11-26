<?php $poin = ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1, 'E' => 0]; ?>
<form class="sheet filter no-print" method="get" action="<?= site_url($tujuan) ?>">
    <?php if ($mode !== 'nilai'): ?>
        <div>
            <label for="nim">NIM</label>
            <input class="form-control" id="nim" name="nim" maxlength="20" value="<?= html_escape($nim) ?>" required>
        </div>
    <?php endif ?>
    <?php if ($mode !== 'transkrip'): ?>
        <div>
            <label for="tahun">Tahun Akademik</label>
            <select class="form-control" id="tahun" name="tahun" required>
                <option value="">Pilih tahun akademik</option>
                <?php foreach ($periode_list as $item): ?>
                    <option value="<?= $item['id'] ?>" <?= $tahun == $item['id'] ? 'selected' : '' ?>><?= html_escape($item['tahun'].' · '.$item['semester']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
    <?php endif ?>
    <?php if ($mode === 'nilai'): ?>
        <div>
            <label for="kuliah">Mata Kuliah</label>
            <select class="form-control" id="kuliah" name="kuliah" required>
                <option value="">Pilih mata kuliah</option>
                <?php foreach ($kuliah_list as $item): ?>
                    <option value="<?= $item['id'] ?>" <?= $kuliah == $item['id'] ? 'selected' : '' ?>><?= html_escape($item['kode'].' · '.$item['nama']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
    <?php endif ?>
    <button class="btn btn-primary">Tampilkan</button>
</form>
<?php if (!$siap && ($nim !== '' || $tahun !== null || $kuliah !== null)): ?>
    <p class="alert alert-danger">Pilihan tidak ditemukan. Periksa NIM, mata kuliah, atau tahun akademik.</p>
<?php endif ?>
<?php if ($siap): ?>
    <section class="sheet">
        <h2><?= html_escape($mode === 'nilai' ? $mk['nama'] : $mahasiswa['nama']) ?></h2>
        <p><?= $mahasiswa ? 'NIM '.html_escape($mahasiswa['nim']) : '' ?>
            <?= $periode ? html_escape($periode['tahun'].' · '.$periode['semester']) : '' ?></p>
        <?php if (!$rows): ?><p>Belum ada mata kuliah tercatat.</p><?php else: ?>
        <?php if ($mode === 'nilai'): ?><?= form_open($url) ?><?php endif ?>
        <div class="table-responsive" tabindex="0" aria-label="<?= html_escape($judul) ?>">
            <table class="table">
                <thead><tr>
                    <th scope="col">Kode</th>
                    <th scope="col"><?= $mode === 'nilai' ? 'Mahasiswa' : 'Mata Kuliah' ?></th>
                    <?php if ($mode === 'transkrip'): ?><th scope="col">Periode</th><?php endif ?>
                    <th scope="col">SKS</th>
                    <?php if ($mode !== 'krs'): ?><th scope="col">Nilai</th><?php endif ?>
                    <?php if ($mode === 'krs'): ?><th class="no-print" scope="col">Aksi</th><?php endif ?>
                </tr></thead>
                <tbody>
                <?php $totalSks = $sksDinilai = $bobot = 0; ?>
                <?php foreach ($rows as $item): ?>
                    <?php
                    $totalSks += $item['sks'];
                    if ($item['nilai'] !== null) {
                        $sksDinilai += $item['sks'];
                        $bobot += $item['sks'] * $poin[$item['nilai']];
                    }
                    ?>
                    <tr>
                        <td><?= html_escape($item['kode']) ?></td>
                        <td><?= html_escape($mode === 'nilai' ? $item['nim'].' · '.$item['nama'] : $item['kuliah']) ?></td>
                        <?php if ($mode === 'transkrip'): ?><td><?= html_escape($item['tahun'].' · '.$item['semester']) ?></td><?php endif ?>
                        <td><?= (int) $item['sks'] ?></td>
                        <?php if ($mode === 'nilai'): ?>
                            <td><select class="form-control grade" name="nilai[<?= $item['id'] ?>]" aria-label="Nilai NIM <?= html_escape($item['nim']) ?>">
                                <option value="">Belum dinilai</option>
                                <?php foreach (array_keys($poin) as $huruf): ?>
                                    <option <?= $item['nilai'] === $huruf ? 'selected' : '' ?>><?= $huruf ?></option>
                                <?php endforeach ?>
                            </select></td>
                        <?php elseif ($mode === 'krs'): ?>
                            <td class="no-print">
                                <div class="actions">
                                    <a class="btn btn-outline-primary" href="<?= site_url($url).'&ubah='.$item['id'].'#ubah-krs' ?>">Ubah</a>
                                    <?= form_open($url, [], ['id' => $item['id'], 'aksi' => 'hapus']) ?>
                                    <button class="btn btn-outline-danger">Hapus</button>
                                    <?= form_close() ?>
                                </div>
                            </td>
                        <?php else: ?>
                            <td><?= html_escape($item['nilai'] ?? 'Belum dinilai') ?></td>
                        <?php endif ?>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?php if ($mode === 'nilai'): ?>
            <button class="btn btn-primary">Simpan Nilai</button>
            <?= form_close() ?>
        <?php else: ?>
            <p class="mb-0">Total SKS: <strong><?= $totalSks ?></strong>
                <?php if ($mode !== 'krs'): ?>
                    | <?= $mode === 'transkrip' ? 'IPK' : 'IPS' ?>:
                    <strong><?= $sksDinilai ? number_format($bobot / $sksDinilai, 2, ',', '.') : 'Belum tersedia' ?></strong>
                <?php endif ?>
            </p>
        <?php endif ?>
        <?php endif ?>
    </section>
    <?php if ($mode === 'krs'): ?>
        <?php
        $edit = $this->input->get('ubah');
        $dipilih = ctype_digit((string) $edit) ? (array_column($rows, null, 'id')[$edit] ?? null) : null;
        ?>
        <section id="ubah-krs" class="sheet form-sheet no-print">
            <h2><?= $dipilih ? 'Ubah Mata Kuliah' : 'Tambah Mata Kuliah' ?></h2>
            <?= form_open($url, [], ['id' => $dipilih['id'] ?? '', 'aksi' => 'simpan']) ?>
            <div class="form-group">
                <label for="mata_kuliah_id">Mata Kuliah Program Studi</label>
                <select class="form-control" id="mata_kuliah_id" name="mata_kuliah_id" required>
                    <option value="">Pilih mata kuliah</option>
                    <?php foreach ($kuliah_list as $item): ?>
                        <?php if ($item['prodi_id'] !== $mahasiswa['prodi_id']) continue; ?>
                        <option value="<?= $item['id'] ?>" <?= ($dipilih['mata_kuliah_id'] ?? null) == $item['id'] ? 'selected' : '' ?>><?= html_escape($item['kode'].' · '.$item['nama']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <button class="btn btn-primary">Simpan KRS</button>
            <?php if ($dipilih): ?><a class="btn btn-outline-primary" href="<?= site_url($url) ?>">Batal</a><?php endif ?>
            <?= form_close() ?>
        </section>
    <?php endif ?>
<?php endif ?>
