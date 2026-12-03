@extends('layouts.storefront')

@section('title', 'Checkout')

@section('content')

<section class="shop-banner">
    <div class="store-container">
        <span class="store-eyebrow">
            ALMOST YOURS
        </span>

        <h1>Checkout</h1>

        <p>Complete your details and place your order.</p>
    </div>
</section>

<section class="checkout-section">

    <div class="store-container">

        @if ($errors->any())
            <div class="cart-alert cart-alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('checkout.store') }}"
              class="checkout-layout">

            @csrf

            <div class="checkout-main">

                <div class="checkout-panel">

                    <div class="checkout-panel-header">
                        <span class="checkout-step">01</span>

                        <div>
                            <h2>Contact Information</h2>
                            <p>Enter your contact details.</p>
                        </div>
                    </div>

                    <div class="checkout-fields">

                        <div class="checkout-field checkout-full">
                            <label for="customer_name">Full Name *</label>

                            <input type="text"
                                   id="customer_name"
                                   name="customer_name"
value="{{ old('customer_name', $savedAddress?->recipient_name ?? auth()->user()->name) }}"                                   autocomplete="name"
                                   required>
                        </div>

                        <div class="checkout-field">
                            <label for="email">Email Address *</label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   autocomplete="email"
                                   required>
                        </div>

                        <div class="checkout-field">
                            <label for="phone">Mobile Number *</label>

                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   placeholder="09XXXXXXXXX"
value="{{ old('phone', $savedAddress?->phone) }}"                                   autocomplete="tel"
                                   maxlength="30"
                                   required>
                        </div>

                    </div>

                </div>

                <div class="checkout-panel">

                    <div class="checkout-panel-header">

                        <span class="checkout-step">02</span>

                        <div>
<h2>Shipping Address</h2>

<p>Where should we deliver your order?</p>

@if ($savedAddress)

    <span class="checkout-saved-address-badge">
        Default shipping address loaded
    </span>

@endif                        </div>

                    </div>

                    <div class="checkout-fields">

                        <div class="checkout-field checkout-full">

                            <label for="address">
                                Street Address *
                            </label>

                            <input type="text"
                                   id="address"
                                   name="address"
                                   placeholder="House number, street, building"
value="{{ old('address', $savedAddress?->address) }}"                                   required>

                        </div>

                        <div class="checkout-field">

                            <label for="barangay">Barangay *</label>

                            <input type="text"
                                   id="barangay"
                                   name="barangay"
value="{{ old('barangay', $savedAddress?->barangay) }}"                                   required>

                        </div>

                        <div class="checkout-field">

                            <label for="city">
                                City / Municipality *
                            </label>

                            <input type="text"
                                   id="city"
                                   name="city"
value="{{ old('city', $savedAddress?->city) }}"                                   required>

                        </div>

                        <div class="checkout-field">

                            <label for="province">Province *</label>

                            <input type="text"
                                   id="province"
                                   name="province"
value="{{ old('province', $savedAddress?->province) }}"                                   required>

                        </div>

                        <div class="checkout-field">

                            <label for="postal_code">
                                Postal Code *
                            </label>

                            <input type="text"
                                   id="postal_code"
                                   name="postal_code"
value="{{ old('postal_code', $savedAddress?->postal_code) }}"                                   maxlength="10"
                                   required>

                        </div>

<div class="checkout-field checkout-full">

    <label for="notes">
        Delivery Notes (Optional)
    </label>

    <textarea id="notes"
              name="notes"
              rows="3"
              maxlength="1000"
              placeholder="Landmark or special delivery instructions">{{ old('notes') }}</textarea>

</div>

<!-- SAVE DEFAULT SHIPPING ADDRESS -->
<div class="checkout-field checkout-full">

    <div class="checkout-save-address">

        <label for="save_address"
               class="checkout-save-label">

            <input type="checkbox"
                   id="save_address"
                   name="save_address"
                   value="1"
                   @checked(old('save_address', false))>

            <span>

                <strong>
                    Save this address as my default shipping address
                </strong>

                <small>
                    Use this address automatically for future orders.
                </small>

            </span>

        </label>

    </div>

</div>
                    </div>

                </div>

                <div class="checkout-panel">

                    <div class="checkout-panel-header">

                        <span class="checkout-step">03</span>

                        <div>
                            <h2>Payment Method</h2>
                            <p>Choose how you want to pay.</p>
                        </div>

                    </div>

                    <div class="checkout-payment-content">

                        <label class="checkout-payment-option">

                            <input type="radio"
                                   name="payment_method"
                                   value="cod"
                                   checked
                                   required>

                            <div>
                                <strong>Cash on Delivery</strong>

                                <p>
                                    Pay for your order when it arrives.
                                </p>
                            </div>

                            <span class="checkout-payment-badge">
                                COD
                            </span>

                        </label>

                    </div>

                </div>

                <a href="{{ route('cart.index') }}"
                   class="checkout-back-link">
                    &larr; Back to Shopping Bag
                </a>

            </div>

            <aside class="checkout-summary">

                <div class="cart-panel-header">
                    <h2>Order Summary</h2>

                    <span>
                        {{ $cartItems->sum('quantity') }} items
                    </span>
                </div>

                <div class="checkout-summary-items">

                    @foreach ($cartItems as $item)

                        @php
                            $variation = $item->variation;
                            $product = $variation->product;
                        @endphp

                        <div class="checkout-summary-item">

                            <div class="checkout-item-image">

                                @if ($product->image)

                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}">

                                @else

                                    <span>No Image</span>

                                @endif

                                <span class="checkout-item-quantity">
                                    {{ $item->quantity }}
                                </span>

                            </div>

                            <div class="checkout-item-details">

                                <h3>{{ $product->name }}</h3>

                                <p>
                                    {{ $variation->color }}
                                    /
                                    {{ $variation->size }}
                                </p>

                                <strong>
                                    ₱{{ number_format($product->price * $item->quantity, 2) }}
                                </strong>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="cart-summary-content">

                    <div class="cart-summary-row">

                        <span>Subtotal</span>

                        <strong>
                            ₱{{ number_format($subtotal, 2) }}
                        </strong>

                    </div>

                    <div class="cart-summary-row">

                        <span>Shipping Fee</span>

                        <strong>
                            ₱{{ number_format($shippingFee, 2) }}
                        </strong>

                    </div>

                    <div class="cart-summary-divider"></div>

                    <div class="cart-summary-total">

                        <span>Total</span>

                        <strong>
                            ₱{{ number_format($total, 2) }}
                        </strong>

                    </div>

                    <button type="submit"
                            class="cart-checkout-btn">
                        Place Order &rarr;
                    </button>

                    <p class="cart-summary-note">
                        Your payment will be collected upon delivery.
                    </p>

                </div>

            </aside>

        </form>

    </div>

</section>

@endsection