<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;

class OrderApiController extends Controller
{
    public function index(Request $request): void
    {
        $userId = (int) ($_SERVER['api_user_id'] ?? 0);
        $this->json(true, 'Orders fetched successfully.', (new Order())->forUser($userId));
    }

    public function store(Request $request): void
    {
        $userId = (int) ($_SERVER['api_user_id'] ?? 0);
        $cartItems = (new Cart())->items($userId);

        if ($cartItems === []) {
            $this->json(false, 'Cart is empty.', null, 422);
        }

        $coupon = null;
        $couponCode = trim((string) $request->input('coupon_code', ''));
        if ($couponCode !== '') {
            $coupon = (new Coupon())->findActiveByCode($couponCode);
        }

        $orderId = (new Order())->createFromCart($userId, $cartItems, $coupon);
        (new Cart())->clear($userId);

        $this->json(true, 'Order created successfully.', ['order_id' => $orderId], 201);
    }
}
