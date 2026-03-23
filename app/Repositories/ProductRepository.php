<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Category;

class ProductRepository
{
    public function getAllActive()
    {
        return Product::where('is_active', true)->with(['category', 'primaryImage'])->get();
    }

    public function getByCategory($categoryId)
    {
        return Product::where('category_id', $categoryId)
            ->where('is_active', true)
            ->with(['category', 'primaryImage'])
            ->get();
    }

    public function findBySlug($slug)
    {
        return Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'images', 'variants'])
            ->firstOrFail();
    }

    public function getFeatured($limit = 8)
    {
        return Product::where('is_active', true)
            ->where('is_featured', true)
            ->limit($limit)
            ->with(['category', 'primaryImage'])
            ->get();
    }

    public function getNewArrivals($limit = 8)
    {
        return Product::where('is_active', true)
            ->where('is_new_arrival', true)
            ->limit($limit)
            ->with(['category', 'primaryImage'])
            ->get();
    }

    public function getBestSellers($limit = 8)
    {
        return Product::where('is_active', true)
            ->where('is_best_seller', true)
            ->limit($limit)
            ->with(['category', 'primaryImage'])
            ->get();
    }
}
