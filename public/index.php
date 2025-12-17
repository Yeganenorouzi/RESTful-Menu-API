<?php

declare(strict_types=1);

$config = require __DIR__ . '/../bootstrap.php';

use App\Controllers\MenuController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Repositories\MenuRepository;
use App\Services\MenuService;

$db = new Database($config['db']);
$request = new Request();
$response = new Response();
$router = new Router();

$instances = [];
$resolver = function (string $class) use (&$instances, $db, &$resolver) {
    if (isset($instances[$class])) {
        return $instances[$class];
    }

    switch ($class) {
        case MenuRepository::class:
            $instances[$class] = new MenuRepository($db);
            break;
        case MenuService::class:
            $instances[$class] = new MenuService(
                $resolver(MenuRepository::class)
            );
            break;
        case MenuController::class:
            $instances[$class] = new MenuController(
                $resolver(MenuService::class)
            );
            break;
        default:
            throw new RuntimeException('Unknown dependency: ' . $class);
    }

    return $instances[$class];
};

$routes = require __DIR__ . '/../routes/web.php';
$routes($router, $resolver);

$router->dispatch($request, $response);

