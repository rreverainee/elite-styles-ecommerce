<x-guest-layout>

    <!-- SECURITY ICON -->
    <div class="elite-recovery-icon">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>

            <path d="m9 12 2 2 4-4"/>

        </svg>

    </div>

    <!-- CONFIRM PASSWORD HEADING -->
    <div class="elite-login-heading">

        <span class="elite-login-eyebrow">
            ACCOUNT SECURITY
        </span>

        <h2>Confirm your password.</h2>

        <p>
            To protect your account, please confirm your
            current password before continuing.
        </p>

    </div>

    <!-- PASSWORD CONFIRMATION FORM -->
    <form method="POST"
          action="{{ route('password.confirm') }}"
          class="elite-login-form">

        @csrf

        <!-- CURRENT PASSWORD -->
        <div class="elite-login-field">

            <label for="password">
                Current Password
            </label>

            <div class="elite-password-wrapper"
                 x-data="{ visible: false }">

                <input id="password"
                       :type="visible ? 'text' : 'password'"
                       type="password"
                       name="password"
                       placeholder="Enter your current password"
                       autocomplete="current-password"
                       required
                       autofocus>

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

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <!-- CONFIRM BUTTON -->
        <button type="submit"
                class="elite-login-submit">

            <span>Confirm Password</span>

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

    <!-- BACK TO PROFILE -->
    <div class="elite-login-divider">

        <span></span>

        <p>RETURN TO YOUR ACCOUNT</p>

        <span></span>

    </div>

    <a href="{{ route('profile.edit') }}"
       class="elite-register-link">

        &larr; Back to My Profile

    </a>

    <!-- SECURITY NOTICE -->
    <div class="elite-recovery-notice">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.6"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="5" y="10" width="14" height="11" rx="2"/>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

        </svg>

        <p>
            Password confirmation helps prevent unauthorized
            changes to your account.
        </p>

    </div>

</x-guest-layout>