<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.variant']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:unpaid,paid,failed,refunded',
            'tracking_id' => 'nullable|string',
            'shipping_id' => 'nullable|string',
            'shipping_amount' => 'required|numeric|min:0',
            'gst_amount' => 'required|numeric|min:0',
        ]);

        $validated['total_amount'] = ($order->subtotal - $order->discount_amount) + $validated['shipping_amount'] + $validated['gst_amount'];

        $order->update($validated);

        return back()->with('success', 'Order updated successfully.');
    }
}
