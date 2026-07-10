<?php

namespace App\Controllers;

use App\Models\MateriModel;
use App\Models\KelasModel;
use App\Models\LogAktivitasModel;
use App\Models\NotifikasiModel;

class Materi extends BaseController
{
    protected $materiModel;
    protected $kelasModel;
    protected $logModel;
    protected $notifModel;

    public function __construct()
    {
        $this->materiModel = new MateriModel();
        $this->kelasModel  = new KelasModel();
        $this->logModel    = new LogAktivitasModel();
        $this->notifModel  = new NotifikasiModel();
    }

    public function index()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        $kelasFilter = $this->request->getGet('kelas_id');

        if ($role === 'guru') {
            $kelas = $this->kelasModel->getByGuru($userId);
            
            $builder = $this->materiModel->withDetail()->where('materi.guru_id', $userId)->where('materi.deleted_at IS NULL');
            if ($kelasFilter) {
                $builder->where('materi.kelas_id', $kelasFilter);
            }
            $materi = $builder->orderBy('materi.created_at', 'DESC')->findAll();
        } else {
            // Siswa
            $kelas = $this->kelasModel->getBySiswa($userId);
            
            $materi = [];
            if ($kelasFilter) {
                // Verify student is enrolled
                $kelasSiswaModel = new \App\Models\KelasSiswaModel();
                if ($kelasSiswaModel->isEnrolled($kelasFilter, $userId)) {
                    $materi = $this->materiModel->getByKelas($kelasFilter);
                } else {
                    return redirect()->to('/materi')->with('error', 'Akses ditolak.');
                }
            } else if (!empty($kelas)) {
                // Default show first class
                $firstKelasId = $kelas[0]['id'];
                $materi = $this->materiModel->getByKelas($firstKelasId);
                $kelasFilter = $firstKelasId;
            }
        }

        $data = [
            'page_title'   => 'Materi Pembelajaran',
            'kelas'        => $kelas,
            'materi'       => $materi,
            'kelas_filter' => $kelasFilter,
        ];

