<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>My Account | Elite Styles</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

</head>

<body class="elite-auth-body">

    <main class="elite-auth-layout">

        <!-- BRAND SECTION -->
        <section class="elite-auth-brand-panel">

            <div class="elite-auth-decoration elite-auth-circle-one"></div>

            <div class="elite-auth-decoration elite-auth-circle-two"></div>

            <a href="{{ route('home') }}"
               class="elite-auth-logo">

                elite<span>styles.</span>

            </a>

            <div class="elite-auth-brand-content">

                <span class="elite-auth-eyebrow">

                    STYLE WITHOUT BOUNDARIES

                </span>

                <h1>

                    Your style.<br>
                    Your rules.<br>
                    <em>Your Elite.</em>

                </h1>

                <p>
                    Discover everyday essentials and statement pieces
                    that celebrate your individuality.
                </p>

                <div class="elite-auth-tags">

                    <span>EVERYDAY ESSENTIALS</span>

                    <span>MODERN STYLE</span>

                    <span>MADE FOR YOU</span>

                </div>

            </div>

            <div class="elite-auth-brand-footer">

                <span>THE ELITE STYLES EXPERIENCE</span>

                <span>Est. {{ date('Y') }}</span>

            </div>

        </section>


        <!-- AUTHENTICATION SECTION -->
        <section class="elite-auth-form-panel">

            <div class="elite-auth-topbar">

                <a href="{{ route('home') }}"
                   class="elite-auth-back">

                    &larr; Back to Store

                </a>

                <span>ELITE STYLES / ACCOUNT</span>

            </div>

            <div class="elite-auth-form-container">

                <a href="{{ route('home') }}"
                   class="elite-auth-mobile-logo">

                    elite<span>styles.</span>

                </a>

                <div class="elite-auth-form-card">

                    {{ $slot }}

                </div>

            </div>

            <footer class="elite-auth-footer">

                <p>
                    &copy; {{ date('Y') }} Elite Styles.
                    All rights reserved.
                </p>

            </footer>

        </section>

    </main>

    @stack('scripts')

</body>

</html>