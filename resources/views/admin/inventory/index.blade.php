@extends('layouts.admin')

@section('title', 'Inventory')

@section('content')

<!-- PAGE HEADER -->
<header class="admin-page-header">

    <div>

        <p class="dashboard-eyebrow">
            STOCK MANAGEMENT
        </p>

        <h2 class="admin-page-title">
            Inventory
        </h2>

        <p class="admin-page-description">
            Monitor and manage your Elite Styles product stocks.
        </p>

    </div>

    <a href="{{ route('admin.products.index') }}"
        class="admin-btn admin-btn-secondary">

        Manage Products

    </a>

</header>

<!-- INVENTORY SUMMARY -->
<section class="inventory-summary">

    <!-- TOTAL STOCK -->
    <div class="inventory-summary-card lavender-card">

        <div class="stat-icon">

            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">

                <path d="m12 3 9 5v8l-9 5-9-5V8l9-5Z" />
                <path d="m3 8 9 5 9-5M12 13v8" />

            </svg>

        </div>

        <p class="stat-label">
            Total Stock
        </p>

        <p id="total-stock"
            class="inventory-summary-value">

            {{ $totalStock }}

        </p>

        <p class="stat-description">
            Total available units
        </p>

    </div>

    <!-- LOW STOCK -->
    <div class="inventory-summary-card yellow-card">

        <div class="stat-icon">

            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">

                <path d="M10.3 4.5 2.5 18a1.5 1.5 0 0 0 1.3 2h16.4a1.5 1.5 0 0 0 1.3-2L13.7 4.5a2 2 0 0 0-3.4 0Z" />
                <path d="M12 9v4M12 16h.01" />

            </svg>

        </div>

        <p class="stat-label">
            Low Stock
        </p>

        <p id="low-stock"
            class="inventory-summary-value">

            {{ $lowStock }}

        </p>

        <p class="stat-description">
            Variations with 1–5 units
        </p>

    </div>

    <!-- OUT OF STOCK -->
    <div class="inventory-summary-card coral-card">

        <div class="stat-icon">

            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">

                <circle cx="12" cy="12" r="9" />
                <path d="m9 9 6 6M15 9l-6 6" />

            </svg>

        </div>

        <p class="stat-label">
            Out of Stock
        </p>

        <p id="out-of-stock"
            class="inventory-summary-value">

            {{ $outOfStock }}

        </p>

        <p class="stat-description">
            Variations with zero units
        </p>

    </div>

</section>

<!-- AJAX NOTIFICATION -->
<div id="inventory-message"
    class="inventory-message"
    role="status"
    aria-live="polite"
    hidden>
</div>


