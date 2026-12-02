<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::with('items.variation.product')
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' => 'Your shopping bag is empty.',
                ]);
        }

        foreach ($cart->items as $item) {
            $variation = $item->variation;
            $product = $variation?->product;

            if (
                !$variation ||
                !$product ||
                !$product->is_active ||
                $item->quantity > $variation->stock_quantity
            ) {
                return redirect()
                    ->route('cart.index')
                    ->withErrors([
                        'cart' => 'Please review unavailable items or quantities in your shopping bag.',
                    ]);
            }
        }

        $cartItems = $cart->items;

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->variation->product->price;
        });

        $shippingFee = 0;
        $total = $subtotal + $shippingFee;

        return view('storefront.checkout', compact(
            'cartItems',
            'subtotal',
            'shippingFee',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:cod',
        ]);

        $order = DB::transaction(function () use ($request, $validated) {

            User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cart = Cart::with('items')
                ->where('user_id', $request->user()->id)
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping bag is empty.',
                ]);
            }

            $variations = ProductVariation::whereIn(
                'id',
                $cart->items->pluck('product_variation_id')
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $products = Product::whereIn(
                'id',
                $variations->pluck('product_id')->unique()
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotalCents = 0;
            $orderItems = [];

            foreach ($cart->items as $item) {

                $variation = $variations->get(
                    $item->product_variation_id
                );

                $product = $variation
                    ? $products->get($variation->product_id)
                    : null;

                if (
                    !$variation ||
                    !$product ||
                    !$product->is_active
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'One or more products are no longer available.',
                    ]);
                }

                if (
                    $item->quantity < 1 ||
                    $item->quantity > $variation->stock_quantity
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Insufficient stock for ' . $product->name . '.',
                    ]);
                }

                $priceCents = (int) round($product->price * 100);
                $itemSubtotalCents = $priceCents * $item->quantity;

                $subtotalCents += $itemSubtotalCents;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_variation_id' => $variation->id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'size' => $variation->size,
                    'color' => $variation->color,
                    'color_code' => $variation->color_code,
                    'price' => $priceCents / 100,
                    'quantity' => $item->quantity,
                    'subtotal' => $itemSubtotalCents / 100,
                ];
            }

            $shippingFeeCents = 0;

            $order = Order::create(array_merge($validated, [
                'user_id' => $request->user()->id,

                'order_number' => 'ES-' .
                    now()->format('Ymd') . '-' .
                    strtoupper(Str::random(12)),

                'subtotal' => $subtotalCents / 100,
                'shipping_fee' => $shippingFeeCents / 100,

                'total_amount' => (
                    $subtotalCents + $shippingFeeCents
                ) / 100,

                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]));

            foreach ($orderItems as $orderItem) {

                $order->items()->create($orderItem);

                $variations->get(
                    $orderItem['product_variation_id']
                )->decrement(
                    'stock_quantity',
                    $orderItem['quantity']
                );
            }

            $cart->items()->delete();

            return $order;

        }, 5);

        return redirect()->route(
            'checkout.success',
            $order->order_number
        );
    }

    public function success(Request $request, string $orderNumber)
    {
        $order = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('storefront.order-success', compact('order'));
    }
}