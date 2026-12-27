<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use RuntimeException;
use Throwable;

class TiketinStore
{
    public readonly BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    public function table(string $table)
    {
        return $this->db->table($table);
    }

    public function userQuery()
    {
        return $this->table('users u')->join('roles r', 'r.id = u.role_id')
            ->select('u.*, r.role_name');
    }

    public function eventsFor(array $actor)
    {
        $query = $this->table('events e');
        if ($actor['role_name'] === 'officer') {
            return $query->join('event_officers eo', 'eo.event_id = e.id')
                ->where('eo.officer_id', $actor['id']);
        }
        if ($actor['role_name'] === 'organizer') {
            return $query->where('e.organizer_id', $actor['id']);
        }
        if ($actor['role_name'] !== 'admin') {
            return $query->where('e.id', 0);
        }
        return $query;
    }

    public function find(string $table, int $id): ?array
    {
        return $this->table($table)->where('id', $id)->get()->getRowArray();
    }

    public function lock(string $table, int $id): ?array
    {
        $table = $this->db->protectIdentifiers($table);
        return $this->db->query("SELECT * FROM $table WHERE id = ? FOR UPDATE", [$id])->getRowArray();
    }

    public function insert(string $table, array $data): int
    {
        if (!$this->table($table)->insert($data)) {
            throw new RuntimeException('Data tidak dapat disimpan.');
        }
        return (int) $this->db->insertID();
    }

    public function update(string $table, int $id, array $data): void
    {
        if (!$this->table($table)->where('id', $id)->update($data)) {
            throw new RuntimeException('Data tidak dapat diperbarui.');
        }
    }

    public function transaction(callable $operation): mixed
    {
        $this->db->resetTransStatus();
        if (!$this->db->transException(true)->transBegin()) {
            throw new RuntimeException('Transaksi tidak dapat dimulai.');
        }
        try {
            $result = $operation();
            if (!$this->db->transStatus() || !$this->db->transCommit()) {
                throw new RuntimeException('Transaksi gagal disimpan.');
            }
            return $result;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function audit(int $user, string $action, string $description): void
    {
        $this->insert('activity_logs', [
            'user_id' => $user,
            'activity' => $action,
            'description' => $description,
            'ip_address' => is_cli() ? '127.0.0.1' : service('request')->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function settings(): array
    {
        return array_column($this->table('app_settings')->get()->getResultArray(), 'setting_value', 'setting_key')
            + ['adminFee' => config('Tiketin')->adminFee, 'paymentMinutes' => config('Tiketin')->paymentMinutes];
    }
}
