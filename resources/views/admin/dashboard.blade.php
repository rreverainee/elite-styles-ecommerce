
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>VAEL | Admin Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #F9F6F1;
            color: #333333;
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body>

<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    <aside class="w-full bg-[#333333] p-7 text-white md:w-64">

        <h1 class="text-3xl font-light tracking-[0.25em]">
            VAEL
        </h1>

        <p class="mt-2 text-xs tracking-widest text-[#C6B2A0]">
            ADMIN PANEL
        </p>

        <div class="my-8 border-t border-white/20"></div>

        <nav class="space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="block rounded-lg bg-[#9B8572] px-4 py-3">
                Dashboard
            </a>

            <span class="block px-4 py-3 text-gray-400">
                Products
            </span>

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

    <!-- MAIN DASHBOARD -->
    <main class="flex-1 p-6 md:p-10">

        <!-- HEADER -->
        <div class="mb-10 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h2 class="brand-font text-3xl">
                    Dashboard Overview
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Welcome back, {{ auth()->user()->name }}!
                </p>
            </div>

            <div class="rounded-full bg-white px-5 py-3 text-sm shadow-sm">
                Administrator
            </div>

        </div>

        <!-- STATISTICS -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-gray-500">
                    Total Products
                </p>
                <h3 class="mt-3 text-3xl font-semibold">0</h3>
                <p class="mt-2 text-xs text-gray-400">
                    Available products
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-gray-500">
                    Total Orders
                </p>
                <h3 class="mt-3 text-3xl font-semibold">0</h3>
                <p class="mt-2 text-xs text-gray-400">
                    Customer orders
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-gray-500">
                    Total Customers
                </p>
                <h3 class="mt-3 text-3xl font-semibold">0</h3>
                <p class="mt-2 text-xs text-gray-400">
                    Placeholder statistic
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-gray-500">
                    Total Sales
                </p>
                <h3 class="mt-3 text-3xl font-semibold">
                    ₱0.00
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Completed sales
                </p>
            </div>

        </div>

        <!-- RECENT ORDERS -->
        <div class="mt-10 rounded-xl bg-white p-6 shadow-sm">

            <h3 class="brand-font mb-6 text-xl">
                Recent Orders
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px] text-left text-sm">

                    <thead class="border-b bg-[#F9F6F1]">
                        <tr>
                            <th class="p-4">Order ID</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="4"
                                class="p-10 text-center text-gray-400">
                                No orders yet.
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

        <p class="mt-10 text-center text-xs text-gray-400">
            VAEL © {{ date('Y') }} — Style Without Boundaries.
        </p>

    </main>

</div>

</body>
</html>
