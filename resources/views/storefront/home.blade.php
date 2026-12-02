@extends('layouts.storefront')

@section('title', 'Home')

@section('content')

    <section class="store-hero">
        <div class="store-container store-hero-grid">

            <div class="store-hero-content">

                <span class="store-eyebrow">
                    THE EVERYDAY COLLECTION
                </span>

                <h1>
                    Wear what feels
                    <span>like you.</span>
                </h1>

                <p>
                    Effortless essentials. Expressive styles.
                    Endless possibilities. Discover fashion
                    that fits your personality.
                </p>

                <div class="store-hero-actions">
                    <a href="#new-arrivals"
                       class="store-btn store-btn-primary">
                        Shop New Arrivals
                        <span>&rarr;</span>
                    </a>

                    <a href="#collections"
                       class="store-btn store-btn-outline">
                        Explore Collections
                    </a>
                </div>

                <p class="store-hero-caption">
                    STYLE WITHOUT BOUNDARIES.
                </p>

            </div>

            <div class="store-hero-visual">

                @php
                    $featuredProduct = $newArrivals
                        ->first(fn ($product) => $product->image);
                @endphp

                @if ($featuredProduct)

                    <img src="{{ asset('storage/' . $featuredProduct->image) }}"
                         alt="{{ $featuredProduct->name }}"
                         class="store-hero-image">

                @else

                    <div class="store-hero-placeholder">
                        <span>elite<span>styles.</span></span>
                        <p>Your style. Your rules.</p>
                    </div>

                @endif

                <div class="store-hero-label">
                    EVERYDAY ESSENTIALS
                </div>

            </div>

        </div>
    </section>

    <section class="store-benefits">
        <div class="store-container store-benefits-grid">

            <span>Express Your Style</span>
            <span>Everyday Essentials</span>
            <span>Curated Collections</span>
            <span>Fashion Without Boundaries</span>

        </div>
    </section>

    <section id="collections" class="store-section">
        <div class="store-container">

            <div class="store-section-heading">

                <span class="store-eyebrow">
                    FIND YOUR FAVORITES
                </span>

                <h2>Shop by Category</h2>

                <p>
                    Discover pieces that match your everyday style.
                </p>

            </div>

            <div class="store-category-grid">

                @forelse ($categories as $category)

                    @php
                        $categoryProduct = $newArrivals
                            ->first(fn ($product) =>
                                $product->category_id == $category->id
                                && $product->image
                            );
                    @endphp

                    <a href="{{ Route::has('shop.index')
                        ? route('shop.index', ['category' => $category->id])
                        : '#new-arrivals' }}"
                       class="store-category-card">

                        @if ($categoryProduct)

                            <img src="{{ asset('storage/' . $categoryProduct->image) }}"
                                 alt="{{ $category->name }}"
                                 loading="lazy">

                        @else

                            <div class="store-category-placeholder">
                                <span>{{ $category->name }}</span>
                            </div>

                        @endif

                        <div class="store-category-info">

                            <h3>{{ $category->name }}</h3>

                            <span>&rarr;</span>

                        </div>

                    </a>

                @empty

                    <p class="store-empty">
                        Collections are coming soon.
                    </p>

                @endforelse

            </div>

        </div>
    </section>

    <section id="new-arrivals"
             class="store-section store-arrivals">

        <div class="store-container">

            <div class="store-section-heading store-heading-row">

                <div>

                    <span class="store-eyebrow">
                        FRESH FINDS
                    </span>

                    <h2>New Arrivals</h2>

                    <p>
                        Meet your next wardrobe favorites.
                    </p>

                </div>

                @if (Route::has('shop.index'))

                    <a href="{{ route('shop.index') }}"
                       class="store-view-all">

                        View All Products &rarr;

                    </a>

                @endif

            </div>

            <div class="store-product-grid">

                @forelse ($newArrivals as $product)

                    <article class="store-product-card">

                        <div class="store-product-image-wrap">

                            @if ($product->image)

                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="store-product-image"
                                     loading="lazy">

                            @else

                                <div class="store-product-placeholder">
                                    No Image Available
                                </div>

                            @endif

                            <span class="store-product-badge">
                                NEW
                            </span>

                        </div>

                        <div class="store-product-info">

                            <p class="store-product-category">
                                {{ $product->category->name ?? 'Clothing' }}
                            </p>

                            <h3 class="store-product-name">
                                {{ $product->name }}
                            </h3>

                            <p class="store-product-price">
                                ₱{{ number_format($product->price, 2) }}
                            </p>

                            <div class="store-product-colors">

                                @foreach ($product->variations->unique('color_code') as $variation)

                                    <span class="store-color-swatch"
                                          style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}"
                                          title="{{ $variation->color }}"
                                          aria-label="{{ $variation->color }}">

                                    </span>

                                @endforeach

                            </div>

                            @if ($product->variations->sum('stock_quantity') > 0)

                                <span class="store-stock-available">
                                    In Stock
                                </span>

                            @else

                                <span class="store-stock-unavailable">
                                    Out of Stock
                                </span>

                            @endif

                        </div>

                    </article>

                @empty

                    <p class="store-empty">
                        New styles are coming soon.
                    </p>

                @endforelse

            </div>

        </div>

    </section>

    <section class="store-brand-banner">

        <div class="store-container">

            <span class="store-eyebrow">
                THE ELITE STYLES PHILOSOPHY
            </span>

            <h2>Good style. Good mood.</h2>

            <p>
                Fashion is more than what you wear.
                It's how you express who you are.
            </p>

            <a href="#collections"
               class="store-btn store-btn-primary">

                Find Your Style &rarr;

            </a>

        </div>

    </section>

@endsection