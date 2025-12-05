<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Commands extends BaseConfig
{
    public array $commands = [
        'websocket:serve' => \App\Commands\WebSocketServerCommand::class,
    ];
}

