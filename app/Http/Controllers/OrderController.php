<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('detalles.producto')
            ->where('usuario_id', Auth::id())
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(7);

        return view('orders.index', compact('pedidos'));
    }

    public function history()
    {
        $pedidos = Pedido::with('detalles.producto')
            ->where('usuario_id', Auth::id())
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(7);

        return view('orders.history', compact('pedidos'));
    }

    public function show(Pedido $pedido)
    {
        if ($pedido->usuario_id !== Auth::id()) {
            abort(403);
        }

        $pedido->load('detalles.producto', 'usuario');

        return view('orders.show', compact('pedido'));
    }
}
