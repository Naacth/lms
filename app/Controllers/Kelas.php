<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\UserModel;
use App\Models\MataPelajaranModel;
use App\Models\KelasSiswaModel;
use App\Models\LogAktivitasModel;

class Kelas extends BaseController
{
    protected $kelasModel;
    protected $userModel;
    protected $mapelModel;
    protected $kelasSiswaModel;
    protected $logModel;

    public function __construct()
    {
        $this->kelasModel      = new KelasModel();
        $this->userModel       = new UserModel();
        $this->mapelModel      = new MataPelajaranModel();
        $this->kelasSiswaModel = new KelasSiswaModel();
        $this->logModel        = new LogAktivitasModel();
    }

    public function index()
    {
        $role = session()->get('role_slug');
        $userId = session()->get('user_id');

        if ($role === 'admin') {
            $kelas = $this->kelasModel->withDetail()->where('kelas.deleted_at IS NULL')->orderBy('kelas.id', 'DESC')->findAll();
        } else {
            $kelas = $this->kelasModel->getByGuru($userId);
        }

        $data = [
            'page_title' => 'Manajemen Kelas',
            'kelas'      => $kelas,
        ];

        return view('kelas/index', $data);
    }

    public function create()
    {
        if (session()->get('role_slug') !== 'admin') {
            return redirect()->to('/kelas')->with('error', 'Akses ditolak.');
        }

        $data = [
            'page_title' => 'Tambah Kelas Baru',
            'guru'       => $this->userModel->getGuru(),
            'mapel'      => $this->mapelModel->where('deleted_at IS NULL')->findAll(),
        ];

        return view('kelas/create', $data);
    }

    public function store()
    {
        if (session()->get('role_slug') !== 'admin') {
            return redirect()->to('/kelas')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'nama_kelas'   => 'required|min_length[3]|max_length[100]',
            'mapel_id'     => 'required|is_not_unique[mata_pelajaran.id]',
            'guru_id'      => 'required|is_not_unique[users.id]',
            'tahun_ajaran' => 'required|max_length[20]',
            'semester'     => 'required|in_list[Ganjil,Genap]',
            'status'       => 'required|in_list[aktif,nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal, pastikan data lengkap.');
        }

        $insertData = [
            'nama_kelas'   => $this->request->getPost('nama_kelas'),
            'mapel_id'     => $this->request->getPost('mapel_id'),
            'guru_id'      => $this->request->getPost('guru_id'),
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran'),
            'semester'     => $this->request->getPost('semester'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'status'       => $this->request->getPost('status'),
        ];

        $this->kelasModel->insert($insertData);
        $kelasId = $this->kelasModel->getInsertID();

        $this->logModel->catat(session()->get('user_id'), 'Tambah Kelas', 'Kelas', 'Admin membuat kelas baru ID: ' . $kelasId);

        return redirect()->to('/kelas')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (session()->get('role_slug') !== 'admin') {
            return redirect()->to('/kelas')->with('error', 'Akses ditolak.');
        }

        $kelas = $this->kelasModel->find($id);
        if (!$kelas) {
            return redirect()->to('/kelas')->with('error', 'Kelas tidak ditemukan.');
        }

        $data = [
            'page_title' => 'Edit Kelas',
            'kelas'      => $kelas,
            'guru'       => $this->userModel->getGuru(),
            'mapel'      => $this->mapelModel->where('deleted_at IS NULL')->findAll(),
        ];

        return view('kelas/edit', $data);
    }

    public function update($id)
    {
        if (session()->get('role_slug') !== 'admin') {
            return redirect()->to('/kelas')->with('error', 'Akses ditolak.');
        }

        $kelas = $this->kelasModel->find($id);
        if (!$kelas) {
            return redirect()->to('/kelas')->with('error', 'Kelas tidak ditemukan.');
        }

        $rules = [
            'nama_kelas'   => 'required|min_length[3]|max_length[100]',
            'mapel_id'     => 'required|is_not_unique[mata_pelajaran.id]',
            'guru_id'      => 'required|is_not_unique[users.id]',
            'tahun_ajaran' => 'required|max_length[20]',
            'semester'     => 'required|in_list[Ganjil,Genap]',
            'status'       => 'required|in_list[aktif,nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal.');
        }

