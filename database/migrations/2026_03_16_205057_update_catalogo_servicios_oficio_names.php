<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $newCategories = [
            'Plomeria' => 'Reparación de tuberías, fugas y grifos.',
            'Electricidad' => 'Instalaciones eléctricas, reparación de cortos.',
            'Carpinteria' => 'Fabricación y reparación de muebles de madera.',
            'Albañileria' => 'Construcción y reparación de muros y pisos.',
            'Pintura' => 'Pintura de interiores y exteriores.',
            'Jardineria' => 'Mantenimiento de jardines y áreas verdes.',
            'Limpieza' => 'Limpieza general de hogares y oficinas.',
            'Mecanica' => 'Reparación de vehículos.',
            'Tecnologia' => 'Reparación de computadoras y redes.',
            'Herreria' => 'Trabajos en metal, puertas y ventanas.',
            'Cerrajeria' => 'Apertura de chapas y duplicado de llaves.'
        ];

        $unifiedMapping = [
            'Plomería' => 'Plomeria',
            'Albañilería' => 'Albañileria',
            'Carpintería' => 'Carpinteria',
            'Jardinería' => 'Jardineria',
            'Mecánica' => 'Mecanica',
            'Tecnología' => 'Tecnologia',
            'Herrería' => 'Herreria',
            'Cerrajería' => 'Cerrajeria'
        ];

        foreach ($newCategories as $name => $desc) {
            DB::table('catalogo_servicios_oficio')->updateOrInsert(
                ['nombre_servicio' => $name],
                ['descripcion_general' => $desc]
            );
        }

        foreach ($unifiedMapping as $old => $new) {
            $oldCat = DB::table('catalogo_servicios_oficio')->where('nombre_servicio', $old)->first();
            $newCat = DB::table('catalogo_servicios_oficio')->where('nombre_servicio', $new)->first();
            
            if ($oldCat && $newCat && $oldCat->id_categoria !== $newCat->id_categoria) {
                DB::table('tecnico_oficios')
                    ->where('id_categoria', $oldCat->id_categoria)
                    ->update(['id_categoria' => $newCat->id_categoria]);
                    
                DB::table('solicitudes_servicio')
                    ->where('id_categoria_servicio', $oldCat->id_categoria)
                    ->update(['id_categoria_servicio' => $newCat->id_categoria]);
            }
        }

        DB::table('catalogo_servicios_oficio')
            ->whereIn('nombre_servicio', array_keys($unifiedMapping))
            ->delete();

        foreach ($unifiedMapping as $old => $new) {
            DB::table('usuarios_sistema')->where('oficio', $old)->update(['oficio' => $new]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
