<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // DISPLAY ALL PRODUCTS
    public function index()
    {
        $products = Product::with(['category', 'variations'])
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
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

            'variations.*.stock_quantity' => 'required|integer|min:0',
        ]);

        $imagePath = null;

        // UPLOAD PRODUCT IMAGE
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('products', 'public');
        }

        try {

            DB::transaction(function () use ($validated, $imagePath) {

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

            });

        } catch (\Throwable $exception) {

            // REMOVE UPLOADED IMAGE IF DATABASE SAVE FAILS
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

            // VALIDATE EXISTING VARIATION IDs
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

            'variations.*.stock_quantity' => 'required|integer|min:0',
        ]);

        $oldImagePath = $product->image;
        $imagePath = $oldImagePath;

        // UPLOAD NEW IMAGE IF PROVIDED
        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                ->store('products', 'public');

        }

        try {

            DB::transaction(function () use (
                $validated,
                $imagePath,
                $product
            ) {

                // UPDATE PRODUCT INFORMATION
                $product->update([
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'price' => $validated['price'],
                    'image' => $imagePath,
                ]);

                // TRACK VARIATIONS THAT SHOULD BE RETAINED
                $retainedVariationIds = [];

                foreach ($validated['variations'] as $variation) {

                    $variationData = Arr::only($variation, [
                        'size',
                        'color',
                        'color_code',
                        'stock_quantity',
                    ]);

                    if (!empty($variation['id'])) {

                        // UPDATE EXISTING VARIATION
                        $existingVariation = $product->variations()
                            ->findOrFail($variation['id']);

                        $existingVariation->update($variationData);

                        $retainedVariationIds[] =
                            $existingVariation->id;

                    } else {

                        // CREATE NEW VARIATION
                        $newVariation = $product->variations()
                            ->create($variationData);

                        $retainedVariationIds[] =
                            $newVariation->id;

                    }

                }

                // DELETE ONLY REMOVED VARIATIONS
                $product->variations()
                    ->whereNotIn('id', $retainedVariationIds)
                    ->delete();

            });

        } catch (\Throwable $exception) {

            // REMOVE NEW IMAGE IF DATABASE UPDATE FAILS
            if (
                $request->hasFile('image') &&
                $imagePath &&
                $imagePath !== $oldImagePath
            ) {

                Storage::disk('public')->delete($imagePath);

            }

            throw $exception;

        }

        // DELETE OLD IMAGE AFTER SUCCESSFUL UPDATE
        if (
            $request->hasFile('image') &&
            $oldImagePath &&
            $oldImagePath !== $imagePath
        ) {

            Storage::disk('public')->delete($oldImagePath);

        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    // DELETE PRODUCT
    public function destroy(Product $product)
    {
        $imagePath = $product->image;

        DB::transaction(function () use ($product) {

            $product->variations()->delete();

            $product->delete();

        });

        if ($imagePath) {

            Storage::disk('public')->delete($imagePath);

        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
