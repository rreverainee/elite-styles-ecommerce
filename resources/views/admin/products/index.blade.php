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
            <path d="M12 5v14M5 12h14" />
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


<!-- ERROR MESSAGE -->
@if (session('error'))

<div class="admin-alert-error" role="alert">
    {{ session('error') }}
</div>

@endif


<!-- VALIDATION ERRORS -->
@if ($errors->any())

<div class="admin-alert-error" role="alert">

    <strong>Unable to complete the requested action.</strong>

    <ul>

        @foreach ($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif
<!-- PRODUCT SEARCH AND FILTERS -->
<section class="admin-panel inventory-filter-panel">

    <div class="admin-panel-header">

        <h3 class="admin-panel-title">
            Filter Products
        </h3>

        <p class="admin-panel-description">
            Search and filter products in your clothing collection.
        </p>

    </div>

    <form method="GET"
          action="{{ route('admin.products.index') }}"
          class="inventory-filter-form">

        <div class="product-filter-grid">

            <!-- SEARCH -->
            <div class="admin-field product-search-field">

                <label for="search" class="admin-label">
                    Search Products
                </label>

                <div class="inventory-search-wrapper">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>

                    </svg>

                    <input type="search"
                           id="search"
                           name="search"
                           class="admin-input inventory-search-input"
                           value="{{ request('search') }}"
                           placeholder="Search by product name..."
                           maxlength="255">

                </div>

            </div>

            <!-- CATEGORY -->
            <div class="admin-field">

                <label for="category" class="admin-label">
                    Category
                </label>

                <select name="category"
                        id="category"
                        class="admin-input">

                    <option value="">
                        All Categories
                    </option>

                    @foreach ($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected((string) request('category') === (string) $category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- STATUS -->
            <div class="admin-field">

                <label for="status" class="admin-label">
                    Status
                </label>

                <select name="status"
                        id="status"
                        class="admin-input">

                    <option value="">
                        All Statuses
                    </option>

                    <option value="active"
                        @selected(request('status') === 'active')>
                        Active
                    </option>

                    <option value="inactive"
                        @selected(request('status') === 'inactive')>
                        Inactive
                    </option>

                </select>

            </div>

            <!-- SORT -->
            <div class="admin-field">

                <label for="sort" class="admin-label">
                    Sort By
                </label>

                <select name="sort"
                        id="sort"
                        class="admin-input">

                    <option value="newest"
                        @selected(request('sort', 'newest') === 'newest')>
                        Newest First
                    </option>

                    <option value="oldest"
                        @selected(request('sort') === 'oldest')>
                        Oldest First
                    </option>

                    <option value="name_asc"
                        @selected(request('sort') === 'name_asc')>
                        Name: A–Z
                    </option>

                    <option value="name_desc"
                        @selected(request('sort') === 'name_desc')>
                        Name: Z–A
                    </option>

                    <option value="price_asc"
                        @selected(request('sort') === 'price_asc')>
                        Price: Low to High
                    </option>

                    <option value="price_desc"
                        @selected(request('sort') === 'price_desc')>
                        Price: High to Low
                    </option>

                </select>

            </div>

        </div>

        <div class="inventory-filter-actions">

            <button type="submit"
                    class="admin-btn admin-btn-primary">

                Apply Filters

            </button>

            <a href="{{ route('admin.products.index') }}"
               class="admin-btn admin-btn-secondary">

                Reset Filters

            </a>

        </div>

    </form>

    <div class="inventory-filter-result">

        <span>
            Showing
            <strong>{{ $products->total() }}</strong>
            of
            <strong>{{ $totalProducts }}</strong>
            products
        </span>

        @if (request()->filled('search'))

            <span>
                Search results for:
                <strong>{{ request('search') }}</strong>
            </span>

        @endif

    </div>

</section>

<!-- PRODUCT TABLE -->
<section class="admin-panel">

    <div class="admin-panel-header">

<h3 class="admin-panel-title">

    @if (request()->filled('search') ||
         request()->filled('category') ||
         request()->filled('status'))

        Matching Products

    @else

        All Products

    @endif

</h3>

<p class="admin-panel-description">

    {{ $products->total() }} products found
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
                                onsubmit="return confirm('Are you sure you want to permanently delete this product?');">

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

<td colspan="8" class="admin-empty-state">

    @if (request()->filled('search') ||
         request()->filled('category') ||
         request()->filled('status'))

        <h3>No matching products found.</h3>

        <p>
            Try a different search term
            or reset your filters.
        </p>

        <a href="{{ route('admin.products.index') }}"
           class="admin-btn admin-btn-secondary"
           style="margin-top: 15px;">

            Reset Filters

        </a>

    @else

        <h3>No products found.</h3>

        <p>
            Start by adding your first product!
        </p>

        <a href="{{ route('admin.products.create') }}"
           class="admin-btn admin-btn-primary"
           style="margin-top: 15px;">

            Add Product

        </a>

    @endif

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