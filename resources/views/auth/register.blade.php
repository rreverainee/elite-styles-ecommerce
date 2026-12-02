<x-guest-layout>

    <!-- REGISTER HEADING -->
    <div class="elite-login-heading">

        <span class="elite-login-eyebrow">
            BECOME PART OF ELITE STYLES
        </span>

        <h2>Create your account.</h2>

        <p>
            Join our community and discover fashion
            that feels uniquely yours.
        </p>

    </div>

    <!-- REGISTER FORM -->
    <form method="POST"
          action="{{ route('register') }}"
          class="elite-login-form">

        @csrf

        <!-- FULL NAME -->
        <div class="elite-login-field">

            <label for="name">
                Full Name
            </label>

            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter your full name"
                   autocomplete="name"
                   required
                   autofocus>

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2" />

        </div>

        <!-- EMAIL ADDRESS -->
        <div class="elite-login-field">

            <label for="email">
                Email Address
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email address"
                   autocomplete="username"
                   required>

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <!-- PASSWORD -->
        <div class="elite-login-field">

            <label for="password">
                Password
            </label>

            <div class="elite-password-wrapper"
                 x-data="{ visible: false }">

                <input id="password"
                       :type="visible ? 'text' : 'password'"
                       type="password"
                       name="password"
                       placeholder="Create your password"
                       autocomplete="new-password"
                       required>

                <button type="button"
                        class="elite-password-toggle"
                        x-on:click="visible = !visible"
                        :aria-label="visible ? 'Hide password' : 'Show password'">

                    <!-- SHOW PASSWORD -->
                    <svg x-show="!visible"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>

                        <circle cx="12" cy="12" r="3"/>

                    </svg>

                    <!-- HIDE PASSWORD -->
                    <svg x-show="visible"
                         style="display: none;"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="m3 3 18 18"/>

                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>

                        <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-2 2.9"/>

                        <path d="M6.2 6.2C3.4 8.4 2 12 2 12s3.5 7 10 7a10 10 0 0 0 5.1-1.4"/>

                    </svg>

                </button>

            </div>

            <p class="elite-register-password-hint">
                Use at least 8 characters for your password.
            </p>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="elite-login-field">

            <label for="password_confirmation">
                Confirm Password
            </label>

            <div class="elite-password-wrapper"
                 x-data="{ visible: false }">

                <input id="password_confirmation"
                       :type="visible ? 'text' : 'password'"
                       type="password"
                       name="password_confirmation"
                       placeholder="Re-enter your password"
                       autocomplete="new-password"
                       required>

                <button type="button"
                        class="elite-password-toggle"
                        x-on:click="visible = !visible"
                        :aria-label="visible ? 'Hide password confirmation' : 'Show password confirmation'">

                    <!-- SHOW PASSWORD -->
                    <svg x-show="!visible"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>

                        <circle cx="12" cy="12" r="3"/>

                    </svg>

                    <!-- HIDE PASSWORD -->
                    <svg x-show="visible"
                         style="display: none;"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="m3 3 18 18"/>

                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>

                        <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-2 2.9"/>

                        <path d="M6.2 6.2C3.4 8.4 2 12 2 12s3.5 7 10 7a10 10 0 0 0 5.1-1.4"/>

                    </svg>

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2" />

        </div>

        <!-- REGISTER BUTTON -->
        <button type="submit"
                class="elite-login-submit">

            <span>Create Account</span>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M5 12h14M13 6l6 6-6 6"/>

            </svg>

        </button>

    </form>

    <!-- EXISTING ACCOUNT -->
    <div class="elite-login-divider">

        <span></span>

        <p>ALREADY PART OF ELITE STYLES?</p>

        <span></span>

    </div>

    <a href="{{ route('login') }}"
       class="elite-register-link">

        Sign In to Your Account

    </a>

    <!-- SECURITY NOTE -->
    <div class="elite-login-security">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.6"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="5"
                  y="10"
                  width="14"
                  height="11"
                  rx="2"/>

            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

        </svg>

        <span>
            Your account information is protected.
        </span>

    </div>

</x-guest-layout>