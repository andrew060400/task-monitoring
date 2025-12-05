<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPicColumnsToTasks extends Migration
{
    public function up()
    {
        $fields = [
            'pic_ui_opai' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'programmer_id'
            ],
            'pic_ui' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'pic_ui_opai'
            ],
            'pic_ux' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'pic_ui'
            ],
            'pic_api' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'pic_ux'
            ],
            'pic_integrasi_modul' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'pic_api'
            ],
        ];
        $this->forge->addColumn('tasks', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tasks', ['pic_ui_opai', 'pic_ui', 'pic_ux', 'pic_api', 'pic_integrasi_modul']);
    }
}
