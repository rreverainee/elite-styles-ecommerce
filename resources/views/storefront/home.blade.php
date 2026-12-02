@extends('layouts.storefront')

@section('title', 'Home')

@section('content')

<section class="store-hero">

    <div class="store-container store-hero-grid">

        <!-- LEFT SIDE: HERO TEXT -->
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

        <!-- RIGHT SIDE: HERO PHOTO -->
        <div class="store-hero-visual">

            <img src="{{ asset('images/hero-fashion.jpg') }}"
                 alt="Elite Styles Everyday Collection"
                 class="store-hero-image"
                 fetchpriority="high">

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
                    $coverPath = 'images/collections/'
                        . \Illuminate\Support\Str::slug($category->name)
                        . '.jpg';
                @endphp

                <a href="{{ route('shop.index', ['category' => $category->id]) }}"
                   class="store-category-card">

                    @if (file_exists(public_path($coverPath)))

                        <img src="{{ asset($coverPath) }}"
                             alt="{{ $category->name }} Collection"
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

                <a href="{{ route('shop.index') }}"
                   class="store-view-all">

                    View All Products &rarr;

                </a>

            </div>

            <div class="store-product-grid">

                @forelse ($newArrivals as $product)

                    @include('storefront.partials.product-card', [
                        'product' => $product
                    ])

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