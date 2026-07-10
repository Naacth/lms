<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table         = 'notifikasi';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'judul', 'pesan', 'tipe',
        'referensi_id', 'url', 'is_read',
    ];

    public function getByUser(int $userId, int $limit = 10)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function countUnread(int $userId): int
    {
        return $this->where('user_id', $userId)->where('is_read', 0)->countAllResults();
    }

    public function kirim(int $userId, string $judul, string $pesan, string $tipe, string $url = '', ?int $referensiId = null): void
    {
        $this->insert([
            'user_id'      => $userId,
            'judul'        => $judul,
            'pesan'        => $pesan,
            'tipe'         => $tipe,
            'referensi_id' => $referensiId,
            'url'          => $url,
            'is_read'      => 0,
        ]);
    }
}
