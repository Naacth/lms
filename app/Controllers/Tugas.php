<?php

namespace App\Controllers;

use App\Models\TugasModel;
use App\Models\KelasModel;
use App\Models\PengumpulanTugasModel;
use App\Models\NotifikasiModel;
use App\Models\LogAktivitasModel;

class Tugas extends BaseController
{
    protected $tugasModel;
    protected $kelasModel;
    protected $pengumpulanModel;
    protected $notifModel;
    protected $logModel;

    public function __construct()
    {
        $this->tugasModel       = new TugasModel();
        $this->kelasModel       = new KelasModel();
        $this->pengumpulanModel = new PengumpulanTugasModel();
        $this->notifModel       = new NotifikasiModel();
        $this->logModel         = new LogAktivitasModel();
    }

    public function index()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        $kelasFilter = $this->request->getGet('kelas_id');

        if ($role === 'guru') {
            $kelas = $this->kelasModel->getByGuru($userId);
            
            $builder = $this->tugasModel->withDetail()->where('tugas.guru_id', $userId)->where('tugas.deleted_at IS NULL');
            if ($kelasFilter) {
                $builder->where('tugas.kelas_id', $kelasFilter);
            }
            $tugas = $builder->orderBy('tugas.deadline', 'ASC')->findAll();
        } else {
            // Siswa
            $kelas = $this->kelasModel->getBySiswa($userId);
            $tugas = $this->tugasModel->getAktifBySiswa($userId);
            
            if ($kelasFilter) {
                $tugas = array_filter($tugas, function($t) use ($kelasFilter) {
                    return (int)$t['kelas_id'] === (int)$kelasFilter;
                });
            }
        }

        $data = [
            'page_title'   => 'Tugas & PR',
            'kelas'        => $kelas,
            'tugas'        => $tugas,
            'kelas_filter' => $kelasFilter,
        ];

