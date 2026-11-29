<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaCorreo extends Model
{
    protected $table = 'auditoria_correos';
    protected $primaryKey = 'id_auditoria';
    public $timestamps = false;
    protected $guarded = ['*'];
    public function usuario() { return $this->belongsTo(User::class, 'id_usuario', 'ID_user'); }
}
