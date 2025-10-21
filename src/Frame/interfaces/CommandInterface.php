<?php declare(strict_types=1);

namespace Flark\Frame\interfaces;

interface CommandInterface
{
    /**
     * oxi
     *
     * @return void
     */
    public function run(): void;
    public static function description(): string;
    public static function help(): string;
}