        return view('tugas/index', $data);
    }

    public function create()
    {
        if (session()->get('role_slug') !== 'guru') {
            return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
        }

        $data = [
            'page_title' => 'Buat Tugas Baru',
            'kelas'      => $this->kelasModel->getByGuru(session()->get('user_id')),
        ];

        return view('tugas/create', $data);
    }

    public function store()
    {
        if (session()->get('role_slug') !== 'guru') {
            return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'kelas_id'  => 'required|is_not_unique[kelas.id]',
            'judul'     => 'required|min_length[3]|max_length[200]',
            'deadline'  => 'required|valid_date[Y-m-d\TH:i]',
            'nilai_max' => 'required|integer|greater_than_equal_to[0]',
            'status'    => 'required|in_list[aktif,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: lengkapi semua isian.');
        }

        $fileName = null;
        $file = $this->request->getFile('file_lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($file->getSizeByUnit('mb') > 15) {
                return redirect()->back()->withInput()->with('error', 'Ukuran file lampiran maksimal adalah 15MB.');
            }
            $fileName   = $file->getRandomName();
            $uploadPath = ROOTPATH . 'public/uploads/tugas';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $fileName);
        }

        $insertData = [
            'kelas_id'      => $this->request->getPost('kelas_id'),
            'guru_id'       => session()->get('user_id'),
            'judul'         => $this->request->getPost('judul'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'file_lampiran' => $fileName,
            'deadline'      => str_replace('T', ' ', $this->request->getPost('deadline')) . ':00',
            'nilai_max'     => $this->request->getPost('nilai_max'),
            'status'        => $this->request->getPost('status'),
        ];

        $this->tugasModel->insert($insertData);
        $tugasId = $this->tugasModel->getInsertID();

        // Log
        $this->logModel->catat(session()->get('user_id'), 'Tambah Tugas', 'Tugas', 'Guru membuat tugas baru ID: ' . $tugasId);

        // Notify students
        if ($insertData['status'] === 'aktif') {
            $kelasSiswaModel = new \App\Models\KelasSiswaModel();
            $students = $kelasSiswaModel->getSiswaByKelas($insertData['kelas_id']);
            foreach ($students as $student) {
                $this->notifModel->kirim(
                    $student['siswa_id'],
                    'Tugas Baru Ditugaskan',
                    'Guru mempublikasikan tugas baru: "' . $insertData['judul'] . '"',
                    'tugas',
                    '/tugas/detail/' . $tugasId,
                    $tugasId
                );
            }
        }

        return redirect()->to('/tugas?kelas_id=' . $insertData['kelas_id'])->with('success', 'Tugas berhasil dibuat.');
    }

    public function edit($id)
    {
        $tugas = $this->tugasModel->find($id);
        if (!$tugas || (int)$tugas['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/tugas')->with('error', 'Tugas tidak ditemukan atau akses ditolak.');
        }

        $data = [
            'page_title' => 'Edit Tugas',
            'tugas'      => $tugas,
            'kelas'      => $this->kelasModel->getByGuru(session()->get('user_id')),
        ];

        return view('tugas/edit', $data);
    }

    public function update($id)
    {
        $tugas = $this->tugasModel->find($id);
        if (!$tugas || (int)$tugas['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/tugas')->with('error', 'Tugas tidak ditemukan atau akses ditolak.');
        }

        $rules = [
            'kelas_id'  => 'required|is_not_unique[kelas.id]',
            'judul'     => 'required|min_length[3]|max_length[200]',
            'deadline'  => 'required|valid_date[Y-m-d\TH:i]',
            'nilai_max' => 'required|integer|greater_than_equal_to[0]',
            'status'    => 'required|in_list[aktif,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal.');
        }

        $fileName = $tugas['file_lampiran'];
        $file = $this->request->getFile('file_lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($file->getSizeByUnit('mb') > 15) {
                return redirect()->back()->withInput()->with('error', 'Ukuran file lampiran maksimal adalah 15MB.');
            }
            $fileName   = $file->getRandomName();
            $uploadPath = ROOTPATH . 'public/uploads/tugas';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $fileName);

            // Delete old file
            if (!empty($tugas['file_lampiran']) && file_exists($uploadPath . '/' . $tugas['file_lampiran'])) {
                unlink($uploadPath . '/' . $tugas['file_lampiran']);
            }
        }

        $updateData = [
            'kelas_id'      => $this->request->getPost('kelas_id'),
            'judul'         => $this->request->getPost('judul'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'file_lampiran' => $fileName,
            'deadline'      => str_replace('T', ' ', $this->request->getPost('deadline')) . ':00',
            'nilai_max'     => $this->request->getPost('nilai_max'),
            'status'        => $this->request->getPost('status'),
        ];

        $this->tugasModel->update($id, $updateData);

        $this->logModel->catat(session()->get('user_id'), 'Update Tugas', 'Tugas', 'Guru memperbarui tugas ID: ' . $id);

        return redirect()->to('/tugas?kelas_id=' . $updateData['kelas_id'])->with('success', 'Tugas berhasil diperbarui.');
    }

    public function delete($id)
    {
        $tugas = $this->tugasModel->find($id);
        if (!$tugas || (int)$tugas['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/tugas')->with('error', 'Tugas tidak ditemukan atau akses ditolak.');
        }

        $this->tugasModel->delete($id);

        $this->logModel->catat(session()->get('user_id'), 'Hapus Tugas', 'Tugas', 'Guru menghapus tugas ID: ' . $id);

        return redirect()->back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function detail($id)
    {
        $tugas = $this->tugasModel->withDetail()->find($id);
        if (!$tugas) {
            return redirect()->to('/tugas')->with('error', 'Tugas tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        if ($role === 'siswa') {
            // Verify student in class
            $kelasSiswaModel = new \App\Models\KelasSiswaModel();
            if (!$kelasSiswaModel->isEnrolled($tugas['kelas_id'], $userId)) {
                return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
            }

            // Get submission by this student
            $submission = $this->pengumpulanModel->getBySiswaAndTugas($userId, $id);

            $data = [
                'page_title' => 'Detail Tugas: ' . $tugas['judul'],
                'tugas'      => $tugas,
                'submission' => $submission,
            ];

            return view('tugas/detail_siswa', $data);
        }

        if ($role === 'guru') {
            if ((int)$tugas['guru_id'] !== (int)$userId) {
                return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
            }

            // Get all students in the class
            $kelasSiswaModel = new \App\Models\KelasSiswaModel();
            $students = $kelasSiswaModel->getSiswaByKelas($tugas['kelas_id']);

            // Get all submissions for this assignment
            $submissionsRaw = $this->pengumpulanModel->getByTugas($id);
            $submissions = [];
            foreach ($submissionsRaw as $sub) {
                $submissions[$sub['siswa_id']] = $sub;
            }

            $data = [
                'page_title'  => 'Detail Penyerahan Tugas: ' . $tugas['judul'],
                'tugas'       => $tugas,
                'students'    => $students,
                'submissions' => $submissions,
            ];

            return view('tugas/detail_guru', $data);
        }

        return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
    }

    public function kumpulkan($id)
    {
        if (session()->get('role_slug') !== 'siswa') {
            return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
        }

        $tugas = $this->tugasModel->find($id);
        if (!$tugas || $tugas['status'] !== 'aktif') {
            return redirect()->to('/tugas')->with('error', 'Tugas tidak aktif.');
        }

        $userId = session()->get('user_id');

        $fileName = null;
        $file = $this->request->getFile('file_jawaban');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($file->getSizeByUnit('mb') > 15) {
                return redirect()->back()->with('error', 'Ukuran file jawaban maksimal adalah 15MB.');
            }
            $fileName   = $file->getRandomName();
            $uploadPath = ROOTPATH . 'public/uploads/submissions';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $fileName);
        }

        $now = date('Y-m-d H:i:s');
        $terlambat = ($now > $tugas['deadline']) ? 1 : 0;

        // Check if already submitted
        $existing = $this->pengumpulanModel->getBySiswaAndTugas($userId, $id);

        $submissionData = [
            'tugas_id'     => $id,
            'siswa_id'     => $userId,
            'file_jawaban' => $fileName ?: ($existing['file_jawaban'] ?? null),
            'link_jawaban' => $this->request->getPost('link_jawaban'),
            'catatan'      => $this->request->getPost('catatan'),
            'waktu_kumpul' => $now,
            'terlambat'    => $terlambat,
        ];

        if ($existing) {
            $this->pengumpulanModel->update($existing['id'], $submissionData);
        } else {
            $this->pengumpulanModel->insert($submissionData);
        }

        // Notify teacher
        $this->notifModel->kirim(
            $tugas['guru_id'],
            'Jawaban Tugas Dikumpulkan',
            'Siswa ' . session()->get('user_nama') . ' mengumpulkan tugas "' . $tugas['judul'] . '"',
            'tugas_kumpul',
            '/tugas/detail/' . $id,
            $id
        );

        $this->logModel->catat($userId, 'Kumpul Tugas', 'Tugas', 'Siswa menyerahkan tugas ID: ' . $id);

        return redirect()->back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function beriNilai($id)
    {
        if (session()->get('role_slug') !== 'guru') {
            return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
        }

        $submission = $this->pengumpulanModel->find($id);
        if (!$submission) {
            return redirect()->back()->with('error', 'Penyerahan tugas tidak ditemukan.');
        }

        $tugas = $this->tugasModel->find($submission['tugas_id']);
        if ((int)$tugas['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $nilai = $this->request->getPost('nilai');
        if ($nilai === null || $nilai === '') {
            return redirect()->back()->with('error', 'Nilai wajib diisi.');
        }

        if ((float)$nilai > (float)$tugas['nilai_max']) {
            return redirect()->back()->with('error', 'Nilai melebihi nilai maksimal (' . $tugas['nilai_max'] . ').');
        }

        $this->pengumpulanModel->update($id, [
            'nilai'         => $nilai,
            'komentar_guru' => $this->request->getPost('komentar_guru'),
            'dinilai_pada'  => date('Y-m-d H:i:s'),
        ]);

        // Notify student
        $this->notifModel->kirim(
            $submission['siswa_id'],
            'Tugas Telah Dinilai',
            'Jawaban tugas "' . $tugas['judul'] . '" Anda telah dinilai. Nilai: ' . $nilai,
            'tugas_nilai',
            '/tugas/detail/' . $tugas['id'],
            $tugas['id']
        );

        $this->logModel->catat(session()->get('user_id'), 'Beri Nilai Tugas', 'Tugas', "Guru memberi nilai {$nilai} untuk Submission ID {$id}");

        return redirect()->back()->with('success', 'Nilai berhasil disimpan.');
    }
}
