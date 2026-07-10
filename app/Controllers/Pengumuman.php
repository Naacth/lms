<?php

namespace App\Controllers;

use App\Models\PengumumanModel;
use App\Models\KelasModel;
use App\Models\NotifikasiModel;
use App\Models\KelasSiswaModel;
use App\Models\UserModel;

class Pengumuman extends BaseController
{
    protected PengumumanModel $pengumumanModel;
    protected KelasModel $kelasModel;
    protected NotifikasiModel $notifModel;

    public function __construct()
    {
        $this->pengumumanModel = new PengumumanModel();
        $this->kelasModel      = new KelasModel();
        $this->notifModel      = new NotifikasiModel();
    }

    // =========================================================
    // INDEX
    // =========================================================
    public function index()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        if ($role === 'siswa') {
            // Get kelas siswa
            $kelasSiswaModel = new KelasSiswaModel();
            $kelasRow        = $kelasSiswaModel->where('siswa_id', $userId)->first();
            $kelasId         = $kelasRow['kelas_id'] ?? null;
            $pengumumanList  = $this->pengumumanModel->getForUser($role, $kelasId);
        } elseif ($role === 'guru') {
            $pengumumanList = $this->pengumumanModel->withDetail()
                ->where('pengumuman.deleted_at IS NULL')
                ->where('pengumuman.user_id', $userId)
                ->orderBy('pengumuman.created_at', 'DESC')
                ->findAll();
        } else {
            // Admin sees all
            $pengumumanList = $this->pengumumanModel->withDetail()
                ->where('pengumuman.deleted_at IS NULL')
                ->orderBy('pengumuman.created_at', 'DESC')
                ->findAll();
        }

