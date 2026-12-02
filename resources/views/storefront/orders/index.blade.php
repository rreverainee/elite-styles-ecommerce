@extends('layouts.storefront')

@section('title', 'My Orders')

@section('content')

<section class="shop-banner">
    <div class="store-container">
        <span class="store-eyebrow">YOUR SHOPPING JOURNEY</span>
        <h1>My Orders</h1>
        <p>View your purchases and track your order status.</p>
    </div>
</section>

<section class="customer-orders-section">

    <div class="store-container">

        @forelse ($orders as $order)

            <article class="customer-order-card">

                <div class="customer-order-header">

                    <div>
                        <span class="customer-order-label">
                            ORDER NUMBER
                        </span>

                        <h2>{{ $order->order_number }}</h2>

                        <p>
                            {{ $order->created_at->format('F d, Y - h:i A') }}
                        </p>
                    </div>

                    <span class="customer-order-status status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>

                </div>

                <div class="customer-order-products">

                    @foreach ($order->items->take(3) as $item)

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
                                    Quantity: {{ $item->quantity }}
                                </p>

                            </div>

                            <strong class="customer-order-price">
                                ₱{{ number_format($item->subtotal, 2) }}
                            </strong>

                        </div>

                    @endforeach

                    @if ($order->items->count() > 3)

                        <p class="customer-order-more">
                            + {{ $order->items->count() - 3 }} more product(s)
                        </p>

                    @endif

                </div>

                <div class="customer-order-footer">

                    <div class="customer-order-payment">

                        <span>Cash on Delivery</span>

                        <span>
                            Payment: {{ ucfirst($order->payment_status) }}
                        </span>

                    </div>

                    <div class="customer-order-footer-right">

                        <div class="customer-order-total">

                            <span>Order Total</span>

                            <strong>
                                ₱{{ number_format($order->total_amount, 2) }}
                            </strong>

                        </div>

                        <a href="{{ route('orders.show', $order->order_number) }}"
                           class="customer-order-view-btn">

                            View Details &rarr;

                        </a>

                    </div>

                </div>

            </article>

        @empty

            <div class="cart-empty">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                    <path d="M8 8h8M8 12h8M8 16h5"/>

                </svg>

                <h2>No orders yet.</h2>

                <p>
                    Your purchases will appear here once you place an order.
                </p>

                <a href="{{ route('shop.index') }}"
                   class="store-btn store-btn-primary">

                    Start Shopping &rarr;

                </a>

            </div>

        @endforelse

        <div class="customer-orders-pagination">
            {{ $orders->links() }}
        </div>

    </div>

</section>

@endsection