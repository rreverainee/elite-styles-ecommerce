<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | Elite Styles Admin</title>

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

            <span class="block px-4 py-3 text-gray-400">
                Inventory
            </span>

            <span class="block px-4 py-3 text-gray-400">
                Orders
            </span>

            <span class="block px-4 py-3 text-gray-400">
                Customers
            </span>

            <span class="block px-4 py-3 text-gray-400">
                Sales Reports
            </span>

        </nav>

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-12">
            @csrf

            <button type="submit"
                    class="w-full rounded-lg border border-white/30 px-4 py-3 text-left hover:bg-white/10">
                Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 md:p-10">

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h2 class="text-3xl font-bold">
                    Product Management
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Manage your Elite Styles clothing collection.
                </p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="rounded-lg bg-[#F6B7C8] px-5 py-3 font-semibold text-[#333333] hover:bg-[#E9A4B8]">
                + Add Product
            </a>

        </header>

        <!-- PRODUCT TABLE -->
        <section class="overflow-hidden rounded-xl border border-pink-100 bg-white shadow-sm">

            <div class="border-b border-pink-100 p-6">
                <h3 class="text-lg font-semibold">
                    All Products
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">

                    <thead class="bg-[#FBE8EE] text-[#333333]">
                        <tr>
                            <th class="p-4">Product</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($products as $product)
                            <tr>
                                <td class="p-4 font-medium">
                                    {{ $product->name }}
                                </td>

                                <td class="p-4">
                                    {{ $product->category->name ?? 'N/A' }}
                                </td>

                                <td class="p-4">
                                    ₱{{ number_format($product->price, 2) }}
                                </td>

                                <td class="p-4">
                                    @if ($product->is_active)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                            Active
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                
<td class="p-4">
    <div class="flex items-center gap-3">

        <a href="{{ route('admin.products.edit', $product->id) }}"
           class="rounded-lg bg-pink-100 px-3 py-2 text-xs font-semibold text-pink-700 hover:bg-pink-200">
            Edit
        </a>

        <form action="{{ route('admin.products.destroy', $product->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this product?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-200">
                Delete
            </button>

        </form>

    </div>
</td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="p-12 text-center text-gray-400">
                                    No products found. Start by adding your first product!
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </section>

        <div class="mt-6">
            {{ $products->links() }}
        </div>

        <p class="mt-10 text-center text-xs text-gray-400">
            Elite Styles © {{ date('Y') }} — Admin Management System
        </p>

    </main>

</div>

</body>
</html>
