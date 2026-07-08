<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MetodoPagoUsuario extends Model
{
    protected $table = 'metodo_pago_usuarios';
    protected $fillable = ['usuario_id', 'tipo', 'numero_parcial', 'titular', 'fecha_expiracion'];
}
