<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $categories = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:categories',
            'parent_id' => 'nullable|exists:categories,id',
            'offer_title' => 'nullable|string',
            'offer_description' => 'nullable|string',
            'offer_is_active' => 'nullable|boolean',
            'offer_image' => 'nullable|image|max:2048',
            'image' => 'nullable|image|max:2048'
        ]);

        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $data['image_path'] = 'storage/' . $path;
        }

        $category = Category::create($data);

        if ($request->filled('offer_title')) {
            $offerData = [
                'title' => $request->offer_title,
                'description' => $request->offer_description,
                'is_active' => $request->boolean('offer_is_active'),
            ];
            if ($request->hasFile('offer_image')) {
                $path = $request->file('offer_image')->store('offers', 'public');
                $offerData['image_path'] = 'storage/' . $path;
            }
            $category->offer()->create($offerData);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        $categories = Category::whereNull('parent_id')->where('id', '!=', $category->id)->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'offer_title' => 'nullable|string',
            'offer_description' => 'nullable|string',
            'offer_is_active' => 'nullable|boolean',
            'offer_image' => 'nullable|image|max:2048',
            'image' => 'nullable|image|max:2048'
        ]);

        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $data['image_path'] = 'storage/' . $path;
        }

        $category->update($data);

        if ($request->filled('offer_title')) {
            $offerData = [
                'title' => $request->offer_title,
                'description' => $request->offer_description,
                'is_active' => $request->boolean('offer_is_active'),
                'offer_type' => $request->offer_type ?? 'discount',
                'discount_type' => $request->discount_type ?? 'percent',
                'discount_value' => $request->discount_value ?? 0,
                'min_qty' => $request->min_qty ?? 1,
                'bundle_qty' => $request->bundle_qty,
                'bundle_price' => $request->bundle_price,
            ];
            if ($request->hasFile('offer_image')) {
                $path = $request->file('offer_image')->store('offers', 'public');
                $offerData['image_path'] = 'storage/' . $path;
            }
            
            if ($category->offer) {
                $category->offer->update($offerData);
            } else {
                $category->offer()->create($offerData);
            }
        } elseif ($category->offer) {
            // If title is cleared, we could deactivate or delete the offer
            $category->offer->update(['is_active' => false]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete category with associated products.');
        }
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
