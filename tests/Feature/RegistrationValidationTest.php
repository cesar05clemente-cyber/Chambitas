<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class RegistrationValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test registration fails with spaces in password.
     */
    public function test_registration_fails_with_spaces_in_password()
    {
        $userData = [
            'nombre_completo' => 'Juan Perez Test',
            'email' => 'juan@test.com',
            'password' => 'pass word',
            'password_confirmation' => 'pass word',
            'role' => 'cliente',
            'terms' => 'on',
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertSessionHasErrors(['password']);
        $this->assertEquals(
            'La contraseña no puede contener espacios.',
            session('errors')->get('password')[0]
        );
    }

    /**
     * Test registration succeeds with valid password.
     */
    public function test_registration_succeeds_with_valid_password()
    {
        $userData = [
            'nombre_completo' => 'Maria Gomez Test',
            'email' => 'maria@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'cliente',
            'terms' => 'on',
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertStatus(302); // Redirect after success
        $this->assertDatabaseHas('usuarios_sistema', [
            'email' => 'maria@test.com',
        ]);
    }

    /**
     * Test login fails with spaces in password and retains input.
     */
    public function test_login_fails_with_spaces_in_password()
    {
        $response = $this->post(route('login'), [
            'email' => 'test@test.com',
            'password' => 'pass word',
        ]);

        $response->assertSessionHasErrors(['password']);
        $response->assertSessionHasInput('email', 'test@test.com');
        $this->assertEquals(
            'La contraseña no puede contener espacios.',
            session('errors')->get('password')[0]
        );
    }

    /**
     * Test login succeeds with valid password.
     */
    public function test_login_succeeds_with_valid_password()
    {
        // 1. Create a user
        $user = User::factory()->create([
            'email' => 'login@test.com',
            'id_rol' => 3
        ]);
        // Note: Password for factory is 'password' by default in our fix

        $response = $this->post(route('login'), [
            'email' => 'login@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(302);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test login fails with incorrect credentials and retains input.
     */
    public function test_login_fails_with_incorrect_credentials_retains_input()
    {
        $response = $this->post(route('login'), [
            'email' => 'wrong@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(['email']);
        $response->assertSessionHasInput('email', 'wrong@test.com');
        $this->assertGuest();
    }

    /**
     * Test password reset fails with spaces in password.
     */
    public function test_password_reset_fails_with_spaces_in_password()
    {
        // 1. Create a user
        $user = User::factory()->create([
            'email' => 'reset@test.com',
            'id_rol' => 3
        ]);

        // 2. Generate a reset token
        $token = Password::createToken($user);

        // 3. Attempt reset with spaces
        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'reset@test.com',
            'password' => 'new pass',
            'password_confirmation' => 'new pass',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertEquals(
            'La contraseña no puede contener espacios.',
            session('errors')->get('password')[0]
        );
    }
}
