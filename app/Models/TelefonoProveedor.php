<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelefonoProveedor extends Model
{
    protected $table = 'telefono_proveedores';
    protected $fillable = ['proveedor_id', 'numero'];
}