        return view('pengumuman/index', [
            'title'          => 'Pengumuman',
            'page_title'     => 'Pengumuman',
            'pengumumanList' => $pengumumanList,
            'role'           => $role,
        ]);
    }

    // =========================================================
    // CREATE
    // =========================================================
    public function create()
    {
        $role      = session()->get('role_slug');
        $userId    = session()->get('user_id');
        $kelasList = ($role === 'admin')
            ? $this->kelasModel->withDetail()->where('kelas.deleted_at IS NULL')->findAll()
            : $this->kelasModel->withDetail()->where('kelas.guru_id', $userId)->where('kelas.deleted_at IS NULL')->findAll();

        return view('pengumuman/create', [
            'title'      => 'Buat Pengumuman',
            'page_title' => 'Pengumuman - Buat',
            'kelasList'  => $kelasList,
        ]);
    }

    public function store()
    {
        $userId = session()->get('user_id');
        $rules  = [
            'judul'  => 'required|min_length[3]',
            'isi'    => 'required',
            'target' => 'required|in_list[semua,admin,guru,siswa,kelas]',
            'status' => 'required|in_list[aktif,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        // Handle file upload
        $fileNama = null;
        $file     = $this->request->getFile('file_lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileNama = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/pengumuman/', $fileNama);
        }

        $data = [
            'user_id'        => $userId,
            'judul'          => $this->request->getPost('judul'),
            'isi'            => $this->request->getPost('isi'),
            'target'         => $this->request->getPost('target'),
            'kelas_id'       => $this->request->getPost('kelas_id') ?: null,
            'file_lampiran'  => $fileNama,
            'tanggal_mulai'  => $this->request->getPost('tanggal_mulai') ?: null,
            'tanggal_akhir'  => $this->request->getPost('tanggal_akhir') ?: null,
            'status'         => $this->request->getPost('status'),
        ];

        $this->pengumumanModel->insert($data);

        // Kirim notifikasi ke target jika status aktif
        if ($data['status'] === 'aktif') {
            $this->_sendNotifPengumuman($data);
        }

        return redirect()->to('/pengumuman')->with('success', 'Pengumuman berhasil dibuat.');
    }

    private function _sendNotifPengumuman(array $data): void
    {
        $userModel = new UserModel();
        $judul     = $data['judul'];
        $target    = $data['target'];

        $users = [];
        if ($target === 'semua') {
            $users = $userModel->findAll();
        } elseif ($target === 'kelas' && $data['kelas_id']) {
            $kelasSiswaModel = new KelasSiswaModel();
            $siswaIds = $kelasSiswaModel->select('siswa_id')->where('kelas_id', $data['kelas_id'])->findAll();
            foreach ($siswaIds as $s) {
                $users[] = ['id' => $s['siswa_id']];
            }
        } else {
            // target = role slug
            $roleSlugUsers = $userModel->select('users.id')
                ->join('roles', 'roles.id = users.role_id')
                ->where('roles.slug', $target)
                ->findAll();
            $users = $roleSlugUsers;
        }

        foreach ($users as $u) {
            $uid = is_array($u) ? $u['id'] : $u->id;
            $this->notifModel->kirim($uid, 'Pengumuman Baru', $judul, '/pengumuman');
        }
    }

    // =========================================================
    // EDIT
    // =========================================================
    public function edit(int $id)
    {
        $pengumuman = $this->pengumumanModel->find($id);
        if (!$pengumuman) {
            return redirect()->to('/pengumuman')->with('error', 'Pengumuman tidak ditemukan.');
        }

        $role      = session()->get('role_slug');
        $userId    = session()->get('user_id');
        if ($role !== 'admin' && $pengumuman['user_id'] != $userId) {
            return redirect()->to('/pengumuman')->with('error', 'Anda tidak memiliki akses.');
        }

        $kelasList = ($role === 'admin')
            ? $this->kelasModel->withDetail()->where('kelas.deleted_at IS NULL')->findAll()
            : $this->kelasModel->withDetail()->where('kelas.guru_id', $userId)->where('kelas.deleted_at IS NULL')->findAll();

        return view('pengumuman/edit', [
            'title'      => 'Edit Pengumuman',
            'page_title' => 'Pengumuman - Edit',
            'pengumuman' => $pengumuman,
            'kelasList'  => $kelasList,
        ]);
    }

    public function update(int $id)
    {
        $pengumuman = $this->pengumumanModel->find($id);
        if (!$pengumuman) {
            return redirect()->to('/pengumuman')->with('error', 'Pengumuman tidak ditemukan.');
        }

        $fileNama = $pengumuman['file_lampiran'];
        $file     = $this->request->getFile('file_lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old
            if ($fileNama && file_exists(ROOTPATH . "public/uploads/pengumuman/{$fileNama}")) {
                unlink(ROOTPATH . "public/uploads/pengumuman/{$fileNama}");
            }
            $fileNama = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/pengumuman/', $fileNama);
        }

        $data = [
            'judul'         => $this->request->getPost('judul'),
            'isi'           => $this->request->getPost('isi'),
            'target'        => $this->request->getPost('target'),
            'kelas_id'      => $this->request->getPost('kelas_id') ?: null,
            'file_lampiran' => $fileNama,
            'tanggal_mulai' => $this->request->getPost('tanggal_mulai') ?: null,
            'tanggal_akhir' => $this->request->getPost('tanggal_akhir') ?: null,
            'status'        => $this->request->getPost('status'),
        ];

        $this->pengumumanModel->update($id, $data);
        return redirect()->to('/pengumuman')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    // =========================================================
    // DELETE
    // =========================================================
    public function delete(int $id)
    {
        $this->pengumumanModel->delete($id);
        return redirect()->to('/pengumuman')->with('success', 'Pengumuman berhasil dihapus.');
    }

    // =========================================================
    // DETAIL
    // =========================================================
    public function detail(int $id)
    {
        $pengumuman = $this->pengumumanModel->withDetail()->where('pengumuman.id', $id)->first();
        if (!$pengumuman) {
            return redirect()->to('/pengumuman')->with('error', 'Pengumuman tidak ditemukan.');
        }

        return view('pengumuman/detail', [
            'title'      => $pengumuman['judul'],
            'page_title' => 'Pengumuman - Detail',
            'pengumuman' => $pengumuman,
        ]);
    }
}
