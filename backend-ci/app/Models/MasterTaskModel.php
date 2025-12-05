<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterTaskModel extends Model
{
    protected $table            = 'master_tasks';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'task_code',
        'title',
        'description',
        'default_manhour',
        'hw_ui',
        'hw_ux',
        'hw_api',
        'hw_multibahasa',
        'hw_ui_opai',
        'hw_integrasi_modul',
        'parent_id',
        'task_level',
        'sort_order',
        'is_active',
        'usage_count',
        'created_by',
        // New fields from template
        'domestik_inter',
        'trigger_paket',
        'dev_team',
        'platform',
        'fitur_utama',
        'nama_halaman',
        'kode_ld',
        'note_parent_tipe',
        'pic_step1_ui_opai',
        'pic_step1_ui_prog',
        'pic_step2_ux_opai',
        'pic_step2_ux_prog',
        'pic_step2_ux_multi_opai',
        'pic_step2_ux_multi_prog',
        'pic_step3_api_opai',
        'pic_step3_api_prog',
        'pic_step4_integrasi_opai',
        'pic_step4_integrasi_prog',
        'status_master',
        'link_ko',
        'tanggal_input_hw',
        'pic_copy_hw',
        'keterangan',
        'link_figma',
        'status_list_api',
        'api_calls',
        'qty_api',
        // UI tracking
        'ui_klasifikasi_plan_ai',
        'ui_klasifikasi_hasil',
        'ui_hw_plan_opai',
        'ui_hw_plan_prog',
        'ui_hw_hasil_opai',
        'ui_hw_hasil_prog',
        'ui_tgl_plan_opai',
        'ui_tgl_hasil_opai',
        'ui_tgl_plan_prog',
        'ui_tgl_hasil_prog',
        'ui_screenshot_done',
        // UX tracking
        'ux_klasifikasi_plan_ai',
        'ux_klasifikasi_hasil',
        'ux_hw_plan_opai',
        'ux_hw_plan_prog',
        'ux_hw_hasil_opai',
        'ux_hw_hasil_prog',
        'ux_tgl_plan_opai',
        'ux_tgl_hasil_opai',
        'ux_tgl_plan_prog',
        'ux_tgl_hasil_prog',
        'ux_screenshot_done',
        // Multibahasa tracking
        'multi_klasifikasi_plan_ai',
        'multi_klasifikasi_hasil',
        'multi_hw_plan_opai',
        'multi_hw_plan_prog',
        'multi_hw_hasil_opai',
        'multi_hw_hasil_prog',
        'multi_tgl_plan_opai',
        'multi_tgl_hasil_opai',
        'multi_tgl_plan_prog',
        'multi_tgl_hasil_prog',
        'multi_screenshot_done',
        // API tracking
        'api_klasifikasi_plan_ai',
        'api_klasifikasi_hasil',
        'api_hw_plan_opai',
        'api_hw_plan_prog',
        'api_hw_hasil_opai',
        'api_hw_hasil_prog',
        'api_tgl_plan_opai',
        'api_tgl_hasil_opai',
        'api_tgl_plan_prog',
        'api_tgl_hasil_prog',
        'api_screenshot_done',
        // Integrasi tracking
        'integrasi_klasifikasi_plan_ai',
        'integrasi_klasifikasi_hasil',
        'integrasi_hw_plan_opai',
        'integrasi_hw_plan_prog',
        'integrasi_hw_hasil_opai',
        'integrasi_hw_hasil_prog',
        'integrasi_tgl_plan_opai',
        'integrasi_tgl_hasil_opai',
        'integrasi_tgl_plan_prog',
        'integrasi_tgl_hasil_prog',
        'integrasi_screenshot_done',
        // QC PICs
        'qc_pic_seharusnya',
        'qc_pic_ui',
        'qc_pic_ux',
        'qc_pic_api',
        'qc_pic_integrasi',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'task_code' => 'permit_empty|max_length[30]|is_unique[master_tasks.task_code,id,{id}]',
        'title'     => 'required|min_length[3]|max_length[200]',
    ];

    /**
     * Get active tasks only
     */
    public function scopeActive(): self
    {
        return $this->where('is_active', 1);
    }

    /**
     * Get parent tasks only
     */
    public function getParentTasks(): array
    {
        return $this->where('is_active', 1)
            ->where('task_level', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('title', 'ASC')
            ->findAll();
    }

    /**
     * Get hierarchical structure
     */
    public function getHierarchical(): array
    {
        return $this->select('master_tasks.*, 
                parent.task_code as parent_code,
                parent.title as parent_title,
                CASE 
                    WHEN master_tasks.task_level = 1 THEN master_tasks.task_code
                    WHEN master_tasks.task_level = 2 THEN CONCAT(parent.task_code, " → ", master_tasks.task_code)
                    ELSE master_tasks.task_code
                END as display_hierarchy')
            ->join('master_tasks as parent', 'parent.id = master_tasks.parent_id', 'left')
            ->where('master_tasks.is_active', 1)
            ->orderBy('COALESCE(parent.sort_order, master_tasks.sort_order)', 'ASC')
            ->orderBy('master_tasks.parent_id IS NULL', 'DESC')
            ->orderBy('master_tasks.sort_order', 'ASC')
            ->orderBy('master_tasks.title', 'ASC')
            ->findAll();
    }

    /**
     * Get all with statistics
     */
    public function getAllWithStatistics(): array
    {
        return $this->select('master_tasks.*, 
                COUNT(tasks.id) as task_count')
            ->join('tasks', 'tasks.master_task_id = master_tasks.id', 'left')
            ->groupBy('master_tasks.id')
            ->orderBy('master_tasks.title', 'ASC')
            ->findAll();
    }

    /**
     * Get HW breakdown for reporting
     */
    public function getHWBreakdown(): array
    {
        return $this->select('
                SUM(hw_ui) as total_hw_ui,
                SUM(hw_ux) as total_hw_ux,
                SUM(hw_api) as total_hw_api,
                SUM(hw_multibahasa) as total_hw_multibahasa,
                COUNT(*) as total_tasks
            ')
            ->where('is_active', 1)
            ->get()
            ->getRowArray();
    }

    /**
     * Check if task code exists
     */
    public function taskCodeExists(string $taskCode, ?int $excludeId = null): bool
    {
        $builder = $this->where('task_code', $taskCode);
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }
}

