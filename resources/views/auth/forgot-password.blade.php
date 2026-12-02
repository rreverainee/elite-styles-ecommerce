<x-guest-layout>

    <!-- FORGOT PASSWORD ICON -->
    <div class="elite-recovery-icon">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.6"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="5" y="10" width="14" height="11" rx="2"/>

            <path d="M8 10V7a4 4 0 0 1 8 0"/>

            <circle cx="12" cy="15" r="1"/>

            <path d="M12 16v2"/>

        </svg>

    </div>

    <!-- FORGOT PASSWORD HEADING -->
    <div class="elite-login-heading">

        <span class="elite-login-eyebrow">
            ACCOUNT RECOVERY
        </span>

        <h2>Forgot your password?</h2>

        <p>
            No worries! Enter the email address associated
            with your Elite Styles account and we'll send
            you a password reset link.
        </p>

    </div>

    <!-- SESSION STATUS -->
    <x-auth-session-status
        class="elite-recovery-status"
        :status="session('status')" />

    <!-- RECOVERY FORM -->
    <form method="POST"
          action="{{ route('password.email') }}"
          class="elite-login-form">

        @csrf

        <!-- EMAIL ADDRESS -->
        <div class="elite-login-field">

            <label for="email">
                Email Address
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your registered email"
                   autocomplete="email"
                   required
                   autofocus>

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <!-- SEND RESET LINK -->
        <button type="submit"
                class="elite-login-submit">

            <span>Send Reset Link</span>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <rect x="3" y="5" width="18" height="14" rx="2"/>

                <path d="m3 7 9 6 9-6"/>

            </svg>

        </button>

    </form>

    <!-- BACK TO LOGIN -->
    <div class="elite-login-divider">

        <span></span>

        <p>REMEMBER YOUR PASSWORD?</p>

        <span></span>

    </div>

    <a href="{{ route('login') }}"
       class="elite-register-link">

        &larr; Back to Sign In

    </a>

    <!-- RECOVERY INFORMATION -->
    <div class="elite-recovery-notice">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.6"
             stroke-linecap="round"
             stroke-linejoin="round">

            <circle cx="12" cy="12" r="9"/>

            <path d="M12 11v5M12 8h.01"/>

        </svg>

        <p>
            If you don't receive an email, check your spam
            or junk folder and make sure you entered the
            correct email address.
        </p>

    </div>

</x-guest-layout>