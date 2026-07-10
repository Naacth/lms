<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\UserModel;
use App\Models\MataPelajaranModel;
use App\Models\NilaiModel;
use App\Models\AbsensiModel;
use App\Models\TugasModel;
use App\Models\UjianModel;
use App\Models\KelasSiswaModel;

class Laporan extends BaseController
{
    protected KelasModel $kelasModel;
    protected UserModel $userModel;
    protected MataPelajaranModel $mapelModel;
    protected NilaiModel $nilaiModel;
    protected AbsensiModel $absensiModel;

    public function __construct()
    {
        $this->kelasModel   = new KelasModel();
        $this->userModel    = new UserModel();
        $this->mapelModel   = new MataPelajaranModel();
        $this->nilaiModel   = new NilaiModel();
        $this->absensiModel = new AbsensiModel();
    }

    // =========================================================
    // INDEX - Dashboard laporan
    // =========================================================
    public function index()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        $db     = \Config\Database::connect();

        // Summary stats
        $totalSiswa = $db->table('users u')
            ->join('roles r', 'r.id = u.role_id')
            ->where('r.slug', 'siswa')
            ->where('u.deleted_at IS NULL')
            ->countAllResults();

        $totalGuru = $db->table('users u')
            ->join('roles r', 'r.id = u.role_id')
            ->where('r.slug', 'guru')
            ->where('u.deleted_at IS NULL')
            ->countAllResults();

        $totalKelas = $db->table('kelas')->where('deleted_at IS NULL')->countAllResults();
        $totalMapel = $db->table('mata_pelajaran')->countAllResults();

        // Nilai summary per kelas
        $nilaiSummary = $db->table('nilai')
            ->select('kelas.nama_kelas, mata_pelajaran.nama_mapel, AVG(nilai.nilai_akhir) as rata_rata, COUNT(nilai.id) as jumlah_siswa')
            ->join('kelas', 'kelas.id = nilai.kelas_id', 'left')
            ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
            ->groupBy('nilai.kelas_id')
            ->orderBy('rata_rata', 'DESC')
            ->get()->getResultArray();

        // Absensi summary (last 7 sessions)
        $absensiRecent = $db->table('absensi a')
            ->select('a.*, kelas.nama_kelas, users.nama_lengkap as nama_guru')
            ->join('kelas', 'kelas.id = a.kelas_id', 'left')
            ->join('users', 'users.id = a.guru_id', 'left')
            ->where('a.status', 'selesai')
            ->orderBy('a.created_at', 'DESC')
            ->limit(7)
            ->get()->getResultArray();

        // Ujian summary
        $ujianSummary = $db->table('hasil_ujian hu')
            ->select('ujian.judul, AVG(hu.nilai) as rata_rata, COUNT(hu.id) as peserta, SUM(hu.lulus) as lulus')
            ->join('ujian', 'ujian.id = hu.ujian_id')
            ->where('hu.status', 'selesai')
            ->groupBy('hu.ujian_id')
            ->orderBy('hu.created_at', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('laporan/index', [
            'title'         => 'Laporan',
            'page_title'    => 'Laporan & Rekap',
            'totalSiswa'    => $totalSiswa,
            'totalGuru'     => $totalGuru,
            'totalKelas'    => $totalKelas,
            'totalMapel'    => $totalMapel,
            'nilaiSummary'  => $nilaiSummary,
            'absensiRecent' => $absensiRecent,
            'ujianSummary'  => $ujianSummary,
        ]);
    }

    // =========================================================
    // LAPORAN NILAI per kelas
    // =========================================================
    public function nilai()
    {
        $role    = session()->get('role_slug');
        $userId  = session()->get('user_id');
        $kelasId = $this->request->getGet('kelas_id');

        $builder = $this->kelasModel->withDetail()->where('kelas.deleted_at IS NULL');
        if ($role === 'guru') {
            $builder->where('kelas.guru_id', $userId);
        }
        $kelasList = $builder->findAll();

        $nilaiList = [];
        $kelas     = null;
        if ($kelasId) {
            $kelas     = $this->kelasModel->withDetail()->where('kelas.id', $kelasId)->first();
            $nilaiList = $this->nilaiModel->getByKelas($kelasId);
        }

        return view('laporan/nilai', [
            'title'      => 'Laporan Nilai',
            'page_title' => 'Laporan - Nilai',
            'kelasList'  => $kelasList,
            'nilaiList'  => $nilaiList,
            'kelas'      => $kelas,
            'kelasId'    => $kelasId,
        ]);
    }

    // =========================================================
    // LAPORAN ABSENSI
    // =========================================================
    public function absensi()
    {
        $role    = session()->get('role_slug');
        $userId  = session()->get('user_id');
        $kelasId = $this->request->getGet('kelas_id');
        $bulan   = $this->request->getGet('bulan') ?? date('m');
        $tahun   = $this->request->getGet('tahun') ?? date('Y');

        $builder = $this->kelasModel->withDetail()->where('kelas.deleted_at IS NULL');
        if ($role === 'guru') {
            $builder->where('kelas.guru_id', $userId);
        }
        $kelasList = $builder->findAll();

        $rekapAbsensi = [];
        $siswaList    = [];
        $kelas        = null;

        if ($kelasId) {
            $kelas = $this->kelasModel->withDetail()->where('kelas.id', $kelasId)->first();
            $rekapAbsensi = $this->absensiModel->getRekapBulanan($kelasId, (int)$bulan, (int)$tahun);

            $kelasSiswaModel = new KelasSiswaModel();
            $siswaList = $kelasSiswaModel
                ->select('users.id, users.nama_lengkap, users.nis_nip')
                ->join('users', 'users.id = kelas_siswa.siswa_id')
                ->where('kelas_siswa.kelas_id', $kelasId)
                ->findAll();
        }

        return view('laporan/absensi', [
            'title'        => 'Laporan Absensi',
            'page_title'   => 'Laporan - Absensi',
            'kelasList'    => $kelasList,
            'rekapAbsensi' => $rekapAbsensi,
            'siswaList'    => $siswaList,
            'kelas'        => $kelas,
            'kelasId'      => $kelasId,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
        ]);
    }

