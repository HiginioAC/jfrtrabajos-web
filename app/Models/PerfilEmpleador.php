<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerfilEmpleador extends Model
{
    protected $table = 'perfiles_empleador';

    protected $fillable = ['user_id', 'tipo', 'nombre_negocio', 'zona_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }
}
