<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\NewLoginNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_redirect_route_redirects_to_google(): void
    {
        Socialite::fake('google');

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_new_user_can_register_with_google(): void
    {
        Notification::fake();
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-123',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame('google-123', $user->google_id);
        $this->assertNull($user->password);
        $this->assertNotNull($user->email_verified_at);

        $this->assertSame(1, $user->wallets()->count());
        $this->assertSame('Tunai', $user->wallets()->first()->name);
        $this->assertSame(12, $user->categories()->count());
        $this->assertSame(8, $user->categories()->where('type', 'expense')->count());
        $this->assertSame(4, $user->categories()->where('type', 'income')->count());

        Notification::assertSentTo($user, NewLoginNotification::class);
    }

    public function test_existing_google_user_can_login(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'budi@example.com',
            'google_id' => 'google-123',
            'password' => null,
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-123',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, User::count());

        Notification::assertSentTo($user, NewLoginNotification::class);
    }

    public function test_existing_email_is_linked_to_google_on_first_login(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'budi@example.com',
            'google_id' => null,
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-123',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-123', $user->fresh()->google_id);

        Notification::assertSentTo($user, NewLoginNotification::class);
    }

    public function test_google_email_linked_to_another_google_account_is_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'budi@example.com',
            'google_id' => 'google-lain',
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-123',
            'email' => 'budi@example.com',
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertSame('google-lain', $user->fresh()->google_id);
    }

    public function test_google_login_fails_when_email_is_missing(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-123',
            'email' => null,
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_google_login_handles_provider_errors(): void
    {
        Socialite::fake('google', function () {
            throw new InvalidStateException('State tidak cocok.');
        });

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
    }
}
