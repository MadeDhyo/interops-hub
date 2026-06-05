<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSuratMasukTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kepada' => ['type' => 'VARCHAR', 'constraint' => 150],
            'dari' => ['type' => 'VARCHAR', 'constraint' => 150],
            'perihal' => ['type' => 'TEXT'],
            'tanggal_masuk' => ['type' => 'DATE'],
            'no_surat' => ['type' => 'VARCHAR', 'constraint' => 100],
            'no_dispo' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'disposisi_kabag' => ['type' => 'TEXT', 'null' => true],
            'disposisi_kasubag' => ['type' => 'TEXT', 'null' => true],
            'file_pdf' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'disposisi', 'selesai'], 'default' => 'pending'],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('surat_masuk');
    }

    // Ini fungsi yang tadi ilang
    public function down()
    {
        $this->forge->dropTable('surat_masuk');
    }
}