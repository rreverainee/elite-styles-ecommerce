@extends('layouts.storefront')

@section('title', $product->name)

@section('content')
<div id="product-variation-data"
     data-variations="{{ $product->variations->toJson() }}"
     hidden>
</div>

<div id="cart-notification"
    class="store-cart-notification"
    role="status"
    aria-live="polite"
    hidden>
</div>

<section class="customer-product-section">
    <div class="store-container">

        <nav class="customer-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}">Shop</a>

            @if ($product->category)
            <span>/</span>
            <a href="{{ route('shop.index', ['category' => $product->category_id]) }}">
                {{ $product->category->name }}
            </a>
            @endif

            <span>/</span>
            <span>Product Details</span>
        </nav>

        <div class="customer-product-layout">

            <div class="customer-product-gallery">

                @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="customer-product-image">
                @else
                <div class="customer-product-no-image">
                    No Image Available
                </div>
                @endif

            </div>

            <div class="customer-product-details">

                <span class="store-eyebrow">
                    {{ $product->category->name ?? 'Clothing' }}
                </span>

                <h1 class="customer-product-title">
                    {{ $product->name }}
                </h1>

                <p class="customer-product-price">
                    ₱{{ number_format($product->price, 2) }}
                </p>

                @if ($product->description)
                <p class="customer-product-description">
                    {{ $product->description }}
                </p>
                @endif

                <div class="customer-product-divider"></div>

                <div class="customer-option-group">

                    <h3>
                        Color:
                        <span id="selected-color-name">
                            Select a color
                        </span>
                    </h3>

                    <div class="customer-color-options">

                        @foreach ($product->variations->unique('color_code') as $variation)

                        <button type="button"
                            class="customer-color-option"
                            data-color="{{ $variation->color_code ?? '#D1D5DB' }}"
                            data-name="{{ $variation->color }}"
                            title="{{ $variation->color }}"
                            aria-label="{{ $variation->color }}"
                            aria-pressed="false">

                            <span style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}">
                            </span>

                        </button>

                        @endforeach

                    </div>

                </div>

                <div class="customer-option-group">

                    <h3>
                        Size:
                        <span id="selected-size-name">
                            Select a size
                        </span>
                    </h3>

                    <div class="customer-size-options">

                        @foreach ($product->variations->pluck('size')->unique() as $size)

                        <button type="button"
                            class="customer-size-option"
                            data-size="{{ $size }}"
                            aria-pressed="false"
                            disabled>

                            {{ $size }}

                        </button>

                        @endforeach

                    </div>

                </div>

                <div id="customer-stock-message"
                    class="customer-stock-message"
                    role="status"
                    aria-live="polite">

                    Select a color and size to check availability.

                </div>

                <div class="customer-option-group">

                    <h3>Quantity</h3>

                    <div class="customer-quantity-control">

                        <button type="button"
                            id="decrease-quantity"
                            aria-label="Decrease quantity"
                            disabled>
                            &minus;
                        </button>

                        <input type="number"
                            id="product-quantity"
                            value="1"
                            min="1"
                            max="1"
                            aria-label="Quantity"
                            readonly>

                        <button type="button"
                            id="increase-quantity"
                            aria-label="Increase quantity"
                            disabled>
                            +
                        </button>

                    </div>

                </div>

                <input type="hidden"
                    id="selected-variation-id"
                    value="">

                <button type="button"
                    id="add-to-cart"
                    class="customer-add-to-cart"
                    disabled>

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linejoin="round">

                        <path d="M5 8h14l1 13H4L5 8Z" />
                        <path d="M9 9V6a3 3 0 0 1 6 0v3" />

                    </svg>

                    <span id="cart-button-text">
                        Select Color and Size
                    </span>

                </button>

                <div class="customer-product-divider"></div>

                <div class="customer-product-meta">

                    <p>
                        <strong>Category:</strong>
                        {{ $product->category->name ?? 'Clothing' }}
                    </p>

                    <p>
                        <strong>Style:</strong>
                        Everyday Essentials
                    </p>

                </div>

            </div>

        </div>

    </div>
