@extends('layouts.storefront')

@section('title', 'My Profile')

@section('content')

<section class="shop-banner">

    <div class="store-container">

        <span class="store-eyebrow">
            YOUR PERSONAL SPACE
        </span>

        <h1>My Profile</h1>

        <p>Manage your personal information and account settings.</p>

    </div>

</section>

<section class="customer-profile-section">

    <div class="store-container">

        <div class="customer-profile-layout">

            <!-- PROFILE SIDEBAR -->
            <aside class="customer-profile-sidebar">

                <div class="customer-profile-overview">

                    <div class="customer-profile-avatar">

                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <h2>{{ auth()->user()->name }}</h2>

                    <p>{{ auth()->user()->email }}</p>

                    <span class="customer-profile-member">

                        Member since
                        {{ auth()->user()->created_at->format('F Y') }}

                    </span>

                </div>

                <nav class="customer-profile-nav">

                    <a href="{{ route('profile.edit') }}"
                       class="customer-profile-nav-link active">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                        </svg>

                        My Profile

                    </a>

                    <a href="#shipping-address"
                       class="customer-profile-nav-link">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>

                        </svg>

                        Shipping Address

                    </a>

                    <a href="{{ route('orders.index') }}"
                       class="customer-profile-nav-link">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <path d="M5 8h14l1 13H4L5 8Z"/>
                            <path d="M9 9V6a3 3 0 0 1 6 0v3"/>

                        </svg>

                        My Orders

                    </a>

                    <a href="{{ route('cart.index') }}"
                       class="customer-profile-nav-link">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <path d="M3 3h2l3 13h11l2-9H6"/>
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="19" cy="21" r="1"/>

                        </svg>

                        Shopping Bag

                    </a>

                    <a href="{{ route('shop.index') }}"
                       class="customer-profile-nav-link">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <path d="M8 3 3 6l2 5 3-1v11h8V10l3 1 2-5-5-3"/>
                            <path d="M8 3a4 4 0 0 0 8 0"/>

                        </svg>

                        Continue Shopping

                    </a>

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                                class="customer-profile-nav-link customer-profile-logout">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <path d="M10 17l5-5-5-5M15 12H3"/>
                                <path d="M13 3h7a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-7"/>

                            </svg>

                            Log Out

                        </button>

                    </form>

                </nav>

            </aside>


            <!-- PROFILE CONTENT -->
            <div class="customer-profile-main">

                <!-- PERSONAL INFORMATION -->
                <div class="customer-profile-panel">

                    <div class="customer-profile-panel-header">

                        <span class="customer-profile-step">
                            01
                        </span>

                        <div>

                            <h2>Personal Information</h2>

                            <p>
                                Keep your account details up to date.
                            </p>

                        </div>

                    </div>

                    <div class="customer-profile-panel-body">

                        @include('profile.partials.update-profile-information-form')

                    </div>

                </div>


                <!-- DEFAULT SHIPPING ADDRESS -->
                <div class="customer-profile-panel"
                     id="shipping-address">

                    <div class="customer-profile-panel-header">

                        <span class="customer-profile-step">
                            02
                        </span>

                        <div>

                            <h2>Shipping Address</h2>

                            <p>
                                Manage your default shipping address
                                for a faster checkout experience.
                            </p>

                        </div>

                    </div>

                    <div class="customer-profile-panel-body">

                        @include('profile.partials.update-shipping-address-form')

                    </div>

                </div>


                <!-- UPDATE PASSWORD -->
                <div class="customer-profile-panel">

                    <div class="customer-profile-panel-header">

                        <span class="customer-profile-step">
                            03
                        </span>

                        <div>

                            <h2>Account Security</h2>

                            <p>
                                Protect your account with a secure password.
                            </p>

                        </div>

                    </div>

                    <div class="customer-profile-panel-body">

                        @include('profile.partials.update-password-form')

                    </div>

                </div>


                <!-- ACCOUNT MANAGEMENT -->
                <div class="customer-profile-panel">

                    <div class="customer-profile-panel-header">

                        <span class="customer-profile-step customer-profile-danger-step">
                            04
                        </span>

                        <div>

                            <h2>Account Management</h2>

                            <p>
                                Manage the availability of your account.
                            </p>

                        </div>

                    </div>

                    <div class="customer-profile-panel-body">

                        <div class="customer-profile-notice">

                            <h3>Account Deletion</h3>

                            <p>
                                Account deletion is currently unavailable
                                while we finalize the protection of customer
                                transactions and order records.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection