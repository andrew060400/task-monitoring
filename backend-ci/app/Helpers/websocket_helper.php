<?php

/**
 * WebSocket Helper Functions
 * 
 * Helper functions untuk broadcast WebSocket messages
 */

if (!function_exists('broadcastWebSocket')) {
    /**
     * Broadcast WebSocket message
     * 
     * Note: This requires the WebSocket server to be running
     * Run: php spark websocket:serve
     */
    function broadcastWebSocket(string $type, array $data, ?string $room = null): void
    {
        // WebSocket broadcasting akan dilakukan melalui external service
        // atau bisa menggunakan Redis pub/sub untuk komunikasi dengan WebSocket server
        // Untuk sekarang, kita akan log saja
        
        log_message('info', "WebSocket broadcast: type=$type, room=" . ($room ?? 'all'));
        
        // TODO: Implement actual WebSocket broadcasting
        // Option 1: Use Redis pub/sub
        // Option 2: Use HTTP request to WebSocket server
        // Option 3: Use shared memory/file for communication
    }
}

if (!function_exists('broadcastTaskUpdate')) {
    /**
     * Broadcast task update to WebSocket clients
     */
    function broadcastTaskUpdate(array $taskData, string $eventType = 'task_updated'): void
    {
        broadcastWebSocket($eventType, [
            'task' => $taskData,
            'timestamp' => time()
        ]);
    }
}

