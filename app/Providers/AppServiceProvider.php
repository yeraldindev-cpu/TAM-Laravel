<?php

namespace App\Providers;

use App\Models\Carrito;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.header', function ($view) {
            $cartCount = 0;

            if (Auth::check()) {
                $cart = Carrito::where('usuario_id', Auth::id())
                    ->where('activo', true)
                    ->with('detalles')
                    ->first();

                $cartCount = $cart ? $cart->detalles->sum('cantidad') : 0;
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
