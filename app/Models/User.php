<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $hidden = ['password', 'token_verificacion'];

    protected $casts = [
        'verificado' => 'boolean',
        'fecha_nacimiento' => 'date',
        'verification_expires_at' => 'datetime',
        'last_verification_sent_at' => 'datetime',
        'verification_attempts' => 'integer',
    ];

    // Añadir campos que se asignan masivamente desde el registro
    protected $fillable = ['nombre_completo', 'tipo_documento', 'identificacion', 'fecha_nacimiento', 'email', 'password', 'verificado', 'token_verificacion', 'verification_expires_at', 'verification_attempts', 'last_verification_sent_at', 'user_name', 'foto_perfil', 'rol_id', 'estado'];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'rol_id');
    }

    public function telefonoUsuario(): HasOne
    {
        return $this->hasOne(TelefonoUsuario::class, 'usuario_id');
    }

    public function direccionUsuario(): HasOne
    {
        return $this->hasOne(DireccionUsuario::class, 'usuario_id');
    }
}
