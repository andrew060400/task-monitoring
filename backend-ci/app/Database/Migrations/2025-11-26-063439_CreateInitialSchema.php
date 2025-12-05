<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInitialSchema extends Migration
{
    public function up()
    {
        $this->createProgrammersTable();
        $this->createQcPersonnelTable();
        $this->createUsersTable();
        $this->createMasterTasksTable();
        $this->createTasksTable();
        $this->createTaskHistoryTable();
        $this->createPlanAlokasiTable();
        $this->createProgrammerQcAssignmentsTable();
        $this->createMasterTaskAssignmentsTable();
    }

    public function down()
    {
        $this->forge->dropTable('master_task_assignments', true);
        $this->forge->dropTable('programmer_qc_assignments', true);
        $this->forge->dropTable('programmer_plan_alokasi', true);
        $this->forge->dropTable('task_history', true);
        $this->forge->dropTable('tasks', true);
        $this->forge->dropTable('master_tasks', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('qc_personnel', true);
        $this->forge->dropTable('programmers', true);
    }

    /**
     * Programmers master data.
     */
    private function createProgrammersTable(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('programmers');
    }

    /**
     * QC personnel master data.
     */
    private function createQcPersonnelTable(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('qc_personnel');
    }

    /**
     * Application users table (admin/programmer/QC login).
     */
    private function createUsersTable(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'programmer', 'qc'],
                'default'    => 'programmer',
            ],
            'ref_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'comment' => 'Links to programmers/qc_personnel'],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'is_active'  => ['type' => 'BOOLEAN', 'default' => true],
            'last_login' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');
    }

    /**
     * Master tasks catalog used for task templating.
     */
    private function createMasterTasksTable(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'task_code'        => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'title'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'description'      => ['type' => 'TEXT', 'null' => true],
            'default_manhour'  => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 1.00],
            'hw_ui'            => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
            'hw_ux'            => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
            'hw_api'           => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
            'hw_multibahasa'   => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
            'parent_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'task_level'       => ['type' => 'TINYINT', 'default' => 1],
            'sort_order'       => ['type' => 'INT', 'default' => 0],
            'is_active'        => ['type' => 'BOOLEAN', 'default' => true],
            'usage_count'      => ['type' => 'INT', 'default' => 0],
            'created_by'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('task_code');
        $this->forge->addKey('parent_id');
        $this->forge->addKey('task_level');
        $this->forge->addKey('is_active');
        $this->forge->addForeignKey('parent_id', 'master_tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('master_tasks');
    }

    /**
     * Actual scheduled tasks.
     */
    private function createTasksTable(): void
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'master_task_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'programmer_id'   => ['type' => 'INT', 'unsigned' => true],
            'qc_id'           => ['type' => 'INT', 'unsigned' => true],
            'manhour'         => ['type' => 'DECIMAL', 'constraint' => '6,2'],
            'status'          => [
                'type'       => 'ENUM',
                'constraint' => ['BELUM_DIKERJAKAN', 'DONE_PROGRAMMER', 'MUST_REVISED', 'PENDING', 'DONE_QC'],
                'default'    => 'BELUM_DIKERJAKAN',
            ],
            'start_date'      => ['type' => 'DATETIME', 'null' => true],
            'end_date'        => ['type' => 'DATETIME', 'null' => true],
            'revision_notes'  => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('programmer_id');
        $this->forge->addKey('qc_id');
        $this->forge->addKey('status');
        $this->forge->addKey('start_date');
        $this->forge->addKey('master_task_id');
        $this->forge->addForeignKey('programmer_id', 'programmers', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('qc_id', 'qc_personnel', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('master_task_id', 'master_tasks', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('tasks');
    }

    /**
     * Task history log for status transitions.
     */
    private function createTaskHistoryTable(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'task_id'     => ['type' => 'INT', 'unsigned' => true],
            'changed_by'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'old_status'  => [
                'type'       => 'ENUM',
                'constraint' => ['BELUM_DIKERJAKAN', 'DONE_PROGRAMMER', 'MUST_REVISED', 'PENDING', 'DONE_QC'],
                'null'       => true,
            ],
            'new_status'  => [
                'type'       => 'ENUM',
                'constraint' => ['BELUM_DIKERJAKAN', 'DONE_PROGRAMMER', 'MUST_REVISED', 'PENDING', 'DONE_QC'],
                'null'       => true,
            ],
            'notes'       => ['type' => 'TEXT', 'null' => true],
            'changed_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('task_id');
        $this->forge->addForeignKey('task_id', 'tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('task_history');
    }

    /**
     * Programmer plan alokasi table (daily planning).
     */
    private function createPlanAlokasiTable(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'programmer_id'  => ['type' => 'INT', 'unsigned' => true],
            'plan_date'      => ['type' => 'DATE'],
            'plan_hours'     => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 8.00],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['programmer_id', 'plan_date'], false, true);
        $this->forge->addKey('plan_date');
        $this->forge->addForeignKey('programmer_id', 'programmers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('programmer_plan_alokasi');
    }

    /**
     * Mapping between programmers and QC personnel.
     */
    private function createProgrammerQcAssignmentsTable(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'programmer_id' => ['type' => 'INT', 'unsigned' => true],
            'qc_id'         => ['type' => 'INT', 'unsigned' => true],
            'assigned_by'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'notes'         => ['type' => 'TEXT', 'null' => true],
            'is_active'     => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('programmer_id');
        $this->forge->addKey('qc_id');
        $this->forge->addUniqueKey(['programmer_id', 'qc_id']);
        $this->forge->addForeignKey('programmer_id', 'programmers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('qc_id', 'qc_personnel', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('assigned_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('programmer_qc_assignments');
    }

    /**
     * Recommended QC pairing per master task.
     */
    private function createMasterTaskAssignmentsTable(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'master_task_id' => ['type' => 'INT', 'unsigned' => true],
            'programmer_id'  => ['type' => 'INT', 'unsigned' => true],
            'qc_id'          => ['type' => 'INT', 'unsigned' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['master_task_id', 'programmer_id', 'qc_id']);
        $this->forge->addForeignKey('master_task_id', 'master_tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('programmer_id', 'programmers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('qc_id', 'qc_personnel', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('master_task_assignments');
    }
}
