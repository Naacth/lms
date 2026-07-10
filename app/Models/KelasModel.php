<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table          = 'kelas';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'nama_kelas', 'mapel_id', 'guru_id',
        'tahun_ajaran', 'semester', 'deskripsi', 'status',
    ];

    // Kelas dengan info mapel dan guru
    public function withDetail()
    {
        return $this->select('kelas.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, users.nama_lengkap as nama_guru')
                    ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
                    ->join('users', 'users.id = kelas.guru_id', 'left');
    }

    // Kelas milik guru tertentu
    public function getByGuru(int $guruId)
    {
        return $this->withDetail()->where('kelas.guru_id', $guruId)->findAll();
    }

    // Kelas yang diikuti siswa tertentu
    public function getBySiswa(int $siswaId)
    {
        return $this->select('kelas.*, mata_pelajaran.nama_mapel, users.nama_lengkap as nama_guru')
                    ->join('kelas_siswa', 'kelas_siswa.kelas_id = kelas.id')
                    ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
                    ->join('users', 'users.id = kelas.guru_id', 'left')
                    ->where('kelas_siswa.siswa_id', $siswaId)
                    ->where('kelas_siswa.status', 'aktif')
                    ->findAll();
    }
}
