<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateSuratKeluarTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kepada' => ['type' => 'VARCHAR', 'constraint' => 150],
            'no_surat' => ['type' => 'VARCHAR', 'constraint' => 100],
            'tanggal_surat' => ['type' => 'DATE'],
            'dari' => ['type' => 'VARCHAR', 'constraint' => 150],
            'tanggal_input' => ['type' => 'DATE'],
            'perihal' => ['type' => 'TEXT'],
            'file_pdf' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('surat_keluar');
    }

    public function down()
    {
        $this->forge->dropTable('surat_keluar');
    }
}