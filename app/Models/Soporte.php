<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Soporte extends Model
{
    protected $table = 'soportes';
    protected $fillable = ['usuario_id', 'tipo', 'descripcion', 'estado'];
}
