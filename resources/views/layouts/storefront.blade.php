<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Style Without Boundaries') | Elite Styles</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

</head>

<body class="storefront-body">

    <!-- ANNOUNCEMENT BAR -->
    <div class="store-announcement">

        STYLE WITHOUT BOUNDARIES
        <span>•</span>
        EXPRESS YOUR EVERYDAY STYLE

    </div>

    <!-- CUSTOMER NAVIGATION -->
    <header class="store-header">

        <div class="store-container store-navigation">

            <!-- BRAND -->
            <a href="{{ url('/') }}" class="store-brand">

                elite<span>styles.</span>

            </a>

            <!-- MOBILE MENU BUTTON -->
            <button type="button"
                id="mobile-menu-button"
                class="store-mobile-toggle"
                aria-label="Toggle navigation"
                aria-controls="store-menu"
                aria-expanded="false">

                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round">

                    <path d="M3 6h18M3 12h18M3 18h18" />

                </svg>

            </button>

            <!-- NAVIGATION LINKS -->
            <nav id="store-menu" class="store-menu">

                <a href="{{ url('/') }}"
                    class="store-nav-link {{ request()->is('/') ? 'active' : '' }}">

                    Home

                </a>

                @if (Route::has('shop.index'))

                <a href="{{ route('shop.index') }}"
                    class="store-nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}">

                    Shop

                </a>

                @else

                <span class="store-nav-link unavailable"
                    title="Coming soon">

                    Shop

                </span>

                @endif

                <a href="{{ url('/') }}#collections"
                    class="store-nav-link">

                    Collections

                </a>

            </nav>

            <!-- CUSTOMER ACTIONS -->
            <div class="store-actions">

                <!-- SEARCH -->
                @if (Route::has('shop.index'))

                <a href="{{ route('shop.index') }}"
                    class="store-icon-button"
                    aria-label="Search products">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round">

                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />

                    </svg>

                </a>

                @else

                <span class="store-icon-button unavailable"
                    title="Search coming soon">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round">

                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />

                    </svg>

                </span>

                @endif

                <!-- CUSTOMER ACCOUNT -->
                @auth

                <details class="store-account">

                    <summary class="store-icon-button"
                        aria-label="Account menu">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round">

                            <circle cx="12" cy="7" r="4" />
                            <path d="M4 21v-2a8 8 0 0 1 16 0v2" />

                        </svg>

                    </summary>

                    <div class="store-account-menu">

                        <p class="store-account-name">

                            {{ auth()->user()->name }}

                        </p>

                        @if (auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}">

                            Admin Dashboard

                        </a>

                        @endif

                        <a href="{{ route('profile.edit') }}">

                            My Profile

                        </a>
                        <a href="{{ route('orders.index') }}">My Orders</a>

                        <form method="POST"
                            action="{{ route('logout') }}">

                            @csrf

                            <button type="submit">

                                Logout

                            </button>

                        </form>

                    </div>

                </details>

                @else

                <div class="store-guest-actions">
                    <a href="{{ route('login') }}" class="store-guest-login">Log In</a>
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="store-guest-register">Create Account</a>
                    @endif
                </div>

                @endauth

                <!-- SHOPPING BAG -->
                @if (Route::has('cart.index'))

                <a href="{{ route('cart.index') }}"
                    class="store-icon-button store-cart"
                    aria-label="Shopping bag">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linejoin="round">

                        <path d="M5 8h14l1 13H4L5 8Z" />
                        <path d="M9 9V6a3 3 0 0 1 6 0v3" />

                    </svg>

                    <span id="cart-count"
                        class="store-cart-count">0</span>

                </a>

                @else

                <span class="store-icon-button store-cart unavailable"
                    title="Shopping bag coming soon">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linejoin="round">

                        <path d="M5 8h14l1 13H4L5 8Z" />
                        <path d="M9 9V6a3 3 0 0 1 6 0v3" />

                    </svg>

                    <span id="cart-count"
                        class="store-cart-count">0</span>

                </span>

                @endif

            </div>

        </div>

    </header>

    <!-- PAGE CONTENT -->
    <main class="store-main">

        @yield('content')

    </main>

    <!-- CUSTOMER FOOTER -->
    <footer class="store-footer">

        <div class="store-container">

            <div class="store-footer-grid">

                <!-- BRAND INFORMATION -->
                <div>

                    <a href="{{ url('/') }}"
                        class="store-brand store-footer-brand">

                        elite<span>styles.</span>

                    </a>

                    <p class="store-footer-tagline">

                        Style Without Boundaries.

                    </p>

                    <p class="store-footer-description">

                        Effortless essentials. Expressive styles.
                        Fashion that feels like you.

                    </p>

                </div>

                <!-- EXPLORE -->
                <div>

                    <h3 class="store-footer-title">

                        Explore

                    </h3>

                    <a href="{{ url('/') }}">Home</a>

                    @if (Route::has('shop.index'))

                    <a href="{{ route('shop.index') }}">Shop</a>

                    @endif

                    <a href="{{ url('/') }}#collections">

                        Collections

                    </a>

                </div>

                <!-- CUSTOMER ACCOUNT -->
                <div>

                    <h3 class="store-footer-title">

                        Your Account

                    </h3>

                    @auth

                    <a href="{{ route('profile.edit') }}">

                        My Profile

                    </a>
                    <a href="{{ route('orders.index') }}">My Orders</a>

                    <a href="{{ route('cart.index') }}">Shopping Cart</a>

                    @else

                    <a href="{{ route('login') }}">

                        Log In

                    </a>

                    @if (Route::has('register'))

                    <a href="{{ route('register') }}">

                        Create Account

                    </a>

                    @endif

                    @endauth

                </div>

            </div>

            <div class="store-footer-bottom">

                <p>

                    © {{ date('Y') }} Elite Styles.
                    All rights reserved.

                </p>

                <p>Designed for everyday expression.</p>

            </div>

        </div>

    </footer>

    <!-- MOBILE NAVIGATION SCRIPT -->
    <script>
        const mobileMenuButton =
            document.getElementById('mobile-menu-button');

        const storeMenu =
            document.getElementById('store-menu');

        mobileMenuButton.addEventListener('click', function() {

            const isOpen = storeMenu.classList.toggle('is-open');

            mobileMenuButton.setAttribute(
                'aria-expanded',
                String(isOpen)
            );

        });

        storeMenu.querySelectorAll('a').forEach(link => {

            link.addEventListener('click', function() {

                storeMenu.classList.remove('is-open');

                mobileMenuButton.setAttribute(
                    'aria-expanded',
                    'false'
                );

            });

        });
    </script>


    @auth

    <script>
        document.addEventListener('DOMContentLoaded', async function() {

            try {

                const response = await fetch("{{ route('cart.count') }}", {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) return;

                const data = await response.json();

                const cartCount = document.getElementById('cart-count');

                if (cartCount) {
                    cartCount.textContent = data.cart_count;
                }

            } catch (error) {

                console.error('Unable to retrieve cart count.', error);

            }

        });
    </script>

    @endauth
    @stack('scripts')

</body>

</html>