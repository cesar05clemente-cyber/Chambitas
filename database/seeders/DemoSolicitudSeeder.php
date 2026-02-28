<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use Illuminate\Support\Facades\Hash;
use App\Models\CredencialesAcceso;

class DemoSolicitudSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Asegurar Cliente Demo
        $cliente = User::firstOrCreate(
            ['email_contacto' => 'cliente_demo@chambitas.com'],
            [
                'nombre_completo' => 'Cliente Demostración',
                'id_rol' => 3, // Cliente
                'telefono_movil' => '5555555555',
                'fecha_registro' => now(),
            ]
        );
        
        // Crear credenciales si no existen
        if (!$cliente->credenciales) {
            CredencialesAcceso::create([
                'id_usuario' => $cliente->id_usuario,
                'password_hash' => Hash::make('password'),
            ]);
        }

        // 2. Asegurar Chambeador Demo
        $chambeador = User::firstOrCreate(
            ['email_contacto' => 'chambeador_demo@chambitas.com'],
            [
                'nombre_completo' => 'Chambeador Demostración',
                'id_rol' => 2, // Chambeador
                'telefono_movil' => '5555555556',
                'fecha_registro' => now(),
            ]
        );

        if (!$chambeador->credenciales) {
             CredencialesAcceso::create([
                'id_usuario' => $chambeador->id_usuario,
                'password_hash' => Hash::make('password'),
            ]);
        }

        // 3. Crear Solicitud ID 1 (Para que coincida con el botón hardcoded)
        // Usamos id_tecnico_usuario para simular que ya hay una propuesta/asignación
        $solicitud = SolicitudServicio::updateOrCreate(
            ['id_solicitud' => 1],
            [
                'id_cliente_usuario' => $cliente->id_usuario,
                'id_tecnico_usuario' => $chambeador->id_usuario, // Asignado al chambeador demo
                'id_categoria_servicio' => 1, // Plomería
                'titulo_problema' => 'Fuga de agua en lavabo',
                'descripcion_detallada' => 'El agua se sale por debajo de la tubería principal del baño.',
                'coordenada_latitud' => 19.432608, 
                'coordenada_longitud' => -99.133209,
                'id_estatus_solicitud' => 2, // Activa
                'fecha_creacion' => now(),
            ]
        );

        $this->command->info('Solicitud Demo ID 1 creada exitosamente.');
    }
}
