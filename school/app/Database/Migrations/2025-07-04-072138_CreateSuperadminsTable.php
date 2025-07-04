<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSuperadminsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'email'       => ['type' => 'VARCHAR', 'constraint' => 255, 'unique' => true],
            'password'    => ['type' => 'VARCHAR', 'constraint' => 255],
            // 'status'      => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true); // Primary Key
        $this->forge->createTable('superadmins');
    }

    public function down()
    {
        $this->forge->dropTable('superadmins');
    }
}
