<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin {email}';
    protected $description = 'Promueve un usuario existente al rol de Administrador (id_rol = 1)';

    public function handle()
    {
        $email = $this->argument('email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("No se encontró ningún usuario con el email: {$email}");
            return 1;
        }

        $user->id_rol = 1;
        $user->save();

        $this->info("✅ ¡Listo! El usuario '{$user->nombre_completo}' ({$email}) ahora es Administrador.");
        return 0;
    }
}
