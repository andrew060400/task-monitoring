<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateMasterTasksForNewTemplate extends Migration
{
    public function up()
    {
        // Add new fields to master_tasks table based on new Excel template
        $fields = [
            // Basic Info
            'domestik_inter' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'task_code'],
            'trigger_paket' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'domestik_inter'],
            'dev_team' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'trigger_paket'],
            'platform' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'dev_team'],
            'fitur_utama' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'platform'],
            'nama_halaman' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'fitur_utama'],
            'kode_ld' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'nama_halaman'],
            'note_parent_tipe' => ['type' => 'TEXT', 'null' => true, 'after' => 'kode_ld'],
            
            // PIC assignments
            'pic_step1_ui_opai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'description'],
            'pic_step1_ui_prog' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step1_ui_opai'],
            'pic_step2_ux_opai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step1_ui_prog'],
            'pic_step2_ux_prog' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step2_ux_opai'],
            'pic_step2_ux_multi_opai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step2_ux_prog'],
            'pic_step2_ux_multi_prog' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step2_ux_multi_opai'],
            'pic_step3_api_opai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step2_ux_multi_prog'],
            'pic_step3_api_prog' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step3_api_opai'],
            'pic_step4_integrasi_opai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step3_api_prog'],
            'pic_step4_integrasi_prog' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'pic_step4_integrasi_opai'],
            
            // Status and Links
            'status_master' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'pic_step4_integrasi_prog'],
            'link_ko' => ['type' => 'TEXT', 'null' => true, 'after' => 'status_master'],
            'tanggal_input_hw' => ['type' => 'DATE', 'null' => true, 'after' => 'link_ko'],
            'pic_copy_hw' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'tanggal_input_hw'],
            'keterangan' => ['type' => 'TEXT', 'null' => true, 'after' => 'pic_copy_hw'],
            'link_figma' => ['type' => 'TEXT', 'null' => true, 'after' => 'keterangan'],
            'status_list_api' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'link_figma'],
            'api_calls' => ['type' => 'TEXT', 'null' => true, 'after' => 'status_list_api'],
            'qty_api' => ['type' => 'INT', 'null' => true, 'after' => 'api_calls'],
            
            // UI Step tracking
            'ui_klasifikasi_plan_ai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'qty_api'],
            'ui_klasifikasi_hasil' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'ui_klasifikasi_plan_ai'],
            'ui_hw_plan_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ui_klasifikasi_hasil'],
            'ui_hw_plan_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ui_hw_plan_opai'],
            'ui_hw_hasil_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ui_hw_plan_prog'],
            'ui_hw_hasil_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ui_hw_hasil_opai'],
            'ui_tgl_plan_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'ui_hw_hasil_prog'],
            'ui_tgl_hasil_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'ui_tgl_plan_opai'],
            'ui_tgl_plan_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'ui_tgl_hasil_opai'],
            'ui_tgl_hasil_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'ui_tgl_plan_prog'],
            'ui_screenshot_done' => ['type' => 'TEXT', 'null' => true, 'after' => 'ui_tgl_hasil_prog'],
            
            // UX Step tracking
            'ux_klasifikasi_plan_ai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'ui_screenshot_done'],
            'ux_klasifikasi_hasil' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'ux_klasifikasi_plan_ai'],
            'ux_hw_plan_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ux_klasifikasi_hasil'],
            'ux_hw_plan_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ux_hw_plan_opai'],
            'ux_hw_hasil_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ux_hw_plan_prog'],
            'ux_hw_hasil_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'ux_hw_hasil_opai'],
            'ux_tgl_plan_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'ux_hw_hasil_prog'],
            'ux_tgl_hasil_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'ux_tgl_plan_opai'],
            'ux_tgl_plan_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'ux_tgl_hasil_opai'],
            'ux_tgl_hasil_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'ux_tgl_plan_prog'],
            'ux_screenshot_done' => ['type' => 'TEXT', 'null' => true, 'after' => 'ux_tgl_hasil_prog'],
            
            // Multibahasa Step tracking
            'multi_klasifikasi_plan_ai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'ux_screenshot_done'],
            'multi_klasifikasi_hasil' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'multi_klasifikasi_plan_ai'],
            'multi_hw_plan_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'multi_klasifikasi_hasil'],
            'multi_hw_plan_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'multi_hw_plan_opai'],
            'multi_hw_hasil_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'multi_hw_plan_prog'],
            'multi_hw_hasil_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'multi_hw_hasil_opai'],
            'multi_tgl_plan_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'multi_hw_hasil_prog'],
            'multi_tgl_hasil_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'multi_tgl_plan_opai'],
            'multi_tgl_plan_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'multi_tgl_hasil_opai'],
            'multi_tgl_hasil_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'multi_tgl_plan_prog'],
            'multi_screenshot_done' => ['type' => 'TEXT', 'null' => true, 'after' => 'multi_tgl_hasil_prog'],
            
            // API Step tracking
            'api_klasifikasi_plan_ai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'multi_screenshot_done'],
            'api_klasifikasi_hasil' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'api_klasifikasi_plan_ai'],
            'api_hw_plan_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'api_klasifikasi_hasil'],
            'api_hw_plan_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'api_hw_plan_opai'],
            'api_hw_hasil_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'api_hw_plan_prog'],
            'api_hw_hasil_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'api_hw_hasil_opai'],
            'api_tgl_plan_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'api_hw_hasil_prog'],
            'api_tgl_hasil_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'api_tgl_plan_opai'],
            'api_tgl_plan_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'api_tgl_hasil_opai'],
            'api_tgl_hasil_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'api_tgl_plan_prog'],
            'api_screenshot_done' => ['type' => 'TEXT', 'null' => true, 'after' => 'api_tgl_hasil_prog'],
            
            // Integrasi Modul Step tracking
            'integrasi_klasifikasi_plan_ai' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'api_screenshot_done'],
            'integrasi_klasifikasi_hasil' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'integrasi_klasifikasi_plan_ai'],
            'integrasi_hw_plan_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'integrasi_klasifikasi_hasil'],
            'integrasi_hw_plan_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'integrasi_hw_plan_opai'],
            'integrasi_hw_hasil_opai' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'integrasi_hw_plan_prog'],
            'integrasi_hw_hasil_prog' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true, 'after' => 'integrasi_hw_hasil_opai'],
            'integrasi_tgl_plan_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'integrasi_hw_hasil_prog'],
            'integrasi_tgl_hasil_opai' => ['type' => 'DATE', 'null' => true, 'after' => 'integrasi_tgl_plan_opai'],
            'integrasi_tgl_plan_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'integrasi_tgl_hasil_opai'],
            'integrasi_tgl_hasil_prog' => ['type' => 'DATE', 'null' => true, 'after' => 'integrasi_tgl_plan_prog'],
            'integrasi_screenshot_done' => ['type' => 'TEXT', 'null' => true, 'after' => 'integrasi_tgl_hasil_prog'],
            
            // QC PICs
            'qc_pic_seharusnya' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'integrasi_screenshot_done'],
            'qc_pic_ui' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'qc_pic_seharusnya'],
            'qc_pic_ux' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'qc_pic_ui'],
            'qc_pic_api' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'qc_pic_ux'],
            'qc_pic_integrasi' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'qc_pic_api'],
        ];

        $this->forge->addColumn('master_tasks', $fields);
    }

    public function down()
    {
        $columns = [
            'domestik_inter', 'trigger_paket', 'dev_team', 'platform', 'fitur_utama', 'nama_halaman', 
            'kode_ld', 'note_parent_tipe',
            'pic_step1_ui_opai', 'pic_step1_ui_prog', 'pic_step2_ux_opai', 'pic_step2_ux_prog',
            'pic_step2_ux_multi_opai', 'pic_step2_ux_multi_prog', 'pic_step3_api_opai', 'pic_step3_api_prog',
            'pic_step4_integrasi_opai', 'pic_step4_integrasi_prog',
            'status_master', 'link_ko', 'tanggal_input_hw', 'pic_copy_hw', 'keterangan', 'link_figma',
            'status_list_api', 'api_calls', 'qty_api',
            'ui_klasifikasi_plan_ai', 'ui_klasifikasi_hasil', 'ui_hw_plan_opai', 'ui_hw_plan_prog',
            'ui_hw_hasil_opai', 'ui_hw_hasil_prog', 'ui_tgl_plan_opai', 'ui_tgl_hasil_opai',
            'ui_tgl_plan_prog', 'ui_tgl_hasil_prog', 'ui_screenshot_done',
            'ux_klasifikasi_plan_ai', 'ux_klasifikasi_hasil', 'ux_hw_plan_opai', 'ux_hw_plan_prog',
            'ux_hw_hasil_opai', 'ux_hw_hasil_prog', 'ux_tgl_plan_opai', 'ux_tgl_hasil_opai',
            'ux_tgl_plan_prog', 'ux_tgl_hasil_prog', 'ux_screenshot_done',
            'multi_klasifikasi_plan_ai', 'multi_klasifikasi_hasil', 'multi_hw_plan_opai', 'multi_hw_plan_prog',
            'multi_hw_hasil_opai', 'multi_hw_hasil_prog', 'multi_tgl_plan_opai', 'multi_tgl_hasil_opai',
            'multi_tgl_plan_prog', 'multi_tgl_hasil_prog', 'multi_screenshot_done',
            'api_klasifikasi_plan_ai', 'api_klasifikasi_hasil', 'api_hw_plan_opai', 'api_hw_plan_prog',
            'api_hw_hasil_opai', 'api_hw_hasil_prog', 'api_tgl_plan_opai', 'api_tgl_hasil_opai',
            'api_tgl_plan_prog', 'api_tgl_hasil_prog', 'api_screenshot_done',
            'integrasi_klasifikasi_plan_ai', 'integrasi_klasifikasi_hasil', 'integrasi_hw_plan_opai', 'integrasi_hw_plan_prog',
            'integrasi_hw_hasil_opai', 'integrasi_hw_hasil_prog', 'integrasi_tgl_plan_opai', 'integrasi_tgl_hasil_opai',
            'integrasi_tgl_plan_prog', 'integrasi_tgl_hasil_prog', 'integrasi_screenshot_done',
            'qc_pic_seharusnya', 'qc_pic_ui', 'qc_pic_ux', 'qc_pic_api', 'qc_pic_integrasi'
        ];

        $this->forge->dropColumn('master_tasks', $columns);
    }
}
