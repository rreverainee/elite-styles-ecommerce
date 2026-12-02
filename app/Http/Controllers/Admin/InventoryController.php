<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProductVariation;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // DISPLAY INVENTORY WITH SEARCH AND FILTERS
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'category' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:in_stock,low_stock,out_of_stock',
        ]);

        $search = trim($validated['search'] ?? '');
        $category = $validated['category'] ?? null;
        $status = $validated['status'] ?? null;

        $query = ProductVariation::with('product.category');

        // SEARCH BY PRODUCT NAME, SIZE OR COLOR
        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where('size', 'like', '%' . $search . '%')

                    ->orWhere('color', 'like', '%' . $search . '%')

                    ->orWhereHas('product', function ($productQuery) use ($search) {

                        $productQuery->where(
                            'name',
                            'like',
                            '%' . $search . '%'
                        );

                    });

            });

        }

        // FILTER BY CATEGORY
        if ($category !== null) {

            $query->whereHas('product', function ($q) use ($category) {

                $q->where('category_id', $category);

            });

        }

        // FILTER BY STOCK STATUS
        if ($status === 'in_stock') {

            $query->where('stock_quantity', '>', 5);

        } elseif ($status === 'low_stock') {

            $query->whereBetween('stock_quantity', [1, 5]);

        } elseif ($status === 'out_of_stock') {

            $query->where('stock_quantity', 0);

        }

        // PAGINATION WITH FILTERS
        $variations = $query
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // CATEGORY OPTIONS
        $categories = Category::orderBy('name')->get();

        // GLOBAL INVENTORY SUMMARY
        $totalStock = ProductVariation::sum('stock_quantity');

        $lowStock = ProductVariation::whereBetween(
            'stock_quantity', [1, 5]
        )->count();

        $outOfStock = ProductVariation::where(
            'stock_quantity', 0
        )->count();

        return view('admin.inventory.index', compact(
            'variations',
            'categories',
            'totalStock',
            'lowStock',
            'outOfStock'
        ));
    }

    // UPDATE STOCK USING AJAX
    public function updateStock(
        Request $request,
        ProductVariation $variation
    ) {
        $validated = $request->validate([
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $variation->update([
            'stock_quantity' => $validated['stock_quantity'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Stock updated successfully!',

            'stock_quantity' => $variation->stock_quantity,

            'total_stock' => ProductVariation::sum(
                'stock_quantity'
            ),

            'low_stock' => ProductVariation::whereBetween(
                'stock_quantity', [1, 5]
            )->count(),

            'out_of_stock' => ProductVariation::where(
                'stock_quantity', 0
            )->count(),
        ]);
    }
}
