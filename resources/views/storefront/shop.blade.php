@extends('layouts.storefront')

@section('title', 'Shop')

@section('content')

    <section class="shop-banner">

        <div class="store-container">

            <span class="store-eyebrow">
                DISCOVER YOUR EVERYDAY STYLE
            </span>

            <h1>Shop All</h1>

            <p>
                Find your next wardrobe favorite.
            </p>

        </div>

    </section>

    <section class="shop-section">

        <div class="store-container">

            <form method="GET"
                  action="{{ route('shop.index') }}"
                  class="shop-layout">

                <aside class="shop-sidebar">

                    <div class="shop-sidebar-header">

                        <h2>Filters</h2>

                        <a href="{{ route('shop.index') }}"
                           class="shop-reset-link">
                            Reset
                        </a>

                    </div>

                    <div class="shop-filter-group">

                        <h3>Categories</h3>

                        <label class="shop-filter-option">

                            <input type="radio"
                                   name="category"
                                   value=""
                                   @checked(!request()->filled('category'))>

                            <span>All Categories</span>

                        </label>

                        @foreach ($categories as $category)

                            <label class="shop-filter-option">

                                <input type="radio"
                                       name="category"
                                       value="{{ $category->id }}"
                                       @checked(request('category') == $category->id)>

                                <span>{{ $category->name }}</span>

                            </label>

                        @endforeach

                    </div>

                    <div class="shop-filter-group">

                        <h3>Availability</h3>

                        <label class="shop-filter-option">

                            <input type="radio"
                                   name="availability"
                                   value=""
                                   @checked(!request()->filled('availability'))>

                            <span>All Products</span>

                        </label>

                        <label class="shop-filter-option">

                            <input type="radio"
                                   name="availability"
                                   value="in_stock"
                                   @checked(request('availability') === 'in_stock')>

                            <span>In Stock</span>

                        </label>

                        <label class="shop-filter-option">

                            <input type="radio"
                                   name="availability"
                                   value="out_of_stock"
                                   @checked(request('availability') === 'out_of_stock')>

                            <span>Out of Stock</span>

                        </label>

                    </div>

                    <div class="shop-filter-actions">

                        <button type="submit"
                                class="store-btn shop-apply-btn">

                            Apply Filters

                        </button>

                        <a href="{{ route('shop.index') }}"
                           class="shop-clear-btn">

                            Clear All Filters

                        </a>

                    </div>

                </aside>

                <div class="shop-results">

                    <div class="shop-toolbar">

                        <div class="shop-search">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round">

                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>

                            </svg>

                            <input type="search"
                                   name="search"
                                   id="shop-search"
                                   value="{{ request('search') }}"
                                   placeholder="Search products..."
                                   maxlength="255"
                                   aria-label="Search products"
                                   class="shop-input">

                        </div>

                        <button type="submit"
                                class="store-btn store-btn-primary shop-search-btn">

                            Search

                        </button>

                        <select name="sort"
                                class="shop-input shop-sort"
                                aria-label="Sort products"
                                onchange="this.form.requestSubmit()">

                            <option value="latest"
                                @selected(request('sort', 'latest') === 'latest')>
                                Latest Arrivals
                            </option>

                            <option value="price_low"
                                @selected(request('sort') === 'price_low')>
                                Price: Low to High
                            </option>

                            <option value="price_high"
                                @selected(request('sort') === 'price_high')>
                                Price: High to Low
                            </option>

                            <option value="name_az"
                                @selected(request('sort') === 'name_az')>
                                Name: A–Z
                            </option>

                            <option value="name_za"
                                @selected(request('sort') === 'name_za')>
                                Name: Z–A
                            </option>

                        </select>

                    </div>

                    <div class="shop-result-summary">

                        <p>
                            Showing
                            {{ $products->firstItem() ?? 0 }}
                            –
                            {{ $products->lastItem() ?? 0 }}
                            of
                            {{ $products->total() }}
                            products
                        </p>

                        @if (request()->filled('search') ||
                             request()->filled('category') ||
                             request()->filled('availability'))

                            <span class="shop-filter-active">
                                Filters Active
                            </span>

                        @endif

                    </div>

                    <div class="store-product-grid shop-product-grid">

                        @forelse ($products as $product)

                            @include('storefront.partials.product-card', [
                                'product' => $product
                            ])

                        @empty

                            <div class="shop-empty">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.5"
                                     stroke-linecap="round">

                                    <circle cx="11" cy="11" r="7"/>
                                    <path d="m20 20-4-4"/>

                                </svg>

                                <h3>No products found</h3>

                                <p>
                                    Try a different search or change your filters.
                                </p>

                                <a href="{{ route('shop.index') }}"
                                   class="store-btn store-btn-primary">

                                    Browse All Products

                                </a>

                            </div>

                        @endforelse

                    </div>

                    @if ($products->hasPages())

                        <div class="shop-pagination">

                            {{ $products->links() }}

                        </div>

                    @endif

                </div>

            </form>

        </div>

    </section>

@endsection