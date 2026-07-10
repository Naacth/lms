<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNilaiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kelas_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'siswa_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'tahun_ajaran'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
            'semester'      => ['type' => 'ENUM', 'constraint' => ['Ganjil', 'Genap'], 'null' => false],
            'nilai_tugas'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true, 'comment' => 'Rata-rata nilai tugas'],
            'nilai_kuis'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true, 'comment' => 'Rata-rata nilai kuis'],
            'nilai_uts'     => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_uas'     => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_akhir'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true, 'comment' => '(Tugas*30%)+(Kuis*10%)+(UTS*25%)+(UAS*35%)'],
            'grade'         => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true, 'comment' => 'A, B, C, D, E'],
            'ranking'       => ['type' => 'INT', 'constraint' => 5, 'null' => true],
            'keterangan'    => ['type' => 'TEXT', 'null' => true],
            'is_final'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'comment' => '1=nilai sudah dikunci guru'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kelas_id');
        $this->forge->addKey('siswa_id');
        $this->forge->addUniqueKey(['kelas_id', 'siswa_id', 'tahun_ajaran', 'semester']);
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('siswa_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('nilai', true);
    }

    public function down()
    {
        $this->forge->dropTable('nilai', true);
    }
}
