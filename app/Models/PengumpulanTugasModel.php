<?php

namespace App\Models;

use CodeIgniter\Model;

class PengumpulanTugasModel extends Model
{
    protected $table         = 'pengumpulan_tugas';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'tugas_id', 'siswa_id', 'file_jawaban', 'link_jawaban',
        'catatan', 'waktu_kumpul', 'terlambat', 'nilai',
        'komentar_guru', 'dinilai_pada',
    ];

    public function getBySiswaAndTugas(int $siswaId, int $tugasId)
    {
        return $this->where('siswa_id', $siswaId)->where('tugas_id', $tugasId)->first();
    }

    public function getByTugas(int $tugasId)
    {
        return $this->select('pengumpulan_tugas.*, users.nama_lengkap, users.nis_nip, users.foto')
                    ->join('users', 'users.id = pengumpulan_tugas.siswa_id')
                    ->where('pengumpulan_tugas.tugas_id', $tugasId)
                    ->orderBy('pengumpulan_tugas.waktu_kumpul', 'ASC')
                    ->findAll();
    }
}
