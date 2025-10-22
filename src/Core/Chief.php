<?php declare(strict_types=1);

namespace Flark\Core;

use Flark\Frame\interfaces\CommandInterface;
use Flark\Patterns\Singleton;

/**
 * Gerencia e executa os comandos criados
 *
 * @author Kesley Martins
 */
final class Chief extends Singleton
{
    /** @var  CommandInterface[] $commands */
    private array $commands;

    public function __construct()
    {
        self::loadCommands();
    }

    public function listCommands()
    {
        foreach ($this->commands as $name => $class) {
            echo str_pad("flark $name", 30, ' ', STR_PAD_RIGHT) . "- {$class::description()}" . PHP_EOL;
        }
    }

    public function execute(string $command, array $args = [])
    {
        if (!isset($this->commands[$command])) {
            echo var_dump('Execute flark help to show command list.');
            return;
        }

        $command = $this->commands[$command];
        /** @var CommandInterface */
        $command = new $command(...$args);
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
                echo var_dump($className);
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
