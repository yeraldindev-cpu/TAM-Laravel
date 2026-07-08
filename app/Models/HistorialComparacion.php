<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialComparacion extends Model
{
    protected $table = 'historial_comparaciones';
    protected $fillable = ['usuario_id', 'fecha', 'detalle_comparacion', 'producto_id_1', 'producto_id_2', 'producto_id_3', 'producto_id_4'];

    protected $casts = [
        'fecha' => 'date',
    ];
}
