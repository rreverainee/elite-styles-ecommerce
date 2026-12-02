<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
    ];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:paid,unpaid',
        ]);

        $query = Order::query()->withCount('items');

        $search = $validated['search'] ?? null;
        $status = $validated['status'] ?? null;
        $paymentStatus = $validated['payment_status'] ?? null;

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')
            ->count();

        $activeOrders = Order::whereIn('status', [
            'confirmed',
            'processing',
            'shipped',
        ])->count();

        $deliveredOrders = Order::where('status', 'delivered')
            ->count();

        $cancelledOrders = Order::where('status', 'cancelled')
            ->count();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'activeOrders',
            'deliveredOrders',
            'cancelledOrders'
        ));
    }

    public function show(Order $order)
    {
        $order->load(['items', 'user']);

        $allowedStatuses = self::TRANSITIONS[$order->status] ?? [];

        return view('admin.orders.show', compact(
            'order',
            'allowedStatuses'
        ));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,processing,shipped,delivered,cancelled',
            'confirm_payment' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($validated, $order) {

            $lockedOrder = Order::with('items')
                ->lockForUpdate()
                ->findOrFail($order->id);

            $currentStatus = $lockedOrder->status;
            $newStatus = $validated['status'];

            $allowedStatuses = self::TRANSITIONS[$currentStatus] ?? [];

            if (!in_array($newStatus, $allowedStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => 'This order status transition is not allowed.',
                ]);
            }

            if ($newStatus === 'cancelled') {

                if ($lockedOrder->payment_status === 'paid') {
                    throw ValidationException::withMessages([
                        'status' => 'Paid orders require a refund process before cancellation.',
                    ]);
                }

                $items = $lockedOrder->items;

                $variations = ProductVariation::whereIn(
                    'id',
                    $items->pluck('product_variation_id')->filter()
                )
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {

                    $variation = $variations->get(
                        $item->product_variation_id
                    );

                    if (!$variation) {
                        throw ValidationException::withMessages([
                            'status' => 'Unable to cancel this order because a purchased variation no longer exists.',
                        ]);
                    }
                }

                foreach ($items as $item) {

                    $variations->get(
                        $item->product_variation_id
                    )->increment(
                        'stock_quantity',
                        $item->quantity
                    );
                }
            }

            $updates = [
                'status' => $newStatus,
            ];

            if (
                $newStatus === 'delivered' &&
                $lockedOrder->payment_method === 'cod'
            ) {
                if (
                    $lockedOrder->payment_status !== 'paid' &&
                    !($validated['confirm_payment'] ?? false)
                ) {
                    throw ValidationException::withMessages([
                        'confirm_payment' => 'Please confirm that the COD payment has been received.',
                    ]);
                }

                $updates['payment_status'] = 'paid';
            }

            $lockedOrder->update($updates);

        }, 5);

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully.');
    }
}