<?php

namespace App\Controllers;

use App\Models\UjianModel;
use App\Models\SoalModel;
use App\Models\KelasModel;
use App\Models\MataPelajaranModel;
use App\Models\NotifikasiModel;
use App\Models\UjianResultModel;

// We'll use fully qualified class names since UjianResultModel.php has two classes
class Ujian extends BaseController
{
    protected UjianModel $ujianModel;
    protected SoalModel $soalModel;
    protected KelasModel $kelasModel;
    protected MataPelajaranModel $mapelModel;
    protected NotifikasiModel $notifModel;

    public function __construct()
    {
        $this->ujianModel = new UjianModel();
        $this->soalModel  = new SoalModel();
        $this->kelasModel = new KelasModel();
        $this->mapelModel = new MataPelajaranModel();
        $this->notifModel = new NotifikasiModel();
    }

    private function getHasilModel(): \App\Models\HasilUjianModel
    {
        return new \App\Models\HasilUjianModel();
    }

    private function getJawabanModel(): \App\Models\JawabanUjianModel
    {
        return new \App\Models\JawabanUjianModel();
    }

    // =========================================================
    // INDEX - list ujian
    // =========================================================
    public function index()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        if ($role === 'siswa') {
            $ujianList = $this->ujianModel->getAktifBySiswa($userId);
            // Also get completed exams
            $hasilModel = $this->getHasilModel();
            $hasilList  = $hasilModel->select('hasil_ujian.*, ujian.judul, ujian.passing_grade, mata_pelajaran.nama_mapel')
                                     ->join('ujian', 'ujian.id = hasil_ujian.ujian_id')
                                     ->join('kelas', 'kelas.id = ujian.kelas_id', 'left')
                                     ->join('mata_pelajaran', 'mata_pelajaran.id = kelas.mapel_id', 'left')
                                     ->where('hasil_ujian.siswa_id', $userId)
                                     ->where('hasil_ujian.status', 'selesai')
                                     ->orderBy('hasil_ujian.created_at', 'DESC')
                                     ->findAll();
        } else {
            // Guru / Admin
            $builder = $this->ujianModel->withDetail()->where('ujian.deleted_at IS NULL');
            if ($role === 'guru') {
                $builder->where('ujian.guru_id', $userId);
            }
            $ujianList = $builder->orderBy('ujian.created_at', 'DESC')->findAll();
            $hasilList = [];
        }

