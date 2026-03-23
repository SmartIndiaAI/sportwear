<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\SystemSetting;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_sales' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'total_users' => User::where('is_admin', false)->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentOrders = Order::with('user')->latest()->limit(5)->get();
        $recentMessages = ContactMessage::latest()->limit(5)->get();

        // Low Stock Alerts
        $lowStockVariants = \App\Models\ProductVariant::with('product')
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentMessages', 'lowStockVariants'));
    }

    public function settings()
    {
        $settings = SystemSetting::all()->pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        // Handle File Uploads (Static)
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('settings', 'public');
            SystemSetting::set('site_logo', $path, 'image');
        }
        if ($request->hasFile('size_chart_image')) {
            $path = $request->file('size_chart_image')->store('settings', 'public');
            SystemSetting::set('size_chart_image', $path, 'image');
        }
        if ($request->hasFile('teamwear_hero_bg')) {
            $path = $request->file('teamwear_hero_bg')->store('settings', 'public');
            SystemSetting::set('teamwear_hero_bg', $path, 'image');
        }
        if ($request->hasFile('home_footer_banner_bg')) {
            $path = $request->file('home_footer_banner_bg')->store('settings', 'public');
            SystemSetting::set('home_footer_banner_bg', $path, 'image');
        }
        if ($request->hasFile('offers_hero_bg')) {
            $path = $request->file('offers_hero_bg')->store('settings', 'public');
            SystemSetting::set('offers_hero_bg', $path, 'image');
        }

        // Handle Dynamic Sliders
        if ($request->has('sliders')) {
            $sliders = [];
            foreach ($request->sliders as $i => $slide) {
                $slideData = [
                    'order' => $slide['order'] ?? ($i + 1),
                    'image' => $slide['existing_image'] ?? null
                ];
                if ($request->hasFile("sliders.{$i}.image")) {
                    $slideData['image'] = $request->file("sliders.{$i}.image")->store('settings', 'public');
                }
                if ($slideData['image']) {
                    $sliders[] = $slideData;
                }
            }
            usort($sliders, fn($a, $b) => $a['order'] <=> $b['order']);
            SystemSetting::set('home_sliders', json_encode($sliders));
        }

        // Handle Dynamic Banners
        if ($request->has('banners')) {
            $banners = [];
            foreach ($request->banners as $i => $banner) {
                $bannerData = [
                    'order' => $banner['order'] ?? ($i + 1),
                    'link' => $banner['link'] ?? null,
                    'image' => $banner['existing_image'] ?? null
                ];
                if ($request->hasFile("banners.{$i}.image")) {
                    $bannerData['image'] = $request->file("banners.{$i}.image")->store('settings', 'public');
                }
                if ($bannerData['image']) {
                    $banners[] = $bannerData;
                }
            }
            usort($banners, fn($a, $b) => $a['order'] <=> $b['order']);
            SystemSetting::set('promo_banners', json_encode($banners));
        }

        // Handle Homepage Categories
        if ($request->has('home_categories')) {
            $homeCats = [];
            foreach ($request->home_categories as $i => $cat) {
                $catData = [
                    'label' => $cat['label'] ?? '',
                    'link' => $cat['link'] ?? '#',
                    'image' => $cat['existing_image'] ?? null
                ];
                if ($request->hasFile("home_categories.{$i}.image")) {
                    $catData['image'] = $request->file("home_categories.{$i}.image")->store('settings', 'public');
                }
                if ($catData['image']) {
                    $homeCats[] = $catData;
                }
            }
            SystemSetting::set('homepage_categories', json_encode($homeCats));
        }

        // Handle checkboxes
        $checkboxes = [
            'cod_enabled', 'bulk_pricing_enabled', 
            'bulk_tier1_enabled', 'bulk_tier2_enabled', 
            'bulk_tier3_enabled', 'bulk_tier4_enabled'
        ];
        foreach ($checkboxes as $cb) {
            SystemSetting::set($cb, $request->has($cb) ? '1' : '0');
        }

        // Handle regular text data
        $exclude = array_merge(['_token', 'site_logo', 'size_chart_image', 'teamwear_hero_bg', 'home_footer_banner_bg', 'sliders', 'banners', 'home_categories'], $checkboxes);
        $data = $request->except($exclude);
        foreach ($data as $key => $value) {
            if (!is_array($value)) {
                SystemSetting::set($key, $value);
            }
        }

        return back()->with('success', 'Global synchronization successfully deployed with updated visual assets.');
    }

    public function contacts()
    {
        $messages = ContactMessage::where('type', 'contact')->latest()->paginate(15);
        return view('admin.contacts.index', compact('messages'));
    }

    public function customizations()
    {
        $messages = ContactMessage::where('type', 'customization')->latest()->paginate(15);
        return view('admin.customizations.index', compact('messages'));
    }
    
    public function messageShow($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);
        return view('admin.contacts.show', compact('message'));
    }

    public function customizationShow($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);
        return view('admin.customizations.show', compact('message'));
    }
}
