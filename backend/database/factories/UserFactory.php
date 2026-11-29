<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/** Generador para pruebas locales; no se ejecuta en SQL de producción. */
class UserFactory extends Factory
{
    protected $model = User::class;
    public function definition(): array
    {
        return [
            'Nombre' => fake()->firstName(),
            'Apellido' => fake()->lastName(),
            'Correo' => fake()->unique()->safeEmail(),
            'N_Documento' => (string) fake()->unique()->numberBetween(100000000, 999999999),
            'Rol_User' => 'Cliente',
            'Direccion' => fake()->streetName(),
            'Contrasena' => Hash::make('Clav3DePrueba!'),
            'estado' => 1,
        ];
    }
}
