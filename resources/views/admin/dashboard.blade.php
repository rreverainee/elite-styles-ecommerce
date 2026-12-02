@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <!-- PAGE HEADER -->
    <div class="dashboard-header">

        <div>
            <p class="dashboard-eyebrow">STORE OVERVIEW</p>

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

    <!-- STATISTICS -->
    <div class="dashboard-stats">

        <!-- TOTAL PRODUCTS -->
        <div class="dashboard-stat lavender-card">

            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 3 3 6l2 5 3-1v11h8V10l3 1 2-5-5-3"/>
                    <path d="M8 3a4 4 0 0 0 8 0"/>
                </svg>
            </div>

            <p class="stat-label">Total Products</p>

            <h3 class="stat-value">
                {{ \App\Models\Product::count() }}
            </h3>

            <p class="stat-description">
                Registered products
            </p>

        </div>

        <!-- TOTAL ORDERS -->
        <div class="dashboard-stat yellow-card">

            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 8h14l1 13H4L5 8Z"/>
                    <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
                </svg>
            </div>

            <p class="stat-label">Total Orders</p>

            <h3 class="stat-value">—</h3>

            <p class="stat-description">
                Module coming soon
            </p>

        </div>

        <!-- TOTAL CUSTOMERS -->
        <div class="dashboard-stat sage-card">

            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-3a7 7 0 0 1 14 0v3"/>
                    <path d="M17 4a4 4 0 0 1 0 8M18 15a5 5 0 0 1 4 5"/>
                </svg>
            </div>

            <p class="stat-label">Total Customers</p>

            <h3 class="stat-value">—</h3>

            <p class="stat-description">
                Module coming soon
            </p>

        </div>

        <!-- TOTAL SALES -->
        <div class="dashboard-stat coral-card">

            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="M3 10h18M7 15h3"/>
                </svg>
            </div>

            <p class="stat-label">Total Sales</p>

            <h3 class="stat-value">—</h3>

            <p class="stat-description">
                Module coming soon
            </p>

        </div>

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

        </div>

    </section>

    <!-- RECENT ORDERS -->
    <section class="dashboard-panel">

        <h3 class="dashboard-section-title">
            Recent Orders
        </h3>

        <p class="dashboard-section-description">
            Monitor your latest customer orders.
        </p>

        <div class="dashboard-empty-state">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.4"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 8h14l1 13H4L5 8Z"/>
                <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
            </svg>

            <h4>Orders module coming soon</h4>

            <p>
                Customer orders will appear here once
                the checkout system is implemented.
            </p>

        </div>

    </section>

@endsection