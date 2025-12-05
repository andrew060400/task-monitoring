<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOperatorAIAndIntegrationHW extends Migration
{
    public function up()
    {
        $fields = [
            'hw_ui_opai' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
                'default' => 0,
                'after' => 'hw_ui'
            ],
            'hw_integrasi_modul' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
                'default' => 0,
                'after' => 'hw_multibahasa'
            ],
        ];

        $this->forge->addColumn('master_tasks', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('master_tasks', ['hw_ui_opai', 'hw_integrasi_modul']);
    }
}
