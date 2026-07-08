<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ComparisonHistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MobileAppController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('root');
Route::get('/TAM-Laravel/public', [HomeController::class, 'index']);
Route::get('/TAM-Laravel/public/', [HomeController::class, 'index']);

Route::get('/inicio', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.post');
    Route::get('verify', [AuthController::class, 'showVerify'])->name('verify');
    Route::post('verify', [AuthController::class, 'verify'])->name('verify.post');
    Route::post('resend-verification', [AuthController::class, 'resendVerification'])->name('resend.verification');

    Route::get('forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'sendResetCode'])->name('password.email');
    Route::get('reset-password', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth.redirect')->group(function () {
    Route::get('perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('perfil/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('perfil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::post('cart/add', [CartController::class, 'add'])->middleware('auth.redirect')->name('cart.add');
Route::post('cart/update', [CartController::class, 'update'])->middleware('auth.redirect')->name('cart.update');
Route::post('cart/remove', [CartController::class, 'remove'])->middleware('auth.redirect')->name('cart.remove');
Route::middleware('auth.redirect')->group(function () {
    Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('checkout/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');
    Route::get('checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('pedidos/historial', [OrderController::class, 'history'])->name('orders.history');
    Route::get('pedidos/{pedido}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('comparador/historial/data', [ComparisonHistoryController::class, 'index'])->name('comparador.history.data');
    Route::post('comparador/historial/data', [ComparisonHistoryController::class, 'store'])->name('comparador.history.store');
    Route::delete('comparador/historial/data/{historialComparacion}', [ComparisonHistoryController::class, 'destroy'])->name('comparador.history.destroy');
    Route::delete('comparador/historial/data', [ComparisonHistoryController::class, 'clear'])->name('comparador.history.clear');
});

Route::view('contacto', 'contact')->name('contact');
Route::view('comparador', 'comparador')->name('comparador');
Route::view('comparador/historial', 'comparador-historial')->name('comparador.history');
Route::view('favoritos', 'favoritos')->name('favorites.index');
Route::view('terminos', 'legal.terms')->name('terms');
Route::get('aplicacion-movil', [MobileAppController::class, 'index'])->name('mobile.app');

Route::get('catalogo', [ProductController::class, 'index'])->name('products.index');
Route::get('producto/{producto}', [ProductController::class, 'show'])->name('products.show');
Route::post('producto/{producto}/calificaciones', [ProductController::class, 'storeRating'])->middleware('auth.redirect')->name('products.ratings.store');
Route::get('producto.php', [ProductController::class, 'legacyShow'])->name('products.legacy.show');

Route::redirect('index.html', '/');
Route::redirect('public/login', '/login');
Route::redirect('public/register', '/register');
Route::redirect('public/forgot-password', '/forgot-password');
Route::redirect('public/reset-password', '/reset-password');
Route::redirect('catalogo.html', '/catalogo');
Route::redirect('carrito.html', '/cart');
Route::redirect('carrito', '/cart');
Route::redirect('comparador.html', '/comparador');
Route::redirect('contacto.html', '/contacto');
Route::redirect('login.html', '/login');
Route::redirect('register.html', '/register');
Route::redirect('forgot_password.html', '/forgot-password');
Route::redirect('reset_password.html', '/reset-password');

// Compatibilidad para acceso desde subcarpeta en XAMPP (ej. /TAM-LARAVEL/public/login)
Route::prefix('TAM-LARAVEL/public')->group(function () {
    Route::redirect('/', '/');
    Route::redirect('login', '/login');
    Route::redirect('register', '/register');
    Route::redirect('forgot-password', '/forgot-password');
    Route::redirect('reset-password', '/reset-password');
    Route::redirect('inicio', '/inicio');
});
