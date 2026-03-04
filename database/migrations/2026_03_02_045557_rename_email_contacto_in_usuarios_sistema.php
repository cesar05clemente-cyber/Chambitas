<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            // Solo renombra si aún existe la columna original
            if (Schema::hasColumn('usuarios_sistema', 'email_contacto')) {
                $table->renameColumn('email_contacto', 'email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            $table->renameColumn('email', 'email_contacto');
        });
    }
};
