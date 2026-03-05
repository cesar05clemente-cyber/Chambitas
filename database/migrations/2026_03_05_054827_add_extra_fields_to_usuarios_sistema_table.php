<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios_sistema', 'oficio')) {
                $table->string('oficio', 100)->nullable()->after('telefono_movil');
            }
            if (!Schema::hasColumn('usuarios_sistema', 'descripcion')) {
                $table->text('descripcion')->nullable()->after('oficio');
            }
            if (!Schema::hasColumn('usuarios_sistema', 'ubicacion_nombre')) {
                $table->string('ubicacion_nombre', 255)->nullable()->after('descripcion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('usuarios_sistema', 'oficio')) {
                $columnsToDrop[] = 'oficio';
            }
            if (Schema::hasColumn('usuarios_sistema', 'descripcion')) {
                $columnsToDrop[] = 'descripcion';
            }
            if (Schema::hasColumn('usuarios_sistema', 'ubicacion_nombre')) {
                $columnsToDrop[] = 'ubicacion_nombre';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};