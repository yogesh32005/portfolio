<?php

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    public function all(): array
    {
        $statement = $this->db->query('SELECT id, name, slug FROM categories ORDER BY name ASC');
        return $statement->fetchAll();
    }
}
