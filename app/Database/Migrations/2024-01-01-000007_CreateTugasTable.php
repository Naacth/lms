<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTugasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kelas_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'guru_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'judul'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'deskripsi'    => ['type' => 'TEXT', 'null' => true],
            'file_lampiran'=> ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'deadline'     => ['type' => 'DATETIME', 'null' => false],
            'nilai_max'    => ['type' => 'INT', 'constraint' => 5, 'default' => 100],
            'status'       => ['type' => 'ENUM', 'constraint' => ['aktif', 'ditutup'], 'default' => 'aktif'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kelas_id');
        $this->forge->addKey('guru_id');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('guru_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('tugas', true);
    }

    public function down()
    {
        $this->forge->dropTable('tugas', true);
    }
}
