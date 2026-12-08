<?php

namespace App\Enums;

enum EstadoVacante: string
{
    case Abierta = 'abierta';
    case Cerrada = 'cerrada';
    case Cubierta = 'cubierta';
    case Suspendida = 'suspendida';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Abierta => 'Abierta',
            self::Cerrada => 'Cerrada',
            self::Cubierta => 'Cubierta',
            self::Suspendida => 'Suspendida',
        };
    }

    /** Tono de la insignia del sistema de diseño: exito, error, pendiente o neutro. */
    public function tono(): string
    {
        return match ($this) {
            self::Abierta => 'exito',
            self::Cubierta => 'pendiente',
            self::Suspendida => 'error',
            self::Cerrada => 'neutro',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Abierta => 'check_circle',
            self::Cubierta => 'group',
            self::Suspendida => 'block',
            self::Cerrada => 'lock',
        };
    }

    /** Estados que el empleador puede elegir al editar (suspendida solo la pone el administrador). */
    public static function paraEmpleador(): array
    {
        return [self::Abierta, self::Cubierta, self::Cerrada];
    }
}
