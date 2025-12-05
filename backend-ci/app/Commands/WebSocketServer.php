<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use App\Libraries\WebSocketServer;

class WebSocketServerCommand extends BaseCommand
{
    protected $group       = 'websocket';
    protected $name        = 'websocket:serve';
    protected $description = 'Start the WebSocket server for real-time updates';

    public function run(array $params)
    {
        $port = $params[0] ?? 8080;
        $host = $params[1] ?? '0.0.0.0';

        CLI::write("Starting WebSocket server...", 'green');
        CLI::write("Port: $port", 'yellow');
        CLI::write("Host: $host", 'yellow');
        CLI::write("Connect using: ws://localhost:$port", 'cyan');
        CLI::write("Press Ctrl+C to stop the server\n", 'yellow');

        try {
            $server = IoServer::factory(
                new HttpServer(
                    new WsServer(
                        new WebSocketServer()
                    )
                ),
                $port,
                $host
            );

            CLI::write("WebSocket server is running!", 'green');
            $server->run();
        } catch (\Exception $e) {
            CLI::error("Error starting WebSocket server: " . $e->getMessage());
            exit(1);
        }
    }
}

