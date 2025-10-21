<?php

namespace Flark;

use Flark\Core\Commander;
use Flark\Patterns\Singleton;

class Engine extends Singleton
{
    private Commander $commander;

    public function __construct()
    {
        $this->commander = Commander::getInstance();
    }

    public function execCommand(string $command, array $args = [])
    {
        $commander = $this->commander;

        match ($commander->hasCommand($command)) {
            true => $commander->makeCommand($command),
            false => (function () {
                echo var_dump("Execute flark help to show command list.");
            })(),
        };
    }
}
