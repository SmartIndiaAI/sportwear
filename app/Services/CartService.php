<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\ProductVariant;

class CartService
{
    public function getCart()
    {
        return Session::get('cart', []);
    }

    public function addToCart($productId, $variantId = null, $quantity = 1, $customName = null, $customNumber = null)
    {
        $cart = $this->getCart();
        $product = Product::findOrFail($productId);
        $variant = $variantId ? ProductVariant::find($variantId) : null;

        // Create a unique key that accounts for personalization
        $cartKey = $productId . ($variantId ? '_' . $variantId : '');
        if ($customName) $cartKey .= '_name_' . md5($customName);
        if ($customNumber) $cartKey .= '_num_' . md5($customNumber);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'category_id' => $product->category_id,
                'quantity' => $quantity,
                'name' => $product->name,
                'price' => $product->price + ($variant ? $variant->additional_price : 0),
                'image' => $product->primaryImage ? $product->primaryImage->url : null,
                'variant_name' => $variant ? ($variant->size . ' / ' . $variant->color) : null,
                'custom_name' => $customName,
                'custom_number' => $customNumber,
                'has_customization' => (bool) $product->has_customization,
            ];
        }

        Session::put('cart', $cart);
    }

    public function removeFromCart($cartKey)
    {
        $cart = $this->getCart();
        unset($cart[$cartKey]);
        Session::put('cart', $cart);
    }

    public function updateQuantity($cartKey, $quantity)
    {
        $cart = $this->getCart();
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $quantity;
            if ($cart[$cartKey]['quantity'] <= 0) {
                unset($cart[$cartKey]);
            }
        }
        Session::put('cart', $cart);
    }

    public function clearCart()
    {
        Session::forget('cart');
    }

    public function getSubtotal()
    {
        return collect($this->getCart())->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }
}
