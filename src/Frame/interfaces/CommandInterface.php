<?php declare(strict_types=1);

namespace Flark\Frame\interfaces;

/**
 * Contrato para os comandos da aplicação
 *
 * @author Kesley Martins
 */
interface CommandInterface
{
    /**
     * Entrypoint do comando
     *
     * @return void
     */
    public function run(): void;

    /**
     * Descrição base do comando
     * - É mostrado na lista de comandos
     *
     * @return string
     */
    public static function description(): string;

    /**
     * @TODO - Será mostrado ao executar o comando
     * - flark help [command]
     *
     * @return string
     */
    public static function help(): string;
}
