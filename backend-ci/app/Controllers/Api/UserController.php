<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseApiController
{
    protected $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        $users = $this->model->orderBy('name', 'ASC')->findAll();
        // Remove password from response
        foreach ($users as &$user) {
            unset($user['password']);
        }
        return $this->respondSuccess($users);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);

        if (empty($data['email']) || empty($data['password']) || empty($data['name']) || empty($data['role'])) {
            return $this->respondError('Email, password, name, and role are required.', 400);
        }

        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['is_active'] = 1;

        if (!$this->model->insert($data)) {
            return $this->respondError(
                'Failed to create user. ' . implode(', ', $this->model->errors()),
                503
            );
        }

        return $this->respondSuccess(['message' => 'User created successfully.'], 201);
    }

    public function update($id = null)
    {
        if (!$id) {
            return $this->respondError('User ID is required.', 400);
        }

        $data = $this->request->getJSON(true);

        // If password is provided, hash it
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']); // Don't update password if empty
        }

        if (!$this->model->update($id, $data)) {
            return $this->respondError(
                'Failed to update user. ' . implode(', ', $this->model->errors()),
                503
            );
        }

        return $this->respondSuccess(['message' => 'User updated successfully.']);
    }

    public function delete($id = null)
    {
        if (!$id) {
            return $this->respondError('User ID is required.', 400);
        }

        if (!$this->model->delete($id)) {
            return $this->respondError('Failed to delete user.', 503);
        }

        return $this->respondSuccess(['message' => 'User deleted successfully.']);
    }
}
