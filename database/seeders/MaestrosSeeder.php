<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaestrosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Catálogo de Servicios (Oficios)
        $servicios = [
            ['nombre_servicio' => 'Plomería', 'descripcion_general' => 'Reparación de tuberías, fugas, instalación de grifos, etc.'],
            ['nombre_servicio' => 'Electricidad', 'descripcion_general' => 'Instalaciones eléctricas, reparación de cortos, etc.'],
            ['nombre_servicio' => 'Albañilería', 'descripcion_general' => 'Construcción, resanes, acabados, pisos, etc.'],
            ['nombre_servicio' => 'Carpintería', 'descripcion_general' => 'Muebles, puertas, reparaciones de madera.'],
            ['nombre_servicio' => 'Limpieza', 'descripcion_general' => 'Limpieza de hogares, oficinas, etc.'],
            ['nombre_servicio' => 'Jardinería', 'descripcion_general' => 'Mantenimiento de jardines, poda, etc.'],
            ['nombre_servicio' => 'Tecnología', 'descripcion_general' => 'Reparación de computadoras, redes, etc.'],
            ['nombre_servicio' => 'Mecánica', 'descripcion_general' => 'Reparación de vehículos, mantenimiento.'],
        ];

        foreach ($servicios as $servicio) {
            DB::table('catalogo_servicios_oficio')->updateOrInsert(
                ['nombre_servicio' => $servicio['nombre_servicio']],
                ['descripcion_general' => $servicio['descripcion_general']]
            );
        }

        // 2. Estatus de Solicitud
        $estatusSolicitud = ['Pendiente', 'Cotizada', 'Aceptada', 'En Progreso', 'Finalizada', 'Cancelada'];
        foreach ($estatusSolicitud as $estatus) {
            DB::table('estatus_solicitud_maestro')->updateOrInsert(
                ['nombre_estatus' => $estatus]
            );
        }

        // 3. Estatus de Cotización
        $estatusCotizacion = ['Enviada', 'Aceptada', 'Rechazada', 'Expirada'];
        foreach ($estatusCotizacion as $estatus) {
            DB::table('estatus_cotizacion_maestro')->updateOrInsert(
                ['nombre_estatus' => $estatus]
            );
        }
        
        // 4. Estatus de Verificación
        $estatusVerificacion = ['Pendiente', 'Aprobado', 'Rechazado'];
        foreach ($estatusVerificacion as $estatus) {
            DB::table('estatus_verificacion_maestro')->updateOrInsert(
                ['nombre_estatus' => $estatus]
            );
        }

        // 5. Roles de Sistema (Asegurar que existan ID 1, 2, 3)
        // IDs fijos para coincidir con lógica (1:Admin, 2:Chambeador, 3:Cliente)
        DB::table('roles_sistema')->updateOrInsert(['id_rol' => 1], ['nombre_rol' => 'Administrador']);
        DB::table('roles_sistema')->updateOrInsert(['id_rol' => 2], ['nombre_rol' => 'Chambeador']);
        DB::table('roles_sistema')->updateOrInsert(['id_rol' => 3], ['nombre_rol' => 'Cliente']);
    }
}
