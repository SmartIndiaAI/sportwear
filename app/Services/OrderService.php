<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class OrderService
{
    public function createOrder($userData, $cart, $totals)
    {
        $order = Order::create([
            'user_id' => auth()->id() ?? 1, // Default user 1 for dummy admin/user seed
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'subtotal' => $totals['subtotal'],
            'discount_amount' => $totals['discount'],
            'shipping_amount' => $totals['shipping'] ?? 0,
            'gst_amount' => $totals['gst'] ?? ($totals['subtotal'] * 0.18), // Dummy GST
            'total_amount' => $totals['total'],
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => $userData['payment_method'] ?? 'razorpay',
            'shipping_address' => json_encode($userData['address']),
            'notes' => $userData['notes'] ?? null,
        ]);

        $optPersonalization = $userData['opt_personalization'] ?? 0;
        $personalizationData = $userData['personalization'] ?? [];

        foreach ($cart as $index => $item) {
            $customName = 'NA';
            $customNumber = 'NA';

            if ($optPersonalization == 1 && isset($personalizationData[$index])) {
                $customName = $personalizationData[$index]['name'] ?: 'NA';
                $customNumber = $personalizationData[$index]['number'] ?: 'NA';
            }

            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_variant_id' => $item['variant_id'],
                'custom_name' => $customName,
                'custom_number' => $customNumber,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['price'] * $item['quantity'],
            ]);

            // Decrement Variant Stock as orders come in
            if (isset($item['variant_id']) && $item['variant_id']) {
                $variant = \App\Models\ProductVariant::find($item['variant_id']);
                if ($variant) {
                    $variant->decrement('stock', $item['quantity']);
                }
            }
        }

        return $order;
    }

    public function updateStatus($orderId, $status)
    {
        $order = Order::findOrFail($orderId);
        $order->status = $status;
        $order->save();
        return $order;
    }
}
