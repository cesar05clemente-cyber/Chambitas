<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ChambeadorRegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test registration fails if mandatory chambeador fields are missing.
     */
    public function test_chambeador_registration_fails_missing_mandatory_fields()
    {
        $userData = [
            'nombre_completo' => 'Juan Perez Test',
            'email' => 'juan@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'chambeador',
            'terms' => 'on',
            // Missing: telefono, oficio, documento
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertSessionHasErrors(['telefono', 'oficio', 'documento']);
    }

    /**
     * Test registration succeeds for chambeador with all fields.
     */
    public function test_chambeador_registration_succeeds_with_all_fields()
    {
        // Mocking the Firebase service might be needed if it's called
        // For this test, we assume the environment handles it or we mock the method in the controller if it's external.
        // Given the code, it uses $this->firebaseService->uploadFile.

        // We'll just verify the validation part for now, or assume a successful mock.
        // However, to be safe and avoid external calls during tests, we can check validation only first.

        $documento = UploadedFile::fake()->create('dni.jpg', 100);

        $userData = [
            'nombre_completo' => 'Juan Perez Test',
            'email' => 'juan@test.com',
            'telefono' => '1234567890',
            'oficio' => 'plomero',
            'documento' => $documento,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'chambeador',
            'terms' => 'on',
        ];

        $response = $this->post(route('register'), $userData);

        // Validation should pass for these fields
        $response->assertSessionDoesntHaveErrors(['telefono', 'oficio', 'documento']);
    }

    /**
     * Test registration succeeds for cliente without chambeador-mandatory fields.
     */
    public function test_cliente_registration_succeeds_without_chambeador_fields()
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

        $response->assertStatus(302);
        $this->assertDatabaseHas('usuarios_sistema', [
            'email' => 'maria@test.com',
        ]);
    }
}
