<?php

namespace App\Controllers;

use App\Models\NilaiModel;
use App\Models\KelasModel;
use App\Models\KelasSiswaModel;
use App\Models\TugasModel;
use App\Models\PengumpulanTugasModel;
use App\Models\UjianModel;
use App\Models\UserModel;

class Nilai extends BaseController
{
    protected NilaiModel $nilaiModel;
    protected KelasModel $kelasModel;
    protected KelasSiswaModel $kelasSiswaModel;

    public function __construct()
    {
        $this->nilaiModel      = new NilaiModel();
        $this->kelasModel      = new KelasModel();
        $this->kelasSiswaModel = new KelasSiswaModel();
    }

    // =========================================================
    // INDEX
    // =========================================================
    public function index()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        if ($role === 'siswa') {
            // Siswa melihat nilainya sendiri di semua kelas
            $db = \Config\Database::connect();
            $nilaiList = $db->table('nilai')
                ->select('nilai.*, kelas.nama_kelas, mata_pelajaran.nama_mapel')
                ->join('kelas', 'kelas.id = nilai.kelas_id', 'left')
                ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
                ->where('nilai.siswa_id', $userId)
                ->orderBy('nilai.created_at', 'DESC')
                ->get()->getResultArray();

            return view('nilai/siswa', [
                'title'      => 'Laporan Hasil Belajar',
                'page_title' => 'Laporan Hasil Belajar',
                'nilaiList'  => $nilaiList,
            ]);
        }

        // Guru / Admin - list kelas
        $builder = $this->kelasModel->withDetail();
        if ($role === 'guru') {
            $builder->where('kelas.guru_id', $userId);
        }
        $kelasList = $builder->where('kelas.deleted_at IS NULL')->findAll();

