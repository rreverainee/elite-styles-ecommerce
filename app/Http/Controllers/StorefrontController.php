<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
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

    public function shop(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'category' => 'nullable|exists:categories,id',
            'availability' => 'nullable|in:in_stock,out_of_stock',
            'sort' => 'nullable|in:latest,price_low,price_high,name_az,name_za',
        ]);

        $categories = Category::orderBy('name')->get();

        $query = Product::with(['category', 'variations'])
            ->where('is_active', true);

        $search = trim($validated['search'] ?? '');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where(
                            'name',
                            'like',
                            '%' . $search . '%'
                        );
                    });
            });
        }

        if (!empty($validated['category'])) {
            $query->where('category_id', $validated['category']);
        }

        $availability = $validated['availability'] ?? null;

        if ($availability === 'in_stock') {
            $query->whereHas('variations', function ($q) {
                $q->where('stock_quantity', '>', 0);
            });
        }

        if ($availability === 'out_of_stock') {
            $query->whereDoesntHave('variations', function ($q) {
                $q->where('stock_quantity', '>', 0);
            });
        }

        switch ($validated['sort'] ?? 'latest') {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'name_az':
                $query->orderBy('name', 'asc');
                break;

            case 'name_za':
                $query->orderBy('name', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('storefront.shop', compact(
            'products',
            'categories'
        ));
    }
    public function show(string $slug)
{
    $product = Product::with(['category', 'variations'])
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $relatedProducts = Product::with(['category', 'variations'])
        ->where('is_active', true)
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->latest()
        ->take(4)
        ->get();

    return view('storefront.show', compact(
        'product',
        'relatedProducts'
    ));
}
}