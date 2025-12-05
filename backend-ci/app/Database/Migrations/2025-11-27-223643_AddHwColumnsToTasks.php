<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHwColumnsToTasks extends Migration
{
    public function up()
    {
        $fields = [
            'hw_ui_opai' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
                'default' => 0,
                'after' => 'pic_integrasi_modul'
            ],
            'hw_ui' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
                'default' => 0,
                'after' => 'hw_ui_opai'
            ],
            'hw_ux' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
                'default' => 0,
                'after' => 'hw_ui'
            ],
            'hw_api' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
                'default' => 0,
                'after' => 'hw_ux'
            ],
            'hw_integrasi_modul' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
                'default' => 0,
                'after' => 'hw_api'
            ],
        ];
        $this->forge->addColumn('tasks', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tasks', [
            'hw_ui_opai', 'hw_ui', 'hw_ux', 'hw_api', 'hw_integrasi_modul'
        ]);
    }
}
