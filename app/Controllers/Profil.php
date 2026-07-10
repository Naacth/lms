<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class Profil extends BaseController
{
    protected $userModel;
    protected $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->logModel  = new LogAktivitasModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        $data = [
            'page_title' => 'Profil Saya',
            'user'       => $user,
        ];

        return view('profil/index', $data);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        // Validation Rules
        $rules = [
            'nama_lengkap'  => 'required|min_length[3]|max_length[150]',
            'no_telepon'    => 'permit_empty|min_length[5]|max_length[20]',
            'jenis_kelamin' => 'permit_empty|in_list[L,P]',
            'tanggal_lahir' => 'permit_empty|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: pastikan format input benar.');
        }

        $updateData = [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin') ?: null,
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir') ?: null,
            'alamat'        => $this->request->getPost('alamat'),
        ];

        // Handle Photo Upload
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Validate image size & extension
            if ($foto->getSizeByUnit('mb') > 2) {
                return redirect()->back()->with('error', 'Ukuran foto maksimal adalah 2MB.');
            }
            if (!in_array($foto->getMimeType(), ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'])) {
                return redirect()->back()->with('error', 'Format foto harus JPG, PNG, atau WEBP.');
            }

            // Generate name
            $newName = $foto->getRandomName();
            
            // Create folder if not exist
            $uploadPath = ROOTPATH . 'public/uploads/profiles';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Move file
            $foto->move($uploadPath, $newName);

            // Delete old photo if exists
            if (!empty($user['foto']) && file_exists($uploadPath . '/' . $user['foto'])) {
                unlink($uploadPath . '/' . $user['foto']);
            }

            $updateData['foto'] = $newName;
            session()->set('user_foto', $newName);
        }

        $this->userModel->update($userId, $updateData);
        session()->set('user_nama', $updateData['nama_lengkap']);

        $this->logModel->catat($userId, 'Update Profil', 'Profil', 'User memperbarui detail profil');

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        $oldPassword = $this->request->getPost('old_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if (!password_verify($oldPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Kata sandi lama salah.');
        }

        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Kata sandi baru minimal 6 karakter.');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        $this->userModel->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT)
        ]);

        $this->logModel->catat($userId, 'Ubah Password', 'Profil', 'User mengubah kata sandi');

        return redirect()->to('/profil')->with('success', 'Kata sandi berhasil diubah.');
    }
}
