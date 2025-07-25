<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateQuestionPaperStatus extends Migration
{
    public function up()
    {
        // Update the status enum to include approval workflow
        $this->db->query("ALTER TABLE question_papers MODIFY COLUMN status ENUM('draft', 'pending_review', 'approved', 'rejected', 'published', 'archived') DEFAULT 'draft'");
        
        // Add fields for approval workflow
        $fields = [
            'admin_feedback' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'instructions'
            ],
            'reviewed_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'admin_feedback'
            ],
            'reviewed_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'reviewed_by'
            ]
        ];
        
        $this->forge->addColumn('question_papers', $fields);
        
        // Add foreign key for reviewed_by
        $this->forge->addForeignKey('reviewed_by', 'users', 'id', 'SET NULL', 'CASCADE');
    }

    public function down()
    {
        // Remove the added columns
        $this->forge->dropColumn('question_papers', ['admin_feedback', 'reviewed_by', 'reviewed_at']);
        
        // Revert status enum to original
        $this->db->query("ALTER TABLE question_papers MODIFY COLUMN status ENUM('draft', 'published', 'archived') DEFAULT 'draft'");
    }
}
