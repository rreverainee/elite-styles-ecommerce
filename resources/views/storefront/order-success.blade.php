@extends('layouts.storefront')

@section('title', 'Order Confirmed')

@section('content')

<section class="order-success-section">

    <div class="store-container">

        <div class="order-success-card">

            <div class="order-success-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M5 12l4 4L19 6"/>

                </svg>

            </div>

            <span class="store-eyebrow">
                THANK YOU FOR SHOPPING WITH US
            </span>

            <h1>Order Placed Successfully!</h1>

            <p class="order-success-description">
                Your order has been received and is awaiting confirmation.
                Thank you for choosing Elite Styles.
            </p>

            <div class="order-reference">

                <span>ORDER NUMBER</span>

                <strong>{{ $order->order_number }}</strong>

            </div>

            <div class="order-confirmation-details">

                <div class="order-confirmation-row">

                    <span>Order Status</span>

                    <strong class="order-pending-badge">
                        {{ ucfirst($order->status) }}
                    </strong>

                </div>

                <div class="order-confirmation-row">

                    <span>Customer</span>

                    <strong>{{ $order->customer_name }}</strong>

                </div>

                <div class="order-confirmation-row">

                    <span>Items Purchased</span>

                    <strong>{{ $order->items->sum('quantity') }}</strong>

                </div>

                <div class="order-confirmation-row">

                    <span>Payment Method</span>

                    <strong>Cash on Delivery</strong>

                </div>

                <div class="order-confirmation-row">

                    <span>Payment Status</span>

                    <strong>{{ ucfirst($order->payment_status) }}</strong>

                </div>

                <div class="order-confirmation-row">

                    <span>Total Amount</span>

                    <strong class="order-confirmation-total">
                        ₱{{ number_format($order->total_amount, 2) }}
                    </strong>

                </div>

            </div>

            <div class="order-success-address">

                <h3>Shipping Address</h3>

                <p>{{ $order->customer_name }}</p>

                <p>{{ $order->phone }}</p>

                <p>
                    {{ $order->address }},
                    {{ $order->barangay }},
                    {{ $order->city }},
                    {{ $order->province }}
                    {{ $order->postal_code }}
                </p>

            </div>

<div class="order-success-actions">

    <a href="{{ route('orders.index') }}"
       class="store-btn store-btn-primary">

        View My Orders &rarr;

    </a>

    <a href="{{ route('shop.index') }}"
       class="customer-order-secondary-btn">

        Continue Shopping

    </a>

</div>
        </div>

    </div>

</section>

@endsection