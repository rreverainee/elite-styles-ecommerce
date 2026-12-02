@extends('layouts.admin')

@section('title', 'Customers')

@section('content')

<div class="ao-page">

    <div class="ao-heading">

        <div>

            <span class="ao-eyebrow">
                CUSTOMER MANAGEMENT
            </span>

            <h1>Customers</h1>

            <p>
                Manage and monitor your customer community.
            </p>

        </div>

    </div>

    <div class="ac-stats">

        <div class="ao-stat ao-stat-lavender">

            <span>Total Customers</span>

            <strong>
                {{ number_format($totalCustomers) }}
            </strong>

            <p>Registered customer accounts</p>

        </div>

        <div class="ao-stat ao-stat-green">

            <span>Purchasing Customers</span>

            <strong>
                {{ number_format($purchasingCustomers) }}
            </strong>

            <p>Customers with order history</p>

        </div>

        <div class="ao-stat ao-stat-yellow">

            <span>New Customers</span>

            <strong>
                {{ number_format($newCustomers) }}
            </strong>

            <p>Registered in the last 30 days</p>

        </div>

        <div class="ao-stat ao-stat-coral">

            <span>Customer Spending</span>

            <strong class="ac-stat-money">
                ₱{{ number_format($totalCustomerSpending, 2) }}
            </strong>

            <p>Paid and delivered purchases</p>

        </div>

    </div>

    <div class="ao-panel">

        <div class="ao-panel-header">

            <h2>All Customers</h2>

            <span>
                {{ $customers->total() }} result(s)
            </span>

        </div>

        <form method="GET"
              action="{{ route('admin.customers.index') }}"
              class="ao-filters">

            <input type="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search customer name or email">

            <select name="filter">

                <option value="">
                    All Customers
                </option>

                <option value="with_orders"
                        @selected(request('filter') === 'with_orders')>

                    With Orders

                </option>

                <option value="without_orders"
                        @selected(request('filter') === 'without_orders')>

                    Without Orders

                </option>

            </select>

            <button type="submit"
                    class="ao-primary-btn">

                Apply Filters

            </button>

            <a href="{{ route('admin.customers.index') }}"
               class="ao-secondary-btn">

                Reset

            </a>

        </form>

        <div class="ao-table-wrapper">

            <table class="ao-table ac-table">

                <thead>

                    <tr>

                        <th>Customer</th>
                        <th>Date Registered</th>
                        <th>Total Orders</th>
                        <th>Total Spending</th>
                        <th>Customer Type</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($customers as $customer)

                        <tr>

                            <td>

                                <div class="ac-customer-cell">

                                    <div class="ac-avatar">

                                        {{ strtoupper(substr($customer->name, 0, 1)) }}

                                    </div>

                                    <div>

                                        <strong>
                                            {{ $customer->name }}
                                        </strong>

                                        <small>
                                            {{ $customer->email }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>

                                {{ $customer->created_at->format('M d, Y') }}

                            </td>

                            <td>

                                <strong>
                                    {{ $customer->orders_count }}
                                </strong>

                            </td>

                            <td>

                                <strong class="ao-price">

                                    ₱{{ number_format($customer->total_spent ?? 0, 2) }}

                                </strong>

                            </td>

                            <td>

                                @if ($customer->orders_count > 0)

                                    <span class="ao-badge ao-delivered">

                                        With Orders

                                    </span>

                                @else

                                    <span class="ao-badge ao-confirmed">

                                        No Orders Yet

                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('admin.customers.show', $customer->id) }}"
                                   class="ao-view-btn">

                                    View Profile

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="ao-empty">

                                No customers found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="ao-pagination">

            {{ $customers->links() }}

        </div>

    </div>

</div>

@endsection