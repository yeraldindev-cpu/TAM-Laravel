<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Pedido extends Model
{
    protected $table = 'pedidos';
    public const ESTADO_PENDIENTE = 'Pendiente';
    public const ESTADO_CONFIRMADO = 'Confirmado';
    public const ESTADO_PREPARANDO = 'Preparando pedido';
    public const ESTADO_ENVIADO = 'Enviado';
    public const ESTADO_EN_CAMINO = 'En camino';
    public const ESTADO_ENTREGADO = 'Entregado';
    public const ESTADO_CANCELADO = 'Cancelado';

    protected $fillable = [
        'usuario_id',
        'cod_factura',
        'fecha',
        'canal_venta',
        'valor',
        'estado_actual',
        'historial_estados',
    ];
    protected $casts = [
        'fecha' => 'date',
        'valor' => 'decimal:2',
        'historial_estados' => 'array',
    ];

    public static function estadosFlujo(): array
    {
        return [
            self::ESTADO_PENDIENTE,
            self::ESTADO_CONFIRMADO,
            self::ESTADO_PREPARANDO,
            self::ESTADO_ENVIADO,
            self::ESTADO_EN_CAMINO,
            self::ESTADO_ENTREGADO,
            self::ESTADO_CANCELADO,
        ];
    }

    public static function descripcionEstado(string $estado): string
    {
        return match ($estado) {
            self::ESTADO_PENDIENTE => 'El pedido fue recibido por el sistema y está pendiente de revisión.',
            self::ESTADO_CONFIRMADO => 'El pago fue confirmado y el pedido pasó a validación.',
            self::ESTADO_PREPARANDO => 'El equipo está alistando los productos para despacho.',
            self::ESTADO_ENVIADO => 'El pedido fue entregado al operador logístico.',
            self::ESTADO_EN_CAMINO => 'El pedido está en ruta hacia la dirección de entrega.',
            self::ESTADO_ENTREGADO => 'El pedido fue entregado correctamente al cliente.',
            self::ESTADO_CANCELADO => 'El pedido fue cancelado por el sistema o por el usuario.',
            default => 'Estado no registrado.',
        };
    }

    public function registrarEstado(string $estado, ?string $descripcion = null): void
    {
        $historial = collect($this->historial_estados ?? []);
        $historial->push([
            'estado' => $estado,
            'fecha_hora' => now()->toIso8601String(),
            'descripcion' => $descripcion ?? self::descripcionEstado($estado),
        ]);

        $this->estado_actual = $estado;
        $this->historial_estados = $historial->values()->all();
    }

    public function getTimelineAttribute(): array
    {
        $estadoActual = $this->estado_actual ?: self::ESTADO_PENDIENTE;
        $historial = collect($this->historial_estados ?? []);
        $indiceActual = array_search($estadoActual, self::estadosFlujo(), true);
        $indiceActual = $indiceActual === false ? 0 : $indiceActual;

        return collect(self::estadosFlujo())->map(function (string $estado, int $indice) use ($historial, $indiceActual, $estadoActual) {
            $registro = $historial->firstWhere('estado', $estado);
            $fechaHora = $registro['fecha_hora'] ?? null;
            $momento = $fechaHora ? Carbon::parse($fechaHora) : null;

            return [
                'estado' => $estado,
                'descripcion' => $registro['descripcion'] ?? self::descripcionEstado($estado),
                'fecha' => $momento?->format('d/m/Y'),
                'hora' => $momento?->format('H:i'),
                'completado' => $indice <= $indiceActual,
                'actual' => $estado === $estadoActual,
            ];
        })->all();
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }
}
