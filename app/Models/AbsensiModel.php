<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table         = 'absensi';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kelas_id', 'guru_id', 'tanggal', 'pertemuan_ke',
        'materi_pokok', 'waktu_buka', 'waktu_tutup', 'status',
    ];

    public function withDetail()
    {
        return $this->select('absensi.*, kelas.nama_kelas, users.nama_lengkap as nama_guru')
                    ->join('kelas', 'kelas.id = absensi.kelas_id', 'left')
                    ->join('users', 'users.id = absensi.guru_id', 'left');
    }

    public function getByKelas(int $kelasId)
    {
        return $this->withDetail()
                    ->where('absensi.kelas_id', $kelasId)
                    ->orderBy('absensi.tanggal', 'DESC')
                    ->findAll();
    }

    public function getAktifByKelas(int $kelasId)
    {
        return $this->where('kelas_id', $kelasId)
                    ->where('status', 'buka')
                    ->first();
    }

    // Rekap kehadiran siswa dalam satu kelas
    public function getRekapSiswa(int $kelasId, int $siswaId): array
    {
        $db = \Config\Database::connect();

        $total  = $db->table('absensi')
                     ->where('kelas_id', $kelasId)
                     ->countAllResults();

        $hadir  = $db->table('detail_absensi da')
                     ->join('absensi a', 'a.id = da.absensi_id')
                     ->where('a.kelas_id', $kelasId)
                     ->where('da.siswa_id', $siswaId)
                     ->where('da.status', 'hadir')
                     ->countAllResults();

        $izin   = $db->table('detail_absensi da')
                     ->join('absensi a', 'a.id = da.absensi_id')
                     ->where('a.kelas_id', $kelasId)
                     ->where('da.siswa_id', $siswaId)
                     ->where('da.status', 'izin')
                     ->countAllResults();

        $sakit  = $db->table('detail_absensi da')
                     ->join('absensi a', 'a.id = da.absensi_id')
                     ->where('a.kelas_id', $kelasId)
                     ->where('da.siswa_id', $siswaId)
                     ->where('da.status', 'sakit')
                     ->countAllResults();

        $alfa   = $db->table('detail_absensi da')
                     ->join('absensi a', 'a.id = da.absensi_id')
                     ->where('a.kelas_id', $kelasId)
                     ->where('da.siswa_id', $siswaId)
                     ->where('da.status', 'alfa')
                     ->countAllResults();

        $persentase = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

        return compact('total', 'hadir', 'izin', 'sakit', 'alfa', 'persentase');
    }

    /**
     * Rekap kehadiran bulanan seluruh siswa di kelas tertentu
     */
    public function getRekapBulanan(int $kelasId, int $bulan, int $tahun): array
    {
        $db = \Config\Database::connect();

        // Ambil semua sesi absensi di bulan & kelas ini
        $sesiList = $db->table('absensi')
            ->where('kelas_id', $kelasId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->get()->getResultArray();

        if (empty($sesiList)) {
            return [];
        }

        $sesiIds = array_column($sesiList, 'id');

        // Ambil semua detail kehadiran
        $details = $db->table('detail_absensi da')
            ->select('da.siswa_id, da.absensi_id, da.status, users.nama_lengkap, users.nis_nip')
            ->join('users', 'users.id = da.siswa_id')
            ->whereIn('da.absensi_id', $sesiIds)
            ->get()->getResultArray();

        $rekap = [];
        foreach ($details as $d) {
            $id = $d['siswa_id'];
            if (!isset($rekap[$id])) {
                $rekap[$id] = [
                    'siswa_id'     => $id,
                    'nama_lengkap' => $d['nama_lengkap'],
                    'nis_nip'      => $d['nis_nip'],
                    'total'        => count($sesiIds),
                    'hadir'        => 0,
                    'sakit'        => 0,
                    'izin'         => 0,
                    'alfa'         => 0,
                ];
            }
            $status = $d['status'];
            if (isset($rekap[$id][$status])) {
                $rekap[$id][$status]++;
            }
        }

        // Hitung persentase
        foreach ($rekap as &$r) {
            $r['persentase'] = $r['total'] > 0 ? round(($r['hadir'] / $r['total']) * 100, 1) : 0;
        }

        return array_values($rekap);
    }
}
