<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class StorefrontController extends Controller
{
    // Display the customer homepage
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        $newArrivals = Product::with([
                'category',
                'variations'
            ])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        return view('storefront.home', compact(
            'categories',
            'newArrivals'
        ));
    }
}