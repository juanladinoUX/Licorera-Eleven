<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** Mapea exactamente la tabla `usuario` que entregaste. */
class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario';
    protected $primaryKey = 'ID_user';
    public $timestamps = false;

    protected $fillable = [
        'Nombre', 'Apellido', 'N_Documento', 'Correo', 'Contrasena',
        'Rol_User', 'Direccion', 'foto', 'estado',
        'Tipo_Documento', 'Fecha_Nacimiento', 'Telefono', 'Ciudad', 'Pais_Residencia',
    ];
    protected $hidden = ['Contrasena'];
    protected $casts = ['estado' => 'boolean', 'Fecha_Nacimiento' => 'date:Y-m-d'];

    public function getEdadAttribute(): ?int
    {
        return $this->Fecha_Nacimiento ? (int) floor($this->Fecha_Nacimiento->diffInYears(\Carbon\Carbon::today('America/Bogota'))) : null;
    }

    public function getAuthPasswordName(): string { return 'Contrasena'; }
    public function getEmailForPasswordReset(): string { return (string) $this->Correo; }
    public function routeNotificationForMail(): string { return (string) $this->Correo; }
    public function getAuthPassword(): string { return (string) $this->Contrasena; }

    // No hay remember_token en el SQL original.
    public function getRememberTokenName(): ?string { return null; }

    public function isAdmin(): bool { return $this->Rol_User === 'Admin' && (bool) $this->estado; }

    public function compras() { return $this->hasMany(Compra::class, 'ID_User', 'ID_user'); }
}