        return view('materi/index', $data);
    }

    public function create()
    {
        if (session()->get('role_slug') !== 'guru') {
            return redirect()->to('/materi')->with('error', 'Akses ditolak.');
        }

        $data = [
            'page_title' => 'Unggah Materi Baru',
            'kelas'      => $this->kelasModel->getByGuru(session()->get('user_id')),
        ];

        return view('materi/create', $data);
    }

    public function store()
    {
        if (session()->get('role_slug') !== 'guru') {
            return redirect()->to('/materi')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'kelas_id'  => 'required|is_not_unique[kelas.id]',
            'judul'     => 'required|min_length[3]|max_length[200]',
            'jenis'     => 'required|in_list[pdf,docx,ppt,video,youtube,link]',
            'status'    => 'required|in_list[aktif,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: pastikan data lengkap.');
        }

        $jenis    = $this->request->getPost('jenis');
        $fileName = null;
        $url      = $this->request->getPost('url');

        // Handle File upload if not youtube/link
        if (in_array($jenis, ['pdf', 'docx', 'ppt', 'video'])) {
            $file = $this->request->getFile('file_materi');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Max file size 20MB
                if ($file->getSizeByUnit('mb') > 20) {
                    return redirect()->back()->withInput()->with('error', 'Ukuran file maksimal adalah 20MB.');
                }

                $fileName   = $file->getRandomName();
                $uploadPath = ROOTPATH . 'public/uploads/materi';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $file->move($uploadPath, $fileName);
            } else {
                return redirect()->back()->withInput()->with('error', 'File materi wajib diunggah.');
            }
        }

        $insertData = [
            'kelas_id'   => $this->request->getPost('kelas_id'),
            'guru_id'    => session()->get('user_id'),
            'judul'      => $this->request->getPost('judul'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'jenis'      => $jenis,
            'file_path'  => $fileName,
            'url'        => $url,
            'urutan'     => (int)$this->request->getPost('urutan') ?: 0,
            'status'     => $this->request->getPost('status'),
        ];

        $this->materiModel->insert($insertData);
        $materiId = $this->materiModel->getInsertID();

        // Logging
        $this->logModel->catat(session()->get('user_id'), 'Tambah Materi', 'Materi', 'Guru mengunggah materi baru ID: ' . $materiId);

        // Send notifications to all students in the class
        if ($insertData['status'] === 'aktif') {
            $kelasSiswaModel = new \App\Models\KelasSiswaModel();
            $students = $kelasSiswaModel->getSiswaByKelas($insertData['kelas_id']);
            foreach ($students as $student) {
                $this->notifModel->kirim(
                    $student['siswa_id'],
                    'Materi Baru Tersedia',
                    'Guru mengunggah materi baru: "' . $insertData['judul'] . '"',
                    'materi',
                    '/materi/detail/' . $materiId,
                    $materiId
                );
            }
        }

        return redirect()->to('/materi?kelas_id=' . $insertData['kelas_id'])->with('success', 'Materi berhasil diunggah.');
    }

    public function edit($id)
    {
        $materi = $this->materiModel->find($id);
        if (!$materi || (int)$materi['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/materi')->with('error', 'Materi tidak ditemukan atau akses ditolak.');
        }

        $data = [
            'page_title' => 'Edit Materi',
            'materi'     => $materi,
            'kelas'      => $this->kelasModel->getByGuru(session()->get('user_id')),
        ];

        return view('materi/edit', $data);
    }

    public function update($id)
    {
        $materi = $this->materiModel->find($id);
        if (!$materi || (int)$materi['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/materi')->with('error', 'Materi tidak ditemukan atau akses ditolak.');
        }

        $rules = [
            'kelas_id'  => 'required|is_not_unique[kelas.id]',
            'judul'     => 'required|min_length[3]|max_length[200]',
            'jenis'     => 'required|in_list[pdf,docx,ppt,video,youtube,link]',
            'status'    => 'required|in_list[aktif,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal.');
        }

        $jenis    = $this->request->getPost('jenis');
        $fileName = $materi['file_path'];
        $url      = $this->request->getPost('url');

        // Handle File upload if provided
        if (in_array($jenis, ['pdf', 'docx', 'ppt', 'video'])) {
            $file = $this->request->getFile('file_materi');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if ($file->getSizeByUnit('mb') > 20) {
                    return redirect()->back()->withInput()->with('error', 'Ukuran file maksimal adalah 20MB.');
                }

                $fileName   = $file->getRandomName();
                $uploadPath = ROOTPATH . 'public/uploads/materi';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $file->move($uploadPath, $fileName);

                // Delete old file
                if (!empty($materi['file_path']) && file_exists($uploadPath . '/' . $materi['file_path'])) {
                    unlink($uploadPath . '/' . $materi['file_path']);
                }
            }
        } else {
            // Clear file path if changed to external link
            $fileName = null;
        }

        $updateData = [
            'kelas_id'   => $this->request->getPost('kelas_id'),
            'judul'      => $this->request->getPost('judul'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'jenis'      => $jenis,
            'file_path'  => $fileName,
            'url'        => $url,
            'urutan'     => (int)$this->request->getPost('urutan') ?: 0,
            'status'     => $this->request->getPost('status'),
        ];

        $this->materiModel->update($id, $updateData);

        $this->logModel->catat(session()->get('user_id'), 'Update Materi', 'Materi', 'Guru memperbarui materi ID: ' . $id);

        return redirect()->to('/materi?kelas_id=' . $updateData['kelas_id'])->with('success', 'Materi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $materi = $this->materiModel->find($id);
        if (!$materi || (int)$materi['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/materi')->with('error', 'Materi tidak ditemukan atau akses ditolak.');
        }

        $this->materiModel->delete($id);

        $this->logModel->catat(session()->get('user_id'), 'Hapus Materi', 'Materi', 'Guru menghapus materi ID: ' . $id);

        return redirect()->back()->with('success', 'Materi berhasil dihapus.');
    }

    public function detail($id)
    {
        $materi = $this->materiModel->withDetail()->find($id);
        if (!$materi) {
            return redirect()->to('/materi')->with('error', 'Materi tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        // Access checks
        if ($role === 'siswa') {
            $kelasSiswaModel = new \App\Models\KelasSiswaModel();
            if (!$kelasSiswaModel->isEnrolled($materi['kelas_id'], $userId)) {
                return redirect()->to('/materi')->with('error', 'Akses ditolak.');
            }
        } else if ($role === 'guru') {
            if ((int)$materi['guru_id'] !== (int)$userId) {
                return redirect()->to('/materi')->with('error', 'Akses ditolak.');
            }
        }

        $data = [
            'page_title' => 'Detail Materi: ' . $materi['judul'],
            'materi'     => $materi,
        ];

        return view('materi/detail', $data);
    }

    public function download($id)
    {
        $materi = $this->materiModel->find($id);
        if (!$materi || empty($materi['file_path'])) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        // Access checks
        if ($role === 'siswa') {
            $kelasSiswaModel = new \App\Models\KelasSiswaModel();
            if (!$kelasSiswaModel->isEnrolled($materi['kelas_id'], $userId)) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }
        } else if ($role === 'guru') {
            if ((int)$materi['guru_id'] !== (int)$userId) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }
        }

        $filePath = ROOTPATH . 'public/uploads/materi/' . $materi['file_path'];
        if (file_exists($filePath)) {
            return $this->response->download($filePath, null);
        }

        return redirect()->back()->with('error', 'File fisik tidak ditemukan di server.');
    }
}
