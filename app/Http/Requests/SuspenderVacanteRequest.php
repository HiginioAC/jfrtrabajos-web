<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuspenderVacanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('moderar', \App\Models\Vacante::class);
    }

    public function rules(): array
    {
        return ['motivo_suspension' => ['required', 'string', 'max:255']];
    }

    public function attributes(): array
    {
        return ['motivo_suspension' => 'motivo'];
    }
}
