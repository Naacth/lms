<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMateriTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kelas_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'guru_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'judul'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'deskripsi'    => ['type' => 'TEXT', 'null' => true],
            'jenis'        => ['type' => 'ENUM', 'constraint' => ['pdf', 'docx', 'ppt', 'video', 'youtube', 'link'], 'null' => false],
            'file_path'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'comment' => 'Path file lokal'],
            'url'          => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true, 'comment' => 'URL YouTube atau link eksternal'],
            'urutan'       => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'status'       => ['type' => 'ENUM', 'constraint' => ['aktif', 'draft'], 'default' => 'aktif'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kelas_id');
        $this->forge->addKey('guru_id');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('guru_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('materi', true);
    }

    public function down()
    {
        $this->forge->dropTable('materi', true);
    }
}
