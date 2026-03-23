<?php

namespace App\Services;

use App\Models\Offer;
use App\Models\Product;

class OfferService
{
    public function calculateBestOffer($cart, \App\Models\DeliveryPartner $deliveryPartner = null)
    {
        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        // 1. Calculate Bulk Discount (High Priority)
        $bulkDiscount = $this->calculateBulkDiscount($cart, $subtotal);

        // 2. Calculate Category Specific Offers (Automated)
        $categoryOfferDiscount = $this->calculateCategoryOffers($cart);

        // 3. Calculate Coupon Discount (If applied in session)
        $couponDiscount = 0;
        $coupon = null;
        if (session()->has('applied_coupon')) {
            $couponCode = session('applied_coupon');
            // Apply coupon on top of bulk and category discounts
            $couponResult = $this->validateCoupon($couponCode, $subtotal - $bulkDiscount - $categoryOfferDiscount, $cart);
            if ($couponResult['valid']) {
                $couponDiscount = $couponResult['discount'];
                $coupon = $couponResult['coupon'];
            } else {
                session()->forget('applied_coupon');
            }
        }

        // 4. Calculate Tax & Shipping
        $taxRate = \App\Models\SystemSetting::get('tax_rate', 12);
        $taxableAmount = $subtotal - $bulkDiscount - $categoryOfferDiscount - $couponDiscount;
        
        // Use Delivery Partner Base Price if provided, otherwise fallback to standard setting
        $shippingFee = $deliveryPartner ? $deliveryPartner->base_price : (int) \App\Models\SystemSetting::get('shipping_fee', 100);
        $freeAbove = \App\Models\SystemSetting::get('shipping_free_above', 0); // 0 means disabled
        
        $shipping = ($freeAbove > 0 && $taxableAmount >= $freeAbove) ? 0 : $shippingFee;
        $taxAmount = ($taxableAmount * $taxRate) / 100;

        return [
            'subtotal' => $subtotal,
            'bulk_discount' => $bulkDiscount,
            'category_offer_discount' => $categoryOfferDiscount,
            'coupon_discount' => $couponDiscount,
            'coupon' => $coupon,
            'tax' => $taxAmount,
            'shipping' => $shipping,
            'total' => max(0, $taxableAmount + $taxAmount + $shipping)
        ];
    }

    public function calculateCategoryOffers($cart)
    {
        $totalDiscount = 0;
        $cartItems = collect($cart);
        $cartCategoryIds = $cartItems->pluck('category_id')->unique();

        // Fetch active category-specific offers
        $offers = \App\Models\Offer::where('is_active', true)
            ->whereIn('category_id', $cartCategoryIds)
            ->get();

        foreach ($offers as $offer) {
            $categoryItems = $cartItems->filter(function ($item) use ($offer) {
                return (isset($item['category_id']) && $item['category_id'] == $offer->category_id);
            });

            $categoryQty = $categoryItems->sum('quantity');

            if ($offer->offer_type === 'bundle' && $offer->bundle_qty > 0 && $categoryQty >= $offer->bundle_qty) {
                // "X for Fixed Price" Bundle Logic
                $flatUnits = [];
                foreach ($categoryItems as $item) {
                    $itemQty = (int)($item['quantity'] ?? 0);
                    $itemPrice = (float)($item['price'] ?? 0);
                    for ($i = 0; $i < $itemQty; $i++) {
                        $flatUnits[] = $itemPrice;
                    }
                }
                
                $bundleSize = $offer->bundle_qty;
                $bundlePrice = $offer->bundle_price;
                $numBundles = (int)floor(count($flatUnits) / $bundleSize);
                
                if ($numBundles > 0) {
                    $bundledUnits = array_slice($flatUnits, 0, $numBundles * $bundleSize);
                    $originalBundledTotal = array_sum($bundledUnits);
                    $newBundledTotal = $numBundles * $bundlePrice;
                    
                    $totalDiscount += ($originalBundledTotal - $newBundledTotal);
                }
            } elseif ($categoryQty >= ($offer->min_qty ?? 1)) {
                // Standard Discount Logic (Percentage or Fixed)
                $categorySubtotal = $categoryItems->sum(function ($item) {
                    return ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
                });

                if ($offer->discount_type === 'percent') {
                    $totalDiscount += ($categorySubtotal * $offer->discount_value) / 100;
                } else {
                    $totalDiscount += min($offer->discount_value, $categorySubtotal);
                }
            }
        }

        return round($totalDiscount, 2);
    }

    public function calculateBulkDiscount($cart, $subtotal)
    {
        if (\App\Models\SystemSetting::get('bulk_pricing_enabled', '1') !== '1') {
            return 0;
        }

        $totalItems = collect($cart)->sum('quantity');
        $discountPercent = 0;

        if ($totalItems >= 100 && \App\Models\SystemSetting::get('bulk_tier4_enabled', '1') == '1') {
            $discountPercent = \App\Models\SystemSetting::get('bulk_tier4_discount', 30);
        } elseif ($totalItems >= 50 && \App\Models\SystemSetting::get('bulk_tier3_enabled', '1') == '1') {
            $discountPercent = \App\Models\SystemSetting::get('bulk_tier3_discount', 20);
        } elseif ($totalItems >= 25 && \App\Models\SystemSetting::get('bulk_tier2_enabled', '1') == '1') {
            $discountPercent = \App\Models\SystemSetting::get('bulk_tier2_discount', 10);
        } elseif ($totalItems >= 10 && \App\Models\SystemSetting::get('bulk_tier1_enabled', '1') == '1') {
            $discountPercent = \App\Models\SystemSetting::get('bulk_tier1_discount', 0);
        }

        return ($subtotal * $discountPercent) / 100;
    }

    public function validateCoupon($code, $amountAfterBulk, $cart = null)
    {
        $coupon = \App\Models\Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isAvailable()) {
            return ['valid' => false, 'message' => 'Invalid or expired coupon.'];
        }

        if ($amountAfterBulk < $coupon->min_order_amount) {
            return ['valid' => false, 'message' => 'Minimum order of ₹' . number_format($coupon->min_order_amount) . ' required.'];
        }

        // Calculate eligible amount based on category
        $eligibleAmount = $amountAfterBulk;
        
        if ($coupon->category_id && $cart) {
            $eligibleAmount = 0;
            // Get product models for the cart to check categories
            $productIds = collect($cart)->pluck('product_id')->unique();
            $products = \App\Models\Product::whereIn('id', $productIds)->get()->keyBy('id');
            
            foreach ($cart as $item) {
                if (isset($products[$item['product_id']])) {
                    $product = $products[$item['product_id']];
                    // Check if product belongs to coupon's category or a subcategory of it
                    if ($product->category_id == $coupon->category_id || 
                        ($product->category && $product->category->parent_id == $coupon->category_id)) {
                        
                        $itemTotal = $item['price'] * $item['quantity'];
                        // Assuming bulk discount is proportionally applied, we just simplify and use item base total
                        // Or proportion it out
                        $eligibleAmount += $itemTotal;
                    }
                }
            }
            
            if ($eligibleAmount == 0) {
                return ['valid' => false, 'message' => 'This coupon is not applicable to the items in your cart.'];
            }
            // Cannot exceed order amount
            $eligibleAmount = min($eligibleAmount, $amountAfterBulk);
        }

        $discount = 0;
        if ($coupon->type === 'percent') {
            $discount = ($eligibleAmount * $coupon->value) / 100;
        } else {
            $discount = min($coupon->value, $eligibleAmount);
        }

        return [
            'valid' => true,
            'discount' => round($discount, 2),
            'coupon' => $coupon
        ];
    }
}