<!-- INVENTORY FILTERS -->
<section class="admin-panel inventory-filter-panel">

    <div class="admin-panel-header">

        <h3 class="admin-panel-title">
            Search & Filters
        </h3>

        <p class="admin-panel-description">
            Find specific products and monitor stock availability.
        </p>

    </div>

    <form method="GET"
        action="{{ route('admin.inventory.index') }}"
        class="inventory-filter-form">

        <div class="inventory-filter-grid">

            <!-- SEARCH -->
            <div class="admin-field inventory-search-field">

                <label for="search" class="admin-label">
                    Search
                </label>

                <div class="inventory-search-wrapper">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />

                    </svg>

                    <input type="search"
                        id="search"
                        name="search"
                        maxlength="255"
                        value="{{ request('search') }}"
                        placeholder="Product name, size or color..."
                        class="admin-input inventory-search-input">

                </div>

            </div>

            <!-- CATEGORY FILTER -->
            <div class="admin-field">

                <label for="category" class="admin-label">
                    Category
                </label>

                <select id="category"
                    name="category"
                    class="admin-input">

                    <option value="">
                        All Categories
                    </option>

                    @foreach ($categories as $category)

                    <option value="{{ $category->id }}"
                        @selected(request('category')==$category->id)>

                        {{ $category->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <!-- STOCK STATUS FILTER -->
            <div class="admin-field">

                <label for="status" class="admin-label">
                    Stock Status
                </label>

                <select id="status"
                    name="status"
                    class="admin-input">

                    <option value="">
                        All Statuses
                    </option>

                    <option value="in_stock"
                        @selected(request('status')==='in_stock' )>

                        In Stock

                    </option>

                    <option value="low_stock"
                        @selected(request('status')==='low_stock' )>

                        Low Stock

                    </option>

                    <option value="out_of_stock"
                        @selected(request('status')==='out_of_stock' )>

                        Out of Stock

                    </option>

                </select>

            </div>

        </div>

        <!-- FILTER ACTIONS -->
        <div class="inventory-filter-actions">

            <button type="submit"
                class="admin-btn admin-btn-primary">

                Apply Filters

            </button>

            <a href="{{ route('admin.inventory.index') }}"
                class="admin-btn admin-btn-secondary">

                Reset Filters

            </a>

        </div>

    </form>

    <!-- FILTER RESULT COUNT -->
    <div class="inventory-filter-result">

        <span>

            Showing
            <strong>{{ $variations->firstItem() ?? 0 }}</strong>
            –
            <strong>{{ $variations->lastItem() ?? 0 }}</strong>

            of

            <strong>{{ $variations->total() }}</strong>

            matching variations

        </span>

        @if (request()->filled('search') ||
        request()->filled('category') ||
        request()->filled('status'))

        <span class="admin-status status-neutral">
            Filters Active
        </span>

        @endif

    </div>

</section>

<!-- INVENTORY TABLE -->
<section class="admin-panel">

    <div class="admin-panel-header">

        <h3 class="admin-panel-title">
            Product Inventory
        </h3>

<p class="admin-panel-description">

    {{ $variations->total() }} matching product variations.
    Update individual stock quantities below.
    If stock changes during editing, review the latest
    quantity before submitting another update.

</p>
    </div>

    <div class="admin-table-wrapper">

        <table class="admin-table inventory-table">

            <thead>

                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($variations as $variation)

                <tr id="variation-row-{{ $variation->id }}">

                    <!-- PRODUCT -->
                    <td>

                        <div class="admin-product-cell">

                            @if ($variation->product->image)

                            <img src="{{ asset('storage/' . $variation->product->image) }}"
                                alt="{{ $variation->product->name }}"
                                class="admin-product-image">

                            @else

                            <div class="admin-image-placeholder">
                                No Image
                            </div>

                            @endif

                            <span class="admin-product-name">

                                {{ $variation->product->name }}

                            </span>

                        </div>

                    </td>

                    <!-- CATEGORY -->
                    <td>

                        {{ $variation->product->category->name ?? 'N/A' }}

                    </td>

                    <!-- SIZE -->
                    <td>

                        <span class="admin-size-tag">

                            {{ $variation->size }}

                        </span>

                    </td>

                    <!-- COLOR -->
                    <td>

                        <div class="admin-color-item">

                            <span class="admin-color-swatch"
                                style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}">
                            </span>

                            <span>

                                {{ $variation->color }}

                            </span>

                        </div>

                    </td>

<!-- STOCK INPUT -->
<td>

    <input type="number"
        id="stock-{{ $variation->id }}"
        value="{{ $variation->stock_quantity }}"
        data-original-stock="{{ $variation->stock_quantity }}"
        min="0"
        max="2147483647"
        step="1"
        aria-label="Stock quantity for {{ $variation->product->name }}, {{ $variation->size }}, {{ $variation->color }}"
        class="admin-input inventory-stock-input">

</td>
                    <!-- STOCK STATUS -->
                    <td>

                        @if ($variation->stock_quantity == 0)

                        <span id="status-{{ $variation->id }}"
                            class="admin-status status-danger">

                            Out of Stock

                        </span>

                        @elseif ($variation->stock_quantity <= 5)

                            <span id="status-{{ $variation->id }}"
                            class="admin-status status-warning">

                            Low Stock

                            </span>

                            @else

                            <span id="status-{{ $variation->id }}"
                                class="admin-status status-success">

                                In Stock

                            </span>

                            @endif

                    </td>

                    <!-- UPDATE BUTTON -->
                    <td>

                        <button type="button"
                            class="update-stock admin-btn admin-btn-primary admin-btn-sm"
                            data-id="{{ $variation->id }}"
                            data-url="{{ route('admin.inventory.updateStock', $variation->id) }}">

                            Update

                        </button>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7"
                        class="admin-empty-state">

                        @if (request()->filled('search') ||
                        request()->filled('category') ||
                        request()->filled('status'))

                        No matching product variations found.
                        Try changing or resetting your filters.

                        @else

                        No product inventory found.

                        @endif
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

<!-- PAGINATION -->
<div class="admin-pagination">

    {{ $variations->links() }}

</div>

@endsection


@push('scripts')

<script>
    const updateButtons = document.querySelectorAll('.update-stock');

    let messageTimeout;

    updateButtons.forEach(button => {

        button.addEventListener('click', async function () {

            const id = this.dataset.id;
            const url = this.dataset.url;

            const stockInput =
                document.getElementById('stock-' + id);

            const status =
                document.getElementById('status-' + id);

            const quantity = Number(stockInput.value);

            const originalQuantity = Number(
                stockInput.dataset.originalStock
            );

            // VALIDATE NEW STOCK QUANTITY
            if (
                stockInput.value.trim() === '' ||
                !Number.isSafeInteger(quantity) ||
                quantity < 0 ||
                quantity > 2147483647
            ) {

                showMessage(
                    'Please enter a valid stock quantity.',
                    false
                );

                return;

            }

            // VALIDATE ORIGINAL STOCK QUANTITY
            if (
                stockInput.dataset.originalStock === undefined ||
                stockInput.dataset.originalStock.trim() === '' ||
                !Number.isSafeInteger(originalQuantity) ||
                originalQuantity < 0 ||
                originalQuantity > 2147483647
            ) {

                showMessage(
                    'Unable to verify original stock. Please refresh the page.',
                    false
                );

                return;

            }

            // PREVENT SIMULTANEOUS UPDATES
            updateButtons.forEach(item => {
                item.disabled = true;
            });

            this.textContent = 'Updating...';

            stockInput.disabled = true;

            try {

                const response = await fetch(url, {

                    method: 'PATCH',

                    headers: {

                        'Content-Type': 'application/json',

                        'Accept': 'application/json',

                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content

                    },

                    body: JSON.stringify({

                        stock_quantity: quantity,

                        expected_stock_quantity: originalQuantity

                    })

                });

                // CHECK RESPONSE FORMAT
                const contentType =
                    response.headers.get('content-type') || '';

                if (!contentType.includes('application/json')) {

                    throw new Error(
                        'Unexpected server response. Please refresh and check your login session.'
                    );

                }

                const data = await response.json();

                // HANDLE STOCK CONFLICT
                if (response.status === 409) {

                    // DISPLAY LATEST DATABASE STOCK
                    syncStockData(
                        stockInput,
                        status,
                        data
                    );

                    showMessage(
                        data.message ||
                        'Stock has changed. Review the latest quantity before updating again.',
                        false
                    );

                    return;

                }

                // HANDLE OTHER SERVER ERRORS
                if (!response.ok || !data.success) {

                    throw new Error(
                        data.message || 'Failed to update stock.'
                    );

                }

                // SYNCHRONIZE UPDATED INVENTORY
                syncStockData(
                    stockInput,
                    status,
                    data
                );

                // SUCCESS NOTIFICATION
                showMessage(
                    data.message || 'Stock updated successfully!',
                    true
                );

            } catch (error) {

                showMessage(
                    error.message || 'Something went wrong.',
                    false
                );

            } finally {

                updateButtons.forEach(item => {
                    item.disabled = false;
                });

                this.textContent = 'Update';

                stockInput.disabled = false;

            }

        });

    });


    // SYNCHRONIZE INVENTORY DATA
    function syncStockData(stockInput, status, data) {

        const currentStock = Number(data.stock_quantity);

        if (
            !Number.isSafeInteger(currentStock) ||
            currentStock < 0
        ) {

            throw new Error(
                'Invalid stock response. Please refresh the page.'
            );

        }

        // UPDATE DISPLAYED STOCK
        stockInput.value = currentStock;

        // UPDATE ORIGINAL STOCK REFERENCE
        stockInput.dataset.originalStock = String(
            currentStock
        );

        // UPDATE STOCK STATUS
        updateStockStatus(
            status,
            currentStock
        );

        // UPDATE SUMMARY CARDS
        if (data.total_stock !== undefined) {

            document.getElementById('total-stock').textContent =
                data.total_stock;

        }

        if (data.low_stock !== undefined) {

            document.getElementById('low-stock').textContent =
                data.low_stock;

        }

        if (data.out_of_stock !== undefined) {

            document.getElementById('out-of-stock').textContent =
                data.out_of_stock;

        }

    }


    // UPDATE STOCK STATUS
    function updateStockStatus(element, quantity) {

        if (quantity === 0) {

            element.textContent = 'Out of Stock';

            element.className =
                'admin-status status-danger';

        } else if (quantity <= 5) {

            element.textContent = 'Low Stock';

            element.className =
                'admin-status status-warning';

        } else {

            element.textContent = 'In Stock';

            element.className =
                'admin-status status-success';

        }

    }


    // DISPLAY NOTIFICATION
    function showMessage(text, success) {

        const message =
            document.getElementById('inventory-message');

        message.textContent = text;

        message.className = success
            ? 'inventory-message admin-alert-success'
            : 'inventory-message admin-alert-error';

        message.hidden = false;

        clearTimeout(messageTimeout);

        messageTimeout = setTimeout(function () {

            message.hidden = true;

        }, success ? 4000 : 10000);

    }

</script>

@endpush