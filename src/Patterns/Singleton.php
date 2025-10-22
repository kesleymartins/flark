<?php declare(strict_types=1);

namespace Flark\Patterns;

/**
 * Mantém objetos únicos na aplicação
 *
 * @author Kesley Martins
 */
abstract class Singleton
{
    protected static array $instances = [];

    public static function getInstance(): static
    {
        $class = static::class;

        return self::$instances[$class] ??= new static();
    }
}
