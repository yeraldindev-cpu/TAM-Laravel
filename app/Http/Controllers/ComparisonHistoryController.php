<?php

namespace App\Http\Controllers;

use App\Models\HistorialComparacion;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ComparisonHistoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $rows = HistorialComparacion::query()
            ->where('usuario_id', $user->id)
            ->orderByDesc('id')
            ->limit(60)
            ->get();

        $entries = $rows->map(function (HistorialComparacion $row) {
            $productIds = $this->extractProductIds($row);
            $productsById = Producto::query()
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            $products = collect($productIds)
                ->map(function (int $id) use ($productsById) {
                    $product = $productsById->get($id);

                    if (! $product) {
                        return null;
                    }

                    return [
                        'id' => (int) $product->id,
                        'name' => (string) $product->nombre,
                        'price' => (float) $product->precio,
                        'image' => asset($product->imagen ?: 'assets/img/placeholders/producto.svg'),
                        'description' => (string) ($product->descripcion ?? ''),
                        'specs' => $this->normalizeSpecs($product->caracteristicas_tecnicas),
                    ];
                })
                ->filter()
                ->values();

            return [
                'id' => (int) $row->id,
                'createdAt' => optional($row->created_at)->toIso8601String(),
                'signature' => (string) ($row->detalle_comparacion ?? ''),
                'products' => $products->toArray(), // Convertir a array para JSON serialization
            ];
        })->values()->toArray(); // Asegurar conversión completa a array

        return response()->json([
            'entries' => $entries,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $payload = $request->validate([
            'signature' => ['nullable', 'string', 'max:100'],
            'product_ids' => ['required', 'array', 'min:2', 'max:4'],
            'product_ids.*' => ['required', 'integer'],
        ]);

        $requestedIds = array_values(array_unique(array_map('intval', $payload['product_ids'])));
        $productIds = Producto::query()
            ->whereIn('id', $requestedIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        if (count($productIds) < 2) {
            return response()->json([
                'entry' => null,
                'deduped' => false,
                'skipped' => true,
                'message' => 'No hay suficientes productos vigentes para guardar el historial.',
            ]);
        }

        $signature = trim((string) ($payload['signature'] ?? ''));
        if ($signature === '') {
            $signature = $this->buildSignature($productIds);
        }

        $signature = substr($signature, 0, 100);

        $latest = HistorialComparacion::query()
            ->where('usuario_id', $user->id)
            ->orderByDesc('id')
            ->first();

        if ($latest && (string) $latest->detalle_comparacion === $signature) {
            return response()->json([
                'entry' => ['id' => (int) $latest->id],
                'deduped' => true,
            ]);
        }

        $paddedProductIds = array_pad($productIds, 4, null);

        $row = HistorialComparacion::create([
            'usuario_id' => $user->id,
            'fecha' => Carbon::today()->toDateString(),
            'detalle_comparacion' => $signature,
            'producto_id_1' => $paddedProductIds[0],
            'producto_id_2' => $paddedProductIds[1],
            'producto_id_3' => $paddedProductIds[2] ?? null,
            'producto_id_4' => $paddedProductIds[3] ?? null,
        ]);

        return response()->json([
            'entry' => ['id' => (int) $row->id],
            'deduped' => false,
        ], 201);
    }

    public function destroy(Request $request, HistorialComparacion $historialComparacion): JsonResponse
    {
        if ((int) $historialComparacion->usuario_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $historialComparacion->delete();

        return response()->json(['ok' => true]);
    }

    public function clear(Request $request): JsonResponse
    {
        HistorialComparacion::query()
            ->where('usuario_id', $request->user()->id)
            ->delete();

        return response()->json(['ok' => true]);
    }

    private function normalizeSpecs(?string $raw): array
    {
        $raw = trim((string) $raw);

        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        return [
            'detalle' => $raw,
        ];
    }

    private function extractProductIds(HistorialComparacion $row): array
    {
        $ids = [];

        if ($row->producto_id_1) {
            $ids[] = (int) $row->producto_id_1;
        }

        if ($row->producto_id_2) {
            $ids[] = (int) $row->producto_id_2;
        }

        if ($row->producto_id_3) {
            $ids[] = (int) $row->producto_id_3;
        }

        if ($row->producto_id_4) {
            $ids[] = (int) $row->producto_id_4;
        }

        return array_values(array_unique($ids));
    }

    private function buildSignature(array $productIds): string
    {
        $joined = implode(',', $productIds);
        $hash = substr(sha1($joined), 0, 12);

        return "ids={$joined}|sig={$hash}";
    }
}
