<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Main dashboard statistics

        $totalProducts = Product::count();

        $totalOrders = Order::count();

        $totalCustomers = User::where('role', 'customer')
            ->count();

        $completedSales = Order::where('status', 'delivered')
            ->where('payment_status', 'paid');

        $totalRevenue = (clone $completedSales)
            ->sum('total_amount');

        $totalCompletedSales = (clone $completedSales)
            ->count();


        // Order statistics

        $pendingOrders = Order::where('status', 'pending')
            ->count();

        $processingOrders = Order::whereIn('status', [
            'confirmed',
            'processing',
            'shipped',
        ])->count();


        // Inventory statistics

        $lowStockCount = ProductVariation::whereBetween(
            'stock_quantity',
            [1, 5]
        )->count();

        $outOfStockCount = ProductVariation::where(
            'stock_quantity',
            0
        )->count();


        // Recent customer orders

        $recentOrders = Order::withCount('items')
            ->latest()
            ->limit(5)
            ->get();


        // Low-stock and out-of-stock variations

        $lowStockProducts = ProductVariation::with('product')
            ->whereHas('product')
            ->where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity')
            ->orderBy('id')
            ->limit(5)
            ->get();


        // Best-selling products

        $bestSellingProducts = OrderItem::whereHas(
            'order',
            function ($query) {
                $query->where('status', 'delivered')
                    ->where('payment_status', 'paid');
            }
        )
            ->select('product_name')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->selectRaw('SUM(subtotal) as product_revenue')
            ->groupBy('product_name')
            ->orderByDesc('total_quantity')
            ->orderBy('product_name')
            ->limit(5)
            ->get();


        // Sales performance for the last 7 days

        $startDate = now()->subDays(6)->startOfDay();

        $endDate = now()->endOfDay();

        $dailySales = (clone $completedSales)
            ->whereBetween('created_at', [
                $startDate,
                $endDate,
            ])
            ->selectRaw('DATE(created_at) as sale_date')
            ->selectRaw('SUM(total_amount) as revenue')
            ->groupBy('sale_date')
            ->get()
            ->keyBy('sale_date');

        $weeklySales = [];

        for ($i = 0; $i < 7; $i++) {

            $date = $startDate->copy()->addDays($i);

            $record = $dailySales->get(
                $date->toDateString()
            );

            $weeklySales[] = [
                'label' => $date->format('D'),
                'date' => $date->format('M d, Y'),
                'revenue' => (float) ($record->revenue ?? 0),
            ];
        }

        $weeklyRevenue = collect($weeklySales)
            ->sum('revenue');

        $maxWeeklyRevenue = max(
            1,
            collect($weeklySales)->max('revenue') ?? 0
        );


        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'totalRevenue',
            'totalCompletedSales',
            'pendingOrders',
            'processingOrders',
            'lowStockCount',
            'outOfStockCount',
            'recentOrders',
            'lowStockProducts',
            'bestSellingProducts',
            'weeklySales',
            'weeklyRevenue',
            'maxWeeklyRevenue'
        ));
    }
}