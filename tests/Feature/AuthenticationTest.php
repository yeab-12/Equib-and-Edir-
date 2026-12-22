<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_user_with_hashed_password(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test Member',
            'email' => 'member@example.com',
            'phone' => '0912345678',
            'preferred_language' => 'am',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();

        $user = User::where('email', 'member@example.com')->firstOrFail();
        $this->assertSame('+251912345678', $user->phone);
        $this->assertSame('am', $user->preferred_language);
        $this->assertTrue(Hash::check('Password@123', $user->password));
    }

    public function test_guest_cannot_view_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_user_can_log_in_with_email(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'phone' => '+251912345678',
            'password' => 'Password@123',
        ]);

        $this->post(route('login'), [
            'identity' => 'login@example.com',
            'password' => 'Password@123',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_log_in_with_local_phone_number(): void
    {
        $user = User::factory()->create([
            'email' => 'phone-login@example.com',
            'phone' => '+251912345678',
            'password' => 'Password@123',
        ]);

        $this->post(route('login'), [
            'identity' => '0912345678',
            'password' => 'Password@123',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'wrong@example.com',
            'phone' => '+251912345678',
            'password' => 'Password@123',
        ]);

        $this->post(route('login'), [
            'identity' => 'wrong@example.com',
            'password' => 'WrongPassword@123',
        ])->assertSessionHasErrors('identity');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_password_reset_link_is_sent(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'reset@example.com']);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }
}
