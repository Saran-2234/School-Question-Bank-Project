<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlansTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'max_users'     => ['type' => 'INT', 'default' => 0],
            'max_questions' => ['type' => 'INT', 'default' => 0],
            'max_subjects'  => ['type' => 'INT', 'default' => 0],
            'allow_export'  => ['type' => 'BOOLEAN', 'default' => false],
            'allow_print'   => ['type' => 'BOOLEAN', 'default' => false],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('plans');
    }

    public function down()
    {
        $this->forge->dropTable('plans');
    }
}
