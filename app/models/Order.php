<?php

namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    public function createFromCart(int $userId, array $cartItems, ?array $coupon = null): int
    {
        $subtotal = 0.0;
        foreach ($cartItems as $item) {
            $subtotal += ((float) $item['price']) * ((int) $item['quantity']);
        }

        $discount = 0.0;
        if ($coupon && !empty($coupon['is_active'])) {
            $discount = min($subtotal, (float) ($coupon['discount_amount'] ?? 0));
        }

        $total = max(0, $subtotal - $discount);
        $orderNumber = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));

        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'INSERT INTO orders (user_id, order_number, subtotal, discount_total, total, status, payment_status, created_at, updated_at)
                 VALUES (:user_id, :order_number, :subtotal, :discount_total, :total, :status, :payment_status, NOW(), NOW())'
            );
            $statement->execute([
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $itemStatement = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total, created_at)
                 VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :line_total, NOW())'
            );

            foreach ($cartItems as $item) {
                $lineTotal = ((float) $item['price']) * ((int) $item['quantity']);
                $itemStatement->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $lineTotal,
                ]);

                $stockUpdate = $this->db->prepare(
                    'UPDATE products SET stock_quantity = GREATEST(stock_quantity - :quantity, 0), updated_at = NOW() WHERE id = :id'
                );
                $stockUpdate->execute([
                    'quantity' => (int) $item['quantity'],
                    'id' => (int) $item['product_id'],
                ]);
            }

            if ($coupon) {
                $couponUpdate = $this->db->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE id = :id');
                $couponUpdate->execute(['id' => (int) $coupon['id']]);
            }

            $this->db->commit();

            return $orderId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function forUser(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC, id DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function find(int $orderId, int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM orders WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $statement->execute([
            'id' => $orderId,
            'user_id' => $userId,
        ]);
        return $statement->fetch() ?: null;
    }

    public function findWithItems(int $orderId, int $userId): ?array
    {
        $order = $this->find($orderId, $userId);
        if (!$order) {
            return null;
        }

        $statement = $this->db->prepare(
            'SELECT id, product_id, product_name, unit_price, quantity, line_total, created_at
             FROM order_items
             WHERE order_id = :order_id
             ORDER BY id ASC'
        );
        $statement->execute(['order_id' => $orderId]);
        $order['items'] = $statement->fetchAll();

        return $order;
    }

    public function all(): array
    {
        $statement = $this->db->query(
            'SELECT o.*, u.full_name, u.email
             FROM orders o
             LEFT JOIN users u ON u.id = o.user_id
             ORDER BY o.created_at DESC, o.id DESC'
        );
        return $statement->fetchAll();
    }
}
