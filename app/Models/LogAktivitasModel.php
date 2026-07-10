<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table         = 'log_aktivitas';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'aktivitas', 'modul', 'referensi_id',
        'deskripsi', 'ip_address', 'user_agent', 'created_at',
    ];

    public function catat(?int $userId, string $aktivitas, string $modul = '', string $deskripsi = '', ?int $referensiId = null): void
    {
        $request = \Config\Services::request();
        $this->insert([
            'user_id'      => $userId,
            'aktivitas'    => $aktivitas,
            'modul'        => $modul,
            'deskripsi'    => $deskripsi,
            'referensi_id' => $referensiId,
            'ip_address'   => $request->getIPAddress(),
            'user_agent'   => substr((string)$request->getUserAgent(), 0, 500),
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }
}
