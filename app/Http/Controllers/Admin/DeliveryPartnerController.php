<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPartner;
use Illuminate\Http\Request;

class DeliveryPartnerController extends Controller
{
    public function index()
    {
        $partners = DeliveryPartner::latest()->paginate(10);
        return view('admin.delivery-partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.delivery-partners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'api_key' => 'nullable|string',
            'api_url' => 'nullable|url',
            'base_price' => 'required|numeric|min:0',
            'estimated_days' => 'nullable|string',
            'tracking_url_format' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $data['is_active'] = $request->has('is_active');
        DeliveryPartner::create($data);

        return redirect()->route('admin.delivery-partners.index')->with('success', 'Delivery partner added successfully.');
    }

    public function edit(DeliveryPartner $deliveryPartner)
    {
        return view('admin.delivery-partners.edit', compact('deliveryPartner'));
    }

    public function update(Request $request, DeliveryPartner $deliveryPartner)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'api_key' => 'nullable|string',
            'api_url' => 'nullable|url',
            'base_price' => 'required|numeric|min:0',
            'estimated_days' => 'nullable|string',
            'tracking_url_format' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $data['is_active'] = $request->has('is_active');
        $deliveryPartner->update($data);

        return redirect()->route('admin.delivery-partners.index')->with('success', 'Delivery partner updated successfully.');
    }

    public function destroy(DeliveryPartner $deliveryPartner)
    {
        $deliveryPartner->delete();
        return redirect()->route('admin.delivery-partners.index')->with('success', 'Delivery partner deleted successfully.');
    }
}
