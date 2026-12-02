@extends('layouts.admin')

@section('title', 'Sales Reports')

@section('content')

<div class="ao-page">

    <!-- PAGE HEADING -->
    <div class="ao-heading">

        <div>

            <span class="ao-eyebrow">
                BUSINESS PERFORMANCE
            </span>

            <h1>Sales Reports</h1>

            <p>
                Track revenue, completed transactions,
                and product performance.
            </p>

        </div>

        <form method="GET"
              action="{{ route('admin.sales.export') }}">

            <input type="hidden"
                   name="start_date"
                   value="{{ $startDate->toDateString() }}">

            <input type="hidden"
                   name="end_date"
                   value="{{ $endDate->toDateString() }}">

            <input type="hidden"
                   name="group_by"
                   value="{{ $groupBy }}">

            <button type="submit"
                    class="ao-primary-btn sr-export-btn">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 3v12M7 10l5 5 5-5"/>
                    <path d="M4 16v4h16v-4"/>

                </svg>

                Export CSV

            </button>

        </form>

    </div>

    <!-- VALIDATION ERRORS -->
    @if ($errors->any())

        <div class="ao-alert ao-alert-error">

            @foreach ($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif

    <!-- DATE FILTERS -->
    <div class="ao-panel">

        <div class="ao-panel-header">

            <h2>Reporting Period</h2>

            <span>Filter by order date</span>

        </div>

        <form method="GET"
              action="{{ route('admin.sales.index') }}"
              class="sr-filters">

            <div class="sr-filter-field">

                <label for="start_date">Start Date</label>

                <input type="date"
                       id="start_date"
                       name="start_date"
                       value="{{ $startDate->toDateString() }}"
                       required>

            </div>

            <div class="sr-filter-field">

                <label for="end_date">End Date</label>

                <input type="date"
                       id="end_date"
                       name="end_date"
                       value="{{ $endDate->toDateString() }}"
                       required>

            </div>

            <div class="sr-filter-field">

                <label for="group_by">Group Sales By</label>

                <select id="group_by"
                        name="group_by">

                    <option value="daily"
                            @selected($groupBy === 'daily')>

                        Daily

                    </option>

                    <option value="monthly"
                            @selected($groupBy === 'monthly')>

                        Monthly

                    </option>

                </select>

            </div>

            <button type="submit"
                    class="ao-primary-btn">

                Apply Filters

            </button>

            <a href="{{ route('admin.sales.index') }}"
               class="ao-secondary-btn">

                Reset

            </a>

        </form>

    </div>

    <!-- SALES METRICS -->
    <div class="ac-stats">

        <div class="ao-stat ao-stat-green">

            <span>Total Revenue</span>

            <strong class="ac-stat-money">

                ₱{{ number_format($totalRevenue, 2) }}

            </strong>

            <p>Paid and delivered orders</p>

        </div>

        <div class="ao-stat ao-stat-lavender">

            <span>Completed Sales</span>

            <strong>

                {{ number_format($totalSales) }}

            </strong>

            <p>Successful transactions</p>

        </div>

        <div class="ao-stat ao-stat-yellow">

            <span>Units Sold</span>

            <strong>

                {{ number_format($unitsSold) }}

            </strong>

            <p>Total products purchased</p>

        </div>

        <div class="ao-stat ao-stat-coral">

            <span>Average Order Value</span>

            <strong class="ac-stat-money">

                ₱{{ number_format($averageOrderValue, 2) }}

            </strong>

            <p>Average completed transaction</p>

        </div>

    </div>

    <!-- SALES CHART AND BEST SELLERS -->
    <div class="sr-analytics-layout">

        <!-- SALES TREND -->
        <div class="ao-panel">

            <div class="ao-panel-header">

                <h2>Sales Trend</h2>

                <span>

                    {{ ucfirst($groupBy) }} revenue

                </span>

            </div>

            <div class="ao-panel-body">

                <div class="sr-chart-summary">

                    <span>
                        REVENUE FOR SELECTED PERIOD
                    </span>

                    <strong>

                        ₱{{ number_format($totalRevenue, 2) }}

                    </strong>

                    <p>

                        {{ $startDate->format('M d, Y') }}
                        —
                        {{ $endDate->format('M d, Y') }}

                    </p>

                </div>

                @if ($totalSales > 0)

                    <div class="sr-chart-scroll">

                        <div class="sr-chart">

                            @foreach ($chartData as $point)

                                <div class="sr-chart-column"
                                     title="{{ $point['label'] }}: ₱{{ number_format($point['revenue'], 2) }}">

                                    <div class="sr-chart-track">

                                        <div class="sr-chart-bar"
                                             style="height: {{ ($point['revenue'] / $maxRevenue) * 100 }}%;">

                                        </div>

                                    </div>

                                    <span class="sr-chart-label">

                                        {{ $point['label'] }}

                                    </span>

                                    <span class="sr-chart-value">

                                        ₱{{ number_format($point['revenue'], 2) }}

                                    </span>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <div class="sr-chart-legend">

                        <span></span>

                        Sales Revenue

                    </div>

                @else

                    <div class="sr-empty">

                        <h3>No sales recorded</h3>

                        <p>
                            Completed sales will appear here.
                        </p>

                    </div>

                @endif

            </div>

        </div>

        <!-- BEST-SELLING PRODUCTS -->
        <div class="ao-panel">

            <div class="ao-panel-header">

                <h2>Best-Selling Products</h2>

                <span>Top 5</span>

            </div>

            <div class="sr-best-products">

                @forelse ($bestSellingProducts as $product)

                    <div class="sr-best-product">

                        <div class="sr-product-rank">

                            {{ $loop->iteration }}

                        </div>

                        <div class="sr-product-info">

                            <h3>

                                {{ $product->product_name }}

                            </h3>

                            <p>

                                {{ number_format($product->total_quantity) }}
                                units sold

                            </p>

                        </div>

                        <strong class="ao-price">

                            ₱{{ number_format($product->product_revenue, 2) }}

                        </strong>

                    </div>

                @empty

                    <div class="sr-empty">

                        <h3>No best sellers yet</h3>

                        <p>
                            Product rankings will appear
                            after completed purchases.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

    <!-- COMPLETED TRANSACTIONS -->
    <div class="ao-panel">

        <div class="ao-panel-header">

            <h2>Completed Transactions</h2>

            <span>

                {{ $transactions->total() }} transaction(s)

            </span>

        </div>

        <div class="ao-table-wrapper">

            <table class="ao-table">

                <thead>

                    <tr>

                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Order Date</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($transactions as $order)

                        <tr>

                            <td>

                                <strong class="ao-order-number">

                                    {{ $order->order_number }}

                                </strong>

                            </td>

                            <td>

                                <strong>

                                    {{ $order->customer_name }}

                                </strong>

                                <small>

                                    {{ $order->email }}

                                </small>

                            </td>

                            <td>

                                {{ $order->created_at->format('M d, Y') }}

                            </td>

                            <td>

                                {{ $order->items_count }}
                                product(s)

                            </td>

                            <td>

                                <strong class="ao-price">

                                    ₱{{ number_format($order->total_amount, 2) }}

                                </strong>

                            </td>

                            <td>

                                <span class="ao-badge ao-paid">

                                    Paid

                                </span>

                                <small>

                                    Cash on Delivery

                                </small>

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

                            <td colspan="7"
                                class="ao-empty">

                                No completed transactions
                                for the selected period.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="ao-pagination">

            {{ $transactions->links() }}

        </div>

    </div>

    <!-- REPORT INFORMATION -->
    <div class="sr-report-note">

        <strong>About this report</strong>

        <p>
            Revenue includes only paid and delivered orders.
            Pending, cancelled, and unpaid transactions
            are excluded. Reports are based on the date
            an order was placed.
        </p>

    </div>

</div>

@endsection