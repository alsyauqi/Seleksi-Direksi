<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCandidatePortalTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nik' => ['type' => 'VARCHAR', 'constraint' => 32],
            'fullname' => ['type' => 'VARCHAR', 'constraint' => 160],
            'email' => ['type' => 'VARCHAR', 'constraint' => 190],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'candidate'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nik');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('portal_users', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'candidate_id' => ['type' => 'INT', 'unsigned' => true],
            'document_key' => ['type' => 'TINYINT', 'unsigned' => true],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'stored_filename' => ['type' => 'VARCHAR', 'constraint' => 255],
            'review_status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'review_note' => ['type' => 'TEXT', 'null' => true],
            'uploaded_at' => ['type' => 'DATETIME'],
            'reviewed_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['candidate_id', 'document_key']);
        $this->forge->addForeignKey('candidate_id', 'portal_users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('candidate_documents', true);
    }

    public function down()
    {
        $this->forge->dropTable('candidate_documents', true);
        $this->forge->dropTable('portal_users', true);
    }
}
