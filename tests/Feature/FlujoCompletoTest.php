<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\SolicitudServicio;
use App\Models\CategoriaServicio;
use App\Models\PropuestaCotizacion;
use App\Models\CanalChat;
use App\Models\EstatusSolicitud;
use App\Models\LogMensajeria;
use App\Models\ValidacionIdentidad; // Importar modelo

class FlujoCompletoTest extends TestCase
{
    use RefreshDatabase; // Reinicia la BD para cada test

    public function test_flujo_completo_solicitud_negociacion_chat()
    {
        // -------------------------------------------------------------------------
        // 1. SETUP: Crear Usuarios y Catálogos necesarios
        // -------------------------------------------------------------------------
        
        // Crear estatus si no existen (versión simplificada)
        if (EstatusSolicitud::count() == 0) {
            EstatusSolicitud::create(['id_estatus' => 1, 'nombre_estatus' => 'Pendiente']);
            EstatusSolicitud::create(['id_estatus' => 2, 'nombre_estatus' => 'Abierta']);
        }

        // Crear categoría de servicio
        $categoria = CategoriaServicio::create([
            'nombre_servicio' => 'Plomería',
            'descripcion_servicio' => 'Reparación de tuberías',
            'imagen_url' => 'plomeria.jpg'
        ]);

        // Crear Cliente (Rol 3)
        $cliente = User::factory()->create([
            'id_rol' => 3,
            'email_contacto' => 'cliente@test.com'
        ]);

        // Crear Chambeador (Rol 2)
        $chambeador = User::factory()->create([
            'id_rol' => 2,
            'email_contacto' => 'chambeador@test.com'
        ]);

        // VERIFICAR CHAMBEADOR (KYC) para pasar middleware
        ValidacionIdentidad::create([
            'id_usuario' => $chambeador->id_usuario,
            'documento_tipo' => 'INE',
            'archivo_url' => 'fake_ine.jpg',
            'id_estatus_validacion' => 2, // Aprobado
            'fecha_subida' => now()
        ]);

        // -------------------------------------------------------------------------
        // 2. CLIENTE: Crear Solicitud de Servicio
        // -------------------------------------------------------------------------
        
        $datosSolicitud = [
            'titulo' => 'Fuga de agua en el baño',
            'categoria' => $categoria->id_categoria, // ID
            'descripcion' => 'Necesito un plomero urgente para una fuga grande.',
            'latitud' => 19.432608,
            'longitud' => -99.133209,
        ];

        // Actuar como cliente
        $response = $this->actingAs($cliente)
                         ->post(route('cliente.solicitud.store'), $datosSolicitud);

        // Verificar redirección
        $response->assertRedirect(route('cliente.mis-solicitudes'));

        // Verificar que se guardó en BD
        $this->assertDatabaseHas('solicitudes_servicio', [
            'id_cliente_usuario' => $cliente->id_usuario,
            'titulo_problema' => 'Fuga de agua en el baño',
            'id_estatus_solicitud' => 1 // Pendiente
        ]);

        $solicitud = SolicitudServicio::where('titulo_problema', 'Fuga de agua en el baño')->first();

        // -------------------------------------------------------------------------
        // 3. CHAMBEADOR: Buscar Chamba y ver la solicitud
        // -------------------------------------------------------------------------

        // Actuar como chambeador
        $response = $this->actingAs($chambeador)
                         ->get(route('chambeador.buscar'));

        $response->assertStatus(200);
        $response->assertSee('Fuga de agua en el baño'); // Verificar que ve el título
        $response->assertSee('Contactar'); // Verificar botón de contacto

        // -------------------------------------------------------------------------
        // 4. CHAMBEADOR: Iniciar Chat (Y generar propuesta automática)
        // -------------------------------------------------------------------------

        // Verificar que NO existe propuesta aún
        $this->assertDatabaseMissing('propuestas_cotizacion', [
            'id_solicitud' => $solicitud->id_solicitud,
            'id_tecnico_usuario' => $chambeador->id_usuario
        ]);

        // Click en "Contactar" (iniciar chat)
        $response = $this->actingAs($chambeador)
                         ->get(route('chambeador.chat.iniciar', $solicitud->id_solicitud));

        // Obtener el canal creado
        $canal = CanalChat::where('id_solicitud', $solicitud->id_solicitud)->first();
        $this->assertNotNull($canal, 'El canal de chat debió crearse');

        // Verificar redirección al chat específico
        $response->assertRedirect(route('chambeador.chat.show', $canal->id_canal));

        // VERIFICAR: Se debió crear una propuesta automática "Pendiente"
        $this->assertDatabaseHas('propuestas_cotizacion', [
            'id_solicitud' => $solicitud->id_solicitud,
            'id_tecnico_usuario' => $chambeador->id_usuario,
            'id_estatus_propuesta' => 1 // Pendiente
        ]);

        // -------------------------------------------------------------------------
        // 5. FLUJO DE MENSAJES (Chat)
        // -------------------------------------------------------------------------

        // A. Chambeador envía "Hola"
        $msgChambeador = ['mensaje' => 'Hola, me interesa tu trabajo'];
        
        $response = $this->actingAs($chambeador)
                         ->postJson(route('chambeador.chat.send', $canal->id_canal), $msgChambeador);
        
        $response->assertStatus(200)
                 ->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('log_mensajeria', [
            'cuerpo_mensaje' => 'Hola, me interesa tu trabajo',
            'id_remitente_usuario' => $chambeador->id_usuario
        ]);

        // B. Cliente ve el mensaje (Fetch)
        $response = $this->actingAs($cliente)
                         ->getJson(route('cliente.chat.fetch', $canal->id_canal)); // Fetch normal sin last_id trae todo
        
        $response->assertStatus(200)
                 ->assertJsonFragment(['cuerpo_mensaje' => 'Hola, me interesa tu trabajo']);

        // C. Cliente responde "Gracias, ¿cuánto cobras?"
        $msgCliente = ['mensaje' => 'Gracias, ¿cuánto cobras?'];

        $response = $this->actingAs($cliente)
                         ->postJson(route('cliente.chat.send', $canal->id_canal), $msgCliente);

        $response->assertStatus(200);

        // Verificar DB final
        $this->assertEquals(2, LogMensajeria::where('id_canal', $canal->id_canal)->count());

    }
}
