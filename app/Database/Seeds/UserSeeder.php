<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $adminRole = $this->db->table('roles')->where('slug', 'admin')->get()->getRow();
        $guruRole  = $this->db->table('roles')->where('slug', 'guru')->get()->getRow();
        $siswaRole = $this->db->table('roles')->where('slug', 'siswa')->get()->getRow();

        $now = date('Y-m-d H:i:s');

        // Insert satu per satu agar kolom konsisten
        $this->db->table('users')->insert([
            'role_id'      => $adminRole->id,
            'nama_lengkap' => 'Administrator',
            'email'        => 'admin@lms.com',
            'password'     => password_hash('admin123', PASSWORD_BCRYPT),
            'nis_nip'      => 'ADM001',
            'jenis_kelamin'=> 'L',
            'status'       => 'aktif',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $this->db->table('users')->insert([
            'role_id'      => $guruRole->id,
            'nama_lengkap' => 'Budi Santoso, S.Pd',
            'email'        => 'guru@lms.com',
            'password'     => password_hash('guru123', PASSWORD_BCRYPT),
            'nis_nip'      => '198501012010011001',
            'jenis_kelamin'=> 'L',
            'status'       => 'aktif',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $this->db->table('users')->insert([
            'role_id'      => $siswaRole->id,
            'nama_lengkap' => 'Ani Rahayu',
            'email'        => 'siswa@lms.com',
            'password'     => password_hash('siswa123', PASSWORD_BCRYPT),
            'nis_nip'      => '2024001',
            'jenis_kelamin'=> 'P',
            'status'       => 'aktif',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
    }
}
