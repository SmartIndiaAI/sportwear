<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    protected $standardSizes = ['S', 'M', 'L', 'XL', 'XXL'];

    public function index()
    {
        $products = Product::with(['category', 'primaryImage'])->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::with('parent')->get();
        $sizes = $this->standardSizes;
        return view('admin.products.create', compact('categories', 'sizes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_active' => 'boolean',
            'has_customization' => 'boolean',
            'primary_image' => 'required|image|max:2048',
            'sizes' => 'nullable|array',
            'sizes.*' => 'string',
            'variation_colors' => 'nullable|array',
            'variation_color_names' => 'nullable|array',
        ]);

        // Generate unique slug
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;
        
        // Merge booleans explicitly to handle unchecked checkboxes
        $createData = \Illuminate\Support\Arr::except($validated, [
            'primary_image', 'sizes', 'variation_colors', 'variation_color_names',
            'is_featured', 'is_new_arrival', 'is_best_seller', 'is_active', 'has_customization'
        ]);

        $product = Product::create(array_merge($createData, [
            'stock' => 0,
            'is_featured' => $request->has('is_featured'),
            'is_new_arrival' => $request->has('is_new_arrival'),
            'is_best_seller' => $request->has('is_best_seller'),
            'is_active' => $request->has('is_active'),
            'has_customization' => $request->has('has_customization'),
        ]));

        // Handle Primary Image
        if ($request->hasFile('primary_image')) {
            $path = $request->file('primary_image')->store('products', 'public');
            $product->images()->create([
                'image_path' => 'storage/' . $path,
                'is_primary' => true
            ]);
        }

        // Handle Color Variations and their Images
        $colorNames = collect($request->variation_color_names ?? [])->filter(fn($v) => !empty(trim($v)));
        
        if ($colorNames->isNotEmpty()) {
            foreach ($colorNames as $index => $colorName) {
                $colorName = trim($colorName);
                $colorCode = $request->variation_colors[$index] ?? null;
                
                if ($request->hasFile("variation_images.{$index}")) {
                    foreach ($request->file("variation_images.{$index}") as $image) {
                        $path = $image->store('products', 'public');
                        $product->images()->create([
                            'color' => $colorName,
                            'image_path' => 'storage/' . $path,
                            'is_primary' => false
                        ]);
                    }
                }

                if ($request->has('sizes')) {
                    foreach ($request->sizes as $size) {
                        $product->variants()->create([
                            'size' => $size,
                            'color' => $colorName,
                            'color_code' => $colorCode,
                            'stock' => 0
                        ]);
                    }
                }
            }
        } elseif ($request->has('sizes')) {
            foreach ($request->sizes as $size) {
                $product->variants()->create([
                    'size' => $size,
                    'stock' => 0
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created. Now configure specific stock levels in edit.');
    }

    public function edit(Product $product)
    {
        $categories = Category::with('parent')->get();
        $sizes = $this->standardSizes;
        $selectedSizes = $product->variants()->pluck('size')->toArray();
        return view('admin.products.edit', compact('product', 'categories', 'sizes', 'selectedSizes'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_active' => 'boolean',
            'has_customization' => 'boolean',
            'primary_image' => 'nullable|image|max:2048',
            'sizes' => 'nullable|array',
            'sizes.*' => 'string',
            'variation_colors' => 'nullable|array',
            'variation_colors.*' => 'string',
            'variation_color_names' => 'nullable|array',
            'variation_color_names.*' => 'string',
        ]);

        // Merge booleans explicitly to handle unchecked checkboxes
        $updateData = \Illuminate\Support\Arr::except($validated, [
            'primary_image', 'sizes', 'variation_colors', 'variation_color_names',
            'is_featured', 'is_new_arrival', 'is_best_seller', 'is_active', 'has_customization'
        ]);

        $product->update(array_merge($updateData, [
            'is_featured' => $request->has('is_featured'),
            'is_new_arrival' => $request->has('is_new_arrival'),
            'is_best_seller' => $request->has('is_best_seller'),
            'is_active' => $request->has('is_active'),
            'has_customization' => $request->has('has_customization'),
        ]));

        // Update Primary Image
        if ($request->hasFile('primary_image')) {
            $product->primaryImage?->delete();
            $path = $request->file('primary_image')->store('products', 'public');
            $product->images()->create([
                'image_path' => 'storage/' . $path,
                'is_primary' => true
            ]);
        }

        // --- Handle Granular Variant Stock Updates FIRST (most common edit) ---
        if ($request->has('variant_stocks')) {
            foreach ($request->variant_stocks as $id => $stock) {
                \App\Models\ProductVariant::where('id', $id)
                    ->where('product_id', $product->id)
                    ->update(['stock' => (int) $stock]);
            }
        }

        // --- Handle NEW color variation images (without destroying existing ones) ---
        $submittedColorNames = $request->variation_color_names ?? [];
        $existingColorNames = $product->images->where('is_primary', false)->pluck('color')->unique()->filter()->values()->toArray();

        // Determine if the user has actually changed the color structure
        $newColors = array_diff($submittedColorNames, $existingColorNames);
        $removedColors = array_diff($existingColorNames, $submittedColorNames);

        // Remove images and variants for deleted colors
        if (!empty($removedColors)) {
            $product->images()->where('is_primary', false)->whereIn('color', $removedColors)->delete();
            $product->variants()->whereIn('color', $removedColors)->delete();
        }

        // Add variants for genuinely new colors
        $requestedSizes = $request->sizes ?? [];
        $variationColors = $request->variation_colors ?? [];
        $variationColorNames = $request->variation_color_names ?? [];
        foreach ($newColors as $colorName) {
            if (!empty($colorName)) {
                // Find the hex code for this color name
                $colorIndex = array_search($colorName, $variationColorNames);
                $colorCode = ($colorIndex !== false && isset($variationColors[$colorIndex])) ? $variationColors[$colorIndex] : null;
                foreach ($requestedSizes as $size) {
                    $product->variants()->create([
                        'size' => $size,
                        'color' => $colorName,
                        'color_code' => $colorCode,
                        'stock' => 0,
                    ]);
                }
            }
        }

        // Handle any NEW uploaded images for each color slot
        if ($request->has('variation_color_names')) {
            foreach ($request->variation_color_names as $index => $colorName) {
                if ($request->hasFile("variation_images.{$index}")) {
                    foreach ($request->file("variation_images.{$index}") as $image) {
                        $path = $image->store('products', 'public');
                        $product->images()->create([
                            'color' => $colorName,
                            'image_path' => 'storage/' . $path,
                            'is_primary' => false,
                        ]);
                    }
                }
            }
        }

        // Handle size changes: add missing sizes for existing colors, remove extra sizes
        $currentSizes = $product->variants()->pluck('size')->unique()->values()->toArray();
        $newSizes = array_diff($requestedSizes, $currentSizes);
        $removedSizes = array_diff($currentSizes, $requestedSizes);

        if (!empty($removedSizes)) {
            $product->variants()->whereIn('size', $removedSizes)->delete();
        }

        $currentColors = $product->variants()->pluck('color')->unique()->filter()->values()->toArray();
        if (empty($currentColors)) {
            $currentColors = [null]; // products without color variations
        }
        foreach ($newSizes as $size) {
            foreach ($currentColors as $color) {
                $product->variants()->create([
                    'size' => $size,
                    'color' => $color,
                    'stock' => 0,
                ]);
            }
        }

        // Sync overall stock from variants
        $totalStock = $product->variants()->sum('stock');
        $product->update(['stock' => $totalStock]);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product and variant inventory successfully synchronized.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
