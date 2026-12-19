<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\Auth\EmailChangedAlert;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Spatie\Permission\Models\Role;
use Inertia\Testing\AssertableInertia as Assert;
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

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'current_password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $user->refresh();
        $this->assertEquals('Updated Name', $user->name);
        $this->assertEquals('updated@example.com', $user->email);
    }

    public function test_profile_name_can_be_updated_without_current_password(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Only Name Updated',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertEquals('Only Name Updated', $user->refresh()->name);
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

        // Z soft delete
        $this->assertSoftDeleted($user);

        // Bez soft delete
        // $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_email_change_requires_current_password(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => 'new@example.com',
            ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertNotEquals('new@example.com', $user->refresh()->email);
    }

    public function test_owner_email_cannot_be_overwritten_on_update(): void
    {
        $user = User::factory()->create([
            'email' => 'owner@example.com',
            'owner_email' => 'owner@example.com',
        ]);

        $user->forceFill(['owner_email' => 'attacker@example.com'])->save();

        $this->assertEquals('owner@example.com', $user->refresh()->owner_email);
    }

    public function test_email_change_sends_alert_to_owner_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'owner@example.com',
            'owner_email' => 'owner@example.com',
        ]);

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => 'changed@example.com',
                'current_password' => 'password',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo(
            new AnonymousNotifiable,
            EmailChangedAlert::class,
            function ($notification, $channels, $notifiable) {
                return $notifiable->routes['mail'] === 'owner@example.com';
            }
        );
    }

    public function test_account_can_be_recovered_via_signed_owner_email_link(): void
    {
        $user = User::factory()->create([
            'email' => 'hacker@example.com',
            'owner_email' => 'owner@example.com',
            'password' => Hash::make('hacker-password'),
        ]);

        $recoveryUrl = URL::temporarySignedRoute(
            'account.recover-owner-email',
            now()->addDays(7),
            ['user' => $user->id]
        );

        $response = $this->get($recoveryUrl);

        $response->assertRedirect(route('login'));

        $user->refresh();
        $this->assertEquals('owner@example.com', $user->email);
        $this->assertFalse(Hash::check('hacker-password', $user->password));
    }

    public function test_admin_cannot_change_email_or_delete_account(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'owner_email' => 'admin@example.com',
        ]);
        $admin->assignRole($adminRole);

        // 1. Próba zmiany maila przez admina
        $this->actingAs($admin)
            ->patch('/profile', [
                'name' => 'Admin Updated',
                'email' => 'new-admin@example.com',
                'current_password' => 'password',
            ])
            ->assertSessionHasErrors('email');

        $this->assertEquals('admin@example.com', $admin->refresh()->email);

        // 2. Próba usunięcia konta przez admina
        $this->actingAs($admin)
            ->delete('/profile', [
                'password' => 'password',
            ])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
