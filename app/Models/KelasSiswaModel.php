<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasSiswaModel extends Model
{
    protected $table         = 'kelas_siswa';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['kelas_id', 'siswa_id', 'tanggal_bergabung', 'status'];

    public function getSiswaByKelas(int $kelasId)
    {
        return $this->select('kelas_siswa.*, users.nama_lengkap, users.email, users.nis_nip, users.foto')
                    ->join('users', 'users.id = kelas_siswa.siswa_id')
                    ->where('kelas_siswa.kelas_id', $kelasId)
                    ->where('kelas_siswa.status', 'aktif')
                    ->findAll();
    }

    public function isEnrolled(int $kelasId, int $siswaId): bool
    {
        return $this->where('kelas_id', $kelasId)
                    ->where('siswa_id', $siswaId)
                    ->where('status', 'aktif')
                    ->countAllResults() > 0;
    }
}
