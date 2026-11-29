<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ElevenDiagnostico extends Command
{
    protected $signature = 'eleven:diagnostico';
    protected $description = 'Revisa la configuración MySQL y las tablas de proyecto.sql sin modificar datos';

    public function handle(): int
    {
        $this->line('Motor configurado: '.config('database.default'));
        $this->line('Base: '.config('database.connections.mysql.database'));
        if (config('database.default') !== 'mysql') {
            $this->error('Configura DB_CONNECTION=mysql en .env');
            return self::FAILURE;
        }
        if (!extension_loaded('pdo_mysql')) {
            $this->error('PHP necesita la extensión pdo_mysql (habilítala en php.ini/XAMPP).');
            return self::FAILURE;
        }
        try {
            DB::connection()->getPdo();
            $this->info('Conexión MySQL: correcta');
            $missing = [];
            foreach (['usuario', 'productos', 'compra', 'product_compra', 'auditoria_correos'] as $table) {
                if (Schema::hasTable($table)) $this->line('OK: '.$table);
                else { $this->warn('Falta: '.$table); $missing[] = $table; }
            }
            if ($missing) { $this->warn('Importa el proyecto.sql original en phpMyAdmin.'); return self::FAILURE; }
            $this->info('¡El esquema esperado está disponible!');
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('No se pudo conectar a MySQL. Verifica XAMPP, host, puerto, usuario y contraseña de .env.');
            return self::FAILURE;
        }
    }
}
