<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Subcategoria;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:subcategorias,id'],
            'brand' => ['nullable', 'string', 'max:80'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'availability' => ['nullable', 'in:all,in_stock,out_of_stock'],
            'sort' => ['nullable', 'in:recientes,precio-asc,precio-desc,alfa-asc,alfa-desc'],
            // Reservados para evolución de catálogo con reseñas/calificaciones.
            'rating_min' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'reviews_min' => ['nullable', 'integer', 'min:0'],
        ]);

        $query = Producto::query()
            ->with('subcategoria.categoria')
            ->withAvg('calificaciones as average_rating', 'puntuacion')
            ->withCount('calificaciones as reviews_count');

        if ($search = ($validated['search'] ?? null)) {
            $query->where('nombre', 'like', "%{$search}%");
        }

        if ($categoryId = ($validated['category_id'] ?? null)) {
            $query->whereHas('subcategoria', function ($subQuery) use ($categoryId) {
                $subQuery->where('categoria_id', $categoryId);
            });
        }

        if ($subcategoryId = ($validated['subcategory_id'] ?? null)) {
            $query->where('subcategoria_id', $subcategoryId);
        }

        if ($brand = ($validated['brand'] ?? null)) {
            $query->where('marca', 'like', "%{$brand}%");
        }

        if (array_key_exists('min_price', $validated) && $validated['min_price'] !== null) {
            $query->where('precio', '>=', (float) $validated['min_price']);
        }

        if (array_key_exists('max_price', $validated) && $validated['max_price'] !== null) {
            $query->where('precio', '<=', (float) $validated['max_price']);
        }

        $availability = $validated['availability'] ?? 'all';
        if ($availability === 'in_stock') {
            $query->where('stock', '>', 0);
        } elseif ($availability === 'out_of_stock') {
            $query->where('stock', '<=', 0);
        }

        if (array_key_exists('rating_min', $validated) && $validated['rating_min'] !== null) {
            $query->having('average_rating', '>=', (float) $validated['rating_min']);
        }

        if (array_key_exists('reviews_min', $validated) && $validated['reviews_min'] !== null) {
            $query->having('reviews_count', '>=', (int) $validated['reviews_min']);
        }

        switch ($validated['sort'] ?? 'recientes') {
            case 'recientes':
                $query->orderByDesc('created_at');
                break;
            case 'precio-asc':
                $query->orderBy('precio', 'asc');
                break;
            case 'precio-desc':
                $query->orderBy('precio', 'desc');
                break;
            case 'alfa-asc':
                $query->orderBy('nombre', 'asc');
                break;
            case 'alfa-desc':
                $query->orderBy('nombre', 'desc');
                break;
            default:
                $query->orderByDesc('created_at');
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Categoria::query()
            ->selectRaw('MIN(id) as id, descripcion')
            ->groupBy('descripcion')
            ->orderBy('descripcion')
            ->get();

        $subcategories = Subcategoria::query()
            ->selectRaw('MIN(id) as id, categoria_id, descripcion')
            ->groupBy('categoria_id', 'descripcion')
            ->orderBy('descripcion')
            ->get();

        $brands = Producto::query()
            ->whereNotNull('marca')
            ->where('marca', '<>', '')
            ->orderBy('marca')
            ->distinct()
            ->pluck('marca');

        return view('products.index', compact('products', 'categories', 'subcategories', 'brands'));
    }

    public function show(Producto $producto)
    {
        $producto->load('subcategoria.categoria');
        return view('products.show', compact('producto'));
    }

    public function storeRating(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'puntuacion' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $user = $request->user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Debes iniciar sesión para calificar.'], 401)
                : redirect()->route('login');
        }

        if (! $this->userHasPurchasedProduct($producto, $user->id)) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Solo puedes calificar productos que hayas comprado.'], 422)
                : back()->with('error', 'Solo puedes calificar productos que hayas comprado.');
        }

        $rating = Calificacion::query()
            ->where('producto_id', $producto->id)
            ->where('usuario_id', $user->id)
            ->first();

        if ($rating) {
            $rating->update(['puntuacion' => $validated['puntuacion']]);
        } else {
            Calificacion::create([
                'producto_id' => $producto->id,
                'usuario_id' => $user->id,
                'estado' => 'publicada',
                'puntuacion' => $validated['puntuacion'],
            ]);
        }

        return $request->expectsJson()
            ? response()->json(['message' => 'Calificación guardada.', 'puntuacion' => $validated['puntuacion']])
            : back()->with('success', 'Tu calificación fue registrada.');
    }

    public function legacyShow(Request $request)
    {
        $productId = intval($request->query('id', 0));

        if ($productId <= 0) {
            abort(404);
        }

        $producto = Producto::with('subcategoria.categoria')->findOrFail($productId);

        return view('products.show', compact('producto'));
    }

    private function userHasPurchasedProduct(Producto $producto, int $userId): bool
    {
        return Pedido::query()
            ->where('usuario_id', $userId)
            ->whereNotIn('estado_actual', [Pedido::ESTADO_CANCELADO, Pedido::ESTADO_PENDIENTE])
            ->whereHas('detalles', function ($query) use ($producto) {
                $query->where('producto_id', $producto->id);
            })
            ->exists();
    }
}
