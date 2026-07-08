<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemQuantityRequest;
use App\Models\Carrito;
use App\Models\DetalleCarrito;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index()
    {
        $items = collect();
        $total = 0;
        $hasUnavailableItems = false;

        if (Auth::check()) {
            $cart = Carrito::firstOrCreate([
                'usuario_id' => Auth::id(),
                'activo' => true,
            ]);

            $cart->load(['detalles.producto']);

            $items = $cart->detalles->map(function ($detail) {
                $unitPrice = (float) ($detail->producto->precio ?? 0);

                return [
                    'id' => $detail->id,
                    'producto_id' => $detail->producto_id,
                    'producto' => $detail->producto,
                    'cantidad' => $detail->cantidad,
                    'subtotal' => (float) $detail->subtotal,
                    'unit_price' => $unitPrice,
                    'stock' => (int) ($detail->producto->stock ?? 0),
                ];
            });

            $total = $items->sum('subtotal');
            $hasUnavailableItems = $items->contains(function ($item) {
                return (int) ($item['stock'] ?? 0) < 1 || (int) ($item['cantidad'] ?? 0) > (int) ($item['stock'] ?? 0);
            });
        }

        return view('cart.index', compact('items', 'total', 'hasUnavailableItems'));
    }

    public function add(AddToCartRequest $request)
    {
        $quantity = (int) $request->input('cantidad', 1);

        try {
            DB::transaction(function () use ($request, $quantity) {
                $producto = Producto::query()
                    ->whereKey($request->producto_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $producto->stock < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'El producto no está disponible actualmente.',
                    ]);
                }

                $cart = Carrito::firstOrCreate([
                    'usuario_id' => Auth::id(),
                    'activo' => true,
                ]);

                $detail = DetalleCarrito::query()
                    ->where('carrito_id', $cart->id)
                    ->where('producto_id', $producto->id)
                    ->lockForUpdate()
                    ->first();

                $newQuantity = ((int) ($detail->cantidad ?? 0)) + $quantity;

                if ($newQuantity > (int) $producto->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'La cantidad solicitada supera el stock disponible.',
                    ]);
                }

                if (! $detail) {
                    $detail = new DetalleCarrito([
                        'carrito_id' => $cart->id,
                        'producto_id' => $producto->id,
                    ]);
                }

                $detail->cantidad = $newQuantity;
                $detail->subtotal = $newQuantity * (float) $producto->precio;
                $detail->save();
            });
        } catch (ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->first() ?? 'No fue posible actualizar el carrito.';
            return back()->with('error', $message);
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(UpdateCartItemQuantityRequest $request)
    {
        $quantity = (int) $request->cantidad;

        $payload = DB::transaction(function () use ($request, $quantity) {
            $detalle = DetalleCarrito::query()
                ->with(['producto', 'carrito'])
                ->whereKey($request->detalle_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $detalle->carrito->usuario_id !== (int) Auth::id()) {
                return [
                    'status' => 403,
                    'body' => ['message' => 'No autorizado.'],
                ];
            }

            $producto = Producto::query()
                ->whereKey($detalle->producto_id)
                ->lockForUpdate()
                ->first();

            $stock = (int) ($producto->stock ?? 0);

            if ($quantity > $stock) {
                return [
                    'status' => 422,
                    'body' => [
                        'message' => 'La cantidad no puede superar el stock disponible.',
                        'stock' => $stock,
                    ],
                ];
            }

            $detalle->cantidad = $quantity;
            $detalle->subtotal = $quantity * (float) ($producto->precio ?? 0);
            $detalle->save();

            $cart = Carrito::with('detalles')
                ->where('id', $detalle->carrito_id)
                ->lockForUpdate()
                ->first();

            return [
                'status' => 200,
                'body' => [
                    'message' => 'Cantidad actualizada correctamente.',
                    'item' => [
                        'detalle_id' => (int) $detalle->id,
                        'cantidad' => (int) $detalle->cantidad,
                        'subtotal' => (float) $detalle->subtotal,
                    ],
                    'summary' => [
                        'items_count' => (int) $cart->detalles->sum('cantidad'),
                        'total' => (float) $cart->detalles->sum('subtotal'),
                    ],
                ],
            ];
        });

        return response()->json($payload['body'], $payload['status']);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'detalle_id' => ['required', 'integer', 'exists:detalle_carrito,id'],
        ]);

        $detalle = DetalleCarrito::with('carrito')->findOrFail($request->detalle_id);

        if ((int) $detalle->carrito->usuario_id !== (int) Auth::id()) {
            return back()->with('error', 'No puedes modificar un carrito que no te pertenece.');
        }

        $detalle->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }
}
