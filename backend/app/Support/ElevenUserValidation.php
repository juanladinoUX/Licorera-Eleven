<?php

namespace App\Support;

/** Reglas compatibles con los tamaños reales de la tabla usuario del proyecto. */
final class ElevenUserValidation
{
    public static function nombre(): array
    {
        // Unicode: acepta María José, O'Connor y Ana-María, pero no números ni símbolos.
        return ['required', 'string', 'min:3', 'max:20', 'regex:/\A\p{L}+(?:[ \'-]\p{L}+)*\z/u'];
    }

    public static function documento(): array
    {
        // Mantener como texto: soporta CC/CE y conserva ceros iniciales.
        return ['required', 'string', 'max:20', 'regex:/\A[A-Za-z0-9]{5,20}\z/D'];
    }

    public static function fechaNacimiento(bool $obligatoria = true): array
    {
        return [
            $obligatoria ? 'required' : 'nullable',
            'date_format:Y-m-d',
            'after_or_equal:1900-01-01',
            'before_or_equal:'.\Carbon\Carbon::today('America/Bogota')->subYears(18)->toDateString(),
        ];
    }

    public static function telefono(bool $obligatorio = true): array
    {
        return [$obligatorio ? 'required' : 'nullable', 'string', 'regex:/\A\+?[0-9 ]{7,20}\z/D', 'max:20'];
    }

    public static function ciudadPais(bool $obligatorio = true): array
    {
        return [$obligatorio ? 'required' : 'nullable', 'string', 'min:2', 'max:80', 'regex:/\A[\p{L}\p{M}\s.\x27-]+\z/uD'];
    }

    public static function direccion(): array
    {
        return ['required', 'string', 'min:5', 'max:50'];
    }
}
