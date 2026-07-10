<?php

namespace App\Models;

use CodeIgniter\Model;

class UjianModel extends Model
{
    protected $table          = 'ujian';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'kelas_id', 'guru_id', 'judul', 'deskripsi', 'jenis',
        'durasi_menit', 'waktu_mulai', 'waktu_selesai',
        'acak_soal', 'acak_jawaban', 'nilai_max', 'passing_grade',
        'tampilkan_hasil', 'status',
    ];

    public function withDetail()
    {
        return $this->select('ujian.*, kelas.nama_kelas, users.nama_lengkap as nama_guru, mata_pelajaran.nama_mapel')
                    ->join('kelas', 'kelas.id = ujian.kelas_id', 'left')
                    ->join('users', 'users.id = ujian.guru_id', 'left')
                    ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left');
    }

    public function getAktifBySiswa(int $siswaId)
    {
        $now = date('Y-m-d H:i:s');
        return $this->select('ujian.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, hasil_ujian.id as sudah_ikut, hasil_ujian.nilai, hasil_ujian.status as status_ujian')
                    ->join('kelas', 'kelas.id = ujian.kelas_id')
                    ->join('kelas_siswa', 'kelas_siswa.kelas_id = kelas.id')
                    ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
                    ->join('hasil_ujian', "hasil_ujian.ujian_id = ujian.id AND hasil_ujian.siswa_id = {$siswaId}", 'left')
                    ->where('kelas_siswa.siswa_id', $siswaId)
                    ->where('ujian.status', 'aktif')
                    ->where('ujian.waktu_mulai <=', $now)
                    ->where('ujian.waktu_selesai >=', $now)
                    ->where('ujian.deleted_at IS NULL')
                    ->findAll();
    }

    public function countSoal(int $ujianId): int
    {
        $db = \Config\Database::connect();
        return $db->table('soal')
                  ->where('ujian_id', $ujianId)
                  ->where('deleted_at IS NULL')
                  ->countAllResults();
    }
}
