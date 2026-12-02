@extends('layouts.admin')

@section('title', 'Products')

@section('content')

    <!-- PAGE HEADER -->
    <header class="admin-page-header">

        <div>
            <p class="dashboard-eyebrow">
                CATALOG MANAGEMENT
            </p>

            <h2 class="admin-page-title">
                Products
            </h2>

            <p class="admin-page-description">
                Manage your Elite Styles clothing collection.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="admin-btn admin-btn-primary">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>

            Add Product

        </a>

    </header>

    <!-- SUCCESS MESSAGE -->
    @if (session('success'))

        <div class="admin-alert-success" role="status">
            {{ session('success') }}
        </div>

    @endif

    <!-- PRODUCT TABLE -->
    <section class="admin-panel">

        <div class="admin-panel-header">

            <h3 class="admin-panel-title">
                All Products
            </h3>

            <p class="admin-panel-description">
                {{ $products->total() }} registered products
                in your collection.
            </p>

        </div>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Colors</th>
                        <th>Sizes</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                        @php
                            $totalStock = $product->variations
                                ->sum('stock_quantity');
                        @endphp

                        <tr>

                            <!-- PRODUCT IMAGE AND NAME -->
                            <td>

                                <div class="admin-product-cell">

                                    @if ($product->image)

                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="admin-product-image">

                                    @else

                                        <div class="admin-image-placeholder">
                                            No Image
                                        </div>

                                    @endif

                                    <span class="admin-product-name">
                                        {{ $product->name }}
                                    </span>

                                </div>

                            </td>

                            <!-- CATEGORY -->
                            <td>
                                {{ $product->category->name ?? 'N/A' }}
                            </td>

                            <!-- PRICE -->
                            <td>

                                <span class="admin-price">
                                    ₱{{ number_format($product->price, 2) }}
                                </span>

                            </td>

                            <!-- COLORS -->
                            <td>

                                @forelse ($product->variations->unique('color_code') as $variation)

                                    <div class="admin-color-item">

                                        <span class="admin-color-swatch"
                                              style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}">
                                        </span>

                                        <span>
                                            {{ $variation->color }}
                                        </span>

                                    </div>

                                @empty

                                    <span class="admin-muted">
                                        No colors
                                    </span>

                                @endforelse

                            </td>

                            <!-- SIZES -->
                            <td>

                                <div class="admin-size-list">

                                    @forelse ($product->variations->pluck('size')->unique() as $size)

                                        <span class="admin-size-tag">
                                            {{ $size }}
                                        </span>

                                    @empty

                                        <span class="admin-muted">
                                            No sizes
                                        </span>

                                    @endforelse

                                </div>

                            </td>

                            <!-- TOTAL STOCK -->
                            <td>

                                @if ($totalStock == 0)

                                    <span class="admin-status status-danger">
                                        Out of Stock
                                    </span>

                                @elseif ($totalStock <= 5)

                                    <span class="admin-status status-warning">
                                        {{ $totalStock }} left
                                    </span>

                                @else

                                    <span class="admin-status status-success">
                                        {{ $totalStock }} in stock
                                    </span>

                                @endif

                            </td>

                            <!-- PRODUCT STATUS -->
                            <td>

                                @if ($product->is_active)

                                    <span class="admin-status status-success">
                                        Active
                                    </span>

                                @else

                                    <span class="admin-status status-neutral">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <!-- ACTIONS -->
                            <td>

                                <div class="admin-table-actions">

                                    <a href="{{ route('admin.products.show', $product->id) }}"
                                       class="admin-btn admin-btn-secondary admin-btn-sm">

                                        View

                                    </a>

                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="admin-btn admin-btn-primary admin-btn-sm">

                                        Edit

                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="admin-btn admin-btn-danger admin-btn-sm">

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="admin-empty-state">

                                No products found.
                                Start by adding your first product!

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- PAGINATION -->
    <div class="admin-pagination">

        {{ $products->links() }}

    </div>

@endsection
