<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKelasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_kelas'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'mapel_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'guru_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'tahun_ajaran'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'comment' => 'Contoh: 2024/2025'],
            'semester'        => ['type' => 'ENUM', 'constraint' => ['Ganjil', 'Genap'], 'null' => false],
            'deskripsi'       => ['type' => 'TEXT', 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('mapel_id');
        $this->forge->addKey('guru_id');
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('guru_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('kelas', true);
    }

    public function down()
    {
        $this->forge->dropTable('kelas', true);
    }
}
