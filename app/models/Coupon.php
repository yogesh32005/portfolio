<?php

namespace App\Models;

use App\Core\Model;

class Coupon extends Model
{
    public function findActiveByCode(string $code): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM coupons
             WHERE code = :code AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW())
             LIMIT 1'
        );
        $statement->execute(['code' => strtoupper($code)]);
        return $statement->fetch() ?: null;
    }
}
