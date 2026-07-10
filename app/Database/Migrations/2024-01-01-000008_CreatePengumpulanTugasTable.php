<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengumpulanTugasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tugas_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'siswa_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'file_jawaban'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'link_jawaban'  => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'catatan'       => ['type' => 'TEXT', 'null' => true],
            'waktu_kumpul'  => ['type' => 'DATETIME', 'null' => false],
            'terlambat'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'comment' => '0=tepat waktu, 1=terlambat'],
            'nilai'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'komentar_guru' => ['type' => 'TEXT', 'null' => true],
            'dinilai_pada'  => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('tugas_id');
        $this->forge->addKey('siswa_id');
        $this->forge->addUniqueKey(['tugas_id', 'siswa_id']);
        $this->forge->addForeignKey('tugas_id', 'tugas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('siswa_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pengumpulan_tugas', true);
    }

    public function down()
    {
        $this->forge->dropTable('pengumpulan_tugas', true);
    }
}
