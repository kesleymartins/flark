<?php declare(strict_types=1);

namespace Flark\Core;

use Flark\Frame\interfaces\CommandInterface;
use Flark\Patterns\Singleton;

final class Commander extends Singleton
{
    /** @var  CommandInterface[] $commands*/
    private array $commands;

    public function __construct()
    {
        self::loadCommands();
    }

    public function listCommands()
    {
        foreach ($this->commands as $name => $class) {
            echo "flark $name - {$class::description()}" . PHP_EOL;
        }
    }

    public function hasCommand(string $command): bool
    {
        return isset($this->commands[$command]);
    }

    public function makeCommand(string $command): void
    {
        $command = new $this->commands[$command];
        $command->run();
    }

    private function loadCommands()
    {
        $namespace = 'Flark\\Commands\\';
        $path = __DIR__ . '/../Commands';

        $files = glob("$path/*.php");

        foreach ($files as $file) {
            $className = $namespace . basename($file, '.php');

            if (!class_exists($className)) {
                throw new \DomainException('Class não definida');
            }

            $reflection = new \ReflectionClass($className);
            if (!$reflection->isInstantiable()) {
                throw new \InvalidArgumentException('O comando deve ser instanciavel.');
            }

            $shortName = $reflection->getShortName();
            $shortName = preg_replace('/(?<!^)[A-Z]/', ':$0', $shortName);
            $shortName = strtolower($shortName);
            $shortName = preg_replace('/:command$/', '', $shortName);

            $this->commands[$shortName] = $className;
        }
    }
}