        return view('nilai/index', [
            'title'      => 'Rekap Nilai',
            'page_title' => 'Rekap Nilai',
            'kelasList'  => $kelasList,
        ]);
    }

    // =========================================================
    // KELAS - detail nilai per kelas
    // =========================================================
    public function kelas(int $kelasId)
    {
        $kelas = $this->kelasModel->withDetail()->where('kelas.id', $kelasId)->first();
        if (!$kelas) {
            return redirect()->to('/nilai')->with('error', 'Kelas tidak ditemukan.');
        }

        $siswaList = $this->kelasSiswaModel
            ->select('users.id as siswa_id, users.nama_lengkap, users.nis_nip, users.foto')
            ->join('users', 'users.id = kelas_siswa.siswa_id')
            ->where('kelas_siswa.kelas_id', $kelasId)
            ->findAll();

        $nilaiList = $this->nilaiModel->getByKelas($kelasId);
        $nilaiMap  = [];
        foreach ($nilaiList as $n) {
            $nilaiMap[$n['siswa_id']] = $n;
        }

        return view('nilai/kelas', [
            'title'      => 'Nilai Kelas: ' . $kelas['nama_kelas'],
            'page_title' => 'Rekap Nilai - ' . $kelas['nama_kelas'],
            'kelas'      => $kelas,
            'siswaList'  => $siswaList,
            'nilaiMap'   => $nilaiMap,
        ]);
    }

    // =========================================================
    // HITUNG - auto compute final grade
    // =========================================================
    public function hitung(int $kelasId)
    {
        $kelas = $this->kelasModel->find($kelasId);
        if (!$kelas) {
            return redirect()->to('/nilai')->with('error', 'Kelas tidak ditemukan.');
        }

        $siswaList = $this->kelasSiswaModel
            ->select('kelas_siswa.siswa_id')
            ->where('kelas_siswa.kelas_id', $kelasId)
            ->findAll();

        $tahunAjaran = $this->request->getPost('tahun_ajaran') ?? date('Y') . '/' . (date('Y') + 1);
        $semester    = $this->request->getPost('semester') ?? 'ganjil';

        $db = \Config\Database::connect();

        foreach ($siswaList as $siswa) {
            $siswaId = $siswa['siswa_id'];

            // Get nilai tugas (rata-rata dari pengumpulan yang sudah dinilai)
            $avgTugas = $db->table('pengumpulan_tugas pt')
                ->select('AVG(pt.nilai) as avg')
                ->join('tugas t', 't.id = pt.tugas_id')
                ->where('t.kelas_id', $kelasId)
                ->where('pt.siswa_id', $siswaId)
                ->whereNotNull('pt.nilai')
                ->get()->getRow();

            // Get nilai ujian (kuis, uts, uas)
            $ujianResults = $db->table('hasil_ujian hu')
                ->select('ujian.jenis, AVG(hu.nilai) as avg')
                ->join('ujian', 'ujian.id = hu.ujian_id')
                ->where('ujian.kelas_id', $kelasId)
                ->where('hu.siswa_id', $siswaId)
                ->where('hu.status', 'selesai')
                ->groupBy('ujian.jenis')
                ->get()->getResultArray();

            $nilaiKuis = 0;
            $nilaiUTS  = 0;
            $nilaiUAS  = 0;
            foreach ($ujianResults as $ur) {
                if ($ur['jenis'] === 'kuis')   $nilaiKuis = $ur['avg'];
                if ($ur['jenis'] === 'uts')    $nilaiUTS  = $ur['avg'];
                if ($ur['jenis'] === 'uas')    $nilaiUAS  = $ur['avg'];
            }

            $row = [
                'nilai_tugas' => round((float)($avgTugas->avg ?? 0), 2),
                'nilai_kuis'  => round((float)$nilaiKuis, 2),
                'nilai_uts'   => round((float)$nilaiUTS, 2),
                'nilai_uas'   => round((float)$nilaiUAS, 2),
            ];

            $nilaiAkhir = $this->nilaiModel->hitungNilaiAkhir($row);
            $grade      = $this->nilaiModel->getGrade($nilaiAkhir);

            $existing = $this->nilaiModel->getBySiswaKelas($siswaId, $kelasId);
            $saveData = array_merge($row, [
                'kelas_id'     => $kelasId,
                'siswa_id'     => $siswaId,
                'tahun_ajaran' => $tahunAjaran,
                'semester'     => $semester,
                'nilai_akhir'  => $nilaiAkhir,
                'grade'        => $grade,
            ]);

            if ($existing) {
                $this->nilaiModel->update($existing['id'], $saveData);
            } else {
                $this->nilaiModel->insert($saveData);
            }
        }

        // Update ranking
        $this->nilaiModel->updateRanking($kelasId);

        return redirect()->to("/nilai/kelas/{$kelasId}")->with('success', 'Nilai berhasil dihitung dan diperbarui.');
    }

    // =========================================================
    // TRANSKRIP - nilai detail 1 siswa
    // =========================================================
    public function transkrip(int $siswaId)
    {
        $userModel = new UserModel();
        $siswa     = $userModel->find($siswaId);
        if (!$siswa) {
            return redirect()->to('/nilai')->with('error', 'Siswa tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $nilaiList = $db->table('nilai')
            ->select('nilai.*, kelas.nama_kelas, mata_pelajaran.nama_mapel')
            ->join('kelas', 'kelas.id = nilai.kelas_id', 'left')
            ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
            ->where('nilai.siswa_id', $siswaId)
            ->orderBy('nilai.tahun_ajaran', 'DESC')
            ->get()->getResultArray();

        return view('nilai/transkrip', [
            'title'      => 'Transkrip Nilai',
            'page_title' => 'Transkrip Nilai',
            'siswa'      => $siswa,
            'nilaiList'  => $nilaiList,
        ]);
    }

    // =========================================================
    // EXPORT - simple CSV export
    // =========================================================
    public function export(int $kelasId)
    {
        $kelas     = $this->kelasModel->withDetail()->where('kelas.id', $kelasId)->first();
        $nilaiList = $this->nilaiModel->getByKelas($kelasId);

        $filename = 'rekap_nilai_' . str_replace(' ', '_', $kelas['nama_kelas'] ?? 'kelas') . '_' . date('Ymd') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // BOM for Excel UTF-8
        fputs($out, "\xEF\xBB\xBF");
        fputcsv($out, ['No', 'NIS/NIP', 'Nama Siswa', 'Nilai Tugas', 'Nilai Kuis', 'Nilai UTS', 'Nilai UAS', 'Nilai Akhir', 'Grade', 'Ranking'], ';');

        $no = 1;
        foreach ($nilaiList as $n) {
            fputcsv($out, [
                $no++,
                $n['nis_nip']      ?? '-',
                $n['nama_lengkap'] ?? '-',
                $n['nilai_tugas']  ?? 0,
                $n['nilai_kuis']   ?? 0,
                $n['nilai_uts']    ?? 0,
                $n['nilai_uas']    ?? 0,
                $n['nilai_akhir']  ?? 0,
                $n['grade']        ?? '-',
                $n['ranking']      ?? '-',
            ], ';');
        }
        fclose($out);
        exit;
    }
}
