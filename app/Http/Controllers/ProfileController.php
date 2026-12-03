<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'savedAddress' => $request->user()
                ->defaultAddress()
                ->first(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(
        ProfileUpdateRequest $request
    ): RedirectResponse {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    /**
     * Save or update default shipping address.
     */
    public function updateAddress(
        Request $request
    ): RedirectResponse {
        $validated = $request->validateWithBag(
            'shippingAddress',
            [
                'recipient_name' => 'required|string|max:255',
                'phone' => 'required|string|max:30',
                'address' => 'required|string|max:255',
                'barangay' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'province' => 'required|string|max:255',
                'postal_code' => 'required|string|max:10',
            ]
        );

        DB::transaction(function () use ($request, $validated) {

            $user = User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $user->defaultAddress()->updateOrCreate(
                [],
                $validated
            );

        }, 5);

        return Redirect::to(
            route('profile.edit') . '#shipping-address'
        )->with('status', 'address-updated');
    }

    /**
     * Remove the default shipping address.
     */
    public function destroyAddress(
        Request $request
    ): RedirectResponse {
        DB::transaction(function () use ($request) {

            $user = User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $user->defaultAddress()->delete();

        }, 5);

        return Redirect::to(
            route('profile.edit') . '#shipping-address'
        )->with('status', 'address-deleted');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(
        Request $request
    ): RedirectResponse {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}