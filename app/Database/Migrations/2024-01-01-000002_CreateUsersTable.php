<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'email'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'password'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'no_telepon'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'foto'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'jenis_kelamin'=> ['type' => 'ENUM', 'constraint' => ['L', 'P'], 'null' => true],
            'tanggal_lahir'=> ['type' => 'DATE', 'null' => true],
            'alamat'       => ['type' => 'TEXT', 'null' => true],
            'nis_nip'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'comment' => 'NIS untuk siswa, NIP untuk guru'],
            'status'       => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'last_login'   => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('role_id');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('users', true);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
    }
}
