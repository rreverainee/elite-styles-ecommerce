<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private const ACTIVE_ORDER_STATUSES = [
        'pending',
        'confirmed',
        'processing',
        'shipped',
    ];

// DISPLAY, SEARCH AND FILTER PRODUCTS
public function index(Request $request)
{
    $filters = $request->validate([
        'search' => 'nullable|string|max:255',
        'category' => 'nullable|integer|exists:categories,id',
        'status' => 'nullable|in:active,inactive',
        'sort' => 'nullable|in:newest,oldest,name_asc,name_desc,price_asc,price_desc',
    ]);

    $query = Product::with(['category', 'variations']);

    // SEARCH BY PRODUCT NAME
    $search = trim($filters['search'] ?? '');

    if ($search !== '') {
        $query->where('name', 'like', '%' . $search . '%');
    }

    // FILTER BY CATEGORY
    if (!empty($filters['category'])) {
        $query->where('category_id', $filters['category']);
    }

    // FILTER BY PRODUCT STATUS
    if (($filters['status'] ?? '') === 'active') {
        $query->where('is_active', true);
    }

    if (($filters['status'] ?? '') === 'inactive') {
        $query->where('is_active', false);
    }

    // SORT PRODUCTS
    switch ($filters['sort'] ?? 'newest') {

        case 'oldest':
            $query->oldest();
            break;

        case 'name_asc':
            $query->orderBy('name', 'asc');
            break;

        case 'name_desc':
            $query->orderBy('name', 'desc');
            break;

        case 'price_asc':
            $query->orderBy('price', 'asc');
            break;

        case 'price_desc':
            $query->orderBy('price', 'desc');
            break;

        default:
            $query->latest();
            break;
    }

    $products = $query
        ->orderBy('id', 'desc')
        ->paginate(10)
        ->withQueryString();

    $categories = Category::orderBy('name')->get();

    $totalProducts = Product::count();

    return view('admin.products.index', compact(
        'products',
        'categories',
        'totalProducts'
    ));
}
    // SHOW ADD PRODUCT FORM
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    // SAVE NEW PRODUCT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'variations' => 'required|array|min:1',
            'variations.*.size' => 'required|string|max:50',
            'variations.*.color' => 'required|string|max:50',

            'variations.*.color_code' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'variations.*.stock_quantity' => 'required|integer|min:0|max:2147483647',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                ->store('products', 'public');

        }

        try {

            DB::transaction(function () use (
                $validated,
                $imagePath
            ) {

                $product = Product::create([
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],

                    'slug' => Str::slug($validated['name'])
                        . '-' . Str::lower(Str::random(6)),

                    'description' => $validated['description'] ?? null,
                    'price' => $validated['price'],
                    'image' => $imagePath,
                    'is_active' => true,
                ]);

                foreach ($validated['variations'] as $variation) {

                    $product->variations()->create(
                        Arr::only($variation, [
                            'size',
                            'color',
                            'color_code',
                            'stock_quantity',
                        ])
                    );

                }

            }, 5);

        } catch (\Throwable $exception) {

            if ($imagePath) {

                Storage::disk('public')->delete($imagePath);

            }

            throw $exception;

        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product added successfully!');
    }

    // SHOW PRODUCT DETAILS
    public function show(Product $product)
    {
        $product->load(['category', 'variations']);

        return view('admin.products.show', compact('product'));
    }

    // SHOW EDIT PRODUCT FORM
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        $product->load('variations');

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    // UPDATE EXISTING PRODUCT
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'variations' => 'required|array|min:1',

            'variations.*.id' => [
                'nullable',
                'integer',
                'distinct',

                Rule::exists('product_variations', 'id')
                    ->where('product_id', $product->id),
            ],

            'variations.*.size' => 'required|string|max:50',
            'variations.*.color' => 'required|string|max:50',

            'variations.*.color_code' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'variations.*.stock_quantity' => 'required|integer|min:0|max:2147483647',
        ]);

        $newImagePath = null;

        if ($request->hasFile('image')) {

            $newImagePath = $request->file('image')
                ->store('products', 'public');

        }

        try {

            $oldImagePath = DB::transaction(function () use (
                $validated,
                $newImagePath,
                $product
            ) {

                // LOCK EXISTING VARIATIONS
                $existingVariations = $product->variations()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // LOCK PRODUCT RECORD
                $lockedProduct = Product::whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // READ CURRENT VARIATIONS AFTER PRODUCT LOCK
                $existingVariations = $lockedProduct->variations()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $oldImagePath = $lockedProduct->image;

                // IDENTIFY VARIATIONS WITH ACTIVE ORDERS
                $protectedVariationIds = OrderItem::whereIn(
                    'product_variation_id',
                    $existingVariations->keys()
                )
                    ->whereHas('order', function ($query) {

                        $query->whereIn(
                            'status',
                            self::ACTIVE_ORDER_STATUSES
                        );

                    })
                    ->pluck('product_variation_id')
                    ->unique()
                    ->all();

                $protectedVariationIds = array_map(
                    'intval',
                    $protectedVariationIds
                );

                $retainedVariationIds = [];

                foreach ($validated['variations'] as $variation) {

                    $variationData = Arr::only($variation, [
                        'size',
                        'color',
                        'color_code',
                        'stock_quantity',
                    ]);

                    if (!empty($variation['id'])) {

                        $existingVariation = $existingVariations->get(
                            (int) $variation['id']
                        );

                        if (!$existingVariation) {

                            throw ValidationException::withMessages([
                                'variations' => 'A product variation has changed. Please reload the edit page.',
                            ]);

                        }

                        $isProtected = in_array(
                            (int) $existingVariation->id,
                            $protectedVariationIds,
                            true
                        );

                        $identityChanged =
                            $existingVariation->size !== $variation['size'] ||
                            $existingVariation->color !== $variation['color'] ||
                            strtolower((string) $existingVariation->color_code)
                                !== strtolower($variation['color_code']);

                        // PROTECT PURCHASED VARIATION IDENTITY
                        if ($isProtected && $identityChanged) {

                            throw ValidationException::withMessages([
                                'variations' =>
                                    'Cannot change the size or color of a variation with active orders.',
                            ]);

                        }

                        // EXISTING STOCK IS MANAGED IN INVENTORY ONLY
                        unset($variationData['stock_quantity']);

                        $existingVariation->update($variationData);

                        $retainedVariationIds[] =
                            $existingVariation->id;

                    } else {

                        // NEW VARIATIONS CAN HAVE INITIAL STOCK
                        $newVariation = $lockedProduct->variations()
                            ->create($variationData);

                        $retainedVariationIds[] =
                            $newVariation->id;

                    }

                }

                // CHECK REMOVED VARIATIONS
                $removedVariationIds = $existingVariations
                    ->keys()
                    ->diff($retainedVariationIds)
                    ->all();

                $protectedRemovedIds = array_intersect(
                    $removedVariationIds,
                    $protectedVariationIds
                );

                if (!empty($protectedRemovedIds)) {

                    throw ValidationException::withMessages([
                        'variations' =>
                            'Cannot remove a variation that has active customer orders.',
                    ]);

                }

                // DELETE ONLY ALLOWED VARIATIONS
                if (!empty($removedVariationIds)) {

                    $lockedProduct->variations()
                        ->whereIn('id', $removedVariationIds)
                        ->delete();

                }

                // UPDATE PRODUCT INFORMATION
                $lockedProduct->update([
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'price' => $validated['price'],

                    'image' => $newImagePath
                        ?? $lockedProduct->image,
                ]);

                return $oldImagePath;

            }, 5);

        } catch (\Throwable $exception) {

            if ($newImagePath) {

                Storage::disk('public')->delete($newImagePath);

            }

            throw $exception;

        }

        // PRESERVE IMAGES USED BY HISTORICAL ORDERS
        if (
            $newImagePath &&
            $oldImagePath &&
            $oldImagePath !== $newImagePath
        ) {

            $this->deleteImageIfUnused($oldImagePath);

        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    // DELETE PRODUCT
    public function destroy(Product $product)
    {
        $imagePath = DB::transaction(function () use ($product) {

            // LOCK VARIATIONS FIRST
            $product->variations()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // LOCK PRODUCT
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $variations = $lockedProduct->variations()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // CHECK ACTIVE ORDERS
            $hasActiveOrders = OrderItem::where(function ($query) use (
                $lockedProduct,
                $variations
            ) {

                $query->where(
                    'product_id',
                    $lockedProduct->id
                )->orWhereIn(
                    'product_variation_id',
                    $variations->pluck('id')
                );

            })
                ->whereHas('order', function ($query) {

                    $query->whereIn(
                        'status',
                        self::ACTIVE_ORDER_STATUSES
                    );

                })
                ->exists();

            if ($hasActiveOrders) {

                throw ValidationException::withMessages([
                    'product' =>
                        'Cannot delete this product because it has active customer orders.',
                ]);

            }

            $imagePath = $lockedProduct->image;

            $lockedProduct->variations()->delete();

            $lockedProduct->delete();

            return $imagePath;

        }, 5);

        // DELETE IMAGE ONLY IF NO RECORD STILL USES IT
        if ($imagePath) {

            $this->deleteImageIfUnused($imagePath);

        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    // PROTECT HISTORICAL ORDER IMAGES
    private function deleteImageIfUnused(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        $usedByProduct = Product::where(
            'image',
            $imagePath
        )->exists();

        $usedByOrder = OrderItem::where(
            'product_image',
            $imagePath
        )->exists();

        if (!$usedByProduct && !$usedByOrder) {

            Storage::disk('public')->delete($imagePath);

        }
    }
}