<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productRepo;

    public function __construct(ProductRepository $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with(['category', 'primaryImage']);

        // Main Category or Sub Category Filter
        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                if ($category->parent_id === null) {
                    // It's a main category, get all products in its subcategories
                    $subCategoryIds = Category::where('parent_id', $category->id)->pluck('id');
                    $query->whereIn('category_id', $subCategoryIds->push($category->id));
                } else {
                    // It's a sub category
                    $query->where('category_id', $category->id);
                }
            }
        }

        // Size Filter
        if ($request->has('size')) {
            $query->whereHas('variants', function($q) use ($request) {
                $q->where('size', $request->size);
            });
        }

        // Color Filter
        if ($request->has('color')) {
            $query->whereHas('variants', function($q) use ($request) {
                $q->where('color', $request->color);
            });
        }

        // Price Range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->paginate(12)->withQueryString();
        
        // Data for filters
        $categories = Category::with('children')->whereNull('parent_id')->get();
        $availableSizes = ['S', 'M', 'L', 'XL', 'XXL'];
        $availableColors = \App\Models\ProductVariant::whereNotNull('color')->distinct()->pluck('color');

        return view('collections', compact('products', 'categories', 'availableSizes', 'availableColors'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $products = collect();

        if ($query) {
            $products = Product::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->orWhereHas('category', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->where('is_active', true)
                ->with(['category', 'primaryImage'])
                ->paginate(12);
        }

        return view('pages.search_results', compact('products', 'query'));
    }

    public function show($slug)
    {
        $product = $this->productRepo->findBySlug($slug);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['category', 'primaryImage'])
            ->limit(4)
            ->get();

        return view('product_detail', compact('product', 'relatedProducts'));
    }
}
