<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 50],
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 150],
            'nrp' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'role' => ['type' => 'ENUM', 'constraint' => ['pimpinan', 'staf_ops', 'admin'], 'default' => 'staf_ops'],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}