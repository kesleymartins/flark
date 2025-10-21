<?php

namespace Flark\Commands;

use Flark\Core\Server;
use Flark\Frame\interfaces\CommandInterface;

final class ServerStartCommand implements CommandInterface
{
    public function __construct(
        private string $host = 'localhost',
        private string $port = '3798'
    ) {}

    public function run(): void
    {
        $server = new Server($this->host, $this->port);
        $result = $server->start();

        echo var_dump($result);
    }

    public static function description(): string
    {
        return 'Start server at localhost:3798 by default';
    }

    public static function help(): string
    {
        return 'TODO!';
    }
}
