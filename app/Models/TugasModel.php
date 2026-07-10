<?php

namespace App\Models;

use CodeIgniter\Model;

class TugasModel extends Model
{
    protected $table          = 'tugas';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'kelas_id', 'guru_id', 'judul', 'deskripsi',
        'file_lampiran', 'deadline', 'nilai_max', 'status',
    ];

    public function withDetail()
    {
        return $this->select('tugas.*, kelas.nama_kelas, users.nama_lengkap as nama_guru, mata_pelajaran.nama_mapel')
                    ->join('kelas', 'kelas.id = tugas.kelas_id', 'left')
                    ->join('users', 'users.id = tugas.guru_id', 'left')
                    ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left');
    }

    public function getByKelas(int $kelasId)
    {
        return $this->withDetail()
                    ->where('tugas.kelas_id', $kelasId)
                    ->orderBy('tugas.deadline', 'ASC')
                    ->findAll();
    }

    public function getAktifBySiswa(int $siswaId)
    {
        return $this->select('tugas.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, pengumpulan_tugas.id as sudah_kumpul, pengumpulan_tugas.nilai')
                    ->join('kelas', 'kelas.id = tugas.kelas_id')
                    ->join('kelas_siswa', 'kelas_siswa.kelas_id = kelas.id')
                    ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
                    ->join('pengumpulan_tugas', "pengumpulan_tugas.tugas_id = tugas.id AND pengumpulan_tugas.siswa_id = {$siswaId}", 'left')
                    ->where('kelas_siswa.siswa_id', $siswaId)
                    ->where('tugas.status', 'aktif')
                    ->where('tugas.deleted_at IS NULL')
                    ->orderBy('tugas.deadline', 'ASC')
                    ->findAll();
    }
}
