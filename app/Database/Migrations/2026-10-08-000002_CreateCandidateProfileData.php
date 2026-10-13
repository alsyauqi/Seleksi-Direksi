<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCandidateProfileData extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'candidate_id' => ['type' => 'INT', 'unsigned' => true],
            'drh_data' => ['type' => 'LONGTEXT'],
            'updated_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('candidate_id', true);
        $this->forge->addForeignKey('candidate_id', 'portal_users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('candidate_profile_data', true);
    }

    public function down()
    {
        $this->forge->dropTable('candidate_profile_data', true);
    }
}
