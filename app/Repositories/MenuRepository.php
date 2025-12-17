<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\MenuItem;
use PDO;

class MenuRepository
{
    private PDO $pdo;

    public function __construct(Database $db)
    {
        $this->pdo = $db->pdo();
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT id, name, parent_id FROM menu_items ORDER BY id ASC');
        $rows = $stmt->fetchAll();

        return array_map(fn ($row) => new MenuItem($row), $rows);
    }
}

