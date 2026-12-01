<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    // Show the Add Product form
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    // Save a new product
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

        // Upload the image if provided
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('products', 'public');
        }

        // Save product and variations together
        DB::transaction(function () use ($validated, $imagePath) {

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'image' => $imagePath,
                'is_active' => true,
            ]);

            foreach ($validated['variations'] as $variation) {
                $product->variations()->create($variation);
            }
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product added successfully!');
    }

    // Show a single product
    public function show(Product $product)
    {
        $product->load(['category', 'variations']);

        return view('admin.products.show', compact('product'));
    }

    // Show the Edit Product form
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        $product->load('variations');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Update an existing product
    public function update(Request $request, Product $product)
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

        $oldImagePath = $product->image;
        $imagePath = $oldImagePath;

        // Upload a new image if provided
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('products', 'public');
        }

        // Update product and variations together
        DB::transaction(function () use ($validated, $imagePath, $product) {

            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'image' => $imagePath,
            ]);

            // Replace existing variations
            $product->variations()->delete();

            foreach ($validated['variations'] as $variation) {
                $product->variations()->create($variation);
            }
        });

        // Delete the old image only after a successful update
        if ($request->hasFile('image') && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    // Delete a product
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
