<?php

namespace Tests\Feature;

use App\Models\PendingEmailChange;
use App\Models\User;
use App\Notifications\Auth\EmailChangeCodeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertInertia(fn(Assert $page) => $page->component('settings/Profile'));
    }

    public function test_profile_name_can_be_updated_without_current_password(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Updated Name',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertEquals('Updated Name', $user->refresh()->name);
    }

    public function test_email_change_request_sends_two_codes_and_stores_pending_record(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'old@example.com',
        ]);

        $response = $this
            ->actingAs($user)
            ->post('/profile/email-change', [
                'email' => 'new@example.com',
                'current_password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // Stary e-mail w tabeli users nadal bez zmian
        $this->assertEquals('old@example.com', $user->refresh()->email);

        // Rekord oczekujący utworzony w bazie
        $pending = PendingEmailChange::where('user_id', $user->id)->first();
        $this->assertNotNull($pending);
        $this->assertEquals('new@example.com', $pending->new_email);

        // Kod na stary e-mail wysłany do Usera
        Notification::assertSentTo(
            $user,
            EmailChangeCodeNotification::class,
            fn($notification) => $notification->type === 'old' && $notification->code === $pending->old_email_code
        );

        // Kod na nowy e-mail wysłany On-Demand
        Notification::assertSentTo(
            new AnonymousNotifiable,
            EmailChangeCodeNotification::class,
            fn($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'new@example.com'
                && $notification->type === 'new'
                && $notification->code === $pending->new_email_code
        );
    }

    public function test_email_change_requires_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/profile/email-change', [
                'email' => 'new@example.com',
                'current_password' => 'wrong-password',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertDatabaseMissing('pending_email_changes', ['user_id' => $user->id]);
    }

    public function test_email_can_be_updated_with_both_valid_codes(): void
    {
        $user = User::factory()->create([
            'email' => 'old@example.com',
        ]);

        $pending = PendingEmailChange::create([
            'user_id' => $user->id,
            'new_email' => 'new@example.com',
            'old_email_code' => '111111',
            'new_email_code' => '222222',
            'expires_at' => now()->addMinutes(15),
        ]);

        $response = $this
            ->actingAs($user)
            ->post('/profile/email-change/verify', [
                'old_email_code' => '111111',
                'new_email_code' => '222222',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertEquals('new@example.com', $user->refresh()->email);
        $this->assertDatabaseMissing('pending_email_changes', ['id' => $pending->id]);
    }

    public function test_email_verification_fails_with_invalid_codes_and_increments_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'old@example.com',
        ]);

        $pending = PendingEmailChange::create([
            'user_id' => $user->id,
            'new_email' => 'new@example.com',
            'old_email_code' => '111111',
            'new_email_code' => '222222',
            'expires_at' => now()->addMinutes(15),
        ]);

        $this->actingAs($user)
            ->post('/profile/email-change/verify', [
                'old_email_code' => '999999',
                'new_email_code' => '222222',
            ])
            ->assertSessionHasErrors('old_email_code');

        $this->assertEquals('old@example.com', $user->refresh()->email);
        $this->assertEquals(1, $pending->refresh()->attempts);
    }

    public function test_pending_email_change_can_be_cancelled(): void
    {
        $user = User::factory()->create();

        $pending = PendingEmailChange::create([
            'user_id' => $user->id,
            'new_email' => 'new@example.com',
            'old_email_code' => '111111',
            'new_email_code' => '222222',
            'expires_at' => now()->addMinutes(15),
        ]);

        $this->actingAs($user)
            ->delete('/profile/email-change')
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseMissing('pending_email_changes', ['id' => $pending->id]);
    }

    public function test_password_cannot_be_updated_with_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
        ]);

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_user_can_delete_their_account_with_valid_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->delete('/profile', [
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertGuest();
        $this->assertSoftDeleted($user);
    }

    public function test_admin_cannot_delete_account(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->delete('/profile', [
                'password' => 'password',
            ])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