        $updateData = [
            'nama_kelas'   => $this->request->getPost('nama_kelas'),
            'mapel_id'     => $this->request->getPost('mapel_id'),
            'guru_id'      => $this->request->getPost('guru_id'),
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran'),
            'semester'     => $this->request->getPost('semester'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'status'       => $this->request->getPost('status'),
        ];

        $this->kelasModel->update($id, $updateData);

        $this->logModel->catat(session()->get('user_id'), 'Update Kelas', 'Kelas', 'Admin memperbarui kelas ID: ' . $id);

        return redirect()->to('/kelas')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (session()->get('role_slug') !== 'admin') {
            return redirect()->to('/kelas')->with('error', 'Akses ditolak.');
        }

        $kelas = $this->kelasModel->find($id);
        if (!$kelas) {
            return redirect()->to('/kelas')->with('error', 'Kelas tidak ditemukan.');
        }

        $this->kelasModel->delete($id);

        $this->logModel->catat(session()->get('user_id'), 'Hapus Kelas', 'Kelas', 'Admin menghapus kelas ID: ' . $id);

        return redirect()->to('/kelas')->with('success', 'Kelas berhasil dihapus.');
    }

    public function detail($id)
    {
        $kelas = $this->kelasModel->withDetail()->find($id);
        if (!$kelas) {
            return redirect()->to('/kelas')->with('error', 'Kelas tidak ditemukan.');
        }

        // Verify if guru owns this class
        if (session()->get('role_slug') === 'guru' && (int)$kelas['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/kelas')->with('error', 'Akses ditolak.');
        }

        // Get enrolled students
        $siswaTerdaftar = $this->kelasSiswaModel->getSiswaByKelas($id);
        $siswaIds = array_column($siswaTerdaftar, 'siswa_id') ?: [0];

        // Get students NOT in this class for mapping selection
        $siswaModel = new UserModel();
        $siswaTersedia = $siswaModel->select('users.*')
                                    ->join('roles', 'roles.id = users.role_id')
                                    ->where('roles.slug', 'siswa')
                                    ->where('users.status', 'aktif')
                                    ->whereNotIn('users.id', $siswaIds)
                                    ->where('users.deleted_at IS NULL')
                                    ->findAll();

        $data = [
            'page_title'      => 'Detail Kelas ' . $kelas['nama_kelas'],
            'kelas'           => $kelas,
            'siswa_terdaftar' => $siswaTerdaftar,
            'siswa_tersedia'  => $siswaTersedia,
        ];

        return view('kelas/detail', $data);
    }

    public function addSiswa()
    {
        $kelasId = $this->request->getPost('kelas_id');
        $siswaId = $this->request->getPost('siswa_id');

        if (empty($kelasId) || empty($siswaId)) {
            return redirect()->back()->with('error', 'Siswa wajib dipilih.');
        }

        // Check if already joined
        $check = $this->kelasSiswaModel->where('kelas_id', $kelasId)->where('siswa_id', $siswaId)->first();
        if ($check) {
            if ($check['status'] === 'aktif') {
                return redirect()->back()->with('error', 'Siswa sudah berada di dalam kelas.');
            } else {
                // Reactivate
                $this->kelasSiswaModel->update($check['id'], ['status' => 'aktif', 'tanggal_bergabung' => date('Y-m-d')]);
            }
        } else {
            $this->kelasSiswaModel->insert([
                'kelas_id'          => $kelasId,
                'siswa_id'          => $siswaId,
                'tanggal_bergabung' => date('Y-m-d'),
                'status'            => 'aktif',
            ]);
        }

        $this->logModel->catat(session()->get('user_id'), 'Tambah Siswa Kelas', 'Kelas', "Siswa ID {$siswaId} dimasukkan ke Kelas ID {$kelasId}");

        return redirect()->back()->with('success', 'Siswa berhasil dimasukkan ke kelas.');
    }

    public function removeSiswa()
    {
        $kelasId = $this->request->getPost('kelas_id');
        $siswaId = $this->request->getPost('siswa_id');

        if (empty($kelasId) || empty($siswaId)) {
            return redirect()->back()->with('error', 'Data tidak lengkap.');
        }

        // Set status to nonaktif or remove
        $this->kelasSiswaModel->where('kelas_id', $kelasId)->where('siswa_id', $siswaId)->delete();

        $this->logModel->catat(session()->get('user_id'), 'Hapus Siswa Kelas', 'Kelas', "Siswa ID {$siswaId} dikeluarkan dari Kelas ID {$kelasId}");

        return redirect()->back()->with('success', 'Siswa berhasil dikeluarkan dari kelas.');
    }
}
