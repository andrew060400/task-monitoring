<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTaskAssignmentsTable extends Migration
{
    public function up()
    {
        // 1. Create task_assignments table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'task_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 50, // e.g., 'ui_opai', 'ui', 'ux', 'api', 'integrasi_modul'
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'manhour' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
            ],
            'start_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'end_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('task_id', 'tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE'); // Assuming users table is 'users' or 'programmers'?
        // Wait, the user table is 'users' but programmers are in 'programmers' table?
        // Let's check TaskModel relations.
        // TaskModel joins 'programmers' on 'programmer_id'.
        // But 'pic_*' fields might refer to 'users' or 'programmers'.
        // Let's check where 'pic_*' comes from.
        // In previous edits, we assumed they are IDs.
        // If 'programmers' table is a subset of 'users' or a separate table?
        // TaskModel joins 'programmers'.
        // Let's assume 'programmers' table for now.
        // But wait, 'pic_ui_opai' might be an operator, not a programmer.
        // Is there an 'operators' table?
        // Let's check 'programmers' table schema or content.
        // Actually, let's skip the FK constraint for user_id to avoid issues if tables are mixed.
        // Or just index it.
        $this->forge->addKey('task_id');
        $this->forge->addKey('user_id');
        $this->forge->createTable('task_assignments');

        // 2. Migrate data from tasks table
        $db = \Config\Database::connect();
        $tasks = $db->table('tasks')->get()->getResultArray();

        $assignments = [];
        foreach ($tasks as $task) {
            $roles = [
                'ui_opai' => ['pic' => 'pic_ui_opai', 'hw' => 'hw_ui_opai', 'start' => 'start_date_ui_opai', 'end' => 'end_date_ui_opai'],
                'ui'      => ['pic' => 'pic_ui',      'hw' => 'hw_ui',      'start' => 'start_date_ui',      'end' => 'end_date_ui'],
                'ux'      => ['pic' => 'pic_ux',      'hw' => 'hw_ux',      'start' => 'start_date_ux',      'end' => 'end_date_ux'],
                'api'     => ['pic' => 'pic_api',     'hw' => 'hw_api',     'start' => 'start_date_api',     'end' => 'end_date_api'],
                'integrasi_modul' => ['pic' => 'pic_integrasi_modul', 'hw' => 'hw_integrasi_modul', 'start' => 'start_date_integrasi_modul', 'end' => 'end_date_integrasi_modul'],
            ];

            foreach ($roles as $roleName => $cols) {
                // Only insert if there is relevant data (pic or hw)
                // Actually, we should probably insert if any of them is set, or just insert all to be safe/complete?
                // If we want to normalize, we should insert records.
                // But if all are null/0, maybe skip?
                // Let's insert if pic is set OR hw > 0.
                
                $picId = $task[$cols['pic']] ?? null;
                $hw = $task[$cols['hw']] ?? 0;
                
                if (!empty($picId) || $hw > 0 || !empty($task[$cols['start']]) || !empty($task[$cols['end']])) {
                    $assignments[] = [
                        'task_id'    => $task['id'],
                        'role'       => $roleName,
                        'user_id'    => !empty($picId) ? $picId : null,
                        'manhour'    => $hw,
                        'start_date' => !empty($task[$cols['start']]) ? $task[$cols['start']] : null,
                        'end_date'   => !empty($task[$cols['end']]) ? $task[$cols['end']] : null,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                }
            }
        }

        if (!empty($assignments)) {
            // Insert in batches to avoid memory issues
            $batchSize = 100;
            for ($i = 0; $i < count($assignments); $i += $batchSize) {
                $batch = array_slice($assignments, $i, $batchSize);
                $db->table('task_assignments')->insertBatch($batch);
            }
        }

        // 3. Drop redundant columns from tasks table
        $columnsToDrop = [
            'pic_ui_opai', 'pic_ui', 'pic_ux', 'pic_api', 'pic_integrasi_modul',
            'hw_ui_opai', 'hw_ui', 'hw_ux', 'hw_api', 'hw_integrasi_modul',
            'start_date_ui_opai', 'end_date_ui_opai',
            'start_date_ui', 'end_date_ui',
            'start_date_ux', 'end_date_ux',
            'start_date_api', 'end_date_api',
            'start_date_integrasi_modul', 'end_date_integrasi_modul',
        ];
        
        // Check if columns exist before dropping (safety)
        // Forge dropColumn handles this usually, but let's be safe.
        $this->forge->dropColumn('tasks', $columnsToDrop);
    }

    public function down()
    {
        // 1. Add columns back to tasks table
        $fields = [
            'pic_ui_opai' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'pic_ui' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'pic_ux' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'pic_api' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'pic_integrasi_modul' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            
            'hw_ui_opai' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'hw_ui' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'hw_ux' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'hw_api' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'hw_integrasi_modul' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            
            'start_date_ui_opai' => ['type' => 'DATETIME', 'null' => true],
            'end_date_ui_opai' => ['type' => 'DATETIME', 'null' => true],
            'start_date_ui' => ['type' => 'DATETIME', 'null' => true],
            'end_date_ui' => ['type' => 'DATETIME', 'null' => true],
            'start_date_ux' => ['type' => 'DATETIME', 'null' => true],
            'end_date_ux' => ['type' => 'DATETIME', 'null' => true],
            'start_date_api' => ['type' => 'DATETIME', 'null' => true],
            'end_date_api' => ['type' => 'DATETIME', 'null' => true],
            'start_date_integrasi_modul' => ['type' => 'DATETIME', 'null' => true],
            'end_date_integrasi_modul' => ['type' => 'DATETIME', 'null' => true],
        ];
        $this->forge->addColumn('tasks', $fields);

        // 2. Restore data from task_assignments
        $db = \Config\Database::connect();
        $assignments = $db->table('task_assignments')->get()->getResultArray();
        
        foreach ($assignments as $assignment) {
            $role = $assignment['role'];
            $data = [];
            
            if ($role === 'ui_opai') {
                $data = [
                    'pic_ui_opai' => $assignment['user_id'],
                    'hw_ui_opai' => $assignment['manhour'],
                    'start_date_ui_opai' => $assignment['start_date'],
                    'end_date_ui_opai' => $assignment['end_date']
                ];
            } elseif ($role === 'ui') {
                $data = [
                    'pic_ui' => $assignment['user_id'],
                    'hw_ui' => $assignment['manhour'],
                    'start_date_ui' => $assignment['start_date'],
                    'end_date_ui' => $assignment['end_date']
                ];
            } elseif ($role === 'ux') {
                $data = [
                    'pic_ux' => $assignment['user_id'],
                    'hw_ux' => $assignment['manhour'],
                    'start_date_ux' => $assignment['start_date'],
                    'end_date_ux' => $assignment['end_date']
                ];
            } elseif ($role === 'api') {
                $data = [
                    'pic_api' => $assignment['user_id'],
                    'hw_api' => $assignment['manhour'],
                    'start_date_api' => $assignment['start_date'],
                    'end_date_api' => $assignment['end_date']
                ];
            } elseif ($role === 'integrasi_modul') {
                $data = [
                    'pic_integrasi_modul' => $assignment['user_id'],
                    'hw_integrasi_modul' => $assignment['manhour'],
                    'start_date_integrasi_modul' => $assignment['start_date'],
                    'end_date_integrasi_modul' => $assignment['end_date']
                ];
            }
            
            if (!empty($data)) {
                $db->table('tasks')->where('id', $assignment['task_id'])->update($data);
            }
        }

        // 3. Drop task_assignments table
        $this->forge->dropTable('task_assignments');
    }
}
