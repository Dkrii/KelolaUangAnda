<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewLoginNotification;
use App\Services\OnboardingService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function __construct(private OnboardingService $onboarding) {}

    /**
     * Redirect the user to Google's authentication page.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback from Google and authenticate the user.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Proses masuk dengan Google dibatalkan atau gagal. Silakan coba lagi.']);
        }

        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $googleId = (string) $googleUser->getId();

        if ($email === '' || $googleId === '') {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Google tidak mengirimkan email yang diperlukan. Silakan coba akun Google lain.']);
        }

        $user = User::where('google_id', $googleId)->first();

        if ($user === null) {
            $user = User::where('email', $email)->first();

            if ($user !== null && $user->google_id !== null && $user->google_id !== $googleId) {
                return redirect()
                    ->route('login')
                    ->withErrors(['google' => 'Email Google ini sudah terhubung ke akun lain. Silakan masuk dengan akun Google yang sesuai.']);
            }

            if ($user === null) {
                $user = DB::transaction(function () use ($email, $googleId, $googleUser) {
                    $user = new User;

                    $user->forceFill([
                        'name' => trim((string) $googleUser->getName()) ?: Str::before($email, '@'),
                        'email' => $email,
                        'google_id' => $googleId,
                        'email_verified_at' => now(),
                        'password' => null,
                    ])->save();

                    $this->onboarding->initialize($user);

                    return $user;
                });

                event(new Registered($user));
            } else {
                $user->forceFill([
                    'google_id' => $googleId,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            }
        }

        Auth::login($user);

        $request->session()->regenerate();

        try {
            $user->notify(new NewLoginNotification(
                ipAddress: $request->ip() ?? 'Tidak diketahui',
                userAgent: $request->userAgent(),
                method: 'Google',
            ));
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()->intended(route('dashboard'));
    }
}
