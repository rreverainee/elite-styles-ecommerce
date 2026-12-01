
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Elite Styles Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FFF9FB] text-[#333333]">

<div class="min-h-screen md:flex">

    <aside class="w-full bg-[#333333] p-7 text-white md:w-64">
        <h1 class="text-3xl font-bold">
            Elite <span class="text-[#F6B7C8]">Styles</span>
        </h1>
        <p class="mt-2 text-xs tracking-widest text-gray-400">ADMIN PANEL</p>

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

        <form method="POST" action="{{ route('logout') }}" class="mt-12">
            @csrf
            <button type="submit"
                class="w-full rounded-lg border border-white/30 px-4 py-3 text-left hover:bg-white/10">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 p-6 md:p-10">

        <header class="mb-8">
            <h2 class="text-3xl font-bold">Edit Product</h2>
            <p class="mt-2 text-sm text-gray-500">
                Update your Elite Styles product information.
            </p>
        </header>

        <form method="POST"
              action="{{ route('admin.products.update', $product->id) }}"
              enctype="multipart/form-data"
              class="max-w-4xl space-y-6">

            @csrf
            @method('PUT')

          
<section class="rounded-xl border border-pink-100 bg-white p-6 shadow-sm">
    <h3 class="mb-2 text-lg font-semibold">Product Variations</h3>
    <p class="mb-5 text-sm text-gray-500">
        Update sizes, colors, and stock quantities.
    </p>

    <div id="variation-container" class="space-y-4">

        @foreach ($product->variations as $index => $variation)
            <div class="variation-row grid gap-4 rounded-lg bg-[#FFF9FB] p-4 md:grid-cols-4">

                <div>
                    <label class="mb-2 block text-sm font-medium">Size</label>
                    <input type="text"
                           name="variations[{{ $index }}][size]"
                           value="{{ old("variations.$index.size", $variation->size) }}"
                           required
                           placeholder="Small"
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Color Name</label>
                    <input type="text"
                           name="variations[{{ $index }}][color]"
                           value="{{ old("variations.$index.color", $variation->color) }}"
                           required
                           placeholder="Baby Pink"
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Color Shade</label>
                    <input type="color"
                           name="variations[{{ $index }}][color_code]"
                           value="{{ old("variations.$index.color_code", $variation->color_code ?? '#F4C2D0') }}"
                           required
                           class="h-11 w-16 cursor-pointer rounded-lg border border-gray-300 p-1">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Stock Quantity</label>
                    <input type="number"
                           name="variations[{{ $index }}][stock_quantity]"
                           value="{{ old("variations.$index.stock_quantity", $variation->stock_quantity) }}"
                           min="0"
                           required
                           class="w-full rounded-lg border-gray-300">
                </div>

                <button type="button"
                        class="remove-variation text-sm font-semibold text-red-500 hover:text-red-700 md:col-span-4">
                    Remove Variation
                </button>

            </div>
        @endforeach

    </div>

    <button type="button"
            id="add-variation"
            class="mt-5 rounded-lg border border-pink-300 px-5 py-2 text-sm font-semibold text-pink-600 hover:bg-pink-50">
        + Add Another Variation
    </button>
</section>

            <section class="rounded-xl border border-pink-100 bg-white p-6 shadow-sm">
                <h3 class="mb-2 text-lg font-semibold">Product Variations</h3>
                <p class="mb-5 text-sm text-gray-500">
                    Update sizes, colors, and stock quantities.
                </p>

                <div>
    <label class="mb-2 block text-sm font-medium">Color Name</label>

    <input type="text"
           name="variations[{{ $index }}][color]"
           value="{{ old("variations.$index.color", $variation->color) }}"
           required
           placeholder="Baby Pink"
           class="w-full rounded-lg border-gray-300">
</div>

<div>
    <label class="mb-2 block text-sm font-medium">Color Shade</label>

    <div class="flex items-center gap-3">
        <input type="color"
               name="variations[{{ $index }}][color_code]"
               value="{{ old("variations.$index.color_code", $variation->color_code ?? '#F4C2D0') }}"
               required
               class="h-11 w-16 cursor-pointer rounded-lg border border-gray-300 p-1">

        <span class="text-sm text-gray-500">
            Select the actual shade
        </span>
    </div>
</div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Color</label>
                                <input type="text"
                                       name="variations[{{ $index }}][color]"
                                       value="{{ old("variations.$index.color", $variation->color) }}"
                                       required
                                       class="w-full rounded-lg border-gray-300">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Stock Quantity</label>
                                <input type="number"
                                       name="variations[{{ $index }}][stock_quantity]"
                                       value="{{ old("variations.$index.stock_quantity", $variation->stock_quantity) }}"
                                       min="0" required
                                       class="w-full rounded-lg border-gray-300">
                            </div>

                            <button type="button"
                                    class="remove-variation text-sm font-semibold text-red-500 hover:text-red-700 md:col-span-3">
                                Remove Variation
                            </button>

                        </div>
                </div>

                <button type="button" id="add-variation"
                        class="mt-5 rounded-lg border border-pink-300 px-5 py-2 text-sm font-semibold text-pink-600 hover:bg-pink-50">
                    + Add Another Variation
                </button>
            </section>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                        class="rounded-lg bg-[#F6B7C8] px-6 py-3 font-semibold text-[#333333] hover:bg-[#E9A4B8]">
                    Save Changes
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 font-semibold hover:bg-gray-50">
                    Cancel
                </a>
            </div>

        </form>

        <p class="mt-10 text-center text-xs text-gray-400">
            Elite Styles © {{ date('Y') }} — Admin Management System
        </p>

    </main>
</div>

<script>
    
let variationIndex = {{ $product->variations->count() }};

document.getElementById('add-variation').addEventListener('click', function () {
    const container = document.getElementById('variation-container');
    const newRow = document.createElement('div');

    newRow.className = 'variation-row grid gap-4 rounded-lg bg-[#FFF9FB] p-4 md:grid-cols-4';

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
                class="remove-variation text-sm font-semibold text-red-500 hover:text-red-700 md:col-span-4">
            Remove Variation
        </button>
    `;

    container.appendChild(newRow);
    variationIndex++;
});

document.getElementById('variation-container').addEventListener('click', function (event) {
    if (event.target.classList.contains('remove-variation')) {
        const rows = document.querySelectorAll('.variation-row');

        if (rows.length > 1) {
            event.target.closest('.variation-row').remove();
        } else {
            alert('A product must have at least one variation.');
        }
    }
});


    document.getElementById('variation-container').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-variation')) {
            const rows = document.querySelectorAll('.variation-row');

            if (rows.length > 1) {
                event.target.closest('.variation-row').remove();
            } else {
                alert('A product must have at least one variation.');
            }
        }
    });
</script>

</body>
</html>
