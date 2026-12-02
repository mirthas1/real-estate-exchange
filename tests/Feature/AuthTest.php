<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_is_accessible_to_guests(): void
    {
        $this->get(route('register'))->assertStatus(200);
    }

    public function test_user_can_register_with_valid_data_and_password_is_hashed(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'alice@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('Alice Smith', $user->name);
        $this->assertNotSame('SecretPass123', $user->password);
        $this->assertTrue(Hash::check('SecretPass123', $user->password));
    }

    public function test_registration_requires_unique_email_and_matching_passwords(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post(route('register.store'), [
            'name' => 'Bob',
            'email' => 'taken@example.com',
            'password' => 'SecretPass123',
            'password_confirmation' => 'Mismatch123',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'john@example.com',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'john@example.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'john@example.com',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'john@example.com',
            'password' => 'WrongPassword',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout_and_cannot_access_protected_pages(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.my'))->assertRedirect(route('login'));
        $this->get(route('properties.create'))->assertRedirect(route('login'));
    }
}
