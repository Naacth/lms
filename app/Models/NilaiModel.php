<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table         = 'nilai';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kelas_id', 'siswa_id', 'tahun_ajaran', 'semester',
        'nilai_tugas', 'nilai_kuis', 'nilai_uts', 'nilai_uas',
        'nilai_akhir', 'grade', 'ranking', 'keterangan', 'is_final',
    ];

    public function getByKelas(int $kelasId)
    {
        return $this->select('nilai.*, users.nama_lengkap, users.nis_nip, users.foto')
                    ->join('users', 'users.id = nilai.siswa_id')
                    ->where('nilai.kelas_id', $kelasId)
                    ->orderBy('nilai.nilai_akhir', 'DESC')
                    ->findAll();
    }

    public function getBySiswaKelas(int $siswaId, int $kelasId)
    {
        return $this->where('siswa_id', $siswaId)->where('kelas_id', $kelasId)->first();
    }

    /**
     * Hitung nilai akhir sesuai bobot PRD:
     * Tugas 30% + Kuis 10% + UTS 25% + UAS 35%
     */
    public function hitungNilaiAkhir(array $row): float
    {
        $tugas = (float)($row['nilai_tugas'] ?? 0);
        $kuis  = (float)($row['nilai_kuis']  ?? 0);
        $uts   = (float)($row['nilai_uts']   ?? 0);
        $uas   = (float)($row['nilai_uas']   ?? 0);

        return round(($tugas * 0.30) + ($kuis * 0.10) + ($uts * 0.25) + ($uas * 0.35), 2);
    }

    public function getGrade(float $nilai): string
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }

    public function updateRanking(int $kelasId): void
    {
        $db = \Config\Database::connect();
        $rows = $db->table('nilai')
                   ->where('kelas_id', $kelasId)
                   ->orderBy('nilai_akhir', 'DESC')
                   ->get()->getResultArray();

        $rank = 1;
        foreach ($rows as $row) {
            $db->table('nilai')->where('id', $row['id'])->update(['ranking' => $rank]);
            $rank++;
        }
    }
}
