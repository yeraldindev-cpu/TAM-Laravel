<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Producto::with('subcategoria.categoria')
            ->where('stock', '>', 10)
            ->orderByDesc('stock')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('home', compact('featuredProducts'));
    }
}