@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')

<div class="ao-page">

    <a href="{{ route('admin.customers.index') }}"
       class="ao-back-link">

        &larr; Back to Customers

    </a>

    <div class="ao-heading">

        <div>

            <span class="ao-eyebrow">
                CUSTOMER PROFILE
            </span>

            <h1>Customer Details</h1>

            <p>
                View customer information and purchase history.
            </p>

        </div>

    </div>

    <div class="ac-profile-card">

        <div class="ac-profile-avatar">

            {{ strtoupper(substr($customer->name, 0, 1)) }}

        </div>

        <div class="ac-profile-info">

            <span class="ac-profile-label">
                REGISTERED CUSTOMER
            </span>

            <h2>{{ $customer->name }}</h2>

            <p>{{ $customer->email }}</p>

            <span class="ac-member-since">

                Member since
                {{ $customer->created_at->format('F Y') }}

            </span>

        </div>

    </div>

    <div class="ac-stats">

        <div class="ao-stat ao-stat-lavender">

            <span>Total Orders</span>

            <strong>{{ $totalOrders }}</strong>

            <p>All customer transactions</p>

        </div>

        <div class="ao-stat ao-stat-green">

            <span>Completed Orders</span>

            <strong>{{ $completedOrders }}</strong>

            <p>Successfully delivered</p>

        </div>

        <div class="ao-stat ao-stat-neutral">

            <span>Cancelled Orders</span>

            <strong>{{ $cancelledOrders }}</strong>

            <p>Cancelled transactions</p>

        </div>

        <div class="ao-stat ao-stat-coral">

            <span>Total Spending</span>

            <strong class="ac-stat-money">

                ₱{{ number_format($totalSpent, 2) }}

            </strong>

            <p>Paid and delivered purchases</p>

        </div>

    </div>

    <div class="ao-panel">

        <div class="ao-panel-header">

            <h2>Account Information</h2>

        </div>

        <div class="ao-panel-body">

            <div class="ao-information">

                <div>

                    <span>Customer ID</span>

                    <strong>
                        #{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}
                    </strong>

                </div>

                <div>

                    <span>Full Name</span>

                    <strong>{{ $customer->name }}</strong>

                </div>

                <div>

                    <span>Email Address</span>

                    <strong>{{ $customer->email }}</strong>

                </div>

                <div>

                    <span>Account Role</span>

                    <strong>{{ ucfirst($customer->role) }}</strong>

                </div>

                <div>

                    <span>Registration Date</span>

                    <strong>

                        {{ $customer->created_at->format('F d, Y') }}

                    </strong>

                </div>

                <div>

                    <span>Email Verification</span>

                    @if ($customer->email_verified_at)

                        <span class="ao-badge ao-delivered">

                            Verified

                        </span>

                    @else

                        <span class="ao-badge ao-pending">

                            Not Verified

                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

    <div class="ao-panel">

        <div class="ao-panel-header">

            <h2>Order History</h2>

            <span>
                {{ $orders->total() }} transaction(s)
            </span>

        </div>

        <div class="ao-table-wrapper">

            <table class="ao-table ac-table">

                <thead>

                    <tr>

                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Total Amount</th>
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

                                {{ $order->created_at->format('M d, Y') }}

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

                            </td>

                            <td>

                                <span class="ao-badge ao-{{ $order->status }}">

                                    {{ ucfirst($order->status) }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="ao-view-btn">

                                    View Order

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="ao-empty">

                                This customer has no orders yet.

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