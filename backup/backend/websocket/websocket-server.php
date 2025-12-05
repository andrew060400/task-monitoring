<?php
// websocket/websocket-server.php
require_once '../vendor/autoload.php';

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class TaskMonitoringWebSocket implements MessageComponentInterface {
    protected $clients;
    protected $rooms;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->rooms = array();
        echo "Task Monitoring WebSocket Server started.\n";
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        
        // Get query parameters for authentication (if needed)
        $query = $conn->httpRequest->getUri()->getQuery();
        parse_str($query, $params);
        
        // Store connection info
        $conn->userId = $params['user_id'] ?? null;
        $conn->userRole = $params['user_role'] ?? null;
        
        echo "New connection! ({$conn->resourceId})\n";
        
        // Send welcome message
        $conn->send(json_encode([
            'type' => 'connection',
            'message' => 'Connected to Task Monitoring WebSocket',
            'connectionId' => $conn->resourceId
        ]));
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        try {
            $data = json_decode($msg, true);
            
            if (!$data || !isset($data['type'])) {
                $from->send(json_encode([
                    'type' => 'error',
                    'message' => 'Invalid message format'
                ]));
                return;
            }

            echo "Message received: " . $msg . "\n";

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
        } catch (Exception $e) {
            echo "Error processing message: " . $e->getMessage() . "\n";
            $from->send(json_encode([
                'type' => 'error',
                'message' => 'Error processing message'
            ]));
        }
    }

    public function onClose(ConnectionInterface $conn) {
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
        
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }

    private function joinRoom(ConnectionInterface $conn, $room) {
        if (!isset($this->rooms[$room])) {
            $this->rooms[$room] = array();
        }
        
        $this->rooms[$room][$conn->resourceId] = $conn;
        
        $conn->send(json_encode([
            'type' => 'room_joined',
            'room' => $room,
            'message' => "Joined room: $room"
        ]));
        
        echo "Connection {$conn->resourceId} joined room: $room\n";
    }

    private function leaveRoom(ConnectionInterface $conn, $room) {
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
            
            echo "Connection {$conn->resourceId} left room: $room\n";
        }
    }

    private function broadcastToRoom($room, $data, $exclude = null) {
        if (!isset($this->rooms[$room])) {
            return;
        }

        foreach ($this->rooms[$room] as $connectionId => $conn) {
            if ($exclude && $conn === $exclude) {
                continue;
            }
            
            try {
                $conn->send(json_encode($data));
            } catch (Exception $e) {
                echo "Error sending to connection $connectionId: " . $e->getMessage() . "\n";
                // Remove bad connection
                unset($this->rooms[$room][$connectionId]);
            }
        }
    }

    private function broadcastToAll($data, $exclude = null) {
        foreach ($this->clients as $client) {
            if ($exclude && $client === $exclude) {
                continue;
            }
            
            try {
                $client->send(json_encode($data));
            } catch (Exception $e) {
                echo "Error broadcasting to connection {$client->resourceId}: " . $e->getMessage() . "\n";
            }
        }
        
        echo "Broadcasted message to " . count($this->clients) . " clients\n";
    }

    public function getUserConnections($userId) {
        $connections = array();
        
        foreach ($this->clients as $client) {
            if ($client->userId == $userId) {
                $connections[] = $client;
            }
        }
        
        return $connections;
    }

    public function getRoleConnections($role) {
        $connections = array();
        
        foreach ($this->clients as $client) {
            if ($client->userRole == $role) {
                $connections[] = $client;
            }
        }
        
        return $connections;
    }
}

// Create and run the server
$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new TaskMonitoringWebSocket()
        )
    ),
    8080, // Port
    '0.0.0.0' // Listen on all interfaces
);

echo "WebSocket server running on port 8080\n";
echo "Connect using: ws://localhost:8082\n";
echo "Press Ctrl+C to stop the server\n\n";

$server->run();
?>