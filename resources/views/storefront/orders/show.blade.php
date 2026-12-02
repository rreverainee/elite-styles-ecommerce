@extends('layouts.storefront')

@section('title', 'Order Details')

@section('content')

<section class="shop-banner">

    <div class="store-container">

        <span class="store-eyebrow">YOUR PURCHASE</span>

        <h1>Order Details</h1>

        <p>{{ $order->order_number }}</p>

    </div>

</section>

<section class="customer-orders-section">

    <div class="store-container">

        <a href="{{ route('orders.index') }}"
           class="customer-order-back">

            &larr; Back to My Orders

        </a>

        @php
            $stages = [
                'pending' => 'Order Placed',
                'confirmed' => 'Confirmed',
                'processing' => 'Processing',
                'shipped' => 'Shipped',
                'delivered' => 'Delivered',
            ];

            $currentStage = array_search(
                $order->status,
                array_keys($stages),
                true
            );
        @endphp

        <div class="customer-order-tracker">

            <div class="customer-order-tracker-header">

                <div>

                    <h2>Order Status</h2>

                    <p>
                        Track the progress of your purchase.
                    </p>

                </div>

                <span class="customer-order-status status-{{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </span>

            </div>

            @if ($order->status === 'cancelled')

                <div class="customer-order-cancelled">

                    This order has been cancelled.

                </div>

            @else

                <div class="customer-order-timeline">

                    @foreach ($stages as $stage => $label)

                        <div class="customer-order-stage {{ $currentStage !== false && $loop->index <= $currentStage ? 'stage-active' : '' }}">

                            <div class="customer-order-stage-icon">

                                @if ($currentStage !== false && $loop->index <= $currentStage)

                                    &#10003;

                                @else

                                    {{ $loop->iteration }}

                                @endif

                            </div>

                            <span>{{ $label }}</span>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

        <div class="customer-order-detail-layout">

            <div class="customer-order-detail-main">

                <article class="customer-order-card">

                    <div class="customer-order-header">

                        <div>

                            <h2>Purchased Items</h2>

                            <p>
                                {{ $order->items->sum('quantity') }} items
                            </p>

                        </div>

                    </div>

                    <div class="customer-order-products">

                        @foreach ($order->items as $item)

                            <div class="customer-order-product">

                                <div class="customer-order-image">

                                    @if ($item->product_image &&
                                        file_exists(public_path('storage/' . $item->product_image)))

                                        <img src="{{ asset('storage/' . $item->product_image) }}"
                                             alt="{{ $item->product_name }}">

                                    @else

                                        <span>No Image</span>

                                    @endif

                                </div>

                                <div class="customer-order-product-info">

                                    <h3>{{ $item->product_name }}</h3>

                                    <p>
                                        {{ $item->color }} /
                                        {{ $item->size }}
                                    </p>

                                    <p>
                                        ₱{{ number_format($item->price, 2) }}
                                        × {{ $item->quantity }}
                                    </p>

                                </div>

                                <strong class="customer-order-price">

                                    ₱{{ number_format($item->subtotal, 2) }}

                                </strong>

                            </div>

                        @endforeach

                    </div>

                </article>

                <article class="customer-order-card">

                    <div class="customer-order-header">

                        <h2>Shipping Information</h2>

                    </div>

                    <div class="customer-order-address">

                        <h3>{{ $order->customer_name }}</h3>

                        <p>{{ $order->email }}</p>

                        <p>{{ $order->phone }}</p>

                        <p>
                            {{ $order->address }},
                            {{ $order->barangay }},
                            {{ $order->city }},
                            {{ $order->province }}
                            {{ $order->postal_code }}
                        </p>

                        @if ($order->notes)

                            <div class="customer-order-notes">

                                <strong>Delivery Notes</strong>

                                <p>{{ $order->notes }}</p>

                            </div>

                        @endif

                    </div>

                </article>

            </div>

            <aside class="cart-summary">

                <div class="cart-panel-header">

                    <h2>Order Summary</h2>

                </div>

                <div class="cart-summary-content">

                    <div class="cart-summary-row">

                        <span>Order Date</span>

                        <strong>
                            {{ $order->created_at->format('M d, Y') }}
                        </strong>

                    </div>

                    <div class="cart-summary-row">

                        <span>Payment Method</span>

                        <strong>Cash on Delivery</strong>

                    </div>

                    <div class="cart-summary-row">

                        <span>Payment Status</span>

                        <strong>
                            {{ ucfirst($order->payment_status) }}
                        </strong>

                    </div>

                    <div class="cart-summary-divider"></div>

                    <div class="cart-summary-row">

                        <span>Subtotal</span>

                        <strong>
                            ₱{{ number_format($order->subtotal, 2) }}
                        </strong>

                    </div>

                    <div class="cart-summary-row">

                        <span>Shipping Fee</span>

                        <strong>
                            ₱{{ number_format($order->shipping_fee, 2) }}
                        </strong>

                    </div>

                    <div class="cart-summary-divider"></div>

                    <div class="cart-summary-total">

                        <span>Total Amount</span>

                        <strong>
                            ₱{{ number_format($order->total_amount, 2) }}
                        </strong>

                    </div>

                    <a href="{{ route('shop.index') }}"
                       class="cart-checkout-btn">

                        Continue Shopping &rarr;

                    </a>

                </div>

            </aside>

        </div>

    </div>

</section>

@endsection