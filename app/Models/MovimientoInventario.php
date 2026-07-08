<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    protected $table = 'movimiento_inventarios';
    protected $fillable = ['producto_id', 'usuario_id', 'tipo_movimiento', 'cantidad', 'observaciones'];
}
