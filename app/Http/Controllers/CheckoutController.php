<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Carrito::with(['detalles.producto'])
            ->where('usuario_id', Auth::id())
            ->where('activo', true)
            ->first();

        $items = collect($cart?->detalles ?? []);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        foreach ($items as $detail) {
            $stock = (int) ($detail->producto->stock ?? 0);
            if ($stock < 1 || (int) $detail->cantidad > $stock) {
                return redirect()->route('cart.index')->with('error', 'Algunos productos del carrito ya no tienen stock suficiente. Ajusta las cantidades para continuar.');
            }
        }

        $subtotal = $items->sum('subtotal');
        $shipping = $subtotal >= 200000 ? 0 : 12000;
        $tax = round($subtotal * 0.19, 2);
        $total = $subtotal + $shipping;

        return view('checkout.index', compact('items', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function pay(Request $request)
    {
        $request->validate([
            'payment_method' => ['required', 'in:card,pse,cash'],
            'card_name' => ['nullable', 'string', 'max:120'],
            'card_number' => ['nullable', 'string', 'max:30'],
            'card_expiry' => ['nullable', 'string', 'max:10'],
            'card_cvc' => ['nullable', 'string', 'max:6'],
            'billing_email' => ['required', 'email', 'max:120'],
            'terms' => ['accepted'],
        ], [
            'payment_method.required' => 'Selecciona un método de pago.',
            'billing_email.required' => 'Ingresa un correo de facturación.',
            'terms.accepted' => 'Debes aceptar los términos para continuar.',
        ]);

        if ($request->payment_method === 'card') {
            $request->validate([
                'card_name' => ['required', 'string', 'max:120'],
                'card_number' => ['required', 'string', 'min:12', 'max:30'],
                'card_expiry' => ['required', 'string', 'max:10'],
                'card_cvc' => ['required', 'string', 'min:3', 'max:6'],
            ]);
        }

        try {
            $checkoutSummary = DB::transaction(function () use ($request) {
                $cart = Carrito::with(['detalles.producto'])
                    ->where('usuario_id', Auth::id())
                    ->where('activo', true)
                    ->lockForUpdate()
                    ->first();

                if (!($cart instanceof Carrito)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Tu carrito está vacío.',
                    ]);
                }

                $items = collect($cart->detalles);

                if ($items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Tu carrito está vacío.',
                    ]);
                }

                $productIds = $items->pluck('producto_id')->filter()->unique()->values();
                $products = Producto::query()
                    ->whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $orderLines = [];

                foreach ($items as $detail) {
                    $producto = $products->get((int) $detail->producto_id);

                    if (! $producto) {
                        throw ValidationException::withMessages([
                            'cart' => 'Uno de los productos del carrito ya no está disponible.',
                        ]);
                    }

                    $cantidad = (int) $detail->cantidad;
                    $stockActual = (int) $producto->stock;

                    if ($stockActual < 1 || $cantidad > $stockActual) {
                        throw ValidationException::withMessages([
                            'cart' => "Stock insuficiente para {$producto->nombre}.",
                        ]);
                    }

                    $valorUnitario = (float) $producto->precio;
                    $lineSubtotal = $valorUnitario * $cantidad;
                    $ivaPorcentaje = 19;
                    $lineIva = round($lineSubtotal * ($ivaPorcentaje / 100), 2);
                    $lineTotal = $lineSubtotal + $lineIva;

                    $subtotal += $lineSubtotal;

                    $orderLines[] = [
                        'producto_id' => (int) $producto->id,
                        'cantidad' => $cantidad,
                        'valor_producto' => $valorUnitario,
                        'iva_porcentaje' => $ivaPorcentaje,
                        'subtotal' => $lineSubtotal,
                        'iva' => $lineIva,
                        'total' => $lineTotal,
                    ];
                }

                $shipping = $subtotal >= 200000 ? 0 : 12000;
                $total = $subtotal + $shipping;

                $codFactura = random_int(100000, 999999);
                while (Pedido::where('cod_factura', $codFactura)->exists()) {
                    $codFactura = random_int(100000, 999999);
                }

                $pedido = Pedido::create([
                    'usuario_id' => Auth::id(),
                    'cod_factura' => $codFactura,
                    'fecha' => now()->toDateString(),
                    'canal_venta' => 'Checkout MVP',
                    'valor' => $total,
                    'estado_actual' => Pedido::ESTADO_PENDIENTE,
                    'historial_estados' => [
                        [
                            'estado' => Pedido::ESTADO_PENDIENTE,
                            'fecha_hora' => now()->toIso8601String(),
                            'descripcion' => 'El pedido fue generado y quedó a la espera de confirmación.',
                        ],
                    ],
                ]);

                foreach ($orderLines as $line) {
                    DetallePedido::create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $line['producto_id'],
                        'cantidad' => $line['cantidad'],
                        'valor_producto' => $line['valor_producto'],
                        'iva_porcentaje' => $line['iva_porcentaje'],
                        'subtotal' => $line['subtotal'],
                        'iva' => $line['iva'],
                        'total' => $line['total'],
                    ]);

                    $producto = $products->get($line['producto_id']);
                    $producto->stock = max(0, (int) $producto->stock - (int) $line['cantidad']);
                    $producto->save();
                }

                $cart->detalles()->delete();
                $cart->activo = false;
                $cart->save();

                return [
                    'order_id' => $pedido->id,
                    'invoice' => $pedido->cod_factura,
                    'amount' => $total,
                ];
            });
        } catch (ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->first() ?? 'No fue posible completar la compra.';
            return redirect()->route('cart.index')->with('error', $message);
        }

        session()->put('checkout_success', [
            'order_id' => $checkoutSummary['order_id'],
            'invoice' => $checkoutSummary['invoice'],
            'amount' => $checkoutSummary['amount'],
            'method' => $request->payment_method,
            'auth_code' => strtoupper(substr(md5((string) now()->timestamp), 0, 10)),
            'email' => $request->billing_email,
        ]);

        return redirect()->route('checkout.success');
    }

    public function success()
    {
        $payment = session('checkout_success');

        if (! $payment) {
            return redirect()->route('cart.index');
        }

        return view('checkout.success', compact('payment'));
    }
}
