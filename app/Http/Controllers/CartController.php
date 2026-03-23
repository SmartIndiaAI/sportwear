<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OfferService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;
    protected $offerService;

    public function __construct(CartService $cartService, OfferService $offerService)
    {
        $this->cartService = $cartService;
        $this->offerService = $offerService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $calc = $this->offerService->calculateBestOffer($cart);
        
        // Fetch valid coupons
        $availableCoupons = \App\Models\Coupon::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->get()->filter(function ($coupon) {
                return $coupon->isAvailable();
            });

        // Fetch category-specific offers for items in cart
        $cartCategoryIds = collect($cart)->pluck('category_id')->unique();
        $availableOffers = \App\Models\Offer::where('is_active', true)
            ->whereIn('category_id', $cartCategoryIds)
            ->orWhereNull('category_id')
            ->get();

        return view('cart', [
            'cart' => $cart,
            'subtotal' => $calc['subtotal'],
            'bulk_discount' => $calc['bulk_discount'],
            'coupon_discount' => $calc['coupon_discount'],
            'tax' => $calc['tax'],
            'shipping' => $calc['shipping'],
            'total' => $calc['total'],
            'availableCoupons' => $availableCoupons,
            'availableOffers' => $availableOffers,
        ]);
    }

    public function add(Request $request)
    {
        $this->cartService->addToCart(
            $request->product_id,
            $request->variant_id,
            $request->quantity ?? 1,
            $request->custom_name,
            $request->custom_number
        );

        if ($request->boolean('redirect_checkout')) {
            return redirect()->route('checkout')->with('success', 'Proceeding to checkout!');
        }

        return redirect()->route('cart')->with('success', 'Product added to cart!');
    }

    public function update(Request $request)
    {
        $this->cartService->updateQuantity($request->cart_key, $request->quantity);
        return back()->with('success', 'Cart updated!');
    }

    public function remove(Request $request)
    {
        $this->cartService->removeFromCart($request->cart_key);
        return back()->with('success', 'Product removed from cart!');
    }
}
