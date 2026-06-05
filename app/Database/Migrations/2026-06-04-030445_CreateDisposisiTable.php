<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDisposisiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'surat_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'staf_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'instruksi' => ['type' => 'TEXT'],
            'deadline' => ['type' => 'DATE'],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('surat_id', 'surat_masuk', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('staf_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('disposisi');
    }

    public function down()
    {
        $this->forge->dropTable('disposisi');
    }
}