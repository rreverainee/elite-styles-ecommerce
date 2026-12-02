@extends('layouts.admin')

@section('title', 'Product Details')

@section('content')

    <!-- PAGE HEADER -->
    <header class="admin-page-header">

        <div>

            <a href="{{ route('admin.products.index') }}"
               class="admin-back-link">
                ← Back to Products
            </a>

            <p class="dashboard-eyebrow">
                CATALOG MANAGEMENT
            </p>

            <h2 class="admin-page-title">
                Product Details
            </h2>

            <p class="admin-page-description">
                View product information and inventory.
            </p>

        </div>

        <a href="{{ route('admin.products.edit', $product->id) }}"
           class="admin-btn admin-btn-primary">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7"
                 stroke-linecap="round" stroke-linejoin="round">

                <path d="m16 4 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15l-1 5Z"/>

            </svg>

            Edit Product

        </a>

    </header>

    <!-- INVENTORY CALCULATIONS -->
    @php
        $totalStock = $product->variations->sum('stock_quantity');

        $totalVariations = $product->variations->count();

        $totalColors = $product->variations
            ->pluck('color_code')
            ->unique()
            ->count();

        $totalSizes = $product->variations
            ->pluck('size')
            ->unique()
            ->count();
    @endphp

    <!-- PRODUCT INFORMATION -->
    <section class="admin-panel">

        <div class="product-detail-layout">

            <!-- PRODUCT IMAGE -->
            @if ($product->image)

                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="product-detail-image">

            @else

                <div class="product-detail-no-image">
                    No Product Image
                </div>

            @endif

            <!-- PRODUCT DETAILS -->
            <div class="product-detail-info">

                <!-- CATEGORY AND STATUS -->
                <div class="product-detail-badges">

                    <span class="product-category-tag">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </span>

                    @if ($product->is_active)

                        <span class="admin-status status-success">
                            Active
                        </span>

                    @else

                        <span class="admin-status status-neutral">
                            Inactive
                        </span>

                    @endif

                </div>

                <!-- PRODUCT NAME -->
                <h3 class="product-detail-name">

                    {{ $product->name }}

                </h3>

                <!-- PRODUCT PRICE -->
                <p class="product-detail-price">

                    ₱{{ number_format($product->price, 2) }}

                </p>

                <!-- DESCRIPTION -->
                <div class="product-detail-section">

                    <h4 class="product-detail-label">
                        Description
                    </h4>

                    <p class="product-detail-description">{{ $product->description ?: 'No description available.' }}</p>

                </div>

                <!-- PRODUCT COLORS -->
                <div class="product-detail-section">

                    <h4 class="product-detail-label">
                        Product Colors
                    </h4>

                    <div class="product-color-list">

                        @forelse ($product->variations->unique('color_code') as $variation)

                            <div class="product-color-tag">

                                <span class="admin-color-swatch"
                                      style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}">
                                </span>

                                <span>
                                    {{ $variation->color }}
                                </span>

                            </div>

                        @empty

                            <span class="admin-muted">
                                No colors available.
                            </span>

                        @endforelse

                    </div>

                </div>

                <!-- PRODUCT SIZES -->
                <div class="product-detail-section">

                    <h4 class="product-detail-label">
                        Product Sizes
                    </h4>

                    <div class="admin-size-list">

                        @forelse ($product->variations->pluck('size')->unique() as $size)

                            <span class="admin-size-tag">

                                {{ $size }}

                            </span>

                        @empty

                            <span class="admin-muted">
                                No sizes available.
                            </span>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- INVENTORY SUMMARY -->
    <section class="product-summary">

        <!-- TOTAL STOCK -->
        <div class="product-summary-card lavender-card">

            <div class="product-summary-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">

                    <path d="m12 3 9 5v8l-9 5-9-5V8l9-5Z"/>
                    <path d="m3 8 9 5 9-5M12 13v8"/>

                </svg>

            </div>

            <p class="product-summary-label">
                Total Stock
            </p>

            <p class="product-summary-value">
                {{ $totalStock }}
            </p>

        </div>

        <!-- TOTAL VARIATIONS -->
        <div class="product-summary-card yellow-card">

            <div class="product-summary-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">

                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                    <path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>

                </svg>

            </div>

            <p class="product-summary-label">
                Variations
            </p>

            <p class="product-summary-value">
                {{ $totalVariations }}
            </p>

        </div>

        <!-- TOTAL COLORS -->
        <div class="product-summary-card coral-card">

            <div class="product-summary-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>
                    <circle cx="9" cy="8" r="1"/>
                    <circle cx="15" cy="8" r="1"/>
                    <circle cx="7" cy="13" r="1"/>
                    <circle cx="16" cy="14" r="1"/>

                </svg>

            </div>

            <p class="product-summary-label">
                Colors
            </p>

            <p class="product-summary-value">
                {{ $totalColors }}
            </p>

        </div>

        <!-- TOTAL SIZES -->
        <div class="product-summary-card sage-card">

            <div class="product-summary-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">

                    <path d="m3 16 13-13 5 5L8 21l-5-5Z"/>
                    <path d="m7 12 3 3M11 8l3 3M15 4l3 3"/>

                </svg>

            </div>

            <p class="product-summary-label">
                Sizes
            </p>

            <p class="product-summary-value">
                {{ $totalSizes }}
            </p>

        </div>

    </section>

    <!-- PRODUCT VARIATIONS TABLE -->
    <section class="admin-panel">

        <div class="admin-panel-header">

            <h3 class="admin-panel-title">
                Product Variations
            </h3>

            <p class="admin-panel-description">
                Stock quantities for each size and color combination.
            </p>

        </div>

        <div class="admin-table-wrapper">

            <table class="admin-table product-variations-table">

                <thead>

                    <tr>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Stock Quantity</th>
                        <th>Stock Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($product->variations as $variation)

                        <tr>

                            <!-- SIZE -->
                            <td>

                                <span class="admin-size-tag">

                                    {{ $variation->size }}

                                </span>

                            </td>

                            <!-- COLOR -->
                            <td>

                                <div class="admin-color-item">

                                    <span class="admin-color-swatch"
                                          style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}">
                                    </span>

                                    <div>

                                        <p>
                                            {{ $variation->color }}
                                        </p>

                                        <p class="admin-muted">
                                            {{ strtoupper($variation->color_code ?? 'N/A') }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <!-- STOCK QUANTITY -->
                            <td>

                                {{ $variation->stock_quantity }}

                            </td>

                            <!-- STOCK STATUS -->
                            <td>

                                @if ($variation->stock_quantity == 0)

                                    <span class="admin-status status-danger">
                                        Out of Stock
                                    </span>

                                @elseif ($variation->stock_quantity <= 5)

                                    <span class="admin-status status-warning">
                                        Low Stock
                                    </span>

                                @else

                                    <span class="admin-status status-success">
                                        In Stock
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="admin-empty-state">

                                No product variations found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

                <!-- TOTAL STOCK -->
                <tfoot>

                    <tr>

                        <td colspan="2">
                            Total Stock
                        </td>

                        <td class="product-total-value">

                            {{ $totalStock }}

                        </td>

                        <td></td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </section>

@endsection
