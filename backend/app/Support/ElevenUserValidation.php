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
        // N_Documento es VARCHAR(10). No se debe convertir a número: conserva los ceros iniciales.
        return ['required', 'string', 'digits:10'];
    }

    public static function direccion(): array
    {
        return ['required', 'string', 'min:5', 'max:50'];
    }
}
