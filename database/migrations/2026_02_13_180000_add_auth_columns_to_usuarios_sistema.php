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
            $table->string('google_id')->nullable()->unique()->after('email_contacto');
            $table->string('avatar')->nullable()->after('google_id');
            $table->timestamp('email_verified_at')->nullable()->after('avatar');
            $table->rememberToken()->after('email_verified_at');
            // Password lives in credenciales_acceso table
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'avatar', 'email_verified_at', 'remember_token']);
        });
    }
};