    // =========================================================
    // LAPORAN GURU
    // =========================================================
    public function guru()
    {
        $db       = \Config\Database::connect();
        $guruList = $db->table('users u')
            ->select('u.id, u.nama_lengkap, u.nis_nip, u.email, u.foto, COUNT(DISTINCT k.id) as jml_kelas, COUNT(DISTINCT t.id) as jml_tugas, COUNT(DISTINCT uj.id) as jml_ujian')
            ->join('roles r', 'r.id = u.role_id')
            ->join('kelas k', 'k.guru_id = u.id AND k.deleted_at IS NULL', 'left')
            ->join('tugas t', 't.guru_id = u.id AND t.deleted_at IS NULL', 'left')
            ->join('ujian uj', 'uj.guru_id = u.id AND uj.deleted_at IS NULL', 'left')
            ->where('r.slug', 'guru')
            ->where('u.deleted_at IS NULL')
            ->groupBy('u.id')
            ->get()->getResultArray();

        return view('laporan/guru', [
            'title'      => 'Laporan Guru',
            'page_title' => 'Laporan - Data Guru',
            'guruList'   => $guruList,
        ]);
    }

    // =========================================================
    // LAPORAN SISWA
    // =========================================================
    public function siswa()
    {
        $kelasId  = $this->request->getGet('kelas_id');
        $kelasList = $this->kelasModel->withDetail()->where('kelas.deleted_at IS NULL')->findAll();
        $siswaList = [];
        $kelas     = null;

        if ($kelasId) {
            $kelas     = $this->kelasModel->withDetail()->where('kelas.id', $kelasId)->first();
            $kelasSiswaModel = new KelasSiswaModel();
            $siswaList = $kelasSiswaModel
                ->select('users.id, users.nama_lengkap, users.nis_nip, users.email, users.foto, users.jenis_kelamin')
                ->join('users', 'users.id = kelas_siswa.siswa_id')
                ->where('kelas_siswa.kelas_id', $kelasId)
                ->findAll();
        }

        return view('laporan/siswa', [
            'title'      => 'Laporan Siswa',
            'page_title' => 'Laporan - Data Siswa',
            'kelasList'  => $kelasList,
            'siswaList'  => $siswaList,
            'kelas'      => $kelas,
            'kelasId'    => $kelasId,
        ]);
    }

    // =========================================================
    // LAPORAN KELAS
    // =========================================================
    public function kelas()
    {
        $db = \Config\Database::connect();
        $kelasList = $db->table('kelas k')
            ->select('k.*, mata_pelajaran.nama_mapel, users.nama_lengkap as nama_guru, COUNT(ks.siswa_id) as jml_siswa')
            ->join('mata_pelajaran', 'mata_pelajaran.id = k.mapel_id', 'left')
            ->join('users', 'users.id = k.guru_id', 'left')
            ->join('kelas_siswa ks', 'ks.kelas_id = k.id', 'left')
            ->where('k.deleted_at IS NULL')
            ->groupBy('k.id')
            ->orderBy('k.nama_kelas', 'ASC')
            ->get()->getResultArray();

        return view('laporan/kelas', [
            'title'      => 'Laporan Kelas',
            'page_title' => 'Laporan - Data Kelas',
            'kelasList'  => $kelasList,
        ]);
    }

    // =========================================================
    // EXPORT CSV
    // =========================================================
    public function export(string $jenis, string $kelasId)
    {
        if ($jenis === 'nilai') {
            $nilaiList = $this->nilaiModel->getByKelas((int)$kelasId);
            $kelas     = $this->kelasModel->withDetail()->where('kelas.id', $kelasId)->first();
            $filename  = 'laporan_nilai_' . date('Ymd') . '.csv';

            header('Content-Type: text/csv; charset=UTF-8');
            header("Content-Disposition: attachment; filename=\"{$filename}\"");
            $out = fopen('php://output', 'w');
            fputs($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'NIS', 'Nama', 'Tugas', 'Kuis', 'UTS', 'UAS', 'Nilai Akhir', 'Grade', 'Ranking'], ';');
            $no = 1;
            foreach ($nilaiList as $n) {
                fputcsv($out, [
                    $no++,
                    $n['nis_nip'] ?? '-',
                    $n['nama_lengkap'] ?? '-',
                    $n['nilai_tugas'] ?? 0,
                    $n['nilai_kuis'] ?? 0,
                    $n['nilai_uts'] ?? 0,
                    $n['nilai_uas'] ?? 0,
                    $n['nilai_akhir'] ?? 0,
                    $n['grade'] ?? '-',
                    $n['ranking'] ?? '-',
                ], ';');
            }
            fclose($out);
            exit;
        }

        return redirect()->to('/laporan')->with('error', 'Jenis ekspor tidak dikenali.');
    }
}
