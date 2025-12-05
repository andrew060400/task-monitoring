<?php

namespace App\Controllers\Api;

use App\Models\QCPersonnelModel;

class QCPersonnelController extends BaseApiController
{
    protected $model;

    public function __construct()
    {
        $this->model = new QCPersonnelModel();
    }

    public function index()
    {
        $qcPersonnel = $this->model->orderBy('name', 'ASC')->findAll();
        return $this->respondSuccess($qcPersonnel);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);

        if (empty($data['name']) || empty($data['email'])) {
            return $this->respondError('Nama dan email wajib diisi.', 400);
        }

        if (!$this->model->insert($data)) {
            return $this->respondError(
                'Gagal membuat QC Personnel. ' . implode(', ', $this->model->errors()),
                503
            );
        }

        return $this->respondSuccess(['message' => 'QC Personnel berhasil dibuat.'], 201);
    }
}

