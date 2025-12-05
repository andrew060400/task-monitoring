<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $user = $session->get('user');

        if (!$user) {
            return $this->unauthorizedResponse($request);
        }

        // Check if user is active
        if (isset($user['is_active']) && !$user['is_active']) {
            $session->destroy();
            return $this->unauthorizedResponse($request, 'Akun Anda telah dinonaktifkan.');
        }

        // Role-based access control
        if (!empty($arguments)) {
            $role = $user['role'] ?? null;
            if (!in_array($role, $arguments, true)) {
                return Services::response()
                    ->setJSON([
                        'status'  => 'error',
                        'message' => 'Akses ditolak. Role yang diizinkan: ' . implode(', ', $arguments),
                    ])
                    ->setStatusCode(403);
            }
        }

        // Update last activity (optional - untuk session timeout)
        // $session->set('last_activity', time());
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }

    private function unauthorizedResponse(RequestInterface $request, ?string $message = null): ResponseInterface
    {
        $isAjax = $request->isAJAX() || 
                  strpos($request->getHeaderLine('Accept'), 'application/json') !== false ||
                  strpos($request->getHeaderLine('Content-Type'), 'application/json') !== false;

        if ($isAjax) {
            return Services::response()
                ->setJSON([
                    'status'  => 'error',
                    'message' => $message ?? 'Authentication required.',
                ])
                ->setStatusCode(401);
        }

        return redirect()->to('/login');
    }
}

