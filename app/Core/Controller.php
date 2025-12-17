<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
}

