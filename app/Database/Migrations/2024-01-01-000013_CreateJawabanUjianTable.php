<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJawabanUjianTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ujian_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'siswa_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'soal_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'jawaban'          => ['type' => 'TEXT', 'null' => true, 'comment' => 'a/b/c/d/e untuk PG, teks untuk essay'],
            'is_benar'         => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'comment' => 'NULL=belum dinilai (essay), 1=benar, 0=salah'],
            'nilai_soal'       => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'catatan_guru'     => ['type' => 'TEXT', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ujian_id');
        $this->forge->addKey('siswa_id');
        $this->forge->addKey('soal_id');
        $this->forge->addUniqueKey(['ujian_id', 'siswa_id', 'soal_id']);
        $this->forge->addForeignKey('ujian_id', 'ujian', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('siswa_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('soal_id', 'soal', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('jawaban_ujian', true);
    }

    public function down()
    {
        $this->forge->dropTable('jawaban_ujian', true);
    }
}
