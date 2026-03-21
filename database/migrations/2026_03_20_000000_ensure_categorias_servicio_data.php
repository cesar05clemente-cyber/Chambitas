<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Asegura que las 11 categorías de servicio existan en la BD con los nombres correctos
     * (sin acentos, tal como los usa el sistema de oficios).
     * Esta migración es idempotente: solo inserta si no existen.
     */
    public function up(): void
    {
        $categorias = [
            ['nombre_servicio' => 'Plomeria',     'descripcion_general' => 'Reparación de tuberías, fugas, instalación de grifos, etc.'],
            ['nombre_servicio' => 'Electricidad', 'descripcion_general' => 'Instalaciones eléctricas, reparación de cortos, etc.'],
            ['nombre_servicio' => 'Carpinteria',  'descripcion_general' => 'Muebles, puertas, reparaciones de madera.'],
            ['nombre_servicio' => 'Albañileria',  'descripcion_general' => 'Construcción, resanes, acabados, pisos, etc.'],
            ['nombre_servicio' => 'Pintura',      'descripcion_general' => 'Pintura de interiores y exteriores.'],
            ['nombre_servicio' => 'Jardineria',   'descripcion_general' => 'Mantenimiento de jardines, poda, etc.'],
            ['nombre_servicio' => 'Limpieza',     'descripcion_general' => 'Limpieza de hogares, oficinas, etc.'],
            ['nombre_servicio' => 'Mecanica',     'descripcion_general' => 'Reparación de vehículos, mantenimiento.'],
            ['nombre_servicio' => 'Tecnologia',   'descripcion_general' => 'Reparación de computadoras, redes, etc.'],
            ['nombre_servicio' => 'Herreria',     'descripcion_general' => 'Trabajos en metal, herrería en general.'],
            ['nombre_servicio' => 'Cerrajeria',   'descripcion_general' => 'Apertura de chapas, duplicado de llaves, etc.'],
        ];

        foreach ($categorias as $cat) {
            DB::table('catalogo_servicios_oficio')->updateOrInsert(
                ['nombre_servicio' => $cat['nombre_servicio']],
                ['descripcion_general' => $cat['descripcion_general']]
            );
        }
    }

    public function down(): void
    {
        // No revertimos datos de catálogo
    }
};
