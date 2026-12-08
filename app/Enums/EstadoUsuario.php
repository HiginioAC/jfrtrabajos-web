<?php

namespace App\Enums;

enum EstadoUsuario: string
{
    case Activo = 'activo';
    case EnRevision = 'en_revision';
    case Rechazado = 'rechazado';
    case Suspendido = 'suspendido';
}
