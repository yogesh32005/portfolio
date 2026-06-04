<?php

namespace App\Models;

use App\Core\Model;

class Review extends Model
{
    public function forProduct(int $productId): array
    {
        $statement = $this->db->prepare(
            'SELECT t.rating, NULL AS title, t.content AS comment, t.created_at, t.client_name AS name
             FROM testimonials t
             WHERE t.project_id = :product_id AND t.status = \'approved\'
             ORDER BY t.created_at DESC'
        );
        $statement->execute(['product_id' => $productId]);
        return $statement->fetchAll();
    }
}
