@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')

<div class="ao-page">

    <a href="{{ route('admin.orders.index') }}"
       class="ao-back-link">
        &larr; Back to Orders
    </a>

    <div class="ao-heading">

        <div>
            <span class="ao-eyebrow">CUSTOMER TRANSACTION</span>

            <h1>Order Details</h1>

            <p>
                {{ $order->order_number }}
                |
                {{ $order->created_at->format('F d, Y - h:i A') }}
            </p>
        </div>

        <span class="ao-badge ao-{{ $order->status }}">
            {{ ucfirst($order->status) }}
        </span>

    </div>

    @if (session('success'))
        <div class="ao-alert ao-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="ao-alert ao-alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="ao-detail-layout">

        <div class="ao-detail-main">

            <div class="ao-panel">

                <div class="ao-panel-header">
                    <h2>Purchased Items</h2>

                    <span>
                        {{ $order->items->sum('quantity') }} items
                    </span>
                </div>

                <div class="ao-purchased-items">

                    @foreach ($order->items as $item)

                        <div class="ao-purchased-item">

                            <div class="ao-item-image">

                                @if ($item->product_image &&
                                    file_exists(public_path('storage/' . $item->product_image)))

                                    <img src="{{ asset('storage/' . $item->product_image) }}"
                                         alt="{{ $item->product_name }}">

                                @else

                                    <span>No Image</span>

                                @endif

                            </div>

                            <div class="ao-item-info">

                                <h3>{{ $item->product_name }}</h3>

                                <p>
                                    {{ $item->color }}
                                    /
                                    {{ $item->size }}
                                </p>

                                <p>
                                    ₱{{ number_format($item->price, 2) }}
                                    × {{ $item->quantity }}
                                </p>

                            </div>

                            <strong class="ao-price">
                                ₱{{ number_format($item->subtotal, 2) }}
                            </strong>

                        </div>

                    @endforeach

                </div>

            </div>

            <div class="ao-panel">

                <div class="ao-panel-header">
                    <h2>Customer Information</h2>
                </div>

                <div class="ao-panel-body">

                    <div class="ao-information">

                        <div>
                            <span>Full Name</span>
                            <strong>{{ $order->customer_name }}</strong>
                        </div>

                        <div>
                            <span>Email Address</span>
                            <strong>{{ $order->email }}</strong>
                        </div>

                        <div>
                            <span>Mobile Number</span>
                            <strong>{{ $order->phone }}</strong>
                        </div>

                        <div>
                            <span>Customer Account</span>

                            <strong>
                                {{ $order->user->name ?? 'Deleted Account' }}
                            </strong>
                        </div>

                    </div>

                </div>

            </div>

            <div class="ao-panel">

                <div class="ao-panel-header">
                    <h2>Shipping Address</h2>
                </div>

                <div class="ao-panel-body ao-address">

                    <strong>{{ $order->customer_name }}</strong>

                    <p>{{ $order->phone }}</p>

                    <p>
                        {{ $order->address }},
                        {{ $order->barangay }},
                        {{ $order->city }},
                        {{ $order->province }}
                        {{ $order->postal_code }}
                    </p>

                    @if ($order->notes)

                        <div class="ao-notes">
                            <strong>Delivery Notes</strong>
                            <p>{{ $order->notes }}</p>
                        </div>

                    @endif

                </div>

            </div>

        </div>

        <div class="ao-detail-sidebar">

            <div class="ao-panel">

                <div class="ao-panel-header">
                    <h2>Update Order Status</h2>
                </div>

                <div class="ao-panel-body">

                    <div class="ao-summary-row">

                        <span>Current Status</span>

                        <span class="ao-badge ao-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>

                    </div>

                    @if (count($allowedStatuses) > 0)

                        <form method="POST"
                              action="{{ route('admin.orders.updateStatus', $order->id) }}"
                              class="ao-status-form">

                            @csrf
                            @method('PATCH')

                            <label for="status">
                                New Order Status
                            </label>

                            <select id="status"
                                    name="status"
                                    required>

                                <option value="">Select new status</option>

                                @foreach ($allowedStatuses as $status)

                                    <option value="{{ $status }}"
                                            @selected(old('status') === $status)>
                                        {{ ucfirst($status) }}
                                    </option>

                                @endforeach

                            </select>

                            @if ($order->status === 'shipped')

                                <label class="ao-payment-confirm">

                                    <input type="checkbox"
                                           name="confirm_payment"
                                           value="1"
                                           required>

                                    <span>
                                        I confirm that the Cash on Delivery payment has been received.
                                    </span>

                                </label>

                            @endif

                            <button type="submit"
                                    class="ao-primary-btn ao-full-btn">

                                Update Status

                            </button>

                        </form>

                        @if (in_array('cancelled', $allowedStatuses, true))

                            <p class="ao-warning">
                                Cancelling this order will automatically restore purchased stock. This action cannot be undone.
                            </p>

                        @endif

                    @else

                        <p class="ao-final-note">
                            This order has reached its final status. No further updates are allowed.
                        </p>

                    @endif

                </div>

            </div>

            <div class="ao-panel">

                <div class="ao-panel-header">
                    <h2>Payment Summary</h2>
                </div>

                <div class="ao-panel-body">

                    <div class="ao-summary-row">
                        <span>Payment Method</span>
                        <strong>Cash on Delivery</strong>
                    </div>

                    <div class="ao-summary-row">

                        <span>Payment Status</span>

                        <span class="ao-badge ao-{{ $order->payment_status }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>

                    </div>

                    <hr class="ao-divider">

                    <div class="ao-summary-row">

                        <span>Subtotal</span>

                        <strong>
                            ₱{{ number_format($order->subtotal, 2) }}
                        </strong>

                    </div>

                    <div class="ao-summary-row">

                        <span>Shipping Fee</span>

                        <strong>
                            ₱{{ number_format($order->shipping_fee, 2) }}
                        </strong>

                    </div>

                    <hr class="ao-divider">

                    <div class="ao-summary-total">

                        <span>Total Amount</span>

                        <strong>
                            ₱{{ number_format($order->total_amount, 2) }}
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection