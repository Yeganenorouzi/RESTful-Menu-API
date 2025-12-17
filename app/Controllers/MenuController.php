<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Services\MenuService;

class MenuController
{
    private MenuService $service;

    public function __construct(MenuService $service)
    {
        $this->service = $service;
    }

    public function index(Response $response): void
    {
        $menu = $this->service->getMenuTree();
        $response->json($menu);
    }
}

