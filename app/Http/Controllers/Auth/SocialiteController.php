<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ApprovalPendingNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    /**
     * Redirect to Google OAuth.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Handle Google OAuth callback.
     */
    public function callback(): RedirectResponse
    {
        if (request()->has('error')) {
            return redirect()->route('login')->with('error', 'Login cancelled. Please try again.');
        }

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login failed. Please try again.');
        }

        $isNewUser = false;

        $user = User::updateOrCreate(
            [
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
            ],
            [
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'email_verified_at' => now(),
            ]
        );

        if ($user->wasRecentlyCreated) {
            $isNewUser = true;
        }

        if (! $user->is_approved) {
            if ($isNewUser) {
                $user->notify(new ApprovalPendingNotification);

                return redirect()->route('login')->with('error', 'Your account is pending approval. Please wait for the Office of Student Affairs to approve your account. A confirmation email has been sent to your Gmail.');
            }

            return redirect()->route('login')->with('error', 'Your account is pending approval. Please wait for the Office of Student Affairs to approve your account.');
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
