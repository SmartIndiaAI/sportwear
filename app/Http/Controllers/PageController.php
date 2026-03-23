<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    // ──────────────────────────────────────────────
    // TEAMWEAR
    // ──────────────────────────────────────────────
    public function teamwear()
    {
        $teamProducts = Product::where('is_active', true)
            ->take(8)->get();
        return view('pages.teamwear', compact('teamProducts'));
    }

    // ──────────────────────────────────────────────
    // TRACK ORDER
    // ──────────────────────────────────────────────
    public function trackOrder()
    {
        return view('pages.track_order');
    }

    public function trackOrderSubmit(Request $request)
    {
        $request->validate(['awb' => 'required|string|min:5']);
        $awb = $request->awb;

        // Try to find an order with this tracking ID
        $order = \App\Models\Order::where('tracking_id', $awb)->first();
        $partnerName = 'Ekart Logistics'; // Default fallback
        
        if ($order && $order->deliveryPartner) {
            $partnerName = $order->deliveryPartner->name;
        }

        // Simulating an API call to the delivery partner using their stored API keys
        // If partner is Ekart, we'd use the key provided by the user: EKART_69b3a23f15fbb031a8defc4e
        
        $demoStatus = [
            'awb'      => $awb,
            'partner'  => $partnerName,
            'status'   => $order ? ucfirst($order->status) : 'In Transit',
            'location' => 'Near Recipient Hub',
            'eta'      => now()->addDays(2)->format('D, d M Y'),
            'timeline' => [
                ['status' => 'Shipment Picked Up',    'location' => 'Warehouse',    'time' => now()->subDays(3)->format('d M Y, h:i A')],
                ['status' => 'Arrived at Hub',        'location' => 'Regional Hub', 'time' => now()->subDays(2)->format('d M Y, h:i A')],
                ['status' => 'In Transit',            'location' => 'Transit Point','time' => now()->subDay()->format('d M Y, h:i A')],
                ['status' => 'Out for Delivery',      'location' => 'Local Hub',    'time' => $order && $order->status == 'delivered' ? now()->format('d M Y, h:i A') : 'Pending'],
            ],
        ];

        return view('pages.track_order', compact('demoStatus', 'awb'));
    }

    // ──────────────────────────────────────────────
    // CUSTOMIZATION
    // ──────────────────────────────────────────────
    public function customization()
    {
        return view('pages.customization');
    }

    public function customizationSubmit(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email',
            'phone'       => 'required|string|max:20',
            'sport'       => 'required|string',
            'quantity'    => 'required|integer|min:1',
            'custom_text' => 'nullable|string|max:500',
            'design_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:5120',
        ]);

        $data = $request->only(['name','email','phone','sport','quantity','custom_text']);

        if ($request->hasFile('design_file')) {
            $path = $request->file('design_file')->store('customization_uploads', 'public');
            $data['design_file'] = 'storage/' . $path;
        }

        // Save to DB (contact_messages re-used) or send email
        \App\Models\ContactMessage::create([
            'user_id'     => auth()->id(),
            'name'        => $data['name'],
            'email'       => $data['email'],
            'phone'       => $data['phone'],
            'subject'     => 'Customization Request — ' . $data['sport'],
            'message'     => "Quantity: {$data['quantity']}\nCustom Text: " . ($data['custom_text'] ?? 'N/A'),
            'design_file' => $data['design_file'] ?? null,
            'type'        => 'customization',
        ]);

        return back()->with('success', 'Your customization request has been submitted! Our team will contact you within 24 hours.');
    }

    // ──────────────────────────────────────────────
    // CONTACT
    // ──────────────────────────────────────────────
    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        \App\Models\ContactMessage::create([
            'user_id' => auth()->id(),
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'type'    => 'contact',
        ]);

        return back()->with('success', 'Thank you! We received your message and will reply within 24 hours.');
    }

    // ──────────────────────────────────────────────
    // OFFERS PAGE
    // ──────────────────────────────────────────────
    public function offers()
    {
        // 1. Get Global Promo Banners from System Settings
        $promoBanners = json_decode(\App\Models\SystemSetting::get('promo_banners', '[]'), true);
        
        // 2. Get Category-wise Special Offers
        $categoryOffers = \App\Models\Offer::where('is_active', true)
            ->with('category')
            ->get();
            
        // 3. Get Active Coupons/Promo Codes
        $coupons = \App\Models\Coupon::where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get();

        return view('pages.offers', compact('promoBanners', 'categoryOffers', 'coupons'));
    }
}
