<?php declare(strict_types=1);

namespace Flark\Frame;

use Flark\Patterns\Singleton;

/**
 * Ponto de partida da aplicação
 *
 * @author Kesley Martins
 *
 * @extends Singleton
 */
final class Engine extends Singleton
{
    private static Router $router;

    public function __construct()
    {
        self::$router = Router::getInstance();
    }

    /**
     * Método para realizar a configuração de rotas
     *
     * @param callable(): mixed $function
     */
    public function setupRoutes(callable $function): void
    {
        $function(self::$router);
    }

    public function start(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];

        if (isset($_POST['_method']) && $_POST['_method']) {
            $requestMethod = $_POST['_method'];
        }

        session_start();

        self::$router->dispatch($requestUri, $requestMethod);
    }
}