        return view('ujian/index', [
            'title'      => 'Manajemen Ujian',
            'page_title' => 'Ujian CBT',
            'ujianList'  => $ujianList,
            'hasilList'  => $hasilList ?? [],
            'role'       => $role,
        ]);
    }

    // =========================================================
    // CREATE
    // =========================================================
    public function create()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        $kelasList = ($role === 'admin')
            ? $this->kelasModel->withDetail()->findAll()
            : $this->kelasModel->withDetail()->where('kelas.guru_id', $userId)->findAll();

        return view('ujian/create', [
            'title'      => 'Buat Ujian',
            'page_title' => 'Ujian CBT - Buat Ujian',
            'kelasList'  => $kelasList,
        ]);
    }

    public function store()
    {
        $userId = session()->get('user_id');
        $rules  = [
            'judul'          => 'required|min_length[3]',
            'kelas_id'       => 'required|integer',
            'jenis'          => 'required|in_list[ulangan,kuis,uts,uas]',
            'durasi_menit'   => 'required|integer|greater_than[0]',
            'waktu_mulai'    => 'required',
            'waktu_selesai'  => 'required',
            'passing_grade'  => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $data = [
            'kelas_id'         => $this->request->getPost('kelas_id'),
            'guru_id'          => $userId,
            'judul'            => $this->request->getPost('judul'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'jenis'            => $this->request->getPost('jenis'),
            'durasi_menit'     => $this->request->getPost('durasi_menit'),
            'waktu_mulai'      => $this->request->getPost('waktu_mulai'),
            'waktu_selesai'    => $this->request->getPost('waktu_selesai'),
            'acak_soal'        => $this->request->getPost('acak_soal') ? 1 : 0,
            'acak_jawaban'     => $this->request->getPost('acak_jawaban') ? 1 : 0,
            'nilai_max'        => $this->request->getPost('nilai_max') ?? 100,
            'passing_grade'    => $this->request->getPost('passing_grade'),
            'tampilkan_hasil'  => $this->request->getPost('tampilkan_hasil') ? 1 : 0,
            'status'           => 'draft',
        ];

        $ujianId = $this->ujianModel->insert($data, true);
        return redirect()->to("/ujian/soal/{$ujianId}")->with('success', 'Ujian berhasil dibuat. Sekarang tambahkan soal.');
    }

    // =========================================================
    // EDIT & UPDATE
    // =========================================================
    public function edit(int $id)
    {
        $ujian = $this->ujianModel->find($id);
        if (!$ujian) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        if ($role !== 'admin' && $ujian['guru_id'] != $userId) {
            return redirect()->to('/ujian')->with('error', 'Anda tidak memiliki akses.');
        }

        $kelasList = ($role === 'admin')
            ? $this->kelasModel->withDetail()->findAll()
            : $this->kelasModel->withDetail()->where('kelas.guru_id', $userId)->findAll();

        return view('ujian/edit', [
            'title'      => 'Edit Ujian',
            'page_title' => 'Ujian CBT - Edit',
            'ujian'      => $ujian,
            'kelasList'  => $kelasList,
        ]);
    }

    public function update(int $id)
    {
        $ujian = $this->ujianModel->find($id);
        if (!$ujian) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak ditemukan.');
        }

        $data = [
            'judul'            => $this->request->getPost('judul'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'kelas_id'         => $this->request->getPost('kelas_id'),
            'jenis'            => $this->request->getPost('jenis'),
            'durasi_menit'     => $this->request->getPost('durasi_menit'),
            'waktu_mulai'      => $this->request->getPost('waktu_mulai'),
            'waktu_selesai'    => $this->request->getPost('waktu_selesai'),
            'acak_soal'        => $this->request->getPost('acak_soal') ? 1 : 0,
            'acak_jawaban'     => $this->request->getPost('acak_jawaban') ? 1 : 0,
            'nilai_max'        => $this->request->getPost('nilai_max') ?? 100,
            'passing_grade'    => $this->request->getPost('passing_grade'),
            'tampilkan_hasil'  => $this->request->getPost('tampilkan_hasil') ? 1 : 0,
            'status'           => $this->request->getPost('status'),
        ];

        $this->ujianModel->update($id, $data);
        return redirect()->to("/ujian/detail/{$id}")->with('success', 'Ujian berhasil diperbarui.');
    }

    // =========================================================
    // DELETE
    // =========================================================
    public function delete(int $id)
    {
        $ujian = $this->ujianModel->find($id);
        if (!$ujian) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak ditemukan.');
        }
        $this->ujianModel->delete($id);
        return redirect()->to('/ujian')->with('success', 'Ujian berhasil dihapus.');
    }

    // =========================================================
    // DETAIL
    // =========================================================
    public function detail(int $id)
    {
        $ujian = $this->ujianModel->withDetail()->where('ujian.id', $id)->first();
        if (!$ujian) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak ditemukan.');
        }

        $soalList   = $this->soalModel->getByUjian($id);
        $hasilModel = $this->getHasilModel();
        $hasilList  = $hasilModel->getByUjian($id);

        return view('ujian/detail', [
            'title'      => 'Detail Ujian',
            'page_title' => 'Ujian CBT - Detail',
            'ujian'      => $ujian,
            'soalList'   => $soalList,
            'hasilList'  => $hasilList,
        ]);
    }

    // =========================================================
    // SOAL MANAGEMENT
    // =========================================================
    public function soal(int $ujianId)
    {
        $ujian = $this->ujianModel->withDetail()->where('ujian.id', $ujianId)->first();
        if (!$ujian) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        if ($role !== 'admin' && $ujian['guru_id'] != $userId) {
            return redirect()->to('/ujian')->with('error', 'Anda tidak memiliki akses.');
        }

        $soalList  = $this->soalModel->getByUjian($ujianId);
        $bankSoal  = $this->soalModel->getBankSoal($userId);
        $mapelList = $this->mapelModel->findAll();

        return view('ujian/soal', [
            'title'      => 'Kelola Soal Ujian',
            'page_title' => 'Ujian CBT - Kelola Soal',
            'ujian'      => $ujian,
            'soalList'   => $soalList,
            'bankSoal'   => $bankSoal,
            'mapelList'  => $mapelList,
        ]);
    }

    public function storeSoal(int $ujianId)
    {
        $ujian = $this->ujianModel->find($ujianId);
        if (!$ujian) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak ditemukan.');
        }

        $jenis = $this->request->getPost('jenis');
        $data  = [
            'ujian_id'    => $ujianId,
            'mapel_id'    => $ujian['kelas_id'], // Will be refined via kelas->mapel
            'guru_id'     => session()->get('user_id'),
            'pertanyaan'  => $this->request->getPost('pertanyaan'),
            'jenis'       => $jenis,
            'bobot'       => $this->request->getPost('bobot') ?: 1,
            'kategori'    => $this->request->getPost('kategori'),
            'pembahasan'  => $this->request->getPost('pembahasan'),
            'is_bank_soal' => $this->request->getPost('tambah_ke_bank') ? 1 : 0,
            'urutan'      => $this->ujianModel->countSoal($ujianId) + 1,
        ];

        if ($jenis === 'pilihan_ganda') {
            $data['pilihan_a']     = $this->request->getPost('pilihan_a');
            $data['pilihan_b']     = $this->request->getPost('pilihan_b');
            $data['pilihan_c']     = $this->request->getPost('pilihan_c');
            $data['pilihan_d']     = $this->request->getPost('pilihan_d');
            $data['pilihan_e']     = $this->request->getPost('pilihan_e');
            $data['jawaban_benar'] = $this->request->getPost('jawaban_benar');
        }

        $this->soalModel->insert($data);
        return redirect()->to("/ujian/soal/{$ujianId}")->with('success', 'Soal berhasil ditambahkan.');
    }

    public function deleteSoal(int $soalId)
    {
        $soal = $this->soalModel->find($soalId);
        if (!$soal) {
            return redirect()->back()->with('error', 'Soal tidak ditemukan.');
        }
        $ujianId = $soal['ujian_id'];
        $this->soalModel->delete($soalId);
        return redirect()->to("/ujian/soal/{$ujianId}")->with('success', 'Soal berhasil dihapus.');
    }

    // =========================================================
    // MULAI UJIAN (Siswa)
    // =========================================================
    public function mulai(int $ujianId)
    {
        $siswaId    = session()->get('user_id');
        $now        = date('Y-m-d H:i:s');
        $ujian      = $this->ujianModel->find($ujianId);

        if (!$ujian || $ujian['status'] !== 'aktif') {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak tersedia atau belum aktif.');
        }

        if ($ujian['waktu_mulai'] > $now || $ujian['waktu_selesai'] < $now) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak dalam periode waktu yang valid.');
        }

        $hasilModel = $this->getHasilModel();
        $hasil      = $hasilModel->getBySiswaUjian($siswaId, $ujianId);

        if ($hasil && $hasil['status'] === 'selesai') {
            return redirect()->to("/ujian/hasil/{$ujianId}")->with('error', 'Anda sudah mengerjakan ujian ini.');
        }

        // Start if not yet started
        if (!$hasil) {
            $hasilModel->insert([
                'ujian_id'    => $ujianId,
                'siswa_id'    => $siswaId,
                'waktu_mulai' => $now,
                'status'      => 'berlangsung',
            ]);
        }

        $soalList    = $this->soalModel->getByUjian($ujianId, (bool)$ujian['acak_soal']);
        $jawabanModel = $this->getJawabanModel();
        $jawabanList  = $jawabanModel->getBySiswaUjian($siswaId, $ujianId);

        $jawabanMap = [];
        foreach ($jawabanList as $j) {
            $jawabanMap[$j['soal_id']] = $j['jawaban'];
        }

        // Calculate time remaining
        $hasilTerbaru = $hasilModel->getBySiswaUjian($siswaId, $ujianId);
        $waktuMulai   = strtotime($hasilTerbaru['waktu_mulai']);
        $durasiDetik  = $ujian['durasi_menit'] * 60;
        $sisaDetik    = max(0, ($waktuMulai + $durasiDetik) - time());

        return view('ujian/mulai', [
            'title'       => 'Ujian: ' . $ujian['judul'],
            'page_title'  => 'Mengerjakan Ujian',
            'ujian'       => $ujian,
            'soalList'    => $soalList,
            'jawabanMap'  => $jawabanMap,
            'sisaDetik'   => $sisaDetik,
        ]);
    }

    public function jawab(int $ujianId)
    {
        $siswaId      = session()->get('user_id');
        $soalId       = $this->request->getPost('soal_id');
        $jawaban      = $this->request->getPost('jawaban');
        $jawabanModel = $this->getJawabanModel();

        // Check existing answer
        $existing = $jawabanModel->getJawabanSiswa($siswaId, $ujianId, $soalId);

        if ($existing) {
            $jawabanModel->update($existing['id'], ['jawaban' => $jawaban]);
        } else {
            $jawabanModel->insert([
                'ujian_id' => $ujianId,
                'siswa_id' => $siswaId,
                'soal_id'  => $soalId,
                'jawaban'  => $jawaban,
            ]);
        }

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function selesai(int $ujianId)
    {
        $siswaId    = session()->get('user_id');
        $hasilModel = $this->getHasilModel();
        $hasil      = $hasilModel->getBySiswaUjian($siswaId, $ujianId);

        if (!$hasil || $hasil['status'] === 'selesai') {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak valid atau sudah selesai.');
        }

        $ujian    = $this->ujianModel->find($ujianId);
        $soalList = $this->soalModel->getByUjian($ujianId);
        $nilai    = $hasilModel->hitungNilai($ujianId, $siswaId, $soalList);
        $lulus    = $nilai >= $ujian['passing_grade'] ? 1 : 0;

        $hasilModel->update($hasil['id'], [
            'waktu_selesai' => date('Y-m-d H:i:s'),
            'lulus'         => $lulus,
            'status'        => 'selesai',
        ]);

        // Notif untuk siswa
        $this->notifModel->kirim(
            $siswaId,
            'Ujian Selesai',
            "Ujian '{$ujian['judul']}' telah selesai. Nilai: {$nilai}",
            "/ujian/hasil/{$ujianId}"
        );

        return redirect()->to("/ujian/hasil/{$ujianId}")->with('success', 'Ujian berhasil diselesaikan!');
    }

    // =========================================================
    // HASIL
    // =========================================================
    public function hasil(int $ujianId)
    {
        $role    = session()->get('role_slug');
        $userId  = session()->get('user_id');
        $ujian   = $this->ujianModel->withDetail()->where('ujian.id', $ujianId)->first();

        if (!$ujian) {
            return redirect()->to('/ujian')->with('error', 'Ujian tidak ditemukan.');
        }

        $hasilModel = $this->getHasilModel();

        if ($role === 'siswa') {
            $hasil = $hasilModel->getBySiswaUjian($userId, $ujianId);
            if (!$hasil) {
                return redirect()->to('/ujian')->with('error', 'Anda belum mengerjakan ujian ini.');
            }
            return view('ujian/hasil_siswa', [
                'title'      => 'Hasil Ujian',
                'page_title' => 'Hasil Ujian',
                'ujian'      => $ujian,
                'hasil'      => $hasil,
            ]);
        } else {
            $hasilList = $hasilModel->getByUjian($ujianId);
            return view('ujian/hasil', [
                'title'      => 'Hasil Ujian',
                'page_title' => 'Ujian CBT - Hasil',
                'ujian'      => $ujian,
                'hasilList'  => $hasilList,
            ]);
        }
    }

    public function hasilDetail(int $hasilId)
    {
        $hasilModel   = $this->getHasilModel();
        $jawabanModel = $this->getJawabanModel();
        $hasil        = $hasilModel->select('hasil_ujian.*, users.nama_lengkap, ujian.judul, ujian.passing_grade, ujian.tampilkan_hasil, ujian.durasi_menit')
                                   ->join('users', 'users.id = hasil_ujian.siswa_id')
                                   ->join('ujian', 'ujian.id = hasil_ujian.ujian_id')
                                   ->where('hasil_ujian.id', $hasilId)
                                   ->first();

        if (!$hasil) {
            return redirect()->to('/ujian')->with('error', 'Data hasil tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        // Siswa only sees own results
        if ($role === 'siswa' && $hasil['siswa_id'] != $userId) {
            return redirect()->to('/ujian')->with('error', 'Anda tidak memiliki akses.');
        }

        $soalList   = $this->soalModel->getByUjian($hasil['ujian_id']);
        $jawabanList = $jawabanModel->getBySiswaUjian($hasil['siswa_id'], $hasil['ujian_id']);

        $jawabanMap = [];
        foreach ($jawabanList as $j) {
            $jawabanMap[$j['soal_id']] = $j['jawaban'];
        }

        return view('ujian/hasil_detail', [
            'title'      => 'Review Jawaban',
            'page_title' => 'Review Jawaban Ujian',
            'hasil'      => $hasil,
            'soalList'   => $soalList,
            'jawabanMap' => $jawabanMap,
        ]);
    }
}
