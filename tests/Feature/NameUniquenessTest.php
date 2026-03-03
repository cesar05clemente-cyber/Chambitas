<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class NameUniquenessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test registration fails if a name with different casing exists.
     */
    public function test_registration_fails_with_different_casing_name()
    {
        // 1. Create a user with name "Cesar"
        User::factory()->create([
            'nombre_completo' => 'Cesar',
            'email' => 'cesar1@test.com'
        ]);

        // 2. Attempt to register with name "cesar"
        $userData = [
            'nombre_completo' => 'cesar',
            'email' => 'cesar2@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'cliente',
            'terms' => 'on',
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertSessionHasErrors(['nombre_completo']);
        $this->assertEquals(
            'Ya existe una cuenta con ese nombre completo. ¿Ya tienes cuenta? Intenta iniciar sesión.',
            session('errors')->get('nombre_completo')[0]
        );
    }

    /**
     * Test registration fails if a name with accents represents the same name.
     */
    public function test_registration_fails_with_accented_name()
    {
        // 1. Create a user with name "César"
        User::factory()->create([
            'nombre_completo' => 'César',
            'email' => 'cesar1@test.com'
        ]);

        // 2. Attempt to register with name "cesar"
        $userData = [
            'nombre_completo' => 'cesar',
            'email' => 'cesar2@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'cliente',
            'terms' => 'on',
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertSessionHasErrors(['nombre_completo']);
        $this->assertEquals(
            'Ya existe una cuenta con ese nombre completo. ¿Ya tienes cuenta? Intenta iniciar sesión.',
            session('errors')->get('nombre_completo')[0]
        );
    }

    /**
     * Test registration fails if a name without accents exists and providing accented name.
     */
    public function test_registration_fails_providing_accented_name()
    {
        // 1. Create a user with name "Cesar"
        User::factory()->create([
            'nombre_completo' => 'Cesar',
            'email' => 'cesar1@test.com'
        ]);

        // 2. Attempt to register with name "César"
        $userData = [
            'nombre_completo' => 'César',
            'email' => 'cesar2@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'cliente',
            'terms' => 'on',
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertSessionHasErrors(['nombre_completo']);
    }

    /**
     * Test registration succeeds with a unique name.
     */
    public function test_registration_succeeds_with_unique_name()
    {
        // 1. Create a user
        User::factory()->create([
            'nombre_completo' => 'Juan Pérez',
            'email' => 'juan@test.com'
        ]);

        // 2. Attempt to register with a different name
        $userData = [
            'nombre_completo' => 'María García',
            'email' => 'maria@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'cliente',
            'terms' => 'on',
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertStatus(302);
        $this->assertDatabaseHas('usuarios_sistema', [
            'nombre_completo' => 'María García',
        ]);
    }
}
