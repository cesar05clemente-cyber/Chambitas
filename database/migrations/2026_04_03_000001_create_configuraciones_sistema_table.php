<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuraciones_sistema', function (Blueprint $table) {
            $table->string('clave')->primary();
            $table->text('valor')->nullable();
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });

        // Valores por defecto
        $configs = [
            ['clave' => 'site_name',        'valor' => 'Chambitas',                                          'descripcion' => 'Nombre del sitio'],
            ['clave' => 'support_email',     'valor' => 'soporte@chambitas.com',                              'descripcion' => 'Correo de soporte'],
            ['clave' => 'site_description',  'valor' => 'Conecta con los mejores profesionales para tus tareas del hogar.', 'descripcion' => 'Descripción SEO'],
            ['clave' => 'currency',          'valor' => 'MXN',                                                'descripcion' => 'Moneda base'],
            ['clave' => 'maintenance_mode',  'valor' => '0',                                                  'descripcion' => 'Modo mantenimiento'],
        ];

        foreach ($configs as $config) {
            DB::table('configuraciones_sistema')->insert(array_merge($config, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones_sistema');
    }
};