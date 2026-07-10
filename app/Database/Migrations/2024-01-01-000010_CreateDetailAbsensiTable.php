<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailAbsensiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'absensi_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'siswa_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'status'      => ['type' => 'ENUM', 'constraint' => ['hadir', 'izin', 'sakit', 'alfa'], 'null' => false],
            'keterangan'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'waktu_absen' => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('absensi_id');
        $this->forge->addKey('siswa_id');
        $this->forge->addUniqueKey(['absensi_id', 'siswa_id']);
        $this->forge->addForeignKey('absensi_id', 'absensi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('siswa_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('detail_absensi', true);
    }

    public function down()
    {
        $this->forge->dropTable('detail_absensi', true);
    }
}
