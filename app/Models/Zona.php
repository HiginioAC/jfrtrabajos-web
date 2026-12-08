<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zona extends Model
{
    protected $table = 'zonas';

    protected $fillable = ['nombre', 'activa'];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    public function vacantes(): HasMany
    {
        return $this->hasMany(Vacante::class);
    }

    public function scopeActivas(Builder $query): void
    {
        $query->where('activa', true)->orderBy('nombre');
    }
}
