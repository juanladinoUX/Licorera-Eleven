<?php

return [
    'accepted' => 'Debes aceptar :attribute.',
    'alpha' => 'El campo :attribute solo puede contener letras.',
    'boolean' => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'email' => 'El campo :attribute debe contener un correo electrónico válido.',
    'exists' => 'El valor seleccionado en :attribute no existe.',
    'digits' => 'El campo :attribute debe contener exactamente :digits dígitos numéricos.',
    'regex' => 'El formato del campo :attribute no es válido.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe contener texto.',
    'unique' => 'El campo :attribute ya está registrado.',
    'min' => [
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'numeric' => 'El campo :attribute debe ser como mínimo :min.',
    ],
    'max' => [
        'string' => 'El campo :attribute no puede superar los :max caracteres.',
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
    ],
    'between' => [
        'string' => 'El campo :attribute debe tener entre :min y :max caracteres.',
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
    ],
    'password' => [
        'letters' => 'La contraseña debe incluir letras.',
        'mixed' => 'La contraseña debe tener al menos una letra mayúscula y una minúscula.',
        'numbers' => 'La contraseña debe contener al menos un número.',
        'symbols' => 'La contraseña debe incluir al menos un símbolo.',
        'uncompromised' => 'Elige una contraseña diferente: esta no es segura.',
    ],
    'custom' => [
        'Nombre' => [
            'min' => 'El nombre debe tener al menos 3 caracteres.',
            'regex' => 'El nombre solo puede contener letras y separadores habituales (espacio, guion o apóstrofo).',
        ],
        'Apellido' => [
            'min' => 'El apellido debe tener al menos 3 caracteres.',
            'regex' => 'El apellido solo puede contener letras y separadores habituales (espacio, guion o apóstrofo).',
        ],
        'N_Documento' => [
            'digits' => 'El documento debe tener exactamente 10 números, sin letras ni puntos.',
        ],
        'Direccion' => [
            'min' => 'La dirección debe tener al menos 5 caracteres.',
        ],
    ],
    'attributes' => [
        'Nombre' => 'nombre',
        'Apellido' => 'apellido',
        'N_Documento' => 'número de documento',
        'Correo' => 'correo electrónico',
        'Direccion' => 'dirección',
        'password' => 'contraseña',
        'password_confirmation' => 'confirmación de contraseña',
        'email' => 'correo electrónico',
    ],
];
