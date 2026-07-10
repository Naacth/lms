<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHasilUjianTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ujian_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'siswa_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'waktu_mulai'    => ['type' => 'DATETIME', 'null' => true],
            'waktu_selesai'  => ['type' => 'DATETIME', 'null' => true],
            'total_benar'    => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'total_salah'    => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'total_soal'     => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'nilai'          => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['sedang_ujian', 'selesai', 'auto_submit'], 'default' => 'sedang_ujian'],
            'lulus'          => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'comment' => '1=lulus, 0=tidak lulus'],
            'catatan'        => ['type' => 'TEXT', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ujian_id');
        $this->forge->addKey('siswa_id');
        $this->forge->addUniqueKey(['ujian_id', 'siswa_id']);
        $this->forge->addForeignKey('ujian_id', 'ujian', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('siswa_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('hasil_ujian', true);
    }

    public function down()
    {
        $this->forge->dropTable('hasil_ujian', true);
    }
}
