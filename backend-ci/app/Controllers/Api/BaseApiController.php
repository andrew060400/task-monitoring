<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Config\Cors;

abstract class BaseApiController extends ResourceController
{
    protected $format = 'json';

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->setCorsHeaders();
    }

    /**
     * Set CORS headers
     */
    protected function setCorsHeaders(): void
    {
        $cors = config('Cors');

        if ($cors->enabled) {
            $origin = $this->request->getHeaderLine('Origin');
            
            if (in_array('*', $cors->allowedOrigins) || in_array($origin, $cors->allowedOrigins)) {
                $this->response->setHeader('Access-Control-Allow-Origin', $origin ?: '*');
            }

            $this->response->setHeader('Access-Control-Allow-Methods', implode(', ', $cors->allowedMethods));
            $this->response->setHeader('Access-Control-Allow-Headers', implode(', ', $cors->allowedHeaders));
            
            if ($cors->allowCredentials) {
                $this->response->setHeader('Access-Control-Allow-Credentials', 'true');
            }

            if ($cors->maxAge > 0) {
                $this->response->setHeader('Access-Control-Max-Age', (string)$cors->maxAge);
            }
        }

        // Handle preflight requests
        if ($this->request->getMethod() === 'options') {
            $this->response->setStatusCode(200);
            $this->response->send();
            exit;
        }
    }

    protected function respondSuccess(array $data = [], int $status = 200)
    {
        return $this->respond([
            'status' => 'success',
            'data'   => $data,
        ], $status);
    }

    protected function respondError(string $message, int $status = 400, array $extra = [])
    {
        return $this->respond(array_merge([
            'status'  => 'error',
            'message' => $message,
        ], $extra), $status);
    }
}

