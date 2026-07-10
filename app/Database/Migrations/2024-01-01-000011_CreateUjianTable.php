<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUjianTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kelas_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'guru_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'judul'            => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'deskripsi'        => ['type' => 'TEXT', 'null' => true],
            'jenis'            => ['type' => 'ENUM', 'constraint' => ['kuis', 'uts', 'uas'], 'null' => false],
            'durasi_menit'     => ['type' => 'INT', 'constraint' => 5, 'null' => false, 'comment' => 'Durasi dalam menit'],
            'waktu_mulai'      => ['type' => 'DATETIME', 'null' => false],
            'waktu_selesai'    => ['type' => 'DATETIME', 'null' => false],
            'acak_soal'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'comment' => '1=random soal'],
            'acak_jawaban'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'comment' => '1=random pilihan jawaban'],
            'nilai_max'        => ['type' => 'INT', 'constraint' => 5, 'default' => 100],
            'passing_grade'    => ['type' => 'INT', 'constraint' => 5, 'default' => 60],
            'tampilkan_hasil'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1, 'comment' => '1=tampilkan hasil setelah selesai'],
            'status'           => ['type' => 'ENUM', 'constraint' => ['draft', 'aktif', 'selesai'], 'default' => 'draft'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kelas_id');
        $this->forge->addKey('guru_id');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('guru_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('ujian', true);
    }

    public function down()
    {
        $this->forge->dropTable('ujian', true);
    }
}
