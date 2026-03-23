<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $productRepo;

    public function __construct(ProductRepository $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    public function index()
    {
        $featuredProducts = $this->productRepo->getFeatured(8);
        $newArrivals = $this->productRepo->getNewArrivals(8);
        $bestSellers = $this->productRepo->getBestSellers(8);
        $categories = Category::whereNull('parent_id')->take(4)->get();

        return view('welcome', compact('featuredProducts', 'newArrivals', 'bestSellers', 'categories'));
    }

    public function offers()
    {
        $offers = \App\Models\Offer::where('is_active', true)->latest()->get();
        return view('pages.offers', compact('offers'));
    }
}
