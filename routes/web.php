<?php

use App\Controllers\MenuController;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Repositories\MenuRepository;
use App\Services\MenuService;

return function (Router $router, callable $resolver): void {
    $router->get('/menu', function (Request $request, Response $response) use ($resolver) {
        $controller = $resolver(MenuController::class);
        $controller->index($response);
    });
};

