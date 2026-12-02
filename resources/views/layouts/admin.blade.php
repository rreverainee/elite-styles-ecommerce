<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | Elite Styles</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

</head>

<body class="admin-body">

    <!-- FIXED SIDEBAR -->
    <aside class="admin-sidebar">

        <!-- BRAND -->
        <div class="admin-brand">
            elite<span>styles.</span>
        </div>

        <p class="admin-brand-caption">
            STYLE WITHOUT BOUNDARIES
        </p>

        <p class="admin-nav-label">
            WORKSPACE
        </p>

        <!-- NAVIGATION -->
        <nav class="admin-nav">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>

                Dashboard

            </a>

            <!-- PRODUCTS -->
            <a href="{{ route('admin.products.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 3 3 6l2 5 3-1v11h8V10l3 1 2-5-5-3"/>
                    <path d="M8 3a4 4 0 0 0 8 0"/>
                </svg>

                Products

            </a>

            <!-- INVENTORY -->
            <a href="{{ route('admin.inventory.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3 9 5v8l-9 5-9-5V8l9-5Z"/>
                    <path d="m3 8 9 5 9-5M12 13v8M7.5 5.5l9 5"/>
                </svg>

                Inventory

            </a>

            <!-- ORDERS -->
            <span class="admin-nav-link disabled"
                  aria-disabled="true"
                  title="Coming soon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 8h14l1 13H4L5 8Z"/>
                    <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
                </svg>

                Orders

            </span>

            <!-- CUSTOMERS -->
            <span class="admin-nav-link disabled"
                  aria-disabled="true"
                  title="Coming soon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-3a7 7 0 0 1 14 0v3"/>
                    <path d="M17 4a4 4 0 0 1 0 8M18 15a5 5 0 0 1 4 5"/>
                </svg>

                Customers

            </span>

            <!-- SALES REPORTS -->
            <span class="admin-nav-link disabled"
                  aria-disabled="true"
                  title="Coming soon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18M8 16v-5M13 16V7M18 16V4"/>
                </svg>

                Sales Reports

            </span>

        </nav>

        <!-- LOGOUT -->
        <div class="admin-sidebar-bottom">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit" class="admin-logout">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 17l5-5-5-5M15 12H3"/>
                        <path d="M13 3h7a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-7"/>
                    </svg>

                    Logout

                </button>

            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        @yield('content')

        <footer class="admin-footer">

            Elite Styles © {{ date('Y') }} — Admin Management System

        </footer>

    </main>

    @stack('scripts')

</body>
</html>
