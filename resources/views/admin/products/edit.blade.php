@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')

<!-- PAGE HEADER -->
<header class="admin-page-header">

    <div>

        <a href="{{ route('admin.products.index') }}"
            class="admin-back-link">
            ← Back to Products
        </a>

        <p class="dashboard-eyebrow">
            CATALOG MANAGEMENT
        </p>

        <h2 class="admin-page-title">
            Edit Product
        </h2>

        <p class="admin-page-description">
            Update your existing product information.
        </p>

    </div>

    <a href="{{ route('admin.products.show', $product->id) }}"
        class="admin-btn admin-btn-secondary">
        View Product
    </a>

</header>

<!-- VALIDATION ERRORS -->
@if ($errors->any())

<div class="admin-alert-error" role="alert">

    <strong>Please check the following:</strong>

    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>

</div>

@endif

<!-- EDIT PRODUCT FORM -->
<form action="{{ route('admin.products.update', $product->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="admin-form">

    @csrf
    @method('PUT')

    <!-- PRODUCT INFORMATION -->
    <section class="admin-panel admin-form-panel">

        <div class="admin-panel-header">

            <h3 class="admin-panel-title">
                Product Information
            </h3>

            <p class="admin-panel-description">
                Update the basic details of your product.
            </p>

        </div>

        <div class="admin-form-content">

            <div class="admin-form-grid">

                <!-- PRODUCT NAME -->
                <div class="admin-field admin-field-full">

                    <label for="name" class="admin-label">
                        Product Name
                    </label>

                    <input type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        maxlength="255"
                        required
                        class="admin-input">

                </div>

                <!-- CATEGORY -->
                <div class="admin-field">

                    <label for="category_id" class="admin-label">
                        Category
                    </label>

                    <select id="category_id"
                        name="category_id"
                        required
                        class="admin-input">

                        <option value="">
                            Select Category
                        </option>

                        @foreach ($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $product->category_id) == $category->id)>

                            {{ $category->name }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <!-- PRICE -->
                <div class="admin-field">

                    <label for="price" class="admin-label">
                        Price (₱)
                    </label>

                    <input type="number"
                        id="price"
                        name="price"
                        value="{{ old('price', $product->price) }}"
                        step="0.01"
                        min="0"
                        required
                        class="admin-input">

                </div>

                <!-- DESCRIPTION -->
                <div class="admin-field admin-field-full">

                    <label for="description" class="admin-label">
                        Description
                    </label>

                    <textarea id="description"
                        name="description"
                        rows="4"
                        class="admin-input">{{ old('description', $product->description) }}</textarea>

                </div>

                <!-- PRODUCT IMAGE -->
                <div class="admin-field admin-field-full">

                    <label class="admin-label">
                        Current Product Image
                    </label>

                    <div class="admin-image-edit">

                        @if ($product->image)

                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="admin-current-image">

                        @else

                        <div class="admin-current-image-empty">
                            No Image
                        </div>

                        @endif

                        <div class="admin-image-edit-upload">

                            <label for="image" class="admin-label">
                                Change Product Image
                            </label>

                            <div class="admin-upload">

                                <input type="file"
                                    id="image"
                                    name="image"
                                    accept=".jpg,.jpeg,.png,.webp">

                                <p class="admin-field-help">
                                    Leave empty to keep the current image.
                                </p>

                                <p class="admin-field-help">
                                    JPG, JPEG, PNG or WEBP.
                                    Maximum file size: 2 MB.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- PRODUCT VARIATIONS -->
    <section class="admin-panel admin-form-panel">

        <div class="admin-panel-header">

            <h3 class="admin-panel-title">
                Product Variations
            </h3>

 <p class="admin-panel-description">
                Update sizes and colors. Existing stock quantities are managed in Inventory.
                <a href="{{ route('admin.inventory.index') }}" class="admin-back-link">Manage Inventory &rarr;</a>
            </p>

        </div>

        <div class="admin-form-content">

            @php
            $formVariations = old(
            'variations',
            $product->variations->map(function ($variation) {
            return [
            'id' => $variation->id,
            'size' => $variation->size,
            'color' => $variation->color,
            'color_code' => $variation->color_code ?? '#F4C2D0',
            'stock_quantity' => $variation->stock_quantity,
            ]; })->toArray()
            );

            $formVariations = is_array($formVariations)
            ? array_values($formVariations)
            : [];

            if (empty($formVariations)) {
            $formVariations = [
            [
            'size' => '',
            'color' => 'Baby Pink',
            'color_code' => '#F4C2D0',
            'stock_quantity' => '',
            ]
            ];
            }
            @endphp

            <div id="variation-container"
                class="admin-variation-list">

                @foreach ($formVariations as $index => $variation)

                <div class="variation-row admin-variation-row">

                    <!-- EXISTING VARIATION ID -->
                    @if (!empty($variation['id']))

                    <input type="hidden"
                        name="variations[{{ $index }}][id]"
                        value="{{ $variation['id'] }}">

                    @endif

                    <!-- SIZE -->
                    <div class="admin-field">

                        <label class="admin-label">
                            Size
                        </label>

                        <input type="text"
                            name="variations[{{ $index }}][size]"
                            value="{{ $variation['size'] ?? '' }}"
                            maxlength="50"
                            required
                            placeholder="Small"
                            class="admin-input">

                    </div>

                    <!-- COLOR NAME -->
                    <div class="admin-field">

                        <label class="admin-label">
                            Color Name
                        </label>

                        <input type="text"
                            name="variations[{{ $index }}][color]"
                            value="{{ $variation['color'] ?? 'Baby Pink' }}"
                            maxlength="50"
                            required
                            placeholder="Baby Pink"
                            class="admin-input">

                    </div>

                    <!-- COLOR SHADE -->
                    <div class="admin-field">

                        <label class="admin-label">
                            Color Shade
                        </label>

                        <input type="color"
                            name="variations[{{ $index }}][color_code]"
                            value="{{ $variation['color_code'] ?? '#F4C2D0' }}"
                            required
                            class="admin-color-input">

                    </div>

                    <!-- STOCK QUANTITY -->
                    <div class="admin-field">

                        <label class="admin-label">
                            Stock Quantity
                        </label>

                        <input type="number"
                            name="variations[{{ $index }}][stock_quantity]"
                            value="{{ !empty($variation['id']) ? ($product->variations->find($variation['id'])?->stock_quantity ?? 0) : ($variation['stock_quantity'] ?? '') }}"
                            min="0"
                            max="2147483647"
                            step="1"
                            required
                            @if (!empty($variation['id'])) readonly @endif
                            class="admin-input">

                            @if (!empty($variation['id']))
                            <p class="admin-field-help">Update existing stock in Inventory Management.</p>
                        @endif

                    </div>

                    <div class="admin-variation-footer">

                        <button type="button"
                            class="remove-variation admin-remove-variation">

                            Remove Variation

                        </button>

                    </div>

                </div>

                @endforeach

            </div>

            <!-- ADD VARIATION -->
            <button type="button"
                id="add-variation"
                class="admin-btn admin-btn-secondary admin-add-variation">

                + Add Another Variation

            </button>

        </div>

    </section>

    <!-- FORM ACTIONS -->
    <div class="admin-form-actions">

        <button type="submit"
            class="admin-btn admin-btn-primary">

            Save Changes

        </button>

        <a href="{{ route('admin.products.index') }}"
            class="admin-btn admin-btn-secondary">

            Cancel

        </a>

    </div>

</form>

@endsection


@push('scripts')

<script>
const variationContainer =
        document.getElementById('variation-container');

    let variationIndex = Number(variationContainer.dataset.nextIndex);

    // ADD ANOTHER VARIATION
    document.getElementById('add-variation')
        .addEventListener('click', function() {

            const newRow = document.createElement('div');

            newRow.className = 'variation-row admin-variation-row';

            newRow.innerHTML = `

            <div class="admin-field">

                <label class="admin-label">
                    Size
                </label>

                <input type="text"
                       name="variations[${variationIndex}][size]"
                       maxlength="50"
                       required
                       placeholder="Medium"
                       class="admin-input">

            </div>

            <div class="admin-field">

                <label class="admin-label">
                    Color Name
                </label>

                <input type="text"
                       name="variations[${variationIndex}][color]"
                       value="Baby Pink"
                       maxlength="50"
                       required
                       placeholder="Baby Pink"
                       class="admin-input">

            </div>

            <div class="admin-field">

                <label class="admin-label">
                    Color Shade
                </label>

                <input type="color"
                       name="variations[${variationIndex}][color_code]"
                       value="#F4C2D0"
                       required
                       class="admin-color-input">

            </div>

            <div class="admin-field">

                <label class="admin-label">
                    Stock Quantity
                </label>

                <input type="number"
                       name="variations[${variationIndex}][stock_quantity]"
                       min="0"
                       step="1"
                       required
                       placeholder="10"
                       class="admin-input">

            </div>

            <div class="admin-variation-footer">

                <button type="button"
                        class="remove-variation admin-remove-variation">

                    Remove Variation

                </button>

            </div>

        `;

            variationContainer.appendChild(newRow);

            variationIndex++;

        });


    // REMOVE VARIATION
    variationContainer.addEventListener('click', function(event) {

        if (event.target.classList.contains('remove-variation')) {

            const rows =
                variationContainer.querySelectorAll('.variation-row');

            if (rows.length > 1) {

                event.target.closest('.variation-row').remove();

            } else {

                alert('A product must have at least one variation.');

            }

        }

    });


    // AUTOMATIC COLOR NAME SUGGESTION
    const colorPalette = {
        "Black": "#000000",
        "White": "#FFFFFF",
        "Gray": "#808080",
        "Light Gray": "#D3D3D3",
        "Charcoal": "#36454F",
        "Baby Pink": "#F4C2D0",
        "Light Pink": "#FFB6C1",
        "Hot Pink": "#FF69B4",
        "Dusty Rose": "#DCAE96",
        "Red": "#FF0000",
        "Maroon": "#800000",
        "Burgundy": "#800020",
        "Beige": "#F5F5DC",
        "Cream": "#FFFDD0",
        "Ivory": "#FFFFF0",
        "Tan": "#D2B48C",
        "Khaki": "#C3B091",
        "Brown": "#795548",
        "Chocolate": "#7B3F00",
        "Navy Blue": "#000080",
        "Royal Blue": "#4169E1",
        "Sky Blue": "#87CEEB",
        "Baby Blue": "#89CFF0",
        "Denim Blue": "#1560BD",
        "Green": "#008000",
        "Sage Green": "#9CAF88",
        "Olive Green": "#808000",
        "Mint Green": "#98FF98",
        "Forest Green": "#228B22",
        "Lavender": "#E6E6FA",
        "Purple": "#800080",
        "Lilac": "#C8A2C8",
        "Yellow": "#FFFF00",
        "Mustard": "#FFDB58",
        "Orange": "#FFA500",
        "Peach": "#FFE5B4",
        "Coral": "#FF7F50",
        "Teal": "#008080"
    };


    // CONVERT HEX TO RGB
    function hexToRgb(hex) {

        hex = hex.replace('#', '');

        return {
            r: parseInt(hex.substring(0, 2), 16),
            g: parseInt(hex.substring(2, 4), 16),
            b: parseInt(hex.substring(4, 6), 16)
        };

    }


    // FIND THE CLOSEST COLOR NAME
    function getClosestColorName(hex) {

        const selected = hexToRgb(hex);

        let closestName = '';
        let smallestDistance = Infinity;

        for (const [name, colorHex] of Object.entries(colorPalette)) {

            const color = hexToRgb(colorHex);

            const distance =
                Math.pow(selected.r - color.r, 2) +
                Math.pow(selected.g - color.g, 2) +
                Math.pow(selected.b - color.b, 2);

            if (distance < smallestDistance) {

                smallestDistance = distance;
                closestName = name;

            }

        }

        return closestName;

    }


    // AUTOMATICALLY UPDATE COLOR NAME
    variationContainer.addEventListener('input', function(event) {

        if (event.target.matches('input[type="color"]')) {

            const row = event.target.closest('.variation-row');

            const colorNameInput = row.querySelector(
                'input[name$="[color]"]'
            );

            if (colorNameInput) {

                colorNameInput.value =
                    getClosestColorName(event.target.value);

            }

        }

    });
</script>

@endpush