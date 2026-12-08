<?php

namespace Database\Seeders;

use App\Enums\EstadoUsuario;
use App\Enums\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdministradorSeeder extends Seeder
{
    /** El correo y la contraseña salen de .env (ADMIN_EMAIL y ADMIN_PASSWORD), nunca del código. */
    public function run(): void
    {
        $email = config('jfr.admin_email');
        $password = config('jfr.admin_password');

        if (! $email || ! $password) {
            $this->command?->warn('Falta ADMIN_EMAIL o ADMIN_PASSWORD en .env: no se creó el administrador.');

            return;
        }

        User::updateOrCreate(['email' => $email], [
            'nombre' => 'Administrador',
            'apellido_paterno' => 'JFRTrabajos',
            'password' => $password,
            'rol' => Rol::Administrador,
            'estado' => EstadoUsuario::Activo,
        ]);
    }
}
