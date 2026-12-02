<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::with('items.variation.product.category')
            ->where('user_id', $request->user()->id)
            ->first();

        $cartItems = $cart ? $cart->items : collect();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->variation->product->price;
        });

        return view('storefront.cart', compact(
            'cartItems',
            'subtotal'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_variation_id' => 'required|integer|exists:product_variations,id',
            'quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request, $validated) {

            User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $variation = ProductVariation::with('product')
                ->lockForUpdate()
                ->findOrFail($validated['product_variation_id']);

            if (!$variation->product || !$variation->product->is_active) {
                throw ValidationException::withMessages([
                    'product_variation_id' => 'This product is no longer available.',
                ]);
            }

            $cart = Cart::firstOrCreate([
                'user_id' => $request->user()->id,
            ]);

            $cartItem = $cart->items()
                ->where('product_variation_id', $variation->id)
                ->first();

            $currentQuantity = $cartItem
                ? $cartItem->quantity
                : 0;

            $newQuantity = $currentQuantity + $validated['quantity'];

            if ($newQuantity > $variation->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The requested quantity exceeds the available stock.',
                ]);
            }

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                $cart->items()->create([
                    'product_variation_id' => $variation->id,
                    'quantity' => $validated['quantity'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to your shopping bag!',
                'cart_count' => (int) $cart->items()->sum('quantity'),
            ]);
        });
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request, $validated, $id) {

            User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartItem = CartItem::whereHas('cart', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })->findOrFail($id);

            $variation = ProductVariation::with('product')
                ->lockForUpdate()
                ->findOrFail($cartItem->product_variation_id);

            if (!$variation->product || !$variation->product->is_active) {
                throw ValidationException::withMessages([
                    'quantity' => 'This product is no longer available.',
                ]);
            }

            if ($validated['quantity'] > $variation->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The requested quantity exceeds the available stock.',
                ]);
            }

            $cartItem->update([
                'quantity' => $validated['quantity'],
            ]);

            return redirect()
                ->route('cart.index')
                ->with('success', 'Cart updated successfully.');
        });
    }

    public function destroy(Request $request, int $id)
    {
        DB::transaction(function () use ($request, $id) {

            User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartItem = CartItem::whereHas('cart', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })->findOrFail($id);

            $cartItem->delete();
        });

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product removed from your shopping bag.');
    }

    public function count(Request $request)
    {
        $count = CartItem::whereHas('cart', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->sum('quantity');

        return response()->json([
            'cart_count' => (int) $count,
        ]);
    }
}