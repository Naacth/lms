<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotifikasiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'judul'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'pesan'        => ['type' => 'TEXT', 'null' => false],
            'tipe'         => ['type' => 'ENUM', 'constraint' => ['tugas', 'ujian', 'nilai', 'absensi', 'pengumuman', 'sistem'], 'null' => false],
            'referensi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'comment' => 'ID referensi ke tabel lain'],
            'url'          => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'is_read'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifikasi', true);
    }

    public function down()
    {
        $this->forge->dropTable('notifikasi', true);
    }
}
