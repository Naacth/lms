<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengumumanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false, 'comment' => 'Pembuat pengumuman'],
            'judul'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'isi'         => ['type' => 'TEXT', 'null' => false],
            'target'      => ['type' => 'ENUM', 'constraint' => ['semua', 'guru', 'siswa', 'kelas'], 'default' => 'semua'],
            'kelas_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'comment' => 'Isi jika target=kelas'],
            'file_lampiran' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'tanggal_mulai' => ['type' => 'DATETIME', 'null' => true],
            'tanggal_akhir' => ['type' => 'DATETIME', 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('kelas_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('pengumuman', true);
    }

    public function down()
    {
        $this->forge->dropTable('pengumuman', true);
    }
}
