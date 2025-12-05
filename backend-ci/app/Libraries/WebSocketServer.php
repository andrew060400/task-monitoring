<?php

namespace App\Libraries;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class WebSocketServer implements MessageComponentInterface
{
    protected $clients;
    protected $rooms;

    public function __construct()
    {
        $this->clients = new \SplObjectStorage;
        $this->rooms = [];
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        
        // Get query parameters for authentication
        $query = $conn->httpRequest->getUri()->getQuery();
        parse_str($query, $params);
        
        // Store connection info
        $conn->userId = $params['user_id'] ?? null;
        $conn->userRole = $params['user_role'] ?? null;
        
        log_message('info', "WebSocket: New connection ({$conn->resourceId})");
        
        // Send welcome message
        $conn->send(json_encode([
            'type' => 'connection',
            'message' => 'Connected to Task Monitoring WebSocket',
            'connectionId' => $conn->resourceId
        ]));
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        try {
            $data = json_decode($msg, true);
            
            if (!$data || !isset($data['type'])) {
                $from->send(json_encode([
                    'type' => 'error',
                    'message' => 'Invalid message format'
                ]));
                return;
            }

            log_message('debug', "WebSocket: Message received from {$from->resourceId}: " . $msg);

            switch ($data['type']) {
                case 'join_room':
                    $this->joinRoom($from, $data['room'] ?? 'default');
                    break;
                    
                case 'leave_room':
                    $this->leaveRoom($from, $data['room'] ?? 'default');
                    break;
                    
                case 'task_created':
                case 'task_updated':
                case 'task_deleted':
                case 'status_update':
                    $this->broadcastToAll($data, $from);
                    break;
                    
                case 'ping':
                    $from->send(json_encode([
                        'type' => 'pong',
                        'timestamp' => time()
                    ]));
                    break;
                    
                default:
                    $from->send(json_encode([
                        'type' => 'error',
                        'message' => 'Unknown message type: ' . $data['type']
                    ]));
                    break;
            }
        } catch (\Exception $e) {
            log_message('error', "WebSocket: Error processing message: " . $e->getMessage());
            $from->send(json_encode([
                'type' => 'error',
                'message' => 'Error processing message'
            ]));
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        
        // Remove from all rooms
        foreach ($this->rooms as $room => $connections) {
            if (isset($connections[$conn->resourceId])) {
                unset($this->rooms[$room][$conn->resourceId]);
                if (empty($this->rooms[$room])) {
                    unset($this->rooms[$room]);
                }
            }
        }
        
        log_message('info', "WebSocket: Connection {$conn->resourceId} has disconnected");
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        log_message('error', "WebSocket: Error on connection {$conn->resourceId}: " . $e->getMessage());
        $conn->close();
    }

    private function joinRoom(ConnectionInterface $conn, $room)
    {
        if (!isset($this->rooms[$room])) {
            $this->rooms[$room] = [];
        }
        
        $this->rooms[$room][$conn->resourceId] = $conn;
        
        $conn->send(json_encode([
            'type' => 'room_joined',
            'room' => $room,
            'message' => "Joined room: $room"
        ]));
        
        log_message('info', "WebSocket: Connection {$conn->resourceId} joined room: $room");
    }

    private function leaveRoom(ConnectionInterface $conn, $room)
    {
        if (isset($this->rooms[$room][$conn->resourceId])) {
            unset($this->rooms[$room][$conn->resourceId]);
            
            if (empty($this->rooms[$room])) {
                unset($this->rooms[$room]);
            }
            
            $conn->send(json_encode([
                'type' => 'room_left',
                'room' => $room,
                'message' => "Left room: $room"
            ]));
            
            log_message('info', "WebSocket: Connection {$conn->resourceId} left room: $room");
        }
    }

    private function broadcastToRoom($room, $data, $exclude = null)
    {
        if (!isset($this->rooms[$room])) {
            return;
        }

        foreach ($this->rooms[$room] as $connectionId => $conn) {
            if ($exclude && $conn === $exclude) {
                continue;
            }
            
            try {
                $conn->send(json_encode($data));
            } catch (\Exception $e) {
                log_message('error', "WebSocket: Error sending to connection $connectionId: " . $e->getMessage());
                // Remove bad connection
                unset($this->rooms[$room][$connectionId]);
            }
        }
    }

    private function broadcastToAll($data, $exclude = null)
    {
        $count = 0;
        foreach ($this->clients as $client) {
            if ($exclude && $client === $exclude) {
                continue;
            }
            
            try {
                $client->send(json_encode($data));
                $count++;
            } catch (\Exception $e) {
                log_message('error', "WebSocket: Error broadcasting to connection {$client->resourceId}: " . $e->getMessage());
            }
        }
        
        log_message('debug', "WebSocket: Broadcasted message to $count clients");
    }

    public function getUserConnections($userId)
    {
        $connections = [];
        
        foreach ($this->clients as $client) {
            if ($client->userId == $userId) {
                $connections[] = $client;
            }
        }
        
        return $connections;
    }

    public function getRoleConnections($role)
    {
        $connections = [];
        
        foreach ($this->clients as $client) {
            if ($client->userRole == $role) {
                $connections[] = $client;
            }
        }
        
        return $connections;
    }

    public function broadcastTaskUpdate($taskData, $eventType = 'task_updated')
    {
        $this->broadcastToAll([
            'type' => $eventType,
            'data' => $taskData,
            'timestamp' => time()
        ]);
    }
}

