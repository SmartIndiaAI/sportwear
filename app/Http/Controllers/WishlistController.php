<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()->wishlists()->with('product')->latest()->get();
        return view('pages.wishlist', compact('wishlists'));
    }

    public function toggle(\App\Models\Product $product)
    {
        $user = auth()->user();
        $wishlist = $user->wishlists()->where('product_id', $product->id)->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => 'removed', 'message' => 'Removed from wishlist']);
        }

        $user->wishlists()->create(['product_id' => $product->id]);
        return response()->json(['status' => 'added', 'message' => 'Added to wishlist']);
    }
}
