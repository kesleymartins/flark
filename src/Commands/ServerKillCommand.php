<?php
namespace Flark\Commands;

use Flark\Core\Server;
use Flark\Frame\interfaces\CommandInterface;

class ServerKillCommand implements CommandInterface
{
    public function run(): void
    {
        $server = new Server();
        $server->stop();
    }

    public static function description(): string
    {
        return 'Kill the executing Server';
    }

    public static function help(): string
    {
        return 'TODO';
    }
}
