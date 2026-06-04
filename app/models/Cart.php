<?php

namespace App\Models;

use App\Core\Model;

class Cart extends Model
{
    public function addItem(int $userId, int $productId, int $quantity): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO cart_items (user_id, product_id, quantity, created_at, updated_at)
             VALUES (:user_id, :product_id, :quantity, NOW(), NOW())
             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity), updated_at = NOW()'
        );

        $statement->execute([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }

    public function items(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT ci.id, ci.quantity, p.id AS product_id, p.name, p.slug, p.price, p.image_url, p.stock_quantity
             FROM cart_items ci
             INNER JOIN products p ON p.id = ci.product_id
             WHERE ci.user_id = :user_id
             ORDER BY ci.updated_at DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function removeItem(int $userId, int $itemId): void
    {
        $statement = $this->db->prepare('DELETE FROM cart_items WHERE id = :id AND user_id = :user_id');
        $statement->execute([
            'id' => $itemId,
            'user_id' => $userId,
        ]);
    }

    public function clear(int $userId): void
    {
        $statement = $this->db->prepare('DELETE FROM cart_items WHERE user_id = :user_id');
        $statement->execute(['user_id' => $userId]);
    }
}
