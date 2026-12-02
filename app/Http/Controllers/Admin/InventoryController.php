<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'stock_quantity',
            [1, 5]
        )->count();

        $outOfStock = ProductVariation::where(
            'stock_quantity',
            0
        )->count();

        return view('admin.inventory.index', compact(
            'variations',
            'categories',
            'totalStock',
            'lowStock',
            'outOfStock'
        ));
    }

    // SECURE AJAX STOCK UPDATE
    public function updateStock(
        Request $request,
        ProductVariation $variation
    ) {
        $validated = $request->validate([
            'stock_quantity' =>
                'required|integer|min:0|max:2147483647',

            'expected_stock_quantity' =>
                'required|integer|min:0|max:2147483647',
        ]);

        $result = DB::transaction(function () use (
            $variation,
            $validated
        ) {

            // LOCK THE CURRENT STOCK RECORD
            $lockedVariation = ProductVariation::whereKey(
                $variation->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $currentStock = (int) $lockedVariation->stock_quantity;

            $expectedStock = (int) $validated[
                'expected_stock_quantity'
            ];

            // PREVENT STALE STOCK OVERWRITES
            if ($currentStock !== $expectedStock) {

                return [
                    'success' => false,

                    'message' =>
                        'Stock has changed since you opened this page. Please review the latest stock quantity before updating.',

                    'stock_quantity' => $currentStock,
                ];

            }

            // UPDATE ONLY WHEN ORIGINAL STOCK STILL MATCHES
            $lockedVariation->update([
                'stock_quantity' =>
                    $validated['stock_quantity'],
            ]);

            return [
                'success' => true,

                'message' => 'Stock updated successfully!',

                'stock_quantity' =>
                    (int) $lockedVariation->stock_quantity,
            ];

        }, 5);

        // RETURN LATEST INVENTORY SUMMARY
        $result['total_stock'] = ProductVariation::sum(
            'stock_quantity'
        );

        $result['low_stock'] = ProductVariation::whereBetween(
            'stock_quantity',
            [1, 5]
        )->count();

        $result['out_of_stock'] = ProductVariation::where(
            'stock_quantity',
            0
        )->count();

        return response()->json(
            $result,
            $result['success'] ? 200 : 409
        );
    }
}