<?php

namespace App\Enums;

enum Rol: string
{
    case Administrador = 'administrador';
    case Empleador = 'empleador';
    case Trabajador = 'trabajador';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Empleador => 'Empleador',
            self::Trabajador => 'Trabajador',
        };
    }
}
