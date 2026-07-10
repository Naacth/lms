<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'role_id', 'nama_lengkap', 'email', 'password',
        'no_telepon', 'foto', 'jenis_kelamin', 'tanggal_lahir',
        'alamat', 'nis_nip', 'status', 'last_login',
    ];

    protected $hidden = ['password'];

    protected $validationRules = [
        'nama_lengkap' => 'required|min_length[3]|max_length[150]',
        'email'        => 'required|valid_email|max_length[150]|is_unique[users.email,id,{id}]',
        'role_id'      => 'required|is_not_unique[roles.id]',
    ];

    protected $validationMessages = [
        'email' => ['is_unique' => 'Email sudah digunakan oleh pengguna lain.'],
    ];

    // Relasi ke role
    public function withRole()
    {
        return $this->select('users.*, roles.nama_role, roles.slug as role_slug')
                    ->join('roles', 'roles.id = users.role_id');
    }

    // Cari user berdasar email untuk login
    public function findByEmail(string $email)
    {
        return $this->select('users.*, roles.slug as role_slug, roles.nama_role')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.email', $email)
                    ->where('users.status', 'aktif')
                    ->where('users.deleted_at IS NULL')
                    ->first();
    }

    // Daftar guru
    public function getGuru()
    {
        return $this->withRole()
                    ->where('roles.slug', 'guru')
                    ->where('users.status', 'aktif')
                    ->findAll();
    }

    // Daftar siswa
    public function getSiswa()
    {
        return $this->withRole()
                    ->where('roles.slug', 'siswa')
                    ->where('users.status', 'aktif')
                    ->findAll();
    }

    // Statistik untuk dashboard admin
    public function countByRole(string $slug): int
    {
        return $this->join('roles', 'roles.id = users.role_id')
                    ->where('roles.slug', $slug)
                    ->where('users.deleted_at IS NULL')
                    ->countAllResults();
    }

    // Update last login
    public function updateLastLogin(int $id): void
    {
        $this->where('id', $id)->set(['last_login' => date('Y-m-d H:i:s')])->update();
    }
}
