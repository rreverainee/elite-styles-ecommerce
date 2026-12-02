<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'filter' => 'nullable|in:with_orders,without_orders',
        ]);

        $query = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum([
                'orders as total_spent' => function ($query) {
                    $query->where('payment_status', 'paid')
                        ->where('status', 'delivered');
                }
            ], 'total_amount');

        $search = $validated['search'] ?? null;
        $filter = $validated['filter'] ?? null;

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($filter === 'with_orders') {
            $query->has('orders');
        }

        if ($filter === 'without_orders') {
            $query->doesntHave('orders');
        }

        $customers = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCustomers = User::where('role', 'customer')
            ->count();

        $purchasingCustomers = User::where('role', 'customer')
            ->has('orders')
            ->count();

        $newCustomers = User::where('role', 'customer')
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        $totalCustomerSpending = Order::where('payment_status', 'paid')
            ->where('status', 'delivered')
            ->whereHas('user', function ($query) {
                $query->where('role', 'customer');
            })
            ->sum('total_amount');

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'purchasingCustomers',
            'newCustomers',
            'totalCustomerSpending'
        ));
    }

    public function show(int $id)
    {
        $customer = User::where('role', 'customer')
            ->findOrFail($id);

        $orders = $customer->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        $totalOrders = $customer->orders()->count();

        $completedOrders = $customer->orders()
            ->where('status', 'delivered')
            ->count();

        $cancelledOrders = $customer->orders()
            ->where('status', 'cancelled')
            ->count();

        $totalSpent = $customer->orders()
            ->where('payment_status', 'paid')
            ->where('status', 'delivered')
            ->sum('total_amount');

        return view('admin.customers.show', compact(
            'customer',
            'orders',
            'totalOrders',
            'completedOrders',
            'cancelledOrders',
            'totalSpent'
        ));
    }
}