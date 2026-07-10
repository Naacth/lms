<?php

namespace App\Models;

use CodeIgniter\Model;

class JawabanUjianModel extends Model
{
    protected $table         = 'jawaban_ujian';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'ujian_id', 'siswa_id', 'soal_id',
        'jawaban', 'is_benar', 'nilai_soal', 'catatan_guru',
    ];

    public function getBySiswaUjian(int $siswaId, int $ujianId)
    {
        return $this->where('siswa_id', $siswaId)->where('ujian_id', $ujianId)->findAll();
    }

    public function getJawabanSiswa(int $siswaId, int $ujianId, int $soalId)
    {
        return $this->where('siswa_id', $siswaId)
                    ->where('ujian_id', $ujianId)
                    ->where('soal_id', $soalId)
                    ->first();
    }
}


class HasilUjianModel extends Model
{
    protected $table         = 'hasil_ujian';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'ujian_id', 'siswa_id', 'waktu_mulai', 'waktu_selesai',
        'total_benar', 'total_salah', 'total_soal', 'nilai',
        'status', 'lulus', 'catatan',
    ];

    public function getBySiswaUjian(int $siswaId, int $ujianId)
    {
        return $this->where('siswa_id', $siswaId)->where('ujian_id', $ujianId)->first();
    }

    public function getByUjian(int $ujianId)
    {
        return $this->select('hasil_ujian.*, users.nama_lengkap, users.nis_nip')
                    ->join('users', 'users.id = hasil_ujian.siswa_id')
                    ->where('hasil_ujian.ujian_id', $ujianId)
                    ->orderBy('hasil_ujian.nilai', 'DESC')
                    ->findAll();
    }

    public function hitungNilai(int $ujianId, int $siswaId, array $soalList): float
    {
        $db        = \Config\Database::connect();
        $jawaban   = $db->table('jawaban_ujian')
                        ->where('ujian_id', $ujianId)
                        ->where('siswa_id', $siswaId)
                        ->get()->getResultArray();

        $totalBobot = array_sum(array_column($soalList, 'bobot'));
        $nilaiTotal = 0;

        $jawabMap = [];
        foreach ($jawaban as $j) {
            $jawabMap[$j['soal_id']] = $j['jawaban'];
        }

        $benar = 0;
        $salah = 0;
        foreach ($soalList as $soal) {
            if ($soal['jenis'] === 'pilihan_ganda') {
                $jwb = $jawabMap[$soal['id']] ?? null;
                if ($jwb === $soal['jawaban_benar']) {
                    $nilaiTotal += $soal['bobot'];
                    $benar++;
                } else {
                    $salah++;
                }
            }
        }

        $nilai = $totalBobot > 0 ? round(($nilaiTotal / $totalBobot) * 100, 2) : 0;

        $this->where('ujian_id', $ujianId)
             ->where('siswa_id', $siswaId)
             ->set([
                 'total_benar'  => $benar,
                 'total_salah'  => $salah,
                 'total_soal'   => count($soalList),
                 'nilai'        => $nilai,
                 'status'       => 'selesai',
             ])->update();

        return $nilai;
    }
}
