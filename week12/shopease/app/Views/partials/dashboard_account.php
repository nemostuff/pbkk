<p>Selamat datang, <strong><?= esc(session()->get('name')) ?></strong>.</p>
<p class="notice">Peran akun: <?= esc(ucfirst(session()->get('role'))) ?></p>
