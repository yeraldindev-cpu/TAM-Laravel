<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';
    protected $fillable = ['subcategoria_id', 'nombre', 'descripcion', 'precio', 'costo', 'stock', 'caracteristicas_tecnicas', 'imagen'];

    protected static ?array $imageLookup = null;

    public function subcategoria(): BelongsTo
    {
        return $this->belongsTo(Subcategoria::class, 'subcategoria_id');
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'producto_id');
    }

    public function getRatingSummaryAttribute(): array
    {
        $ratings = $this->calificaciones()->pluck('puntuacion')->filter();
        $count = $ratings->count();
        $average = $count > 0 ? round((float) $ratings->avg(), 1) : 0.0;
        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

        foreach ($ratings as $score) {
            $normalizedScore = (int) $score;
            if (isset($distribution[$normalizedScore])) {
                $distribution[$normalizedScore]++;
            }
        }

        return [
            'average' => $average,
            'count' => $count,
            'distribution' => $distribution,
        ];
    }

    public function userRatingFor(?int $userId): ?Calificacion
    {
        if ($userId === null) {
            return null;
        }

        return $this->calificaciones()->where('usuario_id', $userId)->first();
    }

    public function canBeRatedBy(?int $userId): bool
    {
        if ($userId === null) {
            return false;
        }

        return Pedido::query()
            ->where('usuario_id', $userId)
            ->whereNotIn('estado_actual', [Pedido::ESTADO_CANCELADO, Pedido::ESTADO_PENDIENTE])
            ->whereHas('detalles', function ($query) {
                $query->where('producto_id', $this->id);
            })
            ->exists();
    }

    public function getImagenAttribute($value): string
    {
        return $this->resolveImagePath($value);
    }

    protected function resolveImagePath(?string $storedPath): string
    {
        $placeholder = 'assets/img/placeholders/producto.svg';
        $candidate = trim((string) $storedPath);

        if ($candidate !== '') {
            $candidate = ltrim(str_replace('\\', '/', $candidate), '/');

            if (is_file(public_path($candidate))) {
                return $candidate;
            }

            if (! Str::startsWith($candidate, 'assets/img/')) {
                $prefixed = 'assets/img/' . $candidate;
                if (is_file(public_path($prefixed))) {
                    return $prefixed;
                }
            }

            $fromStoredName = $this->searchImage(pathinfo($candidate, PATHINFO_FILENAME));
            if ($fromStoredName !== null) {
                return $fromStoredName;
            }
        }

        $fromProductName = $this->searchImage((string) $this->nombre);
        if ($fromProductName !== null) {
            return $fromProductName;
        }

        return $placeholder;
    }

    protected function searchImage(string $query): ?string
    {
        $lookup = self::buildImageLookup();
        $normalizedQuery = self::normalizeImageText($query);

        if ($normalizedQuery === '') {
            return null;
        }

        if (isset($lookup['by_key'][$normalizedQuery])) {
            return $lookup['by_key'][$normalizedQuery][0];
        }

        $tokens = array_values(array_filter(explode(' ', $normalizedQuery), function ($token) {
            return strlen($token) >= 3 && ! in_array($token, [
                'imagen', 'fondo', 'white', 'background', 'primera', 'segunda', 'tercera',
                'cuarta', 'quinta', 'sexta', 'septima', 'octava', 'novena', 'decima',
                'eleven', 'laptop', 'plus', 'gen', 'pro', 'gaming', 'transparent',
            ], true);
        }));

        if ($tokens === []) {
            return null;
        }

        $bestMatch = null;
        $bestScore = 0;

        foreach ($lookup['all'] as $item) {
            $score = 0;

            foreach ($tokens as $token) {
                if (str_contains($item['key'], $token)) {
                    $score++;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $item['path'];
            }
        }

        return $bestScore > 0 ? $bestMatch : null;
    }

    protected static function buildImageLookup(): array
    {
        if (self::$imageLookup !== null) {
            return self::$imageLookup;
        }

        $root = public_path('assets/img');
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'];
        $byKey = [];
        $all = [];

        if (is_dir($root)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                $ext = strtolower((string) $file->getExtension());
                if (! in_array($ext, $allowedExt, true)) {
                    continue;
                }

                $relativePath = str_replace('\\', '/', substr($file->getPathname(), strlen(public_path()) + 1));

                // Excluye placeholders para no pisar una imagen válida durante el matching.
                if (str_contains($relativePath, '/placeholders/')) {
                    continue;
                }

                $key = self::normalizeImageText(pathinfo($file->getFilename(), PATHINFO_FILENAME));
                if ($key === '') {
                    continue;
                }

                $byKey[$key] ??= [];
                $byKey[$key][] = $relativePath;
                $all[] = ['key' => $key, 'path' => $relativePath];
            }
        }

        self::$imageLookup = ['by_key' => $byKey, 'all' => $all];

        return self::$imageLookup;
    }

    protected static function normalizeImageText(string $value): string
    {
        $normalized = Str::of($value)
            ->lower()
            ->ascii()
            ->replace(['_', '-', '.'], ' ')
            ->replaceMatches('/[^a-z0-9\s]/', ' ')
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->value();

        return $normalized;
    }
}
