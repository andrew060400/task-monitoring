<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\MasterTaskModel;
use App\Models\MasterTaskAssignmentModel;
use App\Models\UserModel;
use App\Models\ProgrammerModel;
use App\Models\QCPersonnelModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportExcel extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'import:excel';
    protected $description = 'Import Master Tasks from Excel';

    protected $model;
    protected $assignmentModel;

    public function run(array $params)
    {
        $this->model = new MasterTaskModel();
        $this->assignmentModel = new MasterTaskAssignmentModel();

        $filePath = 'c:\xampp\htdocs\task-monitoring\file_upload.xlsx';
        
        if (!file_exists($filePath)) {
            CLI::error("File not found: $filePath");
            return;
        }

        ini_set('memory_limit', '-1');
        set_time_limit(0);

        CLI::write("Processing file: $filePath");

        try {
            $reader = IOFactory::createReaderForFile($filePath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray(null, true, true, true);

            // Remove empty rows
            $data = array_filter($data, function($row) {
                return !empty(array_filter($row));
            });

            if (empty($data)) {
                CLI::error('File Excel kosong atau tidak memiliki data valid.');
                return;
            }

            // Get headers (first row)
            $headers = array_shift($data);
            $columnMap = $this->mapExcelColumns($headers);

            $result = $this->processExcelData($data, $columnMap);

            if ($result['success']) {
                CLI::write($result['message'], 'green');
                if (!empty($result['errors'])) {
                    CLI::write("Errors encountered:", 'yellow');
                    foreach ($result['errors'] as $error) {
                        CLI::write("- $error");
                    }
                }
            } else {
                CLI::error($result['message']);
                if (!empty($result['errors'])) {
                    foreach ($result['errors'] as $error) {
                        CLI::write("- $error");
                    }
                }
            }

        } catch (\Exception $e) {
            CLI::error('Error processing file: ' . $e->getMessage());
        }
    }

    private function mapExcelColumns(array $headers): array
    {
        $map = [];
        foreach ($headers as $col => $header) {
            $header = trim(strtolower($header));
            $header = preg_replace('/\s+/', ' ', $header);
            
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
        
        // Sync Users and Personnel first (Fast enough)
        $personnelMap = $this->syncUsersAndPersonnel($data, $columnMap);
        
        // Load existing Master Tasks and Tasks into memory to avoid N+1 queries
        $masterTaskMap = $this->loadMasterTaskMap(); // code -> id
        $taskMap = $this->loadTaskMap(); // master_task_id -> id

        $processedTasks = [];
        $parentTasks = [];
        $errors = [];
        $successful = 0;

        // Parse all rows first
        $parsedRows = [];
        foreach ($data as $rowIndex => $row) {
            $rowNumber = $rowIndex + 2;
            try {
                $taskData = $this->parseRowData($row, $columnMap, $rowNumber);
                if ($taskData['task_code']) {
                    $parsedRows[] = $taskData;
                }
            } catch (\Exception $e) {
                $errors[] = "Row {$rowNumber}: " . $e->getMessage();
            }
        }

        // Separate Parents and Children
        $parents = [];
        $children = [];
        foreach ($parsedRows as $row) {
            if ($row['is_parent']) {
                $parents[] = $row;
            } else {
                $children[] = $row;
            }
        }

        // Process Parents
        $this->processBatch($parents, $personnelMap, $masterTaskMap, $taskMap, $successful, $errors, null);

        // Refresh Master Task Map to include newly created parents
        $masterTaskMap = $this->loadMasterTaskMap();

        // Process Children
        $this->processBatch($children, $personnelMap, $masterTaskMap, $taskMap, $successful, $errors, $masterTaskMap);

        return [
            'success' => true,
            'message' => "Import completed. Successfully processed: $successful tasks.",
            'errors' => $errors
        ];
    }

    private function processBatch(array $rows, array $personnelMap, array &$masterTaskMap, array &$taskMap, int &$successful, array &$errors, ?array $parentMap)
    {
        $db = \Config\Database::connect();
        $chunkSize = 500;
        $chunks = array_chunk($rows, $chunkSize);

        foreach ($chunks as $chunk) {
            $db->transStart();

            $masterTasksToInsert = [];
            $masterTasksToUpdate = [];
            $tasksToInsert = [];
            $tasksToUpdate = [];
            
            // 1. Prepare Master Tasks Upsert
            foreach ($chunk as $row) {
                $code = $row['task_code'];
                $parentId = null;
                if (!$row['is_parent'] && $parentMap) {
                    $parentCode = $row['parent_code'] ?? null;
                    $parentId = $parentCode && isset($parentMap[$parentCode]) ? $parentMap[$parentCode] : null;
                }

                $mtData = [
                    'task_code' => $code,
                    'title' => $row['title'],
                    'description' => $row['description'] ?? '',
                    'link_figma' => $row['link_figma'] ?? '',
                    'hw_ui_opai' => $row['ui_hw_plan_opai'] ?? 0,
                    'hw_ui' => $row['ui_hw_plan_prog'] ?? 0,
                    'hw_ux' => $row['ux_hw_plan_prog'] ?? 0,
                    'hw_api' => $row['api_hw_plan_prog'] ?? 0,
                    'hw_integrasi_modul' => $row['integrasi_hw_plan_prog'] ?? 0,
                    'default_manhour' => $row['default_manhour'] ?? 0,
                    'parent_id' => $parentId,
                    'task_level' => $row['is_parent'] ? 1 : 2,
                    'is_active' => 1,
                    'sort_order' => 0
                ];

                if (isset($masterTaskMap[$code])) {
                    $mtData['id'] = $masterTaskMap[$code];
                    $masterTasksToUpdate[] = $mtData;
                } else {
                    $masterTasksToInsert[] = $mtData;
                }
            }

            if (!empty($masterTasksToUpdate)) {
                $this->model->skipValidation(true);
                $this->model->updateBatch($masterTasksToUpdate, 'id');
            }
            if (!empty($masterTasksToInsert)) {
                $this->model->skipValidation(true);
                $this->model->insertBatch($masterTasksToInsert);
            }

            // Refresh Master Task Map for this chunk to get IDs for Tasks
            // We only need to fetch IDs for the codes in this chunk
            $codesInChunk = array_column($chunk, 'task_code');
            $updatedMap = $this->loadMasterTaskMap($codesInChunk);
            // Merge into main map
            $masterTaskMap = $masterTaskMap + $updatedMap;

            // 2. Prepare Tasks Upsert
            foreach ($chunk as $row) {
                $code = $row['task_code'];
                if (!isset($masterTaskMap[$code])) continue; // Should not happen

                $mtId = $masterTaskMap[$code];
                
                // Determine Programmer and QC
                $programmerId = $this->findProgrammer($row, $personnelMap);
                $qcId = $this->findQC($row, $personnelMap);

                if (!$programmerId) continue; // Skip if no programmer

                $tData = [
                    'master_task_id' => $mtId,
                    'title' => $row['title'],
                    'manhour' => $row['default_manhour'] ?? 0,
                    'programmer_id' => $programmerId,
                    'qc_id' => $qcId,
                    'status' => 'BELUM_DIKERJAKAN' // Default
                ];

                if (isset($taskMap[$mtId])) {
                    $tData['id'] = $taskMap[$mtId];
                    // Don't overwrite status on update if you want to preserve progress
                    unset($tData['status']); 
                    $tasksToUpdate[] = $tData;
                } else {
                    $tasksToInsert[] = $tData;
                }
            }

            if (!empty($tasksToUpdate)) {
                $db->table('tasks')->updateBatch($tasksToUpdate, 'id');
            }
            if (!empty($tasksToInsert)) {
                $db->table('tasks')->insertBatch($tasksToInsert);
            }

            // Refresh Task Map
            $mtIdsInChunk = array_values(array_intersect_key($masterTaskMap, array_flip($codesInChunk)));
            $updatedTaskMap = $this->loadTaskMap($mtIdsInChunk);
            $taskMap = $taskMap + $updatedTaskMap;

            // 3. Prepare Assignments
            $assignmentsToInsert = [];
            $taskIdsToClean = [];

            foreach ($chunk as $row) {
                $code = $row['task_code'];
                if (!isset($masterTaskMap[$code])) continue;
                $mtId = $masterTaskMap[$code];
                if (!isset($taskMap[$mtId])) continue;
                $taskId = $taskMap[$mtId];

                $taskIdsToClean[] = $taskId;

                $mappings = [
                    'ui_opai' => ['pic' => 'pic_step1_ui_opai', 'hw' => 'ui_hw_plan_opai'],
                    'ux' => ['pic' => 'pic_step2_ux_opai', 'hw' => 'ux_hw_plan_opai'],
                    'api' => ['pic' => 'pic_step3_api_opai', 'hw' => 'api_hw_plan_opai'],
                    'integrasi_modul' => ['pic' => 'pic_step4_integrasi_opai', 'hw' => 'integrasi_hw_plan_opai']
                ];

                foreach ($mappings as $role => $cols) {
                    if (!empty($row[$cols['pic']]) && $row[$cols['pic']] !== '-') {
                        $name = strtolower($row[$cols['pic']]);
                        if (isset($personnelMap['programmers'][$name])) {
                            $pId = $personnelMap['programmers'][$name];
                            $hw = isset($row[$cols['hw']]) ? floatval($row[$cols['hw']]) : 0;
                            $assignmentsToInsert[] = [
                                'task_id' => $taskId,
                                'role' => $role,
                                'user_id' => $pId,
                                'manhour' => $hw,
                            ];
                        }
                    }
                }
            }

            if (!empty($taskIdsToClean)) {
                $db->table('task_assignments')->whereIn('task_id', $taskIdsToClean)->delete();
            }
            if (!empty($assignmentsToInsert)) {
                $db->table('task_assignments')->insertBatch($assignmentsToInsert);
            }

            $db->transComplete();
            $successful += count($chunk);
        }
    }

    private function findProgrammer($row, $personnelMap) {
        $progKeys = ['pic_step1_ui_opai', 'pic_step2_ux_opai', 'pic_step3_api_opai', 'pic_step4_integrasi_opai'];
        foreach ($progKeys as $key) {
            if (!empty($row[$key]) && $row[$key] !== '-') {
                $name = strtolower($row[$key]);
                if (isset($personnelMap['programmers'][$name])) {
                    return $personnelMap['programmers'][$name];
                }
            }
        }
        return null;
    }

    private function findQC($row, $personnelMap) {
        $qcKeys = ['pic_step1_ui_prog', 'pic_step2_ux_prog', 'pic_step3_api_prog', 'pic_step4_integrasi_prog'];
        foreach ($qcKeys as $key) {
            if (!empty($row[$key]) && $row[$key] !== '-') {
                $name = strtolower($row[$key]);
                if (isset($personnelMap['qc'][$name])) {
                    return $personnelMap['qc'][$name];
                }
            }
        }
        if (!empty($personnelMap['qc'])) {
            return reset($personnelMap['qc']);
        }
        return null;
    }

    private function loadMasterTaskMap(array $codes = null): array {
        $builder = $this->model->select('id, task_code');
        if ($codes) {
            $builder->whereIn('task_code', $codes);
        }
        $query = $builder->get();
        $map = [];
        foreach ($query->getResultArray() as $row) {
            $map[$row['task_code']] = $row['id'];
        }
        return $map;
    }

    private function loadTaskMap(array $masterTaskIds = null): array {
        $db = \Config\Database::connect();
        $builder = $db->table('tasks')->select('id, master_task_id');
        if ($masterTaskIds) {
            $builder->whereIn('master_task_id', $masterTaskIds);
        }
        $query = $builder->get();
        $map = [];
        foreach ($query->getResultArray() as $row) {
            $map[$row['master_task_id']] = $row['id'];
        }
        return $map;
    }

    private function syncUsersAndPersonnel(array $data, array $columnMap): array
    {
        $userModel = new UserModel();
        $programmerModel = new ProgrammerModel();
        $qcModel = new QCPersonnelModel();

        $programmerNames = [];
        $qcNames = [];

        $getValue = function($row, $key) use ($columnMap) {
            return isset($columnMap[$key]) ? trim($row[$columnMap[$key]]) : null;
        };

        foreach ($data as $row) {
            // Op AI mapped to Programmers (Makers)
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

            // Prog mapped to QC (Reviewers/Other)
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

        $programmerMap = [];
        $qcMap = [];

        // Process Programmers
        foreach ($programmerNames as $name) {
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

            $user = $userModel->where('ref_id', $qcId)->where('role', 'qc')->first();
            if (!$user) {
                $cleanName = preg_replace('/[^a-zA-Z0-9]/', '.', $name);
                $cleanName = preg_replace('/\.+/', '.', $cleanName);
                $cleanName = trim($cleanName, '.');
                $email = strtolower($cleanName) . '@system.local';
                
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

    private function parseRowData(array $row, array $columnMap, int $rowNumber): array
    {
        $getValue = function($key) use ($row, $columnMap) {
            return isset($columnMap[$key]) ? trim($row[$columnMap[$key]]) : null;
        };

        $taskCode = $getValue('kode_ld');
        if (empty($taskCode)) {
            throw new \Exception("Task code is missing");
        }

        $title = $getValue('nama_halaman');
        if (empty($title)) {
            throw new \Exception("Title is missing");
        }

        // Determine if parent or child
        $isParent = false;
        $parentCode = null;
        
        // Logic: If code has no dots (e.g. LD-01) it's parent. If dots (LD-01.1) it's child.
        // Or check note_parent_tipe
        $note = $getValue('note_parent_tipe');
        if (stripos($note, 'parent') !== false) {
            $isParent = true;
        } else {
            // Fallback to dot logic
            if (strpos($taskCode, '.') === false) {
                $isParent = true;
            } else {
                // Extract parent code
                $parts = explode('.', $taskCode);
                array_pop($parts);
                $parentCode = implode('.', $parts);
            }
        }

        // Calculate Manhours
        $hw = 0;
        $hw += floatval($getValue('ui_hw_plan_opai') ?? 0);
        $hw += floatval($getValue('ux_hw_plan_opai') ?? 0);
        $hw += floatval($getValue('api_hw_plan_opai') ?? 0);
        $hw += floatval($getValue('integrasi_hw_plan_opai') ?? 0);

        // Map all fields
        $data = [
            'row_number' => $rowNumber,
            'task_code' => $taskCode,
            'title' => $title,
            'description' => $getValue('description'),
            'is_parent' => $isParent,
            'parent_code' => $parentCode,
            'default_manhour' => $hw,
            'link_figma' => $getValue('link_figma'),
        ];

        // Add all PIC and HW fields
        foreach ($columnMap as $key => $col) {
            if (strpos($key, 'pic_') === 0 || strpos($key, '_hw_') !== false) {
                $data[$key] = $getValue($key);
            }
        }

        return $data;
    }
}
