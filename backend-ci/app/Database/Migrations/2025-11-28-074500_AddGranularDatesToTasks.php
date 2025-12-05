<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGranularDatesToTasks extends Migration
{
    public function up()
    {
        $fields = [
            'start_date_ui_opai' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'end_date_ui_opai' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'start_date_ui' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'end_date_ui' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'start_date_ux' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'end_date_ux' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'start_date_api' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'end_date_api' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'start_date_integrasi_modul' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
            'end_date_integrasi_modul' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
        ];

        // Add columns after 'hw_integrasi_modul' if possible, or just add them.
        // CI4 addColumn doesn't easily support 'AFTER' for multiple columns in one go usually, 
        // but we can try or just let them append.
        // To keep it clean, we'll just add them.
        
        $this->forge->addColumn('tasks', $fields);
    }

    public function down()
    {
        $fields = [
            'start_date_ui_opai',
            'end_date_ui_opai',
            'start_date_ui',
            'end_date_ui',
            'start_date_ux',
            'end_date_ux',
            'start_date_api',
            'end_date_api',
            'start_date_integrasi_modul',
            'end_date_integrasi_modul',
        ];

        $this->forge->dropColumn('tasks', $fields);
    }
}
