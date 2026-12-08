<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vacante;

class VacantePolicy
{
    /** RN-23: nadie ve ni modifica datos de otro. */
    public function update(User $usuario, Vacante $vacante): bool
    {
        return $usuario->esEmpleador() && $vacante->empleador_id === $usuario->id;
    }

    public function delete(User $usuario, Vacante $vacante): bool
    {
        return $this->update($usuario, $vacante);
    }

    /** Solo el administrador suspende o reactiva vacantes. */
    public function moderar(User $usuario): bool
    {
        return $usuario->esAdministrador();
    }
}
