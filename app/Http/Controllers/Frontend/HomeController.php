<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()
            ->featured()
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::active()
            ->with('category')
            ->latest()
            ->take(12)
            ->get();

        $categories = Category::active()
            ->root()
            ->with('children')
            ->get();

        return view('frontend.home.index', compact(
            'featuredProducts',
            'latestProducts',
            'categories'
        ));
    }
}
