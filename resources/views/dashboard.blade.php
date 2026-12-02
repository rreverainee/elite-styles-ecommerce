@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <!-- PAGE HEADER -->
    <div class="dashboard-header">

        <div>

            <p class="dashboard-eyebrow">
                STORE OVERVIEW
            </p>

            <h2 class="admin-page-title">
                Dashboard
            </h2>

            <p class="admin-page-description">
                Welcome back, {{ auth()->user()->name }}!
                Here's an overview of your store.
            </p>

        </div>

        <div class="dashboard-admin-label">
            Administrator
        </div>

    </div>


    <!-- MAIN STATISTICS -->
    <div class="dashboard-stats">

        <!-- TOTAL PRODUCTS -->
        <div class="dashboard-stat lavender-card">

            <div class="stat-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M8 3 3 6l2 5 3-1v11h8V10l3 1 2-5-5-3"/>
                    <path d="M8 3a4 4 0 0 0 8 0"/>

                </svg>

            </div>

            <p class="stat-label">Total Products</p>

            <h3 class="stat-value">
                {{ number_format($totalProducts) }}
            </h3>

            <p class="stat-description">
                Registered products
            </p>

        </div>


        <!-- TOTAL ORDERS -->
        <div class="dashboard-stat yellow-card">

            <div class="stat-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M5 8h14l1 13H4L5 8Z"/>
                    <path d="M9 9V6a3 3 0 0 1 6 0v3"/>

                </svg>

            </div>

            <p class="stat-label">Total Orders</p>

            <h3 class="stat-value">
                {{ number_format($totalOrders) }}
            </h3>

            <p class="stat-description">
                All customer transactions
            </p>

        </div>


        <!-- TOTAL CUSTOMERS -->
        <div class="dashboard-stat sage-card">

            <div class="stat-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-3a7 7 0 0 1 14 0v3"/>
                    <path d="M17 4a4 4 0 0 1 0 8M18 15a5 5 0 0 1 4 5"/>

                </svg>

            </div>

            <p class="stat-label">Total Customers</p>

            <h3 class="stat-value">
                {{ number_format($totalCustomers) }}
            </h3>

            <p class="stat-description">
                Registered customer accounts
            </p>

        </div>


        <!-- TOTAL REVENUE -->
        <div class="dashboard-stat coral-card">

            <div class="stat-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="M3 10h18M7 15h3"/>

                </svg>

            </div>

            <p class="stat-label">Total Revenue</p>

            <h3 class="stat-value db-revenue-value">

                ₱{{ number_format($totalRevenue, 2) }}

            </h3>

            <p class="stat-description">

                {{ number_format($totalCompletedSales) }}
                completed sales

            </p>

        </div>

    </div>


    <!-- OPERATIONAL STATISTICS -->
    <div class="db-operational-stats">

        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
           class="db-operational-card">

            <span class="db-operational-label">
                Pending Orders
            </span>

            <strong>{{ number_format($pendingOrders) }}</strong>

            <span class="db-operational-note">
                Awaiting confirmation
            </span>

        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="db-operational-card">

            <span class="db-operational-label">
                Orders in Progress
            </span>

            <strong>{{ number_format($processingOrders) }}</strong>

            <span class="db-operational-note">
                Active customer orders
            </span>

        </a>

        <a href="{{ route('admin.inventory.index') }}"
           class="db-operational-card db-low-stock">

            <span class="db-operational-label">
                Low Stock
            </span>

            <strong>{{ number_format($lowStockCount) }}</strong>

            <span class="db-operational-note">
                Variations with 1–5 units
            </span>

        </a>

        <a href="{{ route('admin.inventory.index') }}"
           class="db-operational-card db-out-stock">

            <span class="db-operational-label">
                Out of Stock
            </span>

            <strong>{{ number_format($outOfStockCount) }}</strong>

            <span class="db-operational-note">
                Variations requiring restock
            </span>

        </a>

    </div>


    <!-- QUICK ACTIONS -->
    <section class="dashboard-panel">

        <h3 class="dashboard-section-title">
            Quick Actions
        </h3>

        <p class="dashboard-section-description">
            Easily access your most frequently used tools.
        </p>

        <div class="dashboard-actions">

            <a href="{{ route('admin.products.create') }}"
               class="dashboard-action primary-action">

                + Add Product

            </a>

            <a href="{{ route('admin.products.index') }}"
               class="dashboard-action secondary-action">

                Manage Products

            </a>

            <a href="{{ route('admin.inventory.index') }}"
               class="dashboard-action secondary-action">

                Manage Inventory

            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="dashboard-action secondary-action">

                Manage Orders

            </a>

            <a href="{{ route('admin.customers.index') }}"
               class="dashboard-action secondary-action">

                View Customers

            </a>

            <a href="{{ route('admin.sales.index') }}"
               class="dashboard-action secondary-action">

                Sales Reports

            </a>

        </div>

    </section>


    <!-- ANALYTICS SECTION -->
    <div class="db-analytics-layout">

        <!-- WEEKLY SALES -->
        <section class="ao-panel">

            <div class="ao-panel-header">

                <h2>Sales Performance</h2>

                <a href="{{ route('admin.sales.index') }}"
                   class="db-panel-link">

                    View Reports &rarr;

                </a>

            </div>

            <div class="ao-panel-body">

                <div class="sr-chart-summary">

                    <span>LAST 7 DAYS BY ORDER DATE</span>

                    <strong>

                        ₱{{ number_format($weeklyRevenue, 2) }}

                    </strong>

                    <p>Paid and delivered orders</p>

                </div>

                <div class="db-weekly-chart">

                    @foreach ($weeklySales as $point)

                        <div class="db-chart-column"
                             title="{{ $point['date'] }}: ₱{{ number_format($point['revenue'], 2) }}">

                            <div class="db-chart-track">

                                <div class="db-chart-bar"
                                     style="height: {{ ($point['revenue'] / $maxWeeklyRevenue) * 100 }}%;">

                                </div>

                            </div>

                            <span class="db-chart-label">

                                {{ $point['label'] }}

                            </span>

                            <span class="db-chart-amount">

                                ₱{{ number_format($point['revenue'], 0) }}

                            </span>

                        </div>

                    @endforeach

                </div>

                @if ($weeklyRevenue == 0)

                    <p class="db-chart-empty">
                        No completed sales for this period.
                    </p>

                @endif

                <div class="sr-chart-legend">

                    <span></span>

                    Sales Revenue

                </div>

            </div>

        </section>


        <!-- BEST-SELLING PRODUCTS -->
        <section class="ao-panel">

            <div class="ao-panel-header">

                <h2>Best-Selling Products</h2>

                <span>All-time Top 5</span>

            </div>

            <div class="sr-best-products">

                @forelse ($bestSellingProducts as $product)

                    <div class="sr-best-product">

                        <div class="sr-product-rank">

                            {{ $loop->iteration }}

                        </div>

                        <div class="sr-product-info">

                            <h3>{{ $product->product_name }}</h3>

                            <p>

                                {{ number_format($product->total_quantity) }}
                                units sold

                            </p>

                        </div>

                        <strong class="ao-price">

                            ₱{{ number_format($product->product_revenue, 2) }}

                        </strong>

                    </div>

                @empty

                    <div class="sr-empty">

                        <h3>No best sellers yet</h3>

                        <p>
                            Product rankings will appear
                            after completed purchases.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </div>


    <!-- RECENT ORDERS -->
    <section class="ao-panel">

        <div class="ao-panel-header">

            <h2>Recent Orders</h2>

            <a href="{{ route('admin.orders.index') }}"
               class="db-panel-link">

                View All Orders &rarr;

            </a>

        </div>

        <div class="ao-table-wrapper">

            <table class="ao-table">

                <thead>

                    <tr>

                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($recentOrders as $order)

                        <tr>

                            <td>

                                <strong class="ao-order-number">

                                    {{ $order->order_number }}

                                </strong>

                                <small>

                                    {{ $order->items_count }}
                                    product(s)

                                </small>

                            </td>

                            <td>

                                <strong>

                                    {{ $order->customer_name }}

                                </strong>

                                <small>{{ $order->email }}</small>

                            </td>

                            <td>

                                {{ $order->created_at->format('M d, Y') }}

                            </td>

                            <td>

                                <strong class="ao-price">

                                    ₱{{ number_format($order->total_amount, 2) }}

                                </strong>

                            </td>

                            <td>

                                <span class="ao-badge ao-{{ $order->payment_status }}">

                                    {{ ucfirst($order->payment_status) }}

                                </span>

                            </td>

                            <td>

                                <span class="ao-badge ao-{{ $order->status }}">

                                    {{ ucfirst($order->status) }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="ao-view-btn">

                                    View Details

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="ao-empty">

                                No customer orders yet.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    <!-- INVENTORY ALERTS -->
    <section class="ao-panel">

        <div class="ao-panel-header">

            <h2>Inventory Alerts</h2>

            <a href="{{ route('admin.inventory.index') }}"
               class="db-panel-link">

                Manage Inventory &rarr;

            </a>

        </div>

        <div class="ao-table-wrapper">

            <table class="ao-table">

                <thead>

                    <tr>

                        <th>Product</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th>Remaining Stock</th>
                        <th>Availability</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($lowStockProducts as $variation)

                        <tr>

                            <td>

                                <strong>

                                    {{ $variation->product->name }}

                                </strong>

                            </td>

                            <td>

                                <div class="db-variation-color">

                                    <span style="background-color: {{ $variation->color_code ?? '#D1D5DB' }};">

                                    </span>

                                    {{ $variation->color }}

                                </div>

                            </td>

                            <td>

                                {{ $variation->size }}

                            </td>

                            <td>

                                <strong>

                                    {{ $variation->stock_quantity }}

                                </strong>

                            </td>

                            <td>

                                @if ($variation->stock_quantity == 0)

                                    <span class="ao-badge ao-cancelled">

                                        Out of Stock

                                    </span>

                                @else

                                    <span class="ao-badge ao-pending">

                                        Low Stock

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="ao-empty">

                                No low-stock or out-of-stock variations.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection