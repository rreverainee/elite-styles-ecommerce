@extends('layouts.storefront')

@section('title', 'Shopping Bag')

@section('content')

<section class="shop-banner">
    <div class="store-container">
        <span class="store-eyebrow">YOUR EVERYDAY FAVORITES</span>
        <h1>Shopping Bag</h1>
        <p>Review your selected pieces before checkout.</p>
    </div>
</section>

<section class="cart-section">
    <div class="store-container">

        @if (session('success'))
            <div class="cart-alert cart-alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="cart-alert cart-alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($cartItems->isNotEmpty())

            <div class="cart-layout">

                <div class="cart-products">

                    <div class="cart-panel-header">
                        <h2>Your Items</h2>

                        <span>
                            {{ $cartItems->sum('quantity') }} items
                        </span>
                    </div>

                    @foreach ($cartItems as $item)

                        @php
                            $variation = $item->variation;
                            $product = $variation->product;
                            $availableStock = (int) $variation->stock_quantity;
                            $available = $product->is_active && $availableStock > 0;
                        @endphp

                        <article class="cart-item">

                            <div class="cart-item-image">

                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}">
                                @else
                                    <span>No Image</span>
                                @endif

                            </div>

                            <div class="cart-item-info">

                                <p class="cart-item-category">
                                    {{ $product->category->name ?? 'Clothing' }}
                                </p>

                                @if ($product->is_active)
                                    <a href="{{ route('shop.show', $product->slug) }}"
                                       class="cart-item-name">
                                        {{ $product->name }}
                                    </a>
                                @else
                                    <h3 class="cart-item-name">
                                        {{ $product->name }}
                                    </h3>
                                @endif

                                <div class="cart-item-variation">

                                    <span class="store-color-swatch"
                                          style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}">
                                    </span>

                                    <span>{{ $variation->color }}</span>

                                    <span class="cart-variation-divider">|</span>

                                    <span>{{ $variation->size }}</span>

                                </div>

                                <p class="cart-unit-price">
                                    ₱{{ number_format($product->price, 2) }}
                                </p>

                                @if (!$available)

                                    <p class="cart-stock-error">
                                        Currently unavailable
                                    </p>

                                @elseif ($item->quantity > $availableStock)

                                    <p class="cart-stock-error">
                                        Only {{ $availableStock }} units available.
                                        Please reduce your quantity.
                                    </p>

                                @else

                                    <p class="cart-stock-success">
                                        In Stock
                                    </p>

                                @endif

                                <div class="cart-item-actions">

                                    @if ($available)

                                        <form method="POST"
                                              action="{{ route('cart.update', $item->id) }}"
                                              class="cart-quantity-form">

                                            @csrf
                                            @method('PATCH')

                                            <input type="number"
                                                   name="quantity"
                                                   value="{{ min($item->quantity, $availableStock) }}"
                                                   min="1"
                                                   max="{{ $availableStock }}"
                                                   aria-label="Quantity for {{ $product->name }}"
                                                   required>

                                            <button type="submit"
                                                    class="cart-update-btn">
                                                Update
                                            </button>

                                        </form>

                                    @endif

                                    <form method="POST"
                                          action="{{ route('cart.destroy', $item->id) }}">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="cart-remove-btn">
                                            Remove
                                        </button>

                                    </form>

                                </div>

                            </div>

                            <div class="cart-item-total">

                                <span>Subtotal</span>

                                <strong>
                                    ₱{{ number_format($product->price * $item->quantity, 2) }}
                                </strong>

                            </div>

                        </article>

                    @endforeach

                    <div class="cart-continue">
                        <a href="{{ route('shop.index') }}">
                            &larr; Continue Shopping
                        </a>
                    </div>

                </div>

                <aside class="cart-summary">

                    <div class="cart-panel-header">
                        <h2>Order Summary</h2>
                    </div>

                    <div class="cart-summary-content">

                        <div class="cart-summary-row">
                            <span>Subtotal</span>
                            <strong>₱{{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="cart-summary-row">
                            <span>Shipping</span>
                            <span>Calculated at checkout</span>
                        </div>

                        <div class="cart-summary-divider"></div>

                        <div class="cart-summary-total">
                            <span>Estimated Total</span>
                            <strong>₱{{ number_format($subtotal, 2) }}</strong>
                        </div>

                        @if (Route::has('checkout.index') &&
                            $cartItems->every(fn ($item) =>
                                $item->variation->product->is_active &&
                                $item->quantity <= $item->variation->stock_quantity
                            ))

                            <a href="{{ route('checkout.index') }}"
                               class="cart-checkout-btn">
                                Proceed to Checkout &rarr;
                            </a>

                        @else

                            <button type="button"
                                    class="cart-checkout-btn"
                                    disabled>
                                Proceed to Checkout
                            </button>

                        @endif

                        <p class="cart-summary-note">
                            Final availability and prices are confirmed at checkout.
                        </p>

                    </div>

                </aside>

            </div>

        @else

            <div class="cart-empty">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.4"
                     stroke-linejoin="round">

                    <path d="M5 8h14l1 13H4L5 8Z"/>
                    <path d="M9 9V6a3 3 0 0 1 6 0v3"/>

                </svg>

                <h2>Your shopping bag is empty.</h2>

                <p>
                    Discover your next favorite pieces from our collections.
                </p>

                <a href="{{ route('shop.index') }}"
                   class="store-btn store-btn-primary">
                    Explore the Shop &rarr;
                </a>

            </div>

        @endif

    </div>
</section>

@endsection