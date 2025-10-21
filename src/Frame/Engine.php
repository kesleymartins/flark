<?php

namespace Flark\Frame;

use Flark\Patterns\Singleton;

class Engine extends Singleton
{
    private static Router $router;

    public function __construct()
    {
        self::$router = Router::getInstance();
    }

    /**
     * @param callable(): mixed $function
     */
    public function setupRoutes(callable $function): void
    {
        $function(self::$router);
    }

    public function start(string $requestedRoute, $action): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        if (isset($_POST['_method']) && $_POST['_method']) {
            $requestMethod = $_POST['_method'];
        }

        session_start();

        self::$router->dispatch($requestedRoute, $action);
    }
}