</section>

@if ($relatedProducts->isNotEmpty())

<section class="store-section customer-related-products">

    <div class="store-container">

        <div class="store-section-heading">

            <span class="store-eyebrow">
                COMPLETE YOUR STYLE
            </span>

            <h2>You May Also Like</h2>

        </div>

        <div class="store-product-grid">

            @foreach ($relatedProducts as $relatedProduct)

            @include('storefront.partials.product-card', [
            'product' => $relatedProduct
            ])

            @endforeach

        </div>

    </div>

</section>

@endif

@endsection

@push('scripts')

<script>
    const productVariations = JSON.parse(
    document.getElementById('product-variation-data').dataset.variations
).map(item => ({
    ...item,
    color_code: item.color_code ?? '#D1D5DB',
    stock_quantity: Number(item.stock_quantity)
}));

const colorButtons = document.querySelectorAll('.customer-color-option');
    const sizeButtons = document.querySelectorAll('.customer-size-option');

    const colorName = document.getElementById('selected-color-name');
    const sizeName = document.getElementById('selected-size-name');

    const stockMessage = document.getElementById('customer-stock-message');
    const variationInput = document.getElementById('selected-variation-id');

    const quantityInput = document.getElementById('product-quantity');
    const decreaseButton = document.getElementById('decrease-quantity');
    const increaseButton = document.getElementById('increase-quantity');

    const cartButton = document.getElementById('add-to-cart');
    const cartButtonText = document.getElementById('cart-button-text');

    let selectedColor = null;
    let selectedSize = null;
    let selectedVariation = null;

    function resetVariation() {
        selectedVariation = null;

        variationInput.value = '';
        quantityInput.value = 1;
        quantityInput.max = 1;

        cartButton.disabled = true;

        updateQuantityButtons();
    }

    function updateQuantityButtons() {
        const quantity = Number(quantityInput.value);
        const maxStock = selectedVariation ?
            selectedVariation.stock_quantity :
            0;

        decreaseButton.disabled =
            maxStock === 0 || quantity <= 1;

        increaseButton.disabled =
            maxStock === 0 || quantity >= maxStock;
    }

    function updateSizeOptions() {
        sizeButtons.forEach(button => {
            const variation = productVariations.find(item =>
                item.color_code === selectedColor &&
                item.size === button.dataset.size &&
                item.stock_quantity > 0
            );

            button.disabled = !variation;

            button.classList.remove('selected');
            button.setAttribute('aria-pressed', 'false');
        });
    }

    function updateProductAvailability() {
        resetVariation();

        if (!selectedColor || !selectedSize) {
            stockMessage.textContent =
                'Select an available color and size.';

            stockMessage.className =
                'customer-stock-message';

            cartButtonText.textContent =
                'Select Color and Size';

            return;
        }

        selectedVariation = productVariations.find(item =>
            item.color_code === selectedColor &&
            item.size === selectedSize &&
            item.stock_quantity > 0
        );

        if (!selectedVariation) {
            stockMessage.textContent = 'Out of Stock';

            stockMessage.className =
                'customer-stock-message stock-unavailable';

            cartButtonText.textContent = 'Out of Stock';

            return;
        }

        const stock = selectedVariation.stock_quantity;

        variationInput.value = selectedVariation.id;

        quantityInput.max = stock;

        stockMessage.textContent = stock <= 5 ?
            `Only ${stock} left in stock` :
            `${stock} units available`;

        stockMessage.className = stock <= 5 ?
            'customer-stock-message stock-low' :
            'customer-stock-message stock-available';

        cartButtonText.textContent = 'Add to Cart';

        cartButton.disabled = false;

        updateQuantityButtons();
    }

    colorButtons.forEach(button => {
        button.addEventListener('click', function() {
            colorButtons.forEach(item => {
                item.classList.remove('selected');
                item.setAttribute('aria-pressed', 'false');
            });

            this.classList.add('selected');
            this.setAttribute('aria-pressed', 'true');

            selectedColor = this.dataset.color;
            selectedSize = null;

            colorName.textContent = this.dataset.name;
            sizeName.textContent = 'Select a size';

            updateSizeOptions();
            updateProductAvailability();

            const hasAvailableStock = productVariations.some(item =>
                item.color_code === selectedColor &&
                item.stock_quantity > 0
            );

            if (!hasAvailableStock) {
                stockMessage.textContent =
                    'This color is currently out of stock.';

                stockMessage.className =
                    'customer-stock-message stock-unavailable';

                cartButtonText.textContent = 'Out of Stock';
            }
        });
    });

    sizeButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.disabled) return;

            sizeButtons.forEach(item => {
                item.classList.remove('selected');
                item.setAttribute('aria-pressed', 'false');
            });

            this.classList.add('selected');
            this.setAttribute('aria-pressed', 'true');

            selectedSize = this.dataset.size;

            sizeName.textContent = selectedSize;

            updateProductAvailability();
        });
    });

    decreaseButton.addEventListener('click', function() {
        const quantity = Number(quantityInput.value);

        if (quantity > 1) {
            quantityInput.value = quantity - 1;
        }

        updateQuantityButtons();
    });

    increaseButton.addEventListener('click', function() {
        if (!selectedVariation) return;

        const quantity = Number(quantityInput.value);

        if (quantity < selectedVariation.stock_quantity) {
            quantityInput.value = quantity + 1;
        }

        updateQuantityButtons();
    });

    let isAddingToCart = false;

    cartButton.addEventListener('click', async function() {

        if (!selectedVariation || isAddingToCart) return;

        @guest
        window.location.href = "{{ route('login') }}";
        return;
        @endguest

        isAddingToCart = true;

        cartButton.disabled = true;
        cartButtonText.textContent = 'Adding...';

        colorButtons.forEach(button => {
            button.disabled = true;
        });

        sizeButtons.forEach(button => {
            button.disabled = true;
        });

        decreaseButton.disabled = true;
        increaseButton.disabled = true;

        try {

            const response = await fetch("{{ route('cart.store') }}", {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },

                body: JSON.stringify({
                    product_variation_id: selectedVariation.id,
                    quantity: Number(quantityInput.value)
                })
            });

            if (response.status === 401 || response.status === 419) {
                window.location.href = "{{ route('login') }}";
                return;
            }

            const data = await response.json();

            if (!response.ok || !data.success) {

                const errorMessage = data.errors ?
                    Object.values(data.errors).flat()[0] :
                    data.message;

                throw new Error(
                    errorMessage || 'Unable to add product to cart.'
                );
            }

            const cartCount = document.getElementById('cart-count');

            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }

            showCartNotification(data.message, true);

            cartButtonText.textContent = 'Added to Cart!';

        } catch (error) {

            showCartNotification(
                error.message || 'Something went wrong.',
                false
            );

            cartButtonText.textContent = 'Add to Cart';

        } finally {

            setTimeout(() => {

                isAddingToCart = false;

                cartButton.disabled = false;
                cartButtonText.textContent = 'Add to Cart';

                colorButtons.forEach(button => {
                    button.disabled = false;
                });

                sizeButtons.forEach(button => {
                    button.disabled = !productVariations.some(item =>
                        item.color_code === selectedColor &&
                        item.size === button.dataset.size &&
                        item.stock_quantity > 0
                    );
                });

                updateQuantityButtons();

            }, 800);

        }
    });

    let cartNotificationTimeout;

    function showCartNotification(message, success) {

        const notification = document.getElementById('cart-notification');

        notification.textContent = message;

        notification.className = success ?
            'store-cart-notification notification-success' :
            'store-cart-notification notification-error';

        notification.hidden = false;

        clearTimeout(cartNotificationTimeout);

        cartNotificationTimeout = setTimeout(() => {
            notification.hidden = true;
        }, 4000);
    }
</script>

@endpush