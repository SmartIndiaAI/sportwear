<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OfferService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $cartService;
    protected $offerService;
    protected $orderService;
    protected $paymentService;

    public function __construct(
        CartService $cartService,
        OfferService $offerService,
        OrderService $orderService,
        PaymentService $paymentService
    ) {
        $this->cartService = $cartService;
        $this->offerService = $offerService;
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
    }

    public function checkout()
    {
        $cart = $this->cartService->getCart();
        if (empty($cart)) return redirect()->route('collections');

        $deliveryPartners = \App\Models\DeliveryPartner::where('is_active', true)->get();
        // Calculate based on the first delivery partner (default)
        $defaultPartner = $deliveryPartners->first();
        $calc = $this->offerService->calculateBestOffer($cart, $defaultPartner);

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

        return view('checkout', [
            'cart' => $cart,
            'subtotal' => $calc['subtotal'],
            'bulk_discount' => $calc['bulk_discount'],
            'coupon_discount' => $calc['coupon_discount'],
            'tax' => $calc['tax'],
            'shipping' => $calc['shipping'],
            'total' => $calc['total'],
            'coupon' => $calc['coupon'],
            'deliveryPartners' => $deliveryPartners,
            'availableCoupons' => $availableCoupons,
            'availableOffers' => $availableOffers,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
        ]);

        $cart = $this->cartService->getCart();
        
        $deliveryPartner = null;
        if ($request->has('delivery_partner_id')) {
            $deliveryPartner = \App\Models\DeliveryPartner::find($request->delivery_partner_id);
        }
        
        $calc = $this->offerService->calculateBestOffer($cart, $deliveryPartner);
        
        $totals = [
            'subtotal' => $calc['subtotal'],
            'discount' => $calc['bulk_discount'] + $calc['coupon_discount'],
            'total' => $calc['total'],
            'address' => $request->only('name', 'email', 'phone', 'address', 'city', 'state', 'pincode'),
        ];

        $paymentMethod = $request->input('payment_method', 'razorpay');
        
        $order = $this->orderService->createOrder([
            'address' => $totals['address'],
            'payment_method' => $paymentMethod,
            'personalization' => $request->input('personalization'),
            'opt_personalization' => $request->input('opt_personalization')
        ], $cart, $totals);

        // Attach Delivery Partner to Order
        if ($deliveryPartner) {
            $order->delivery_partner_id = $deliveryPartner->id;
        }

        if ($paymentMethod === 'cod') {
            $order->payment_status = 'pending';
            $order->save();
            $this->cartService->clearCart();
            return response()->json([
                'redirect' => route('order.success', $order->order_number)
            ]);
        }

        // Razorpay Flow
        $rzpOrder = $this->paymentService->createRazorpayOrder($order->total_amount, $order->order_number);

        if (!$rzpOrder) {
            return response()->json([
                'error' => 'Razorpay keys are missing or invalid in your Website Settings. Please configure them in Admin Panel -> Website Settings.'
            ], 500);
        }

        return response()->json([
            'order_id' => $order->id,
            'rzp_order_id' => $rzpOrder->id,
            'amount' => $order->total_amount * 100,
            'key' => \App\Models\SystemSetting::get('razorpay_key_id'),
            'order_number' => $order->order_number,
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $success = $this->paymentService->verifySignature($request->all());

        if ($success) {
            $order = Order::findOrFail($request->order_id);
            $order->payment_status = 'paid';
            $order->payment_id = $request->razorpay_payment_id;
            $order->save();

            $this->cartService->clearCart();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    public function success($order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();
        return view('order_success', compact('order'));
    }
}
