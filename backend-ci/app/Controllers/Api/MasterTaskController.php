<?php

namespace App\Controllers\Api;

use App\Models\MasterTaskModel;
use App\Models\MasterTaskAssignmentModel;
use App\Models\UserModel;
use App\Models\ProgrammerModel;
use App\Models\QCPersonnelModel;
use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MasterTaskController extends BaseApiController
{
    protected $model;
    protected $assignmentModel;

    public function __construct()
    {
        $this->model = new MasterTaskModel();
        $this->assignmentModel = new MasterTaskAssignmentModel();
    }

    public function index(): ResponseInterface
    {
        $activeOnly = $this->request->getGet('active_only') === 'true';
        $hierarchical = $this->request->getGet('hierarchical') === 'true';
        $parentOnly = $this->request->getGet('parent_only') === 'true';
        $hwBreakdown = $this->request->getGet('hw_breakdown') === 'true';
        $includeSummary = $this->request->getGet('include_summary') === 'true';

        if ($hwBreakdown) {
            $result = $this->model->getHWBreakdown();
            return $this->respondSuccess($result);
        }

        if ($activeOnly && $hierarchical) {
            $tasks = $this->model->getHierarchical();
        } elseif ($activeOnly && $parentOnly) {
            $tasks = $this->model->getParentTasks();
        } elseif ($activeOnly) {
            $tasks = $this->model->scopeActive()->findAll();
        } else {
            if (!isAdmin()) {
                return $this->respondError('Akses ditolak. Hanya admin yang dapat melihat semua master tasks.', 403);
            }
            $tasks = $this->model->getAllWithStatistics();
        }

        // Format response
        $formatted = [];
        foreach ($tasks as $task) {
            if ($hierarchical) {
                $formatted[] = [
                    'id' => $task['id'],
                    'task_code' => $task['task_code'],
                    'title' => $task['title'],
                    'description' => $task['description'],
                    'default_manhour' => $task['default_manhour'],
                    'hw_ui' => $task['hw_ui'],
                    'hw_ux' => $task['hw_ux'],
                    'hw_api' => $task['hw_api'],
                    'hw_multibahasa' => $task['hw_multibahasa'],
                    'parent_id' => $task['parent_id'],
                    'parent_code' => $task['parent_code'] ?? null,
                    'parent_title' => $task['parent_title'] ?? null,
                    'task_level' => $task['task_level'],
                    'sort_order' => $task['sort_order'],
                    'display_hierarchy' => $task['display_hierarchy'] ?? null,
                    'display_text' => $task['task_level'] == 1
                        ? ($task['task_code'] . ' - ' . $task['title'])
                        : ('  └─ ' . $task['task_code'] . ' - ' . $task['title']),
                    'link_figma' => $task['link_figma'] ?? null,
                ];
            } else {
                $formatted[] = $task;
            }
        }

        if ($includeSummary) {
            $summary = $this->getTotalHWByType();
            return $this->respondSuccess([
                'data' => $formatted,
                'summary' => $summary,
            ]);
        }

        return $this->respondSuccess($formatted);
    }

    public function create(): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat membuat master task.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['title'])) {
            return $this->respondError('Title wajib diisi.', 400);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Generate task_code if not provided
            if (empty($data['task_code'])) {
                $data['task_code'] = $this->generateTaskCode($data['parent_id'] ?? null);
            }

            // Check if task code exists
            if ($this->model->taskCodeExists($data['task_code'])) {
                return $this->respondError("Task code '{$data['task_code']}' sudah ada.", 409);
            }

            // Calculate default_manhour from HW values
            $hwUi = floatval($data['hw_ui'] ?? 0);
            $hwUx = floatval($data['hw_ux'] ?? 0);
            $hwApi = floatval($data['hw_api'] ?? 0);
            $hwMultibahasa = floatval($data['hw_multibahasa'] ?? 0);
            $data['default_manhour'] = $hwUi + $hwUx + $hwApi + $hwMultibahasa;

            // Set task level
            $data['task_level'] = $data['parent_id'] ? 2 : 1;
            $data['is_active'] = $data['is_active'] ?? true;
            $data['sort_order'] = $data['sort_order'] ?? 0;

            if (!$this->model->insert($data)) {
                return $this->respondError(
                    'Gagal membuat master task. ' . implode(', ', $this->model->errors()),
                    503
                );
            }

            $masterTaskId = $this->model->getInsertID();

            // Handle assignments if provided
            if (!empty($data['assignments']) && is_array($data['assignments'])) {
                foreach ($data['assignments'] as $assignment) {
                    if (!empty($assignment['programmer_id']) && !empty($assignment['qc_id'])) {
                        $this->assignmentModel->insert([
                            'master_task_id' => $masterTaskId,
                            'programmer_id' => $assignment['programmer_id'],
                            'qc_id' => $assignment['qc_id'],
                        ]);
                    }
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->respondError('Gagal membuat master task.', 503);
            }

            return $this->respondSuccess([
                'message' => 'Master task berhasil dibuat.',
                'id' => $masterTaskId,
                'task_code' => $data['task_code'],
                'total_manhour' => $data['default_manhour'],
                'hw_breakdown' => [
                    'hw_ui' => $hwUi,
                    'hw_ux' => $hwUx,
                    'hw_api' => $hwApi,
                    'hw_multibahasa' => $hwMultibahasa,
                ],
            ], 201);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    public function update($id = null): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat mengupdate master task.', 403);
        }

        if (!$id) {
            return $this->respondError('ID master task tidak ditemukan.', 400);
        }

        $task = $this->model->find($id);
        if (!$task) {
            return $this->respondError('Master task tidak ditemukan.', 404);
        }

        $data = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Check task code uniqueness if changed
            if (isset($data['task_code']) && $data['task_code'] !== $task['task_code']) {
                if ($this->model->taskCodeExists($data['task_code'], $id)) {
                    return $this->respondError("Task code '{$data['task_code']}' sudah ada.", 409);
                }
            }

            // Recalculate default_manhour if HW values changed
            if (isset($data['hw_ui']) || isset($data['hw_ux']) || 
                isset($data['hw_api']) || isset($data['hw_multibahasa'])) {
                $hwUi = floatval($data['hw_ui'] ?? $task['hw_ui']);
                $hwUx = floatval($data['hw_ux'] ?? $task['hw_ux']);
                $hwApi = floatval($data['hw_api'] ?? $task['hw_api']);
                $hwMultibahasa = floatval($data['hw_multibahasa'] ?? $task['hw_multibahasa']);
                $data['default_manhour'] = $hwUi + $hwUx + $hwApi + $hwMultibahasa;
            }

            // Update task level if parent_id changed
            if (isset($data['parent_id'])) {
                $data['task_level'] = $data['parent_id'] ? 2 : 1;
            }

            if (!$this->model->update($id, $data)) {
                return $this->respondError(
                    'Gagal mengupdate master task. ' . implode(', ', $this->model->errors()),
                    503
                );
            }

            // Handle assignments if provided
            if (isset($data['assignments']) && is_array($data['assignments'])) {
                // Delete existing assignments
                $this->assignmentModel->where('master_task_id', $id)->delete();

                // Insert new assignments
                foreach ($data['assignments'] as $assignment) {
                    if (!empty($assignment['programmer_id']) && !empty($assignment['qc_id'])) {
                        $this->assignmentModel->insert([
                            'master_task_id' => $id,
                            'programmer_id' => $assignment['programmer_id'],
                            'qc_id' => $assignment['qc_id'],
                        ]);
                    }
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->respondError('Gagal mengupdate master task.', 503);
            }

            return $this->respondSuccess(['message' => 'Master task berhasil diupdate.']);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    public function delete($id = null): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat menghapus master task.', 403);
        }

        if (!$id) {
            return $this->respondError('ID master task tidak ditemukan.', 400);
        }

        $task = $this->model->find($id);
        if (!$task) {
            return $this->respondError('Master task tidak ditemukan.', 404);
        }

        if (!$this->model->delete($id)) {
            return $this->respondError('Gagal menghapus master task.', 503);
        }

        return $this->respondSuccess(['message' => 'Master task berhasil dihapus.']);
    }

    public function upload(): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat upload master tasks.', 403);
        }

        // Increase execution time and memory limit for large files
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $file = $this->request->getFile('excelFile');
        
        if (!$file || !$file->isValid()) {
            return $this->respondError('File tidak valid atau tidak diupload.', 400);
        }

        $extension = $file->getExtension();
        if (!in_array($extension, ['xlsx', 'xls'])) {
            return $this->respondError('Format file tidak valid. Hanya .xlsx dan .xls yang diizinkan.', 400);
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray(null, true, true, true);

            // Remove empty rows
            $data = array_filter($data, function($row) {
                return !empty(array_filter($row));
            });

            if (empty($data)) {
                return $this->respondError('File Excel kosong atau tidak memiliki data valid.', 400);
            }

            // Get headers (first row)
            $headers = array_shift($data);
            $columnMap = $this->mapExcelColumns($headers);

            $result = $this->processExcelData($data, $columnMap);

            return $this->respondSuccess($result);
        } catch (\Exception $e) {
            return $this->respondError('Error processing file: ' . $e->getMessage(), 500);
        }
    }

    public function downloadTemplate(): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat download template.', 403);
        }

        try {
            $templatePath = FCPATH . 'template_master_task.xlsx';
            
            // Check if template file exists
            if (!file_exists($templatePath)) {
                return $this->respondError('Template file not found. Please contact administrator.', 404);
            }

            $filename = 'master_tasks_template_' . date('Y-m-d') . '.xlsx';

            $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
            $this->response->setHeader('Content-Length', filesize($templatePath));
            $this->response->setHeader('Cache-Control', 'max-age=0');

            $this->response->setBody(file_get_contents($templatePath));

            return $this->response;
        } catch (\Exception $e) {
            return $this->respondError('Error downloading template: ' . $e->getMessage(), 500);
        }
    }

    private function generateTaskCode(?int $parentId = null): string
    {
        if ($parentId) {
            $parent = $this->model->find($parentId);
            if ($parent) {
                $lastChild = $this->model
                    ->where('parent_id', $parentId)
                    ->orderBy('task_code', 'DESC')
                    ->first();

                if ($lastChild && preg_match('/\.(\d+)$/', $lastChild['task_code'], $matches)) {
                    $nextNum = intval($matches[1]) + 1;
                    return $parent['task_code'] . '.' . $nextNum;
                }
                return $parent['task_code'] . '.1';
            }
        }

        // Generate new parent code
        $lastParent = $this->model
            ->where('task_level', 1)
            ->orderBy('task_code', 'DESC')
            ->first();

        if ($lastParent && preg_match('/LD-(\d+)/', $lastParent['task_code'], $matches)) {
            $nextNum = intval($matches[1]) + 1;
            return 'LD-' . $nextNum;
        }

        return 'LD-1';
    }

    private function getTotalHWByType(): array
    {
        $result = $this->model->getHWBreakdown();
        return $result ?: [
            'total_hw_ui' => 0,
            'total_hw_ux' => 0,
            'total_hw_api' => 0,
            'total_hw_multibahasa' => 0,
            'total_tasks' => 0,
        ];
    }

    private function mapExcelColumns(array $headers): array
    {
        $map = [];
        foreach ($headers as $col => $header) {
            // Normalize header: lowercase, remove extra spaces
            $header = trim(strtolower($header));
            $header = preg_replace('/\s+/', ' ', $header); // Replace multiple spaces with single space
            
            // Basic Info
            if (strpos($header, 'domestik') !== false && strpos($header, 'inter') !== false) {
                $map['domestik_inter'] = $col;
            } elseif (strpos($header, 'trigger paket') !== false) {
                $map['trigger_paket'] = $col;
            } elseif (strpos($header, 'dev team') !== false) {
                $map['dev_team'] = $col;
            } elseif (strpos($header, 'platf') !== false) {
                $map['platform'] = $col;
            } elseif (strpos($header, 'fitur') !== false && strpos($header, 'utama') !== false) {
                $map['fitur_utama'] = $col;
            } elseif (strpos($header, 'nama halaman') !== false) {
                $map['nama_halaman'] = $col;
            } elseif (strpos($header, 'kode ld') !== false) {
                $map['kode_ld'] = $col;
            } elseif (strpos($header, 'note') !== false && strpos($header, 'parent') !== false) {
                $map['note_parent_tipe'] = $col;
            } elseif ($header === 'deskripsi' || $header === 'description') {
                $map['description'] = $col;
            }
            
            // PIC assignments
            elseif (strpos($header, 'pic step 1') !== false && strpos($header, 'ui') !== false && strpos($header, 'op ai') !== false) {
                $map['pic_step1_ui_opai'] = $col;
            } elseif (strpos($header, 'pic step 1') !== false && strpos($header, 'ui') !== false && strpos($header, 'prog') !== false) {
                $map['pic_step1_ui_prog'] = $col;
            } elseif (strpos($header, 'pic step 2') !== false && strpos($header, 'ux') !== false && strpos($header, 'op ai') !== false && strpos($header, 'multi') === false) {
                $map['pic_step2_ux_opai'] = $col;
            } elseif (strpos($header, 'pic step 2') !== false && strpos($header, 'ux') !== false && strpos($header, 'prog') !== false && strpos($header, 'multi') === false) {
                $map['pic_step2_ux_prog'] = $col;
            } elseif (strpos($header, 'pic step 2') !== false && strpos($header, 'ux') !== false && strpos($header, 'multi') !== false && strpos($header, 'op ai') !== false) {
                $map['pic_step2_ux_multi_opai'] = $col;
            } elseif (strpos($header, 'pic step 2') !== false && strpos($header, 'ux') !== false && strpos($header, 'multi') !== false && strpos($header, 'prog') !== false) {
                $map['pic_step2_ux_multi_prog'] = $col;
            } elseif (strpos($header, 'pic step 3') !== false && strpos($header, 'api') !== false && strpos($header, 'op ai') !== false) {
                $map['pic_step3_api_opai'] = $col;
            } elseif (strpos($header, 'pic step 3') !== false && strpos($header, 'api') !== false && strpos($header, 'prog') !== false) {
                $map['pic_step3_api_prog'] = $col;
            } elseif (strpos($header, 'pic step 4') !== false && strpos($header, 'integrasi') !== false && strpos($header, 'op ai') !== false) {
                $map['pic_step4_integrasi_opai'] = $col;
            } elseif (strpos($header, 'pic step 4') !== false && strpos($header, 'integrasi') !== false && strpos($header, 'prog') !== false) {
                $map['pic_step4_integrasi_prog'] = $col;
            }
            
            // Status and Links
            elseif ($header === 'status') {
                $map['status_master'] = $col;
            } elseif (strpos($header, 'link ko') !== false) {
                $map['link_ko'] = $col;
            } elseif (strpos($header, 'tanggal input hw') !== false) {
                $map['tanggal_input_hw'] = $col;
            } elseif (strpos($header, 'pic copy hw') !== false) {
                $map['pic_copy_hw'] = $col;
            } elseif ($header === 'keterangan') {
                $map['keterangan'] = $col;
            } elseif (strpos($header, 'link figma') !== false) {
                $map['link_figma'] = $col;
            } elseif (strpos($header, 'status list api') !== false) {
                $map['status_list_api'] = $col;
            } elseif (strpos($header, 'api calls') !== false) {
                $map['api_calls'] = $col;
            } elseif (strpos($header, 'qty api') !== false) {
                $map['qty_api'] = $col;
            }
            
            // UI tracking
            elseif (strpos($header, 'ui') !== false && strpos($header, 'klasifikasi plan') !== false) {
                $map['ui_klasifikasi_plan_ai'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'klasifikasi hasil') !== false) {
                $map['ui_klasifikasi_hasil'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'op ai') !== false) {
                $map['ui_hw_plan_opai'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'prog') !== false) {
                $map['ui_hw_plan_prog'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'hw hasil') !== false && strpos($header, 'op ai') !== false) {
                $map['ui_hw_hasil_opai'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'hw hasil') !== false && strpos($header, 'prog') !== false) {
                $map['ui_hw_hasil_prog'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'tgl plan') !== false && strpos($header, 'op ai') !== false) {
                $map['ui_tgl_plan_opai'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'tgl hasil') !== false && strpos($header, 'op ai') !== false) {
                $map['ui_tgl_hasil_opai'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'tgl plan') !== false && strpos($header, 'prog') !== false) {
                $map['ui_tgl_plan_prog'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'tgl hasil') !== false && strpos($header, 'prog') !== false) {
                $map['ui_tgl_hasil_prog'] = $col;
            } elseif (strpos($header, 'ui') !== false && strpos($header, 'screenshot done') !== false) {
                $map['ui_screenshot_done'] = $col;
            }
            
            // UX tracking
            elseif (strpos($header, 'ux') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'op ai') !== false) {
                $map['ux_hw_plan_opai'] = $col;
            } elseif (strpos($header, 'ux') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'prog') !== false) {
                $map['ux_hw_plan_prog'] = $col;
            }
            
            // Multibahasa tracking
            elseif (strpos($header, 'multibahasa') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'op ai') !== false) {
                $map['multi_hw_plan_opai'] = $col;
            } elseif (strpos($header, 'multibahasa') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'prog') !== false) {
                $map['multi_hw_plan_prog'] = $col;
            }
            
            // API tracking
            elseif (strpos($header, 'api') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'op ai') !== false) {
                $map['api_hw_plan_opai'] = $col;
            } elseif (strpos($header, 'api') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'prog') !== false) {
                $map['api_hw_plan_prog'] = $col;
            }
            
            // Integrasi Modul tracking
            elseif (strpos($header, 'integrasi modul') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'op ai') !== false) {
                $map['integrasi_hw_plan_opai'] = $col;
            } elseif (strpos($header, 'integrasi modul') !== false && strpos($header, 'hw plan') !== false && strpos($header, 'prog') !== false) {
                $map['integrasi_hw_plan_prog'] = $col;
            }
        }
        return $map;
    }

    private function processExcelData(array $data, array $columnMap): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $processedTasks = [];
        $parentTasks = [];
        $errors = [];
        $successful = 0;
        $skipped = 0;

        try {
            // Sync Users and Personnel first
            $personnelMap = $this->syncUsersAndPersonnel($data, $columnMap);
            
            // First pass: Process parent tasks
            $batchSize = 100;
            $count = 0;

            foreach ($data as $rowIndex => $row) {
                $rowNumber = $rowIndex + 2;

                try {
                    $taskData = $this->parseRowData($row, $columnMap, $rowNumber);
                    
                    if ($taskData['is_parent']) {
                        $result = $this->createMasterTaskFromExcel($taskData, null);
                        if ($result['success']) {
                            $parentTasks[$taskData['task_code']] = $result['id'];
                            $this->createAssignments($result['id'], $taskData, $personnelMap);
                            $successful++;
                        } else {
                            $errors[] = "Row {$rowNumber}: " . $result['message'];
                            $skipped++;
                        }
                    } else {
                        $processedTasks[] = $taskData;
                    }

                    $count++;
                    if ($count % $batchSize === 0) {
                        $db->transComplete();
                        if ($db->transStatus() === false) {
                            throw new \Exception('Database transaction failed during batch processing');
                        }
                        $db->transStart();
                    }

                } catch (\Exception $e) {
                    $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                    $skipped++;
                }
            }

            // Second pass: Process child tasks
            foreach ($processedTasks as $taskData) {
                try {
                    $parentCode = $taskData['parent_code'] ?? null;
                    $parentId = $parentCode && isset($parentTasks[$parentCode]) ? $parentTasks[$parentCode] : null;

                    $result = $this->createMasterTaskFromExcel($taskData, $parentId);
                    if ($result['success']) {
                        $this->createAssignments($result['id'], $taskData, $personnelMap);
                        $successful++;
                    } else {
                        $errors[] = "Row {$taskData['row_number']}: " . $result['message'];
                        $skipped++;
                    }

                    $count++;
                    if ($count % $batchSize === 0) {
                        $db->transComplete();
                        if ($db->transStatus() === false) {
                            throw new \Exception('Database transaction failed during batch processing');
                        }
                        $db->transStart();
                    }

                } catch (\Exception $e) {
                    $errors[] = "Row {$taskData['row_number']}: " . $e->getMessage();
                    $skipped++;
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            return [
                'success' => true,
                'message' => "Berhasil memproses {$successful} tasks, {$skipped} skipped.",
                'successful' => $successful,
                'skipped' => $skipped,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            $db->transRollback();
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'errors' => $errors,
            ];
        }
    }

    private function parseRowData(array $row, array $columnMap, int $rowNumber): array
    {
        // Helper function to safely get value from row
        $getValue = function($key) use ($row, $columnMap) {
            return isset($columnMap[$key]) ? trim($row[$columnMap[$key]] ?? '') : '';
        };
        
        $getFloatValue = function($key) use ($row, $columnMap) {
            return isset($columnMap[$key]) ? floatval($row[$columnMap[$key]] ?? 0) : 0;
        };
        
        $getIntValue = function($key) use ($row, $columnMap) {
            return isset($columnMap[$key]) ? intval($row[$columnMap[$key]] ?? 0) : 0;
        };

        $kodeLD = $getValue('kode_ld');
        $note = $getValue('note_parent_tipe');
        $isParent = strpos($note, '- Parent') !== false || strpos($note, 'Parent') !== false;

        $parentCode = null;
        if (!$isParent && preg_match('/(LD-\\d+)/', $note, $matches)) {
            $parentCode = $matches[1];
        }

        $data = [
            'row_number' => $rowNumber,
            // Basic fields
            'domestik_inter' => $getValue('domestik_inter'),
            'trigger_paket' => $getValue('trigger_paket'),
            'dev_team' => $getValue('dev_team'),
            'platform' => $getValue('platform'),
            'fitur_utama' => $getValue('fitur_utama'),
            'nama_halaman' => $getValue('nama_halaman'),
            'kode_ld' => $kodeLD,
            'note_parent_tipe' => $note,
            'description' => $getValue('description'),
            
            // Use nama_halaman as title
            'title' => $getValue('nama_halaman'),
            'task_code' => $kodeLD,
            
            // PIC assignments
            'pic_step1_ui_opai' => $getValue('pic_step1_ui_opai'),
            'pic_step1_ui_prog' => $getValue('pic_step1_ui_prog'),
            'pic_step2_ux_opai' => $getValue('pic_step2_ux_opai'),
            'pic_step2_ux_prog' => $getValue('pic_step2_ux_prog'),
            'pic_step2_ux_multi_opai' => $getValue('pic_step2_ux_multi_opai'),
            'pic_step2_ux_multi_prog' => $getValue('pic_step2_ux_multi_prog'),
            'pic_step3_api_opai' => $getValue('pic_step3_api_opai'),
            'pic_step3_api_prog' => $getValue('pic_step3_api_prog'),
            'pic_step4_integrasi_opai' => $getValue('pic_step4_integrasi_opai'),
            'pic_step4_integrasi_prog' => $getValue('pic_step4_integrasi_prog'),
            
            // Status and links
            'status_master' => $getValue('status_master'),
            'link_ko' => $getValue('link_ko'),
            'tanggal_input_hw' => $getValue('tanggal_input_hw'),
            'pic_copy_hw' => $getValue('pic_copy_hw'),
            'keterangan' => $getValue('keterangan'),
            'link_figma' => $getValue('link_figma'),
            'status_list_api' => $getValue('status_list_api'),
            'api_calls' => $getValue('api_calls'),
            'qty_api' => $getIntValue('qty_api'),
            
            // UI tracking
            'ui_klasifikasi_plan_ai' => $getValue('ui_klasifikasi_plan_ai'),
            'ui_klasifikasi_hasil' => $getValue('ui_klasifikasi_hasil'),
            'ui_hw_plan_opai' => $getFloatValue('ui_hw_plan_opai'),
            'ui_hw_plan_prog' => $getFloatValue('ui_hw_plan_prog'),
            'ui_hw_hasil_opai' => $getFloatValue('ui_hw_hasil_opai'),
            'ui_hw_hasil_prog' => $getFloatValue('ui_hw_hasil_prog'),
            
            // New HW structure:
            // - hw_ui_opai: Operator AI untuk UI
            // - hw_ui: Programmer untuk UI
            // - hw_ux: Programmer untuk UX
            // - hw_api: Programmer untuk API
            // - hw_multibahasa: Programmer untuk Multibahasa (keep for backward compatibility)
            // - hw_integrasi_modul: Programmer untuk Integrasi Modul
            
            'hw_ui_opai' => $getFloatValue('ui_hw_plan_opai'),
            'hw_ui' => $getFloatValue('ui_hw_plan_prog'),
            'hw_ux' => $getFloatValue('ux_hw_plan_prog'),
            'hw_api' => $getFloatValue('api_hw_plan_prog'),
            'hw_multibahasa' => $getFloatValue('multi_hw_plan_prog'),
            'hw_integrasi_modul' => $getFloatValue('integrasi_hw_plan_prog'),
            
            'is_parent' => $isParent,
            'parent_code' => $parentCode,
        ];
        
        return $data;
    }

    private function createMasterTaskFromExcel(array $taskData, ?int $parentId): array
    {
        if (empty($taskData['task_code']) || empty($taskData['title'])) {
            return [
                'success' => false,
                'message' => 'Task code dan title wajib diisi.',
            ];
        }

        // Check if task code exists
        if ($this->model->taskCodeExists($taskData['task_code'])) {
            $existing = $this->model->where('task_code', $taskData['task_code'])->first();
            if ($existing) {
                 $defaultManhour = ($taskData['hw_ui_opai'] ?? 0) + 
                         ($taskData['hw_ui'] ?? 0) + 
                         ($taskData['hw_ux'] ?? 0) + 
                         ($taskData['hw_api'] ?? 0) + 
                         ($taskData['hw_multibahasa'] ?? 0) + 
                         ($taskData['hw_integrasi_modul'] ?? 0);

                $data = [
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'hw_ui_opai' => $taskData['hw_ui_opai'] ?? 0,
                    'hw_ui' => $taskData['hw_ui'] ?? 0,
                    'hw_ux' => $taskData['hw_ux'] ?? 0,
                    'hw_api' => $taskData['hw_api'] ?? 0,
                    'hw_multibahasa' => $taskData['hw_multibahasa'] ?? 0,
                    'hw_integrasi_modul' => $taskData['hw_integrasi_modul'] ?? 0,
                    'default_manhour' => $defaultManhour,
                    'parent_id' => $parentId,
                    'task_level' => $parentId ? 2 : 1,
                    // Update other fields
                    'domestik_inter' => $taskData['domestik_inter'] ?? null,
                    'trigger_paket' => $taskData['trigger_paket'] ?? null,
                    'dev_team' => $taskData['dev_team'] ?? null,
                    'platform' => $taskData['platform'] ?? null,
                    'fitur_utama' => $taskData['fitur_utama'] ?? null,
                    'nama_halaman' => $taskData['nama_halaman'] ?? null,
                    'note_parent_tipe' => $taskData['note_parent_tipe'] ?? null,
                    'pic_step1_ui_opai' => $taskData['pic_step1_ui_opai'] ?? null,
                    'pic_step1_ui_prog' => $taskData['pic_step1_ui_prog'] ?? null,
                    'pic_step2_ux_opai' => $taskData['pic_step2_ux_opai'] ?? null,
                    'pic_step2_ux_prog' => $taskData['pic_step2_ux_prog'] ?? null,
                    'pic_step2_ux_multi_opai' => $taskData['pic_step2_ux_multi_opai'] ?? null,
                    'pic_step2_ux_multi_prog' => $taskData['pic_step2_ux_multi_prog'] ?? null,
                    'pic_step3_api_opai' => $taskData['pic_step3_api_opai'] ?? null,
                    'pic_step3_api_prog' => $taskData['pic_step3_api_prog'] ?? null,
                    'pic_step4_integrasi_opai' => $taskData['pic_step4_integrasi_opai'] ?? null,
                    'pic_step4_integrasi_prog' => $taskData['pic_step4_integrasi_prog'] ?? null,
                    'status_master' => $taskData['status_master'] ?? null,
                    'link_ko' => $taskData['link_ko'] ?? null,
                    'tanggal_input_hw' => $taskData['tanggal_input_hw'] ?? null,
                    'pic_copy_hw' => $taskData['pic_copy_hw'] ?? null,
                    'keterangan' => $taskData['keterangan'] ?? null,
                    'link_figma' => $taskData['link_figma'] ?? null,
                    'status_list_api' => $taskData['status_list_api'] ?? null,
                    'api_calls' => $taskData['api_calls'] ?? null,
                    'qty_api' => $taskData['qty_api'] ?? null,
                    'ui_klasifikasi_plan_ai' => $taskData['ui_klasifikasi_plan_ai'] ?? null,
                    'ui_klasifikasi_hasil' => $taskData['ui_klasifikasi_hasil'] ?? null,
                    'ui_hw_plan_opai' => $taskData['ui_hw_plan_opai'] ?? null,
                    'ui_hw_plan_prog' => $taskData['ui_hw_plan_prog'] ?? null,
                    'ui_hw_hasil_opai' => $taskData['ui_hw_hasil_opai'] ?? null,
                    'ui_hw_hasil_prog' => $taskData['ui_hw_hasil_prog'] ?? null,
                ];
                
                $this->model->update($existing['id'], $data);
                return [
                    'success' => true,
                    'id' => $existing['id'],
                    'message' => "Task '{$taskData['task_code']}' updated.",
                ];
            }
        }

        $defaultManhour = ($taskData['hw_ui_opai'] ?? 0) + 
                         ($taskData['hw_ui'] ?? 0) + 
                         ($taskData['hw_ux'] ?? 0) + 
                         ($taskData['hw_api'] ?? 0) + 
                         ($taskData['hw_multibahasa'] ?? 0) + 
                         ($taskData['hw_integrasi_modul'] ?? 0);

        // Prepare data array with all fields
        $data = [
            // Core fields
            'task_code' => $taskData['task_code'],
            'title' => $taskData['title'],
            'description' => $taskData['description'],
            'hw_ui_opai' => $taskData['hw_ui_opai'] ?? 0,
            'hw_ui' => $taskData['hw_ui'] ?? 0,
            'hw_ux' => $taskData['hw_ux'] ?? 0,
            'hw_api' => $taskData['hw_api'] ?? 0,
            'hw_multibahasa' => $taskData['hw_multibahasa'] ?? 0,
            'hw_integrasi_modul' => $taskData['hw_integrasi_modul'] ?? 0,
            'default_manhour' => $defaultManhour,
            'parent_id' => $parentId,
            'task_level' => $parentId ? 2 : 1,
            'is_active' => true,
            'sort_order' => 0,
            
            // New template fields
            'domestik_inter' => $taskData['domestik_inter'] ?? null,
            'trigger_paket' => $taskData['trigger_paket'] ?? null,
            'dev_team' => $taskData['dev_team'] ?? null,
            'platform' => $taskData['platform'] ?? null,
            'fitur_utama' => $taskData['fitur_utama'] ?? null,
            'nama_halaman' => $taskData['nama_halaman'] ?? null,
            'kode_ld' => $taskData['kode_ld'] ?? null,
            'note_parent_tipe' => $taskData['note_parent_tipe'] ?? null,
            
            // PIC assignments
            'pic_step1_ui_opai' => $taskData['pic_step1_ui_opai'] ?? null,
            'pic_step1_ui_prog' => $taskData['pic_step1_ui_prog'] ?? null,
            'pic_step2_ux_opai' => $taskData['pic_step2_ux_opai'] ?? null,
            'pic_step2_ux_prog' => $taskData['pic_step2_ux_prog'] ?? null,
            'pic_step2_ux_multi_opai' => $taskData['pic_step2_ux_multi_opai'] ?? null,
            'pic_step2_ux_multi_prog' => $taskData['pic_step2_ux_multi_prog'] ?? null,
            'pic_step3_api_opai' => $taskData['pic_step3_api_opai'] ?? null,
            'pic_step3_api_prog' => $taskData['pic_step3_api_prog'] ?? null,
            'pic_step4_integrasi_opai' => $taskData['pic_step4_integrasi_opai'] ?? null,
            'pic_step4_integrasi_prog' => $taskData['pic_step4_integrasi_prog'] ?? null,
            
            // Status and links
            'status_master' => $taskData['status_master'] ?? null,
            'link_ko' => $taskData['link_ko'] ?? null,
            'tanggal_input_hw' => $taskData['tanggal_input_hw'] ?? null,
            'pic_copy_hw' => $taskData['pic_copy_hw'] ?? null,
            'keterangan' => $taskData['keterangan'] ?? null,
            'link_figma' => $taskData['link_figma'] ?? null,
            'status_list_api' => $taskData['status_list_api'] ?? null,
            'api_calls' => $taskData['api_calls'] ?? null,
            'qty_api' => $taskData['qty_api'] ?? null,
            
            // UI tracking
            'ui_klasifikasi_plan_ai' => $taskData['ui_klasifikasi_plan_ai'] ?? null,
            'ui_klasifikasi_hasil' => $taskData['ui_klasifikasi_hasil'] ?? null,
            'ui_hw_plan_opai' => $taskData['ui_hw_plan_opai'] ?? null,
            'ui_hw_plan_prog' => $taskData['ui_hw_plan_prog'] ?? null,
            'ui_hw_hasil_opai' => $taskData['ui_hw_hasil_opai'] ?? null,
            'ui_hw_hasil_prog' => $taskData['ui_hw_hasil_prog'] ?? null,
        ];

        if ($this->model->insert($data)) {
            return [
                'success' => true,
                'id' => $this->model->getInsertID(),
                'message' => "Task '{$taskData['task_code']}' berhasil dibuat.",
            ];
        }

        return [
            'success' => false,
            'message' => 'Gagal membuat task: ' . implode(', ', $this->model->errors()),
        ];
    }

    private function syncUsersAndPersonnel(array $data, array $columnMap): array
    {
        $userModel = new UserModel();
        $programmerModel = new ProgrammerModel();
        $qcModel = new QCPersonnelModel();

        $programmerMap = [];
        $qcMap = [];

        // Helper to get value
        $getValue = function($row, $key) use ($columnMap) {
            return isset($columnMap[$key]) ? trim($row[$columnMap[$key]] ?? '') : '';
        };

        // Collect all unique names
        $programmerNames = [];
        $qcNames = [];

        foreach ($data as $row) {
            // Collect Programmers (Op AI)
            $progKeys = [
                'pic_step1_ui_opai', 'pic_step2_ux_opai', 'pic_step2_ux_multi_opai',
                'pic_step3_api_opai', 'pic_step4_integrasi_opai', 'ui_hw_plan_opai',
                'ui_hw_hasil_opai', 'ux_hw_plan_opai', 'multi_hw_plan_opai',
                'api_hw_plan_opai', 'integrasi_hw_plan_opai'
            ];
            foreach ($progKeys as $key) {
                $name = $getValue($row, $key);
                if (!empty($name) && $name !== '-') {
                    $programmerNames[strtolower($name)] = $name;
                }
            }

            // Collect QCs (Prog)
            $qcKeys = [
                'pic_step1_ui_prog', 'pic_step2_ux_prog', 'pic_step2_ux_multi_prog',
                'pic_step3_api_prog', 'pic_step4_integrasi_prog', 'ui_hw_plan_prog',
                'ui_hw_hasil_prog', 'ux_hw_plan_prog', 'multi_hw_plan_prog',
                'api_hw_plan_prog', 'integrasi_hw_plan_prog'
            ];
            foreach ($qcKeys as $key) {
                $name = $getValue($row, $key);
                if (!empty($name) && $name !== '-') {
                    $qcNames[strtolower($name)] = $name;
                }
            }
        }

        // Process Programmers
        foreach ($programmerNames as $name) {
            // Check if exists in programmers table
            $programmer = $programmerModel->where('name', $name)->first();
            if (!$programmer) {
                $cleanName = preg_replace('/[^a-zA-Z0-9]/', '.', $name);
                $cleanName = preg_replace('/\.+/', '.', $cleanName);
                $cleanName = trim($cleanName, '.');
                $email = strtolower($cleanName) . '@system.local';
                
                $programmerModel->insert([
                    'name' => $name,
                    'email' => $email
                ]);
                $programmerId = $programmerModel->getInsertID();
            } else {
                $programmerId = $programmer['id'];
            }
            $programmerMap[strtolower($name)] = $programmerId;

            // Check if exists in users table
            $user = $userModel->where('ref_id', $programmerId)->where('role', 'programmer')->first();
            if (!$user) {
                $cleanName = preg_replace('/[^a-zA-Z0-9]/', '.', $name);
                $cleanName = preg_replace('/\.+/', '.', $cleanName);
                $cleanName = trim($cleanName, '.');
                $email = strtolower($cleanName) . '@system.local';
                
                // Check if email exists in users, if so append random
                if ($userModel->where('email', $email)->first()) {
                    $email = strtolower($cleanName) . '.' . rand(100, 999) . '@system.local';
                }
                
                $userModel->insert([
                    'email' => $email,
                    'password' => password_hash('123456', PASSWORD_DEFAULT),
                    'name' => $name,
                    'role' => 'programmer',
                    'ref_id' => $programmerId,
                    'is_active' => 1
                ]);
            }
        }

        // Process QCs
        foreach ($qcNames as $name) {
            // Check if exists in qc_personnel table
            $qc = $qcModel->where('name', $name)->first();
            if (!$qc) {
                $cleanName = preg_replace('/[^a-zA-Z0-9]/', '.', $name);
                $cleanName = preg_replace('/\.+/', '.', $cleanName);
                $cleanName = trim($cleanName, '.');
                $email = strtolower($cleanName) . '@system.local';
                
                $qcModel->insert([
                    'name' => $name,
                    'email' => $email
                ]);
                $qcId = $qcModel->getInsertID();
            } else {
                $qcId = $qc['id'];
            }
            $qcMap[strtolower($name)] = $qcId;

            // Check if exists in users table
            $user = $userModel->where('ref_id', $qcId)->where('role', 'qc')->first();
            if (!$user) {
                $cleanName = preg_replace('/[^a-zA-Z0-9]/', '.', $name);
                $cleanName = preg_replace('/\.+/', '.', $cleanName);
                $cleanName = trim($cleanName, '.');
                $email = strtolower($cleanName) . '@system.local';
                
                // Check if email exists in users
                if ($userModel->where('email', $email)->first()) {
                    $email = strtolower($cleanName) . '.' . rand(100, 999) . '@system.local';
                }

                $userModel->insert([
                    'email' => $email,
                    'password' => password_hash('123456', PASSWORD_DEFAULT),
                    'name' => $name,
                    'role' => 'qc',
                    'ref_id' => $qcId,
                    'is_active' => 1
                ]);
            }
        }

        return [
            'programmers' => $programmerMap,
            'qc' => $qcMap
        ];
    }

    private function createAssignments(int $masterTaskId, array $taskData, array $personnelMap)
    {
        $steps = [
            [
                'prog' => 'pic_step1_ui_opai',
                'qc' => 'pic_step1_ui_prog'
            ],
            [
                'prog' => 'pic_step2_ux_opai',
                'qc' => 'pic_step2_ux_prog'
            ],
            [
                'prog' => 'pic_step2_ux_multi_opai',
                'qc' => 'pic_step2_ux_multi_prog'
            ],
            [
                'prog' => 'pic_step3_api_opai',
                'qc' => 'pic_step3_api_prog'
            ],
            [
                'prog' => 'pic_step4_integrasi_opai',
                'qc' => 'pic_step4_integrasi_prog'
            ]
        ];

        foreach ($steps as $step) {
            $progName = $taskData[$step['prog']] ?? null;
            $qcName = $taskData[$step['qc']] ?? null;

            if ($progName && $progName !== '-' && $qcName && $qcName !== '-') {
                $progId = $personnelMap['programmers'][strtolower($progName)] ?? null;
                $qcId = $personnelMap['qc'][strtolower($qcName)] ?? null;

                if ($progId && $qcId) {
                    $exists = $this->assignmentModel
                        ->where('master_task_id', $masterTaskId)
                        ->where('programmer_id', $progId)
                        ->where('qc_id', $qcId)
                        ->first();

                    if (!$exists) {
                        $this->assignmentModel->insert([
                            'master_task_id' => $masterTaskId,
                            'programmer_id' => $progId,
                            'qc_id' => $qcId
                        ]);
                    }
                }
            }
        }
    }
}

