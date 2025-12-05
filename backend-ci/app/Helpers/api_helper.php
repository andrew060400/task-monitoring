<?php

/**
 * API Helper Functions
 * 
 * Helper functions untuk API endpoints dan URL generation
 */

if (!function_exists('api_url')) {
    /**
     * Generate API URL
     */
    function api_url(string $endpoint = ''): string
    {
        $baseUrl = site_url('api');
        return $endpoint ? rtrim($baseUrl, '/') . '/' . ltrim($endpoint, '/') : $baseUrl;
    }
}

if (!function_exists('api_endpoint')) {
    /**
     * Get API endpoint mapping
     * Maps old endpoints to new CI4 routes
     */
    function api_endpoint(string $oldEndpoint): string
    {
        $mapping = [
            'login.php' => 'login',
            'logout.php' => 'logout',
            'check-auth.php' => 'check-auth',
            'programmers.php' => 'programmers',
            'qc-personnel.php' => 'qc-personnel',
            'tasks.php' => 'tasks',
            'master-tasks.php' => 'master-tasks',
            'upload-master-tasks.php' => 'upload-master-tasks',
            'download-template.php' => 'download-template',
            'update-task-status.php' => 'update-task-status',
            'plan-alokasi.php' => 'plan-alokasi',
            'programmer-qc-assignments.php' => 'programmer-qc-assignments',
            'master-task-assignments.php' => 'master-task-assignments',
            'admin-dashboard.php' => 'admin-dashboard',
        ];

        // Remove .php extension if present
        $endpoint = str_replace('.php', '', $oldEndpoint);
        
        // Return mapped endpoint or original if not found
        return $mapping[$oldEndpoint] ?? $endpoint;
    }
}

