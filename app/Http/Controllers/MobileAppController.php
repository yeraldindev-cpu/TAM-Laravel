<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class MobileAppController extends Controller
{
    public function index(): View
    {
        $apkRelativePath = $this->resolveApkPath();
        $apkAvailable = $apkRelativePath !== null && file_exists(public_path($apkRelativePath));

        return view('mobile.app', [
            'apkAvailable' => $apkAvailable,
            'apkRelativePath' => $apkRelativePath ?? '',
        ]);
    }

    protected function resolveApkPath(): ?string
    {
        $configuredPath = ltrim((string) config('mobile.apk_relative_path', ''), '/');

        $candidates = array_values(array_filter([
            $configuredPath !== '' ? $configuredPath : null,
            'assets/movil/Tam_v1.6.apk',
            'assets/movil/Tam_v1.5.apk',
            'assets/movil/tam-mobile.apk',
            'assets/movil/archivo.apk',
            'assets/movil/app.apk',
        ]));

        foreach ($candidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                return $candidate;
            }
        }

        $directory = public_path('assets/movil');
        if (is_dir($directory)) {
            $apkFiles = glob($directory . DIRECTORY_SEPARATOR . '*.apk');
            if (!empty($apkFiles)) {
                sort($apkFiles);
                $firstFile = reset($apkFiles);
                $relativePath = str_replace('\\', '/', str_replace(public_path() . DIRECTORY_SEPARATOR, '', $firstFile));

                return $relativePath;
            }
        }

        return null;
    }
}
