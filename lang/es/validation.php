<?php

// Mensajes de validación en español (solo las reglas que usa el proyecto).
return [
    'after_or_equal' => 'La fecha de :attribute debe ser hoy o posterior.',
    'between' => ['numeric' => 'El campo :attribute debe estar entre :min y :max.'],
    'boolean' => 'El campo :attribute debe ser sí o no.',
    'date' => 'El campo :attribute no es una fecha válida.',
    'email' => 'Escribe un :attribute válido, por ejemplo nombre@correo.com.',
    'enum' => 'Elige una opción válida en :attribute.',
    'exists' => 'Elige una opción válida en :attribute.',
    'gt' => ['numeric' => 'El campo :attribute debe ser mayor que :value.'],
    'in' => 'Elige una opción válida en :attribute.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'regex' => 'El formato de :attribute no es válido.',
    'required' => 'Escribe o elige :attribute.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Ya existe un registro con ese :attribute.',

    'attributes' => [
        'nombre' => 'nombre',
        'pago' => 'pago',
        'puestos' => 'puestos',
        'requisitos' => 'requisitos',
        'estado' => 'estado',
    ],
];
