<?php

namespace App\Models;

use App\Enums\EstadoVacante;
use App\Enums\TipoPago;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vacante extends Model
{
    use SoftDeletes;

    protected $table = 'vacantes';

    protected $fillable = [
        'categoria_id', 'zona_id', 'titulo', 'descripcion', 'requisitos',
        'pago', 'tipo_pago', 'puestos', 'vigente_hasta', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'pago' => 'decimal:2',
            'puestos' => 'integer',
            'vigente_hasta' => 'date',
            'estado' => EstadoVacante::class,
            'tipo_pago' => TipoPago::class,
        ];
    }

    public function empleador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'empleador_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }

    /** Pago con formato $1,800.00 por día. */
    protected function pagoTexto(): Attribute
    {
        return Attribute::get(fn () => '$'.number_format((float) $this->pago, 2).' '.$this->tipo_pago->etiqueta());
    }

    /** Vacantes que el público puede ver: abiertas y vigentes. */
    public function scopePublicadas(Builder $query): void
    {
        $query->where('estado', EstadoVacante::Abierta)
            ->where(fn (Builder $q) => $q->whereNull('vigente_hasta')->orWhereDate('vigente_hasta', '>=', today()));
    }

    /** Filtros del listado: texto, categoría y zona. */
    public function scopeFiltrar(Builder $query, array $filtros): void
    {
        $query->when($filtros['q'] ?? null, function (Builder $q, string $texto) {
            $q->where(fn (Builder $w) => $w->where('titulo', 'like', "%{$texto}%")
                ->orWhere('descripcion', 'like', "%{$texto}%"));
        })
            ->when($filtros['categoria'] ?? null, fn (Builder $q, $id) => $q->where('categoria_id', $id))
            ->when($filtros['zona'] ?? null, fn (Builder $q, $id) => $q->where('zona_id', $id));
    }
}
