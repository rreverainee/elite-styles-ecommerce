<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | Elite Styles</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FFF9FB] text-[#333333]">

<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    <aside class="w-full bg-[#333333] p-7 text-white md:w-64">

        <h1 class="text-3xl font-bold">
            Elite <span class="text-[#F6B7C8]">Styles</span>
        </h1>

        <p class="mt-2 text-xs tracking-widest text-gray-400">
            ADMIN PANEL
        </p>

        <nav class="mt-10 space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="block rounded-lg px-4 py-3 hover:bg-white/10">
                Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="block rounded-lg bg-[#F6B7C8] px-4 py-3 font-semibold text-[#333333]">
                Products
            </a>

        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 md:p-10">

        <div class="mb-8">
            <a href="{{ route('admin.products.index') }}"
               class="text-sm text-gray-500 hover:text-pink-500">
                ← Back to Products
            </a>

            <h2 class="mt-4 text-3xl font-bold">
                Add New Product
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Add a clothing item to your Elite Styles collection.
            </p>
        </div>

        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="max-w-4xl space-y-6">

            @csrf

            <!-- PRODUCT INFORMATION -->
            <section class="rounded-xl border border-pink-100 bg-white p-6 shadow-sm">

                <h3 class="mb-6 text-lg font-semibold">
                    Product Information
                </h3>

                <div class="space-y-5">

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Product Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               placeholder="e.g. Ribbed Crop Top"
                               class="w-full rounded-lg border-gray-300 focus:border-pink-300 focus:ring-pink-300">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Category
                        </label>

                        <select name="category_id"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-pink-300 focus:ring-pink-300">

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  placeholder="Describe the product..."
                                  class="w-full rounded-lg border-gray-300 focus:border-pink-300 focus:ring-pink-300">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Price (₱)
                        </label>

                        <input type="number"
                               name="price"
                               value="{{ old('price') }}"
                               step="0.01"
                               min="0"
                               required
                               placeholder="99.00"
                               class="w-full rounded-lg border-gray-300 focus:border-pink-300 focus:ring-pink-300">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Product Image
                        </label>

                        <input type="file"
                               name="image"
                               accept="image/*"
                               class="w-full rounded-lg border border-gray-300 p-3 text-sm">
                    </div>

                </div>

            </section>

            
<!-- PRODUCT VARIATIONS -->
<section class="rounded-xl border border-pink-100 bg-white p-6 shadow-sm">

    <h3 class="mb-2 text-lg font-semibold">
        Product Variations
    </h3>

    <p class="mb-5 text-sm text-gray-500">
        Add different sizes, colors, and stock quantities.
    </p>

    <div id="variation-container" class="space-y-4">

        <!-- FIRST VARIATION -->
        <div class="variation-row grid gap-4 rounded-lg bg-[#FFF9FB] p-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-medium">Size</label>
                <input type="text"
                       name="variations[0][size]"
                       required
                       placeholder="Small"
                       class="w-full rounded-lg border-gray-300">
          
<div>
    <label class="mb-2 block text-sm font-medium">Color Name</label>

    <input type="text"
           name="variations[0][color]"
           required
           placeholder="Baby Pink"
           class="w-full rounded-lg border-gray-300">
</div>

<div>
    <label class="mb-2 block text-sm font-medium">Color Shade</label>

    <div class="flex items-center gap-3">
        <input type="color"
               name="variations[0][color_code]"
               value="#F4C2D0"
               required
               class="h-11 w-16 cursor-pointer rounded-lg border border-gray-300 p-1">

        <span class="text-sm text-gray-500">
            Select the actual shade
        </span>
    </div>
</div>


            <div>
                <label class="mb-2 block text-sm font-medium">Stock Quantity</label>
                <input type="number"
                       name="variations[0][stock_quantity]"
                       required
                       min="0"
                       placeholder="10"
                       class="w-full rounded-lg border-gray-300">
            </div>

        </div>

    </div>

    <button type="button"
            id="add-variation"
            class="mt-5 rounded-lg border border-pink-300 px-5 py-2 text-sm font-semibold text-pink-600 hover:bg-pink-50">
        + Add Another Variation
    </button>

</section>

            <!-- SAVE BUTTON -->
            <div class="flex flex-wrap gap-3">

                <button type="submit"
                        class="rounded-lg bg-[#F6B7C8] px-6 py-3 font-semibold text-[#333333] hover:bg-[#E9A4B8]">
                    Save Product
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-sm hover:bg-gray-100">
                    Cancel
                </a>

            </div>

        </form>

    </main>

</div>


<script>
    let variationIndex = 1;

    document.getElementById('add-variation').addEventListener('click', function () {

        const container = document.getElementById('variation-container');

        const newRow = document.createElement('div');

        newRow.className = 'variation-row grid gap-4 rounded-lg bg-[#FFF9FB] p-4 md:grid-cols-3';

       
newRow.innerHTML = `
    <div>
        <label class="mb-2 block text-sm font-medium">Size</label>
        <input type="text"
               name="variations[${variationIndex}][size]"
               required placeholder="Medium"
               class="w-full rounded-lg border-gray-300">
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium">Color Name</label>
        <input type="text"
               name="variations[${variationIndex}][color]"
               required placeholder="Baby Pink"
               class="w-full rounded-lg border-gray-300">
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium">Color Shade</label>
        <input type="color"
               name="variations[${variationIndex}][color_code]"
               value="#F4C2D0"
               required
               class="h-11 w-16 cursor-pointer rounded-lg border border-gray-300 p-1">
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium">Stock Quantity</label>
        <input type="number"
               name="variations[${variationIndex}][stock_quantity]"
               required min="0" placeholder="10"
               class="w-full rounded-lg border-gray-300">
    </div>

    <button type="button"
            class="remove-variation text-sm font-semibold text-red-500 hover:text-red-700 md:col-span-3">
        Remove Variation
    </button>
`;

        container.appendChild(newRow);

        variationIndex++;
    });

    document.getElementById('variation-container').addEventListener('click', function (event) {

        if (event.target.classList.contains('remove-variation')) {
            event.target.closest('.variation-row').remove();
        }

    });
</script>
</body>
</html>

</body>
</html>
