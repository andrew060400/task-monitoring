<?php

namespace App\Controllers\Api;

use App\Models\ProgrammerModel;
use App\Models\QCPersonnelModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseApiController
{
    public function login(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);

        if (empty($payload['email']) || empty($payload['password'])) {
            return $this->respondError('Email dan password wajib diisi.', 422);
        }

        $userModel = new UserModel();
        $user = $userModel->findActiveByEmail($payload['email']);

        if (!$user || !password_verify($payload['password'], $user['password'])) {
            return $this->respondError('Email atau password tidak valid.', 401);
        }

        $userData = $this->buildSessionPayload($user);

        session()->set('user', $userData);

        $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        return $this->respondSuccess([
            'user' => $userData,
        ]);
    }

    public function logout(): ResponseInterface
    {
        session()->destroy();

        return $this->respondSuccess([
            'message' => 'Logout berhasil.',
        ]);
    }

    public function check(): ResponseInterface
    {
        $sessionUser = session('user');
        if (!$sessionUser) {
            return $this->respondError('Belum login.', 401);
        }

        return $this->respondSuccess([
            'user' => $sessionUser,
        ]);
    }

    private function buildSessionPayload(array $user): array
    {
        $name = $user['name'];

        if (in_array($user['role'], ['programmer', 'programmer_backend', 'programmer_app', 'operator_ai']) && $user['ref_id']) {
            $name = (new ProgrammerModel())
                ->select('name')
                ->find($user['ref_id'])['name'] ?? $name;
        }

        if ($user['role'] === 'qc' && $user['ref_id']) {
            $name = (new QCPersonnelModel())
                ->select('name')
                ->find($user['ref_id'])['name'] ?? $name;
        }

        return [
            'id'     => $user['id'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'ref_id' => $user['ref_id'],
            'name'   => $name,
        ];
    }
}

