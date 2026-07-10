<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailAbsensiModel extends Model
{
    protected $table         = 'detail_absensi';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['absensi_id', 'siswa_id', 'status', 'keterangan', 'waktu_absen'];

    public function getByAbsensi(int $absensiId)
    {
        return $this->select('detail_absensi.*, users.nama_lengkap, users.nis_nip, users.foto')
                    ->join('users', 'users.id = detail_absensi.siswa_id')
                    ->where('detail_absensi.absensi_id', $absensiId)
                    ->orderBy('users.nama_lengkap', 'ASC')
                    ->findAll();
    }

    public function getSiswaStatus(int $absensiId, int $siswaId)
    {
        return $this->where('absensi_id', $absensiId)->where('siswa_id', $siswaId)->first();
    }
}
