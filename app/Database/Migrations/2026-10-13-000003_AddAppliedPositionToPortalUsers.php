<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAppliedPositionToPortalUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('portal_users', [
            'applied_position' => [
                'type' => 'VARCHAR',
                'constraint' => 80,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('portal_users', 'applied_position');
    }
}
