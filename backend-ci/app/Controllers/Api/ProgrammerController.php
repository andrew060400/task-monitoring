<?php

namespace App\Controllers\Api;

use App\Models\ProgrammerModel;

class ProgrammerController extends BaseApiController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ProgrammerModel();
    }

    public function index()
    {
        $programmers = $this->model->orderBy('name', 'ASC')->findAll();

        // Add has_revision flag
        $result = [];
        foreach ($programmers as $programmer) {
            $programmer['has_revision'] = $this->model->hasMustRevisedTask($programmer['id']);
            $result[] = $programmer;
        }

        return $this->respondSuccess($result);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);

        if (empty($data['name']) || empty($data['email'])) {
            return $this->respondError('Nama dan email wajib diisi.', 400);
        }

        if (!$this->model->insert($data)) {
            return $this->respondError(
                'Gagal membuat programmer. ' . implode(', ', $this->model->errors()),
                503
            );
        }

        return $this->respondSuccess(['message' => 'Programmer berhasil dibuat.'], 201);
    }
}

