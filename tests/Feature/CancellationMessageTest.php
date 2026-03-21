<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use App\Modules\ServicesAndProposals\Models\CategoriaServicio;
use App\Modules\ServicesAndProposals\Models\EstatusSolicitud;
use App\Models\CanalChat;
use App\Models\LogMensajeria;
use App\Models\ValidacionIdentidad;

class CancellationMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_is_sent_when_chambeador_cancels_proposal()
    {
        // -------------------------------------------------------------------------
        // 1. SETUP
        // -------------------------------------------------------------------------
        
        // Ensure estatus exist
        if (EstatusSolicitud::count() == 0) {
            EstatusSolicitud::create(['id_estatus' => 1, 'nombre_estatus' => 'Pendiente']);
            EstatusSolicitud::create(['id_estatus' => 2, 'nombre_estatus' => 'Abierta']);
        }

        // Create category
        // Note: CategoriaServicio path might be different, let's check FlujoCompletoTest again
        // In FlujoCompletoTest it was App\Models\CategoriaServicio
        // But in SolicitudServicio it's related to CategoriaServicio (unknown namespace initially)
        // Let's use the one from FlujoCompletoTest
        $categoria = CategoriaServicio::create([
            'nombre_servicio' => 'Plomería',
            'descripcion_servicio' => 'Reparación de tuberías',
            'imagen_url' => 'plomeria.jpg'
        ]);

        $cliente = User::factory()->create(['id_rol' => 3]);
        $chambeador = User::factory()->create(['id_rol' => 2, 'oficio' => 'Plomero']);

        // KYC for chambeador
        ValidacionIdentidad::create([
            'id_usuario' => $chambeador->id_usuario,
            'documento_tipo' => 'INE',
            'archivo_url' => 'fake_ine.jpg',
            'id_estatus_validacion' => 2,
            'fecha_subida' => now()
        ]);

        // Create solicitud
        $solicitud = SolicitudServicio::create([
            'id_cliente_usuario' => $cliente->id_usuario,
            'id_categoria_servicio' => $categoria->id_categoria,
            'titulo_problema' => 'Fuga de agua',
            'descripcion_detallada' => 'Test description',
            'id_estatus_solicitud' => 1,
            'fecha_creacion' => now(),
            'coordenada_latitud' => 19.4326,
            'coordenada_longitud' => -99.1332,
        ]);

        // Create proposal
        $propuesta = PropuestaCotizacion::create([
            'id_solicitud' => $solicitud->id_solicitud,
            'id_tecnico_usuario' => $chambeador->id_usuario,
            'monto_presupuestado' => 500,
            'comentario_propuesta' => 'I can fix it',
            'id_estatus_propuesta' => 1,
            'enviado_por_cliente' => false,
        ]);

        // -------------------------------------------------------------------------
        // 2. ACTION: Cancel proposal as chambeador
        // -------------------------------------------------------------------------
        
        $response = $this->actingAs($chambeador)
                         ->delete(route('chambeador.propuesta.cancelar', $propuesta->id_propuesta));

        // -------------------------------------------------------------------------
        // 3. VERIFICATION
        // -------------------------------------------------------------------------
        
        $response->assertRedirect();
        
        // Proposal should be deleted
        $this->assertDatabaseMissing('propuestas_cotizacion', [
            'id_propuesta' => $propuesta->id_propuesta
        ]);

        // A message should have been sent to the client
        $this->assertDatabaseHas('log_mensajeria', [
            'id_remitente_usuario' => $chambeador->id_usuario,
            'cuerpo_mensaje' => "🚫 *Propuesta retirada*\n\n"
                                . "El chambeador ha retirado su propuesta para el trabajo: *Fuga de agua*.\n\n"
                                . " [SID:{$solicitud->id_solicitud}]"
        ]);

        // Verify it was sent to the correct channel
        $canal = CanalChat::where('id_cliente_usuario', $cliente->id_usuario)
                          ->where('id_tecnico_usuario', $chambeador->id_usuario)
                          ->first();
        
        $this->assertNotNull($canal);
        $this->assertDatabaseHas('log_mensajeria', [
            'id_canal' => $canal->id_canal,
            'id_remitente_usuario' => $chambeador->id_usuario
        ]);
    }
}
