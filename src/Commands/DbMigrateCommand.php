<?php declare(strict_types=1);

namespace Flark\Commands;

use Flark\Frame\interfaces\CommandInterface;

final class DbMigrateCommand implements CommandInterface
{
    public function run(): void
    {
        echo 'Migrating DB' . PHP_EOL;
    }

    public static function description(): string 
    {
        return 'execute all DB migrations';
    }

    public static function help(): string
    {
        return "TODO!";
    }
}
