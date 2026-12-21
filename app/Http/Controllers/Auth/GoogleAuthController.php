<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserOAuthAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('register')
                ->withErrors([
                    'google' => 'Google authentication failed. Please try again.',
                ]);
        }

        $email = $googleUser->getEmail();
        $googleData = $googleUser->getRaw();

        $emailVerified = (bool) (
            $googleData['email_verified']
            ?? $googleData['verified_email']
            ?? false
        );

        if (!$email || !$emailVerified) {
            return redirect()
                ->route('register')
                ->withErrors([
                    'google' => 'Google did not provide a verified email address.',
                ]);
        }

        // Check whether this Google account is already linked.
        $oauthAccount = UserOAuthAccount::where('provider', 'google')
            ->where('provider_user_id', $googleUser->getId())
            ->first();

        if ($oauthAccount) {
            Auth::login($oauthAccount->user);

            return redirect()->intended('/');
        }

        // Never silently link Google to an existing account by email.
        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            return redirect()
                ->route('register')
                ->withErrors([
                    'google' => 'An account with this email already exists. Please sign in to your existing account before linking Google.',
                ]);
        }

        // Create the user, profile, wallet and OAuth identity together.
        $user = DB::transaction(function () use ($googleUser, $email) {
            $user = User::create([
                'name' => $googleUser->getName() ?: explode('@', $email)[0],
                'email' => $email,
                'password' => null,
            ]);

            $user->email_verified_at = now();
            $user->save();

            $user->profile()->create();
            $user->wallet()->create();

            $user->oauthAccounts()->create([
                'provider' => 'google',
                'provider_user_id' => $googleUser->getId(),
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()->intended('/');
    }
}