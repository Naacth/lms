<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\LogAktivitasModel;

class UserManagement extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->logModel  = new LogAktivitasModel();
    }

    public function index()
    {
        $data = [
            'page_title' => 'Manajemen Pengguna',
            'users'      => $this->userModel->withRole()->where('users.deleted_at IS NULL')->orderBy('users.id', 'DESC')->findAll(),
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        $data = [
            'page_title' => 'Tambah Pengguna Baru',
            'roles'      => $this->roleModel->findAll(),
        ];

        return view('users/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_lengkap'  => 'required|min_length[3]|max_length[150]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'password'      => 'required|min_length[6]',
            'role_id'       => 'required|is_not_unique[roles.id]',
            'jenis_kelamin' => 'permit_empty|in_list[L,P]',
            'tanggal_lahir' => 'permit_empty|valid_date[Y-m-d]',
            'nis_nip'       => 'permit_empty|max_length[50]',
            'status'        => 'required|in_list[aktif,nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal, pastikan data yang diinput benar.');
        }

        $password = $this->request->getPost('password');

        $insertData = [
            'role_id'      => $this->request->getPost('role_id'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'password'     => password_hash($password, PASSWORD_BCRYPT),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'jenis_kelamin'=> $this->request->getPost('jenis_kelamin') ?: null,
            'tanggal_lahir'=> $this->request->getPost('tanggal_lahir') ?: null,
            'alamat'       => $this->request->getPost('alamat'),
            'nis_nip'      => $this->request->getPost('nis_nip'),
            'status'       => $this->request->getPost('status'),
        ];

        $this->userModel->insert($insertData);
        $userId = $this->userModel->getInsertID();

        $this->logModel->catat(session()->get('user_id'), 'Tambah User', 'User Management', 'Admin menambahkan user baru ID: ' . $userId);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $data = [
            'page_title' => 'Edit Pengguna',
            'user'       => $user,
            'roles'      => $this->roleModel->findAll(),
        ];

        return view('users/edit', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'nama_lengkap'  => 'required|min_length[3]|max_length[150]',
            'email'         => "required|valid_email|is_unique[users.email,id,{$id}]",
            'password'      => 'permit_empty|min_length[6]',
            'role_id'       => 'required|is_not_unique[roles.id]',
            'jenis_kelamin' => 'permit_empty|in_list[L,P]',
            'tanggal_lahir' => 'permit_empty|valid_date[Y-m-d]',
            'nis_nip'       => 'permit_empty|max_length[50]',
            'status'        => 'required|in_list[aktif,nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal, pastikan data yang diinput benar.');
        }

        $updateData = [
            'role_id'      => $this->request->getPost('role_id'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'jenis_kelamin'=> $this->request->getPost('jenis_kelamin') ?: null,
            'tanggal_lahir'=> $this->request->getPost('tanggal_lahir') ?: null,
            'alamat'       => $this->request->getPost('alamat'),
            'nis_nip'      => $this->request->getPost('nis_nip'),
            'status'       => $this->request->getPost('status'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $updateData);

        $this->logModel->catat(session()->get('user_id'), 'Update User', 'User Management', 'Admin memperbarui user ID: ' . $id);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        // Prevent self deletion
        if ((int)$id === (int)session()->get('user_id')) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->userModel->delete($id);

        $this->logModel->catat(session()->get('user_id'), 'Hapus User', 'User Management', 'Admin menghapus user ID: ' . $id);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function detail($id)
    {
        $user = $this->userModel->withRole()->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $data = [
            'page_title' => 'Detail Pengguna',
            'user'       => $user,
        ];

        return view('users/detail', $data);
    }
}
