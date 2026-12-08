<?php

namespace App\Http\Requests;

use App\Enums\EstadoVacante;
use App\Enums\TipoPago;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VacanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $vacante = $this->route('vacante');

        return $vacante ? $this->user()->can('update', $vacante) : $this->user()->esEmpleador();
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:80'],
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->where('activa', true)],
            'zona_id' => ['required', Rule::exists('zonas', 'id')->where('activa', true)],
            'descripcion' => ['required', 'string', 'max:2000'],
            'requisitos' => ['nullable', 'string', 'max:300'],
            'pago' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'tipo_pago' => ['required', Rule::enum(TipoPago::class)],
            'puestos' => ['required', 'integer', 'between:1,20'],
            'vigente_hasta' => ['nullable', 'date', 'after_or_equal:today'],
            'estado' => ['sometimes', Rule::in(array_map(fn ($e) => $e->value, EstadoVacante::paraEmpleador()))],
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo' => 'título',
            'categoria_id' => 'oficio',
            'zona_id' => 'zona',
            'descripcion' => 'descripción',
            'tipo_pago' => 'tipo de pago',
            'vigente_hasta' => 'vigente hasta',
        ];
    }
}
