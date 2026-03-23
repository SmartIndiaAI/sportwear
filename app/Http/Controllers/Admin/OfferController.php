<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::latest()->paginate(10);
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.offers.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean',
            'category_id' => 'nullable|exists:categories,id',
            'min_qty' => 'required|integer|min:1',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('offers', 'public');
            $data['image_path'] = 'storage/' . $path;
        }

        Offer::create($data);
        return redirect()->route('admin.offers.index')->with('success', 'Offer created successfully.');
    }

    public function edit(Offer $offer)
    {
        $categories = \App\Models\Category::all();
        return view('admin.offers.edit', compact('offer', 'categories'));
    }

    public function update(Request $request, Offer $offer)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean',
            'category_id' => 'nullable|exists:categories,id',
            'min_qty' => 'required|integer|min:1',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('offers', 'public');
            $data['image_path'] = 'storage/' . $path;
        }

        $offer->update($data);
        return redirect()->route('admin.offers.index')->with('success', 'Offer updated successfully.');
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return back()->with('success', 'Offer deleted.');
    }
}
