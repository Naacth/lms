<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMataPelajaranTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_mapel'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'kode_mapel'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
            'deskripsi'       => ['type' => 'TEXT', 'null' => true],
            'created_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode_mapel');
        $this->forge->createTable('mata_pelajaran', true);
    }

    public function down()
    {
        $this->forge->dropTable('mata_pelajaran', true);
    }
}
