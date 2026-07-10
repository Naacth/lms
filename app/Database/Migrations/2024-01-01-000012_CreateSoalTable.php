<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSoalTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ujian_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'comment' => 'NULL jika soal ada di bank soal'],
            'mapel_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'guru_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'pertanyaan'     => ['type' => 'TEXT', 'null' => false],
            'jenis'          => ['type' => 'ENUM', 'constraint' => ['pilihan_ganda', 'essay'], 'null' => false],
            'pilihan_a'      => ['type' => 'TEXT', 'null' => true],
            'pilihan_b'      => ['type' => 'TEXT', 'null' => true],
            'pilihan_c'      => ['type' => 'TEXT', 'null' => true],
            'pilihan_d'      => ['type' => 'TEXT', 'null' => true],
            'pilihan_e'      => ['type' => 'TEXT', 'null' => true],
            'jawaban_benar'  => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'comment' => 'a/b/c/d/e untuk PG, NULL untuk essay'],
            'pembahasan'     => ['type' => 'TEXT', 'null' => true],
            'bobot'          => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'kategori'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'comment' => 'Kategori soal bank'],
            'is_bank_soal'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'comment' => '1=ada di bank soal'],
            'urutan'         => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ujian_id');
        $this->forge->addKey('guru_id');
        $this->forge->addKey('mapel_id');
        $this->forge->addForeignKey('ujian_id', 'ujian', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('guru_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('soal', true);
    }

    public function down()
    {
        $this->forge->dropTable('soal', true);
    }
}
