<div class="profile-address-section">

    @if (session('status') === 'address-updated')
        <div class="profile-address-alert profile-address-success">
            Your default shipping address has been saved successfully.
        </div>
    @endif

    @if (session('status') === 'address-deleted')
        <div class="profile-address-alert profile-address-success">
            Your default shipping address has been removed.
        </div>
    @endif

    @if ($errors->shippingAddress->any())
        <div class="profile-address-alert profile-address-error">
            @foreach ($errors->shippingAddress->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($savedAddress)
        <div class="profile-address-status profile-address-saved">
            Default shipping address saved
        </div>
    @else
        <div class="profile-address-status profile-address-empty">
            No default shipping address yet
        </div>
    @endif

    <form method="POST"
          action="{{ route('profile.address.update') }}">

        @csrf
        @method('PATCH')

        <div class="profile-address-fields">

            <div class="profile-address-field">
                <label for="recipient_name">
                    Recipient Name *
                </label>

                <input type="text"
                       id="recipient_name"
                       name="recipient_name"
                       value="{{ old('recipient_name', $savedAddress?->recipient_name ?? $user->name) }}"
                       autocomplete="name"
                       maxlength="255"
                       required>
            </div>

            <div class="profile-address-field">
                <label for="phone">
                    Mobile Number *
                </label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $savedAddress?->phone) }}"
                       placeholder="09XXXXXXXXX"
                       autocomplete="tel"
                       maxlength="30"
                       required>
            </div>

            <div class="profile-address-field profile-address-full">
                <label for="address">
                    Street Address *
                </label>

                <input type="text"
                       id="address"
                       name="address"
                       value="{{ old('address', $savedAddress?->address) }}"
                       placeholder="House number, street, building"
                       autocomplete="street-address"
                       maxlength="255"
                       required>
            </div>

            <div class="profile-address-field">
                <label for="barangay">
                    Barangay *
                </label>

                <input type="text"
                       id="barangay"
                       name="barangay"
                       value="{{ old('barangay', $savedAddress?->barangay) }}"
                       maxlength="255"
                       required>
            </div>

            <div class="profile-address-field">
                <label for="city">
                    City / Municipality *
                </label>

                <input type="text"
                       id="city"
                       name="city"
                       value="{{ old('city', $savedAddress?->city) }}"
                       autocomplete="address-level2"
                       maxlength="255"
                       required>
            </div>

            <div class="profile-address-field">
                <label for="province">
                    Province *
                </label>

                <input type="text"
                       id="province"
                       name="province"
                       value="{{ old('province', $savedAddress?->province) }}"
                       autocomplete="address-level1"
                       maxlength="255"
                       required>
            </div>

            <div class="profile-address-field">
                <label for="postal_code">
                    Postal Code *
                </label>

                <input type="text"
                       id="postal_code"
                       name="postal_code"
                       value="{{ old('postal_code', $savedAddress?->postal_code) }}"
                       autocomplete="postal-code"
                       maxlength="10"
                       required>
            </div>

        </div>

        <div class="profile-address-actions">

            <button type="submit"
                    class="profile-address-save-btn">

                {{ $savedAddress ? 'Update Address' : 'Save Address' }}

            </button>

        </div>

    </form>

    @if ($savedAddress)

        <form method="POST"
              action="{{ route('profile.address.destroy') }}"
              class="profile-address-remove-form"
              onsubmit="return confirm('Are you sure you want to remove your default shipping address?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="profile-address-remove-btn">

                Remove Address

            </button>

        </form>

    @endif

    <div class="profile-address-note">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7">

            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5"/>
            <circle cx="12" cy="8" r="0.5"/>

        </svg>

        <p>
            Your saved address will automatically appear during
            checkout. Updating or removing this address will not
            affect your previous orders.
        </p>

    </div>

</div>