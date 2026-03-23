<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $orders = $user->orders()
            ->with(['items.product', 'items.variant'])
            ->latest()
            ->get();
            
        $customizations = $user->contactMessages()
            ->where('type', 'customization')
            ->latest()
            ->get();

        $wishlists = $user->wishlists()
            ->with('product.category')
            ->latest()
            ->get();
            
        return view('dashboard', compact('user', 'orders', 'customizations', 'wishlists'));
    }
}
