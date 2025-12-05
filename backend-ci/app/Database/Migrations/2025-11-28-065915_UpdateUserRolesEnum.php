<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateUserRolesEnum extends Migration
{
    public function up()
    {
        $fields = [
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['admin', 'administrator', 'programmer', 'qc', 'programmer_backend', 'programmer_app', 'operator_ai'],
                'default' => 'programmer',
            ],
        ];
        $this->forge->modifyColumn('users', $fields);
    }

    public function down()
    {
        // Warning: This might cause data loss for users with new roles
        $fields = [
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['admin', 'programmer', 'qc'],
                'default' => 'programmer',
            ],
        ];
        $this->forge->modifyColumn('users', $fields);
    }
}
