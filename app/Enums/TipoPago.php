<?php

namespace App\Enums;

enum TipoPago: string
{
    case Hora = 'hora';
    case Dia = 'dia';
    case Semana = 'semana';
    case Trabajo = 'trabajo';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Hora => 'por hora',
            self::Dia => 'por día',
            self::Semana => 'por semana',
            self::Trabajo => 'por trabajo',
        };
    }
}
