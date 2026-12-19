<?php

namespace Tests\Feature\Auth;

use App\Mail\LoginCodeMail;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertInertia(fn(Assert $page) => $page->component('auth/Login'));
    }

    public function test_valid_credentials_send_2fa_code_and_redirect_to_verification_screen(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => true,
        ]);

        $response->assertRedirect('/verify-code');
        $this->assertGuest();
        $this->assertEquals($user->id, session('2fa:user_id'));
        $this->assertTrue(Cache::has("login_code:{$user->id}"));

        Mail::assertSent(LoginCodeMail::class, fn(LoginCodeMail $mail) => $mail->hasTo($user->email));
    }

    public function test_user_can_complete_login_with_valid_2fa_code(): void
    {
        $user = User::factory()->create();
        Cache::put("login_code:{$user->id}", '123456', now()->addMinutes(10));

        $response = $this->withSession([
            '2fa:user_id' => $user->id,
            '2fa:remember' => false,
        ])->post('/verify-code', [
            'code' => '123456',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertFalse(Cache::has("login_code:{$user->id}"));
    }

    public function test_user_cannot_login_with_invalid_2fa_code(): void
    {
        $user = User::factory()->create();
        Cache::put("login_code:{$user->id}", '123456', now()->addMinutes(10));

        $response = $this->withSession([
            '2fa:user_id' => $user->id,
        ])->post('/verify-code', [
            'code' => '000000',
        ]);

        $response->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_2fa_code_resend_is_rate_limited_to_once_per_60_seconds(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->withSession(['2fa:user_id' => $user->id])
            ->post('/verify-code/resend')
            ->assertRedirect();

        Mail::assertSentCount(1);

        $this->withSession(['2fa:user_id' => $user->id])
            ->post('/verify-code/resend')
            ->assertSessionHasErrors('code');

        Mail::assertSentCount(1);
    }

    public function test_login_is_locked_out_after_5_failed_password_attempts(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('correct-password'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'correct-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_users_can_request_password_reset_link_and_reset_password(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ]);

            $response->assertRedirect('/login');

            return Hash::check('NewPassword123!', $user->fresh()->password);
        });
    }
}
