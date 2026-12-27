<?php

namespace App\Controllers;

use App\Models\EventCatalog;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class ManagementController extends PortalController
{
    private const RESOURCES = [
        'users' => ['Pengguna', 'users', 'users', 'name'],
        'categories' => ['Kategori Event', 'event-categories', 'event_categories', 'category_name'],
        'events' => ['Event', 'events', 'events', 'event_name'],
        'tickets' => ['Kategori Tiket', 'ticket-categories', 'ticket_categories', 'ticket_name'],
    ];

    public function index(string $resource)
    {
        [$title, $path, $table, $name] = self::RESOURCES[$resource];
        $query = match ($resource) {
            'events' => $this->store->eventsFor($this->actor())->select('e.*'),
            'tickets' => $this->store->table('ticket_categories t')->select('t.*, e.event_name')
                ->join('events e', 'e.id=t.event_id'),
            'users' => $this->store->userQuery(),
            default => $this->store->table($table),
        };
        if ($resource === 'tickets' && session('role') === 'organizer') {
            $query->where('e.organizer_id', session('user_id'));
        }
        $search = $this->get('q');
        if ($search !== '') {
            if ($resource === 'users') {
                $query->groupStart()->like('u.name', $search)->orLike('u.email', $search)->groupEnd();
            } elseif ($resource === 'tickets') {
                $query->groupStart()->like('t.ticket_name', $search)->orLike('e.event_name', $search)->groupEnd();
            } else {
                $query->like($name, $search);
            }
        }
        if ($resource === 'users') {
            if (in_array($this->get('role'), ['admin', 'organizer', 'officer', 'customer'], true)) {
                $query->where('r.role_name', $this->get('role'));
            }
            if (in_array($this->get('status'), ['active', 'inactive'], true)) {
                $query->where('u.status', $this->get('status'));
            }
        }
        $total = (clone $query)->countAllResults();
        $page = max(1, min((int) $this->get('page'), (int) ceil($total / 15)));
        $rows = $query->orderBy($name)->get(15, ($page - 1) * 15)->getResultArray();
        $pager = service('pager')->makeLinks($page, 15, $total);
        $path = session('role') . '/' . $path;
        return view('management/list', compact('title', 'path', 'name', 'resource', 'rows', 'pager'));
    }

    public function form(string $resource, int $id = 0)
    {
        [$label, $path] = self::RESOURCES[$resource];
        $row = $id ? $this->record($resource, $id) : [];
        $fields = $this->fields($resource);
        $path = session('role') . '/' . $path;
        $title = ($id ? 'Edit ' : 'Tambah ') . $label;
        $officers = [];
        $assigned = [];
        if ($resource === 'events' && $id && session('role') === 'admin') {
            $officers = $this->usersWithRole('officer');
            $assigned = array_column($this->store->table('event_officers')->where('event_id', $id)->get()->getResultArray(), 'officer_id');
        }
        return view('management/form', compact('title', 'path', 'row', 'fields', 'id', 'officers', 'assigned'));
    }

    public function save(string $resource, int $id = 0)
    {
        [, $path, $table] = self::RESOURCES[$resource];
        $current = $id ? $this->record($resource, $id) : [];
        try {
            $data = $this->input($resource, $id);
            $posterFile = $resource === 'events' ? $this->uploadPoster() : null;
            if ($posterFile) {
                $data['poster'] = 'uploads/events/' . $posterFile;
            }
            $this->store->transaction(function () use ($resource, $table, $id, $data) {
                if ($resource === 'users') {
                    $this->protectAdmin($id, $data);
                }
                if ($resource === 'tickets') {
                    $this->lockManagedEvent((int) $data['event_id']);
                }
                $locked = $id ? $this->store->lock($table, $id) : null;
                if ($resource === 'events' && $locked && session('role') === 'organizer'
                    && (int) $locked['organizer_id'] !== session('user_id')) {
                    throw new DomainException('Akses Ditolak.');
                }
                if ($resource === 'tickets') {
                    if ($locked && (int) $locked['event_id'] !== (int) $data['event_id']) {
                        throw new DomainException('Event kategori tiket tidak dapat dipindah.');
                    }
                    if ($locked && $data['quota'] < $locked['reserved_qty'] + $locked['sold_qty']) {
                        throw new DomainException('Kuota lebih kecil dari jumlah tiket dipesan dan terjual.');
                    }
                }
                if ($resource === 'users' && $locked && (isset($data['password'])
                    || $locked['role_id'] != $data['role_id'] || $locked['status'] !== $data['status'])) {
                    $data['auth_version'] = $locked['auth_version'] + 1;
                }
                if ($id) {
                    $this->store->update($table, $id, $data);
                } else {
                    $id = $this->store->insert($table, $data);
                }
                $this->store->audit((int) session('user_id'), 'save_' . $resource, "Simpan #$id");
            });
        } catch (DomainException | DatabaseException $exception) {
            if (!empty($posterFile)) {
                unlink(FCPATH . 'uploads/events/' . $posterFile);
            }
            if ($exception instanceof DatabaseException && (int) $exception->getCode() !== 1062) {
                throw $exception;
            }
            return $this->back($exception instanceof DomainException ? $exception->getMessage() : 'Nama atau email sudah digunakan.');
        }
        if (!empty($posterFile) && str_starts_with($current['poster'] ?? '', 'uploads/events/')) {
            $oldPath = FCPATH . $current['poster'];
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }
        return $this->go(session('role') . '/' . $path, 'Data disimpan.');
    }

    public function archive(string $resource, int $id)
    {
        [, $path, $table] = self::RESOURCES[$resource];
        $record = $this->record($resource, $id);
        try {
            $this->store->transaction(function () use ($resource, $id, $table, $record) {
                if ($resource === 'users') {
                    $this->protectAdmin($id, ['status' => 'inactive']);
                }
                if ($resource === 'events' || $resource === 'tickets') {
                    $this->lockManagedEvent($resource === 'events' ? $id : (int) $record['event_id']);
                }
                $row = $this->store->lock($table, $id);
                match ($resource) {
                    'events' => $this->store->update($table, $id, [
                        'status' => 'archived', 'deleted_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
                    ]),
                    'tickets' => $this->store->update($table, $id, ['status' => 'inactive']),
                    'users' => $this->store->update($table, $id, ['status' => 'inactive',
                        'auth_version' => $row['auth_version'] + 1, 'updated_at' => date('Y-m-d H:i:s')]),
                    'categories' => $this->store->table($table)->where('id', $id)->delete(),
                };
                $this->store->audit((int) session('user_id'), 'archive_' . $resource, "Arsip/hapus #$id");
            });
        } catch (DomainException $exception) {
            return $this->back($exception->getMessage());
        } catch (DatabaseException $exception) {
            if ((int) $exception->getCode() !== 1451) {
                throw $exception;
            }
            return $this->back('Kategori masih digunakan oleh event.');
        }
        return $this->go(session('role') . '/' . $path, 'Perubahan disimpan.');
    }

    public function assign(int $id)
    {
        $this->event($id);
        $officer = (int) $this->post('officer');
        $action = $this->post('action');
        if (!in_array($action, ['add', 'remove'], true)
            || ($action === 'add' && !array_key_exists($officer, $this->usersWithRole('officer')))) {
            return $this->back('Pilih petugas aktif.');
        }
        $this->store->transaction(function () use ($id, $officer, $action) {
            $this->store->lock('events', $id);
            $key = ['event_id' => $id, 'officer_id' => $officer];
            if ($action === 'remove') {
                $this->store->table('event_officers')->where($key)->delete();
            } elseif (!$this->store->table('event_officers')->where($key)->countAllResults()) {
                $this->store->insert('event_officers', $key + ['assigned_at' => date('Y-m-d H:i:s')]);
            }
            $this->store->audit((int) session('user_id'), 'assign_officer', "$action petugas #$officer pada event #$id");
        });
        return $this->go("admin/events/$id", 'Penugasan diperbarui.');
    }

    public function settings()
    {
        return view('management/settings', ['title' => 'Pengaturan', 'settings' => $this->store->settings()]);
    }

    public function updateSettings()
    {
        $limits = ['adminFee' => [0, 10000000], 'paymentMinutes' => [1, 1440]];
        foreach ($limits as $key => [$min, $max]) {
            $values[$key] = filter_var($this->post($key), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
            if ($values[$key] === false) {
                return $this->back('Masukkan biaya dan tenggat yang valid.');
            }
        }
        $this->store->transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                $this->store->table('app_settings')->upsert(['setting_key' => $key, 'setting_value' => $value]);
            }
            $this->store->audit((int) session('user_id'), 'settings', 'Biaya dan tenggat pembayaran diperbarui');
        });
        return $this->go('admin/settings', 'Pengaturan disimpan.');
    }

    private function record(string $resource, int $id): array
    {
        if ($resource === 'events') {
            return $this->event($id);
        }
        $row = $this->store->find(self::RESOURCES[$resource][2], $id) ?? throw PageNotFoundException::forPageNotFound();
        if ($resource === 'tickets') {
            $this->event((int) $row['event_id']);
        }
        return $row;
    }

    private function fields(string $resource): array
    {
        $status = ['active' => 'Aktif', 'inactive' => 'Nonaktif'];
        return match ($resource) {
            'users' => [
                'name' => ['Nama', 'text', 120], 'email' => ['Email', 'email', 190], 'phone' => ['Telepon', 'tel', 24],
                'role_id' => ['Peran', array_column($this->store->table('roles')->get()->getResultArray(), 'description', 'id')],
                'status' => ['Status', $status], 'password' => ['Kata sandi', 'password', 72],
            ],
            'categories' => ['category_name' => ['Nama kategori', 'text', 120], 'description' => ['Deskripsi', 'textarea', 3000]],
            'events' => [
                'event_name' => ['Nama event', 'text', 150],
                'category_id' => ['Kategori', array_column((new EventCatalog())->categories(), 'category_name', 'id')],
            ] + (session('role') === 'admin' ? ['organizer_id' => ['Penyelenggara', $this->usersWithRole('organizer')]] : []) + [
                'description' => ['Deskripsi', 'textarea', 5000], 'event_date' => ['Tanggal event', 'date'],
                'start_time' => ['Jam mulai (WIB)', 'time'], 'end_time' => ['Jam selesai (WIB)', 'time'],
                'venue' => ['Lokasi', 'text', 150], 'address' => ['Alamat', 'text', 255],
                'status' => ['Publikasi', ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip']],
                'poster' => ['Poster JPG, PNG, WebP', 'file'],
            ],
            'tickets' => [
                'event_id' => ['Event', array_column($this->store->eventsFor($this->actor())->select('e.id, e.event_name')
                    ->orderBy('e.event_name')->get()->getResultArray(), 'event_name', 'id')],
                'ticket_name' => ['Nama tiket', 'text', 100], 'price' => ['Harga (Rp)', 'number', 1000000000],
                'quota' => ['Kuota', 'number', 1000000], 'max_per_order' => ['Batas per pesanan', 'number', 50],
                'sale_start' => ['Penjualan mulai (WIB)', 'datetime-local'], 'sale_end' => ['Penjualan selesai (WIB)', 'datetime-local'],
                'status' => ['Status', $status],
            ],
        };
    }

    private function input(string $resource, int $id): array
    {
        $data = [];
        foreach ($this->fields($resource) as $key => $field) {
            [$label, $type] = $field;
            $limit = $field[2] ?? null;
            if (in_array($type, ['file', 'password'], true)) {
                continue;
            }
            $value = $this->post($key);
            $valid = match (true) {
                is_array($type) => $value !== '' && array_key_exists($value, $type),
                $type === 'number' => ctype_digit($value) && $value <= $limit,
                $type === 'date' => $this->validDate($value, 'Y-m-d'),
                $type === 'time' => $this->validDate($value, 'H:i') || $this->validDate($value, 'H:i:s'),
                $type === 'datetime-local' => $this->validDate($value, 'Y-m-d\TH:i') || $this->validDate($value, 'Y-m-d\TH:i:s'),
                $type === 'email' => mb_strlen($value) <= $limit && filter_var($value, FILTER_VALIDATE_EMAIL),
                $type === 'tel' => $value === '' || preg_match('/^\+?[0-9 ()-]{7,23}$/D', $value),
                default => $value !== '' && mb_strlen($value) <= $limit,
            };
            if (!$valid) {
                throw new DomainException("$label tidak valid.");
            }
            $data[$key] = $type === 'datetime-local' ? date('Y-m-d H:i:s', strtotime($value)) : $value;
        }
        $now = date('Y-m-d H:i:s');
        if ($resource === 'events') {
            if (strtotime($data['end_time']) <= strtotime($data['start_time'])) {
                throw new DomainException('Jam selesai harus setelah jam mulai.');
            }
            if (!$id) {
                $data['slug'] = mb_substr(url_title($data['event_name'], '-', true), 0, 140) . '-' . bin2hex(random_bytes(6));
            }
            $data['organizer_id'] ??= session('user_id');
            $data['deleted_at'] = $data['status'] === 'archived' ? $now : null;
        }
        if ($resource === 'tickets' && ($data['sale_end'] <= $data['sale_start'] || (int) $data['max_per_order'] < 1)) {
            throw new DomainException('Periksa periode penjualan dan batas per pesanan.');
        }
        if ($resource === 'users') {
            $data['email'] = strtolower($data['email']);
            $password = $this->request->getPost('password');
            if (!$id || $password !== '') {
                if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
                    throw new DomainException('Kata sandi harus 8–72 karakter.');
                }
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
        }
        if (in_array($resource, ['users', 'events'], true)) {
            $data['updated_at'] = $now;
            if (!$id) {
                $data['created_at'] = $now;
            }
        }
        return $data;
    }

    private function validDate(string $value, string $format): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!' . $format, $value);
        return $parsed && $parsed->format($format) === $value;
    }

    private function lockManagedEvent(int $id): void
    {
        $event = $this->store->lock('events', $id);
        if (!$event || (session('role') === 'organizer' && (int) $event['organizer_id'] !== session('user_id'))) {
            throw new DomainException('Akses Ditolak.');
        }
    }

    private function usersWithRole(string $role): array
    {
        return array_column($this->store->userQuery()->where('r.role_name', $role)->where('u.status', 'active')
            ->orderBy('u.name')->get()->getResultArray(), 'name', 'id');
    }

    private function protectAdmin(int $id, array $data): void
    {
        $role = $this->store->table('roles')->where('role_name', 'admin')->get()->getRowArray();
        $adminId = (int) $role['id'];
        $this->store->lock('roles', $adminId);
        if (!$id) {
            return;
        }
        $current = $this->store->lock('users', $id);
        $losesAccess = ($data['status'] ?? 'active') !== 'active' || (int) ($data['role_id'] ?? $adminId) !== $adminId;
        if ($losesAccess && (int) $current['role_id'] === $adminId && $current['status'] === 'active'
            && $this->store->db->query("SELECT id FROM users WHERE role_id = ? AND status = 'active' FOR UPDATE", [$adminId])->getNumRows() <= 1) {
            throw new DomainException('Super Admin aktif terakhir harus tetap aktif.');
        }
    }

    private function uploadPoster(): ?string
    {
        $file = $this->request->getFile('poster');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
        $ext = strtolower($file->getClientExtension());
        if (!$file->isValid() || $file->getSize() > config('Tiketin')->posterLimitKb * 1024 || !isset($allowed[$ext])) {
            throw new DomainException('Poster harus berupa JPG, PNG, atau WebP dan memenuhi batas ukuran.');
        }
        $info = @getimagesize($file->getTempName());
        if (!$info || $info['mime'] !== $allowed[$ext] || $file->getMimeType() !== $allowed[$ext]
            || $info[0] * $info[1] > 16000000) {
            throw new DomainException('Berkas poster tidak berisi gambar yang valid.');
        }
        $image = @imagecreatefromstring(file_get_contents($file->getTempName()));
        if (!$image) {
            throw new DomainException('Gambar poster tidak dapat dibaca.');
        }
        $name = bin2hex(random_bytes(20)) . '.webp';
        if (!imagewebp($image, FCPATH . 'uploads/events/' . $name, 85)) {
            throw new DomainException('Poster tidak dapat disimpan.');
        }
        return $name;
    }
}
