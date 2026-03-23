<?php

namespace App\Http\Controllers;

use App\Services\OfferService;
use App\Services\CartService;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    protected $offerService;
    protected $cartService;

    public function __construct(OfferService $offerService, CartService $cartService)
    {
        $this->offerService = $offerService;
        $this->cartService = $cartService;
    }

    public function apply(Request $request)
    {
        $request->validate(['code' => 'required']);
        $cart = $this->cartService->getCart();
        $subtotal = $this->cartService->getSubtotal();
        
        $bulkDiscount = $this->offerService->calculateBulkDiscount($cart, $subtotal);
        $amountAfterBulk = $subtotal - $bulkDiscount;

        $result = $this->offerService->validateCoupon($request->code, $amountAfterBulk);

        if ($result['valid']) {
            session(['applied_coupon' => $request->code]);
            return response()->json([
                'success' => true,
                'message' => 'Coupon applied successfully!',
                'discount' => $result['discount']
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message']
        ], 422);
    }

    public function remove()
    {
        session()->forget('applied_coupon');
        return response()->json(['success' => true, 'message' => 'Coupon removed.']);
    }
}
