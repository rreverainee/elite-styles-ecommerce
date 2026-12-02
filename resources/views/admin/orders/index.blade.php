@extends('layouts.admin')

@section('title', 'Orders')

@section('content')

<div class="ao-page">

    <div class="ao-heading">
        <div>
            <span class="ao-eyebrow">ORDER MANAGEMENT</span>
            <h1>Orders</h1>
            <p>Monitor and manage customer purchases.</p>
        </div>
    </div>

    <div class="ao-stats">

        <div class="ao-stat ao-stat-lavender">
            <span>Total Orders</span>
            <strong>{{ number_format($totalOrders) }}</strong>
            <p>All customer orders</p>
        </div>

        <div class="ao-stat ao-stat-yellow">
            <span>Pending</span>
            <strong>{{ number_format($pendingOrders) }}</strong>
            <p>Awaiting confirmation</p>
        </div>

        <div class="ao-stat ao-stat-coral">
            <span>In Progress</span>
            <strong>{{ number_format($activeOrders) }}</strong>
            <p>Active orders</p>
        </div>

        <div class="ao-stat ao-stat-green">
            <span>Delivered</span>
            <strong>{{ number_format($deliveredOrders) }}</strong>
            <p>Completed deliveries</p>
        </div>

        <div class="ao-stat ao-stat-neutral">
            <span>Cancelled</span>
            <strong>{{ number_format($cancelledOrders) }}</strong>
            <p>Cancelled transactions</p>
        </div>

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

    <div class="ao-panel">

        <div class="ao-panel-header">
            <h2>All Orders</h2>
            <span>{{ $orders->total() }} result(s)</span>
        </div>

        <form method="GET"
              action="{{ route('admin.orders.index') }}"
              class="ao-filters">

            <input type="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search order number or customer">

            <select name="status">

                <option value="">All Order Statuses</option>

                @foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)

                    <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                        {{ ucfirst($status) }}
                    </option>

                @endforeach

            </select>

            <select name="payment_status">

                <option value="">All Payments</option>

                <option value="unpaid"
                        @selected(request('payment_status') === 'unpaid')>
                    Unpaid
                </option>

                <option value="paid"
                        @selected(request('payment_status') === 'paid')>
                    Paid
                </option>

            </select>

            <button type="submit" class="ao-primary-btn">
                Apply Filters
            </button>

            <a href="{{ route('admin.orders.index') }}"
               class="ao-secondary-btn">
                Reset
            </a>

        </form>

        <div class="ao-table-wrapper">

            <table class="ao-table">

                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($orders as $order)

                        <tr>

                            <td>
                                <strong class="ao-order-number">
                                    {{ $order->order_number }}
                                </strong>

                                <small>
                                    {{ $order->items_count }} product(s)
                                </small>
                            </td>

                            <td>
                                <strong>{{ $order->customer_name }}</strong>
                                <small>{{ $order->email }}</small>
                            </td>

                            <td>
                                {{ $order->created_at->format('M d, Y') }}

                                <small>
                                    {{ $order->created_at->format('h:i A') }}
                                </small>
                            </td>

                            <td>
                                <strong class="ao-price">
                                    ₱{{ number_format($order->total_amount, 2) }}
                                </strong>
                            </td>

                            <td>
                                <span class="ao-badge ao-{{ $order->payment_status }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>

                                <small>Cash on Delivery</small>
                            </td>

                            <td>
                                <span class="ao-badge ao-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="ao-view-btn">
                                    View Details
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="ao-empty">
                                No orders found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="ao-pagination">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection