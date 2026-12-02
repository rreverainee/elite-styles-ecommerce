<article class="store-product-card">

<a href="{{ route('shop.show', $product->slug) }}"
   class="store-product-image-wrap">

        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 class="store-product-image"
                 loading="lazy">
        @else
            <div class="store-product-placeholder">
                No Image Available
            </div>
        @endif

        @if ($product->created_at && $product->created_at->gte(now()->subDays(14)))
            <span class="store-product-badge">NEW</span>
        @endif

</a>

    <div class="store-product-info">

        <p class="store-product-category">
            {{ $product->category->name ?? 'Clothing' }}
        </p>

        <h3 class="store-product-name"
            title="{{ $product->name }}">
            {{ $product->name }}
        </h3>

        <p class="store-product-price">
            ₱{{ number_format($product->price, 2) }}
        </p>

        <div class="store-product-colors">

            @foreach ($product->variations->unique('color_code') as $variation)

                <span class="store-color-swatch"
                      style="background-color: {{ $variation->color_code ?? '#D1D5DB' }}"
                      title="{{ $variation->color }}"
                      aria-label="{{ $variation->color }}">
                </span>

            @endforeach

        </div>

        @if ($product->variations->sum('stock_quantity') > 0)

            <span class="store-stock-available">
                In Stock
            </span>

        @else

            <span class="store-stock-unavailable">
                Out of Stock
            </span>

        @endif

        @if (Route::has('shop.show'))

            <a href="{{ route('shop.show', $product->slug) }}"
               class="store-product-link">
                View Product &rarr;
            </a>

        @endif

    </div>

</article>