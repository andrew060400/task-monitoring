<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Cors extends BaseConfig
{
    /**
     * Enable CORS
     */
    public bool $enabled = true;

    /**
     * Allowed origins
     */
    public array $allowedOrigins = ['*'];

    /**
     * Allowed methods
     */
    public array $allowedMethods = ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'];

    /**
     * Allowed headers
     */
    public array $allowedHeaders = ['Content-Type', 'Authorization', 'X-Requested-With'];

    /**
     * Exposed headers
     */
    public array $exposedHeaders = [];

    /**
     * Max age
     */
    public int $maxAge = 3600;

    /**
     * Allow credentials
     */
    public bool $allowCredentials = true;
}

