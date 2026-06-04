<?php

namespace App\Models;

use App\Core\Model;

class Skill extends Model
{
    public function all(): array
    {
        $statement = $this->db->query("
            SELECT id, name, category, proficiency, icon_class, display_order, is_active, created_at
            FROM skills
            ORDER BY display_order ASC, id ASC
        ");

        return $statement->fetchAll();
    }
}
