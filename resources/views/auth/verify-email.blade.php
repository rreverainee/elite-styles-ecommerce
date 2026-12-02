<x-guest-layout>

    <!-- VERIFICATION ICON -->
    <div class="elite-recovery-icon">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="3" y="5" width="18" height="14" rx="2"/>
            <path d="m3 7 9 6 9-6"/>

        </svg>

    </div>

    <!-- VERIFICATION HEADING -->
    <div class="elite-login-heading">

        <span class="elite-login-eyebrow">
            ONE LAST STEP
        </span>

        <h2>Verify your email.</h2>

        <p>
            Welcome to Elite Styles! Please verify your email
            address by clicking the verification link sent
            to your inbox.
        </p>

    </div>

    <!-- EMAIL ADDRESS -->
    <div class="elite-verification-email">

        <span>YOUR REGISTERED EMAIL</span>

        <strong>{{ auth()->user()->email }}</strong>

    </div>

    <!-- SUCCESS MESSAGE -->
    @if (session('status') === 'verification-link-sent')

        <div class="elite-recovery-status" role="status">

            A new verification link has been sent to
            your registered email address.

        </div>

    @endif

    <!-- VALIDATION ERRORS -->
    @if ($errors->any())

        <div class="cart-alert cart-alert-error">

            @foreach ($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif

    <!-- RESEND VERIFICATION EMAIL -->
    <form method="POST"
          action="{{ route('verification.send') }}"
          class="elite-login-form">

        @csrf

        <button type="submit"
                class="elite-login-submit">

            <span>Resend Verification Email</span>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M20 11a8 8 0 1 0-2 6"/>
                <path d="M20 4v7h-7"/>

            </svg>

        </button>

    </form>

    <!-- VERIFICATION NOTICE -->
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
            Can't find the verification email?
            Check your spam or junk folder, or request
            a new verification link.
        </p>

    </div>

    <!-- LOGOUT -->
    <div class="elite-login-divider">

        <span></span>

        <p>RETURN TO YOUR ACCOUNT LATER</p>

        <span></span>

    </div>

    <form method="POST"
          action="{{ route('logout') }}">

        @csrf

        <button type="submit"
                class="elite-auth-secondary-button">

            Log Out

        </button>

    </form>

</x-guest-layout>