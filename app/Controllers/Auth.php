<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->logModel  = new LogAktivitasModel();
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function loginProcess()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (empty($email) || empty($password)) {
            return redirect()->back()->withInput()->with('error', 'Email dan password wajib diisi.');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email tidak terdaftar atau akun nonaktif.');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah.');
        }

        // Set session
        $sessionData = [
            'user_id'    => $user['id'],
            'user_nama'  => $user['nama_lengkap'],
            'user_email' => $user['email'],
            'user_foto'  => $user['foto'],
            'role_id'    => $user['role_id'],
            'role_slug'  => $user['role_slug'],
            'role_nama'  => $user['nama_role'],
            'logged_in'  => true,
        ];
        session()->set($sessionData);

        // Update last login
        $this->userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        // Catat Log
        $this->logModel->catat($user['id'], 'Login', 'Autentikasi', 'User berhasil login ke sistem');

        return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['nama_lengkap']);
    }

    public function logout()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            $this->logModel->catat($userId, 'Logout', 'Autentikasi', 'User melakukan logout dari sistem');
        }

        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
