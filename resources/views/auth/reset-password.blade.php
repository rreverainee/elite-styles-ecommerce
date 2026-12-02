<x-guest-layout>

    <!-- RESET PASSWORD ICON -->
    <div class="elite-recovery-icon">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.6"
             stroke-linecap="round"
             stroke-linejoin="round">

            <circle cx="8" cy="15" r="4"/>

            <path d="m11 12 9-9M16 7l3 3M19 4l2 2"/>

        </svg>

    </div>

    <!-- RESET PASSWORD HEADING -->
    <div class="elite-login-heading">

        <span class="elite-login-eyebrow">
            A FRESH START
        </span>

        <h2>Reset your password.</h2>

        <p>
            Create a new secure password to regain access
            to your Elite Styles account.
        </p>

    </div>

    <!-- RESET PASSWORD FORM -->
    <form method="POST"
          action="{{ route('password.store') }}"
          class="elite-login-form">

        @csrf

        <!-- PASSWORD RESET TOKEN -->
        <input type="hidden"
               name="token"
               value="{{ $request->route('token') }}">

        <!-- EMAIL ADDRESS -->
        <div class="elite-login-field">

            <label for="email">
                Email Address
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
                   placeholder="Enter your email address"
                   autocomplete="username"
                   required
                   autofocus>

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <!-- NEW PASSWORD -->
        <div class="elite-login-field">

            <label for="password">
                New Password
            </label>

            <div class="elite-password-wrapper"
                 x-data="{ visible: false }">

                <input id="password"
                       :type="visible ? 'text' : 'password'"
                       type="password"
                       name="password"
                       placeholder="Enter your new password"
                       autocomplete="new-password"
                       required>

                <button type="button"
                        class="elite-password-toggle"
                        x-on:click="visible = !visible"
                        :aria-label="visible ? 'Hide password' : 'Show password'">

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
                Use at least 8 characters for your new password.
            </p>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <!-- CONFIRM NEW PASSWORD -->
        <div class="elite-login-field">

            <label for="password_confirmation">
                Confirm New Password
            </label>

            <div class="elite-password-wrapper"
                 x-data="{ visible: false }">

                <input id="password_confirmation"
                       :type="visible ? 'text' : 'password'"
                       type="password"
                       name="password_confirmation"
                       placeholder="Re-enter your new password"
                       autocomplete="new-password"
                       required>

                <button type="button"
                        class="elite-password-toggle"
                        x-on:click="visible = !visible"
                        :aria-label="visible ? 'Hide password confirmation' : 'Show password confirmation'">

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

        <!-- RESET PASSWORD BUTTON -->
        <button type="submit"
                class="elite-login-submit">

            <span>Reset Password</span>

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

    <!-- BACK TO LOGIN -->
    <div class="elite-login-divider">

        <span></span>

        <p>BACK TO YOUR ACCOUNT</p>

        <span></span>

    </div>

    <a href="{{ route('login') }}"
       class="elite-register-link">

        &larr; Back to Sign In

    </a>

    <!-- SECURITY NOTE -->
    <div class="elite-login-security">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.6"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="5" y="10" width="14" height="11" rx="2"/>

            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

        </svg>

        <span>
            Keep your password private and secure.
        </span>

    </div>

</x-guest-layout>