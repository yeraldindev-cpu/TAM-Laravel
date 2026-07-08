<?php

use App\Models\Producto;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('products:normalize-images', function () {
    $updated = 0;
    $total = 0;
    $placeholder = 'assets/img/placeholders/producto.svg';

    Producto::query()->chunkById(100, function ($products) use (&$updated, &$total, $placeholder) {
        foreach ($products as $product) {
            $total++;

            $resolved = (string) $product->imagen;
            $raw = (string) ($product->getRawOriginal('imagen') ?? '');
            $rawNormalized = ltrim(str_replace('\\', '/', $raw), '/');

            if ($resolved === '' || $resolved === $placeholder) {
                continue;
            }

            if ($resolved === $rawNormalized) {
                continue;
            }

            $product->imagen = $resolved;
            $product->save();
            $updated++;
        }
    });

    $this->info("Productos revisados: {$total}");
    $this->info("Rutas de imagen normalizadas: {$updated}");
})->purpose('Normaliza y guarda rutas reales de imágenes de productos');
