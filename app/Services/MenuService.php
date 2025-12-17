<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\MenuRepository;

class MenuService
{
    private MenuRepository $repository;

    public function __construct(MenuRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getMenuTree(): array
    {
        $items = $this->repository->all();
        $byParent = [];

        foreach ($items as $item) {
            $byParent[$item->parent_id ?? 0][] = $item;
        }

        $build = function ($parentId) use (&$build, $byParent) {
            $children = $byParent[$parentId] ?? [];
            $result = [];
            foreach ($children as $child) {
                $result[] = [
                    'id' => $child->id,
                    'name' => $child->name,
                    'children' => $build($child->id),
                ];
            }
            return $result;
        };

        return $build(0);
    }
}

