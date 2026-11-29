<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/** Ejecutar solo después de importar proyecto.sql. */
class HashLegacyPasswords extends Command
{
    protected $signature = 'eleven:proteger-contrasenas {--force : Confirma la modificación de datos antiguos}';
    protected $description = 'Convierte claves antiguas sin hash a bcrypt para Laravel';

    public function handle(): int
    {
        if (!$this->option('force')) {
            $this->warn('Haz una copia de seguridad de proyecto.sql antes de continuar.');
            if (!$this->confirm('¿Convertir todas las contraseñas legadas que aún estén en texto plano?', false)) {
                return self::FAILURE;
            }
        }
        $count = 0;
        User::query()->orderBy('ID_user')->chunkById(100, function ($users) use (&$count) {
            foreach ($users as $user) {
                $value = (string) $user->Contrasena;
                if ($value === '') continue;
                $hash = password_get_info($value);
                if ($hash['algo'] !== null) continue; // conservamos hashes existentes
                $user->Contrasena = Hash::make($value);
                $user->save();
                $count++;
            }
        }, 'ID_user');
        $this->info("Contraseñas convertidas: {$count}. Recomienda renovarlas por seguridad.");
        return self::SUCCESS;
    }
}
