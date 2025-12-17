<?php

declare(strict_types=1);

namespace App\Models;

class MenuItem
{
    public int $id;

    public string $name;

    public ?int $parent_id;

    public function __construct(array $data)
    {
        $this->id = (int) $data['id'];
        $this->name = $data['name'];
        $this->parent_id = isset($data['parent_id']) ? (int) $data['parent_id'] : null;
    }
}

