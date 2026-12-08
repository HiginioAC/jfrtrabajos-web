<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->esAdministrador();
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60', Rule::unique('categorias', 'nombre')->ignore($this->route('categoria'))],
            'descripcion' => ['nullable', 'string', 'max:200'],
            'icono' => ['required', 'string', 'max:40', 'regex:/^[a-z0-9_]+$/'],
            'activa' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['descripcion' => 'descripción', 'icono' => 'ícono'];
    }

    public function messages(): array
    {
        return ['icono.regex' => 'El ícono debe ser un nombre de Material Symbols en minúsculas, por ejemplo carpenter.'];
    }
}
