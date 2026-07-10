<?php

namespace App\Models;

use CodeIgniter\Model;

class MateriModel extends Model
{
    protected $table          = 'materi';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'kelas_id', 'guru_id', 'judul', 'deskripsi',
        'jenis', 'file_path', 'url', 'urutan', 'status',
    ];

    public function withDetail()
    {
        return $this->select('materi.*, kelas.nama_kelas, users.nama_lengkap as nama_guru')
                    ->join('kelas', 'kelas.id = materi.kelas_id', 'left')
                    ->join('users', 'users.id = materi.guru_id', 'left');
    }

    public function getByKelas(int $kelasId)
    {
        return $this->withDetail()
                    ->where('materi.kelas_id', $kelasId)
                    ->where('materi.status', 'aktif')
                    ->orderBy('materi.urutan', 'ASC')
                    ->orderBy('materi.created_at', 'DESC')
                    ->findAll();
    }
}
