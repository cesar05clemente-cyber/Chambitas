<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds a unique constraint on (id_usuario, id_categoria) to prevent duplicates.
     * Also migrates existing oficio text values to the pivot table.
     */
    public function up(): void
    {
        // 1. Find all duplicate entries (keep the lowest id per pair)
        //    and delete the extras. We do this in PHP to avoid MySQL's
        //    restriction on DELETE with self-join on the same table.
        $duplicateIds = DB::table('tecnico_oficios as t1')
            ->join('tecnico_oficios as t2', function ($join) {
                $join->on('t1.id_usuario', '=', 't2.id_usuario')
                     ->on('t1.id_categoria', '=', 't2.id_categoria')
                     ->on('t1.id_tecnico_oficio', '>', 't2.id_tecnico_oficio');
            })
            ->pluck('t1.id_tecnico_oficio')
            ->toArray();

        if (!empty($duplicateIds)) {
            DB::table('tecnico_oficios')
                ->whereIn('id_tecnico_oficio', $duplicateIds)
                ->delete();
        }

        // 2. Migrate existing oficio text values from usuarios_sistema to tecnico_oficios
        // Only for chambeadores (id_rol = 2) that don't already have a row in tecnico_oficios
        $oficioMap = [
            'Plomeria'    => 1,
            'Electricidad' => 2,
            'Carpinteria' => 3,
            'Albañileria' => 4,
            'Pintura'     => 5,
            'Jardineria'  => 6,
            'Limpieza'    => 7,
            'Mecanica'    => 8,
            'Tecnologia'  => 9,
            'Herreria'    => 10,
            'Cerrajeria'  => 11,
        ];

        $chambeadores = DB::table('usuarios_sistema')
            ->where('id_rol', 2)
            ->whereNotNull('oficio')
            ->get();

        foreach ($chambeadores as $u) {
            $catId = $oficioMap[$u->oficio] ?? null;
            if (!$catId) continue;

            $exists = DB::table('tecnico_oficios')
                ->where('id_usuario', $u->id_usuario)
                ->where('id_categoria', $catId)
                ->exists();

            if (!$exists) {
                DB::table('tecnico_oficios')->insert([
                    'id_usuario'  => $u->id_usuario,
                    'id_categoria' => $catId,
                    'anos_experiencia' => null,
                ]);
            }
        }

        // 3. Add the unique constraint
        Schema::table('tecnico_oficios', function (Blueprint $table) {
            $table->unique(['id_usuario', 'id_categoria'], 'unique_usuario_categoria');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tecnico_oficios', function (Blueprint $table) {
            $table->dropUnique('unique_usuario_categoria');
        });
    }
};
