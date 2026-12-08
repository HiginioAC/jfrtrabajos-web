<?php

namespace App\Models;

use App\Enums\EstadoUsuario;
use App\Enums\Rol;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'nombre', 'apellido_paterno', 'apellido_materno', 'email', 'telefono',
        'password', 'rol', 'estado',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'rol' => Rol::class,
            'estado' => EstadoUsuario::class,
        ];
    }

    protected function nombreCompleto(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}"));
    }

    public function esAdministrador(): bool
    {
        return $this->rol === Rol::Administrador;
    }

    public function esEmpleador(): bool
    {
        return $this->rol === Rol::Empleador;
    }

    public function perfilEmpleador(): HasOne
    {
        return $this->hasOne(PerfilEmpleador::class);
    }

    public function vacantes(): HasMany
    {
        return $this->hasMany(Vacante::class, 'empleador_id');
    }
}
