<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\StoreController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// Tienda
Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/nosotros', [AboutController::class, 'show'])->name('about');
Route::get('/preguntas', [InquiryController::class, 'create'])->name('inquiries.create');
Route::post('/preguntas', [InquiryController::class, 'store'])->middleware('throttle:5,10')->name('inquiries.store');

Route::get('/carrito', [CartController::class, 'show'])->name('cart.show');
Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrito/{product}', [CartController::class, 'update'])->whereNumber('product')->name('cart.update');
Route::delete('/carrito/{product}', [CartController::class, 'remove'])->whereNumber('product')->name('cart.remove');
Route::post('/carrito/cupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::delete('/carrito/cupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::post('/pedido', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/pedido/{number}/gracias', [CheckoutController::class, 'thanks'])->name('checkout.thanks');

// Panel del administrador
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1');
    });

    Route::middleware(['auth', EnsureAdmin::class])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('/pedidos', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/pedidos/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::put('/pedidos/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');

        Route::resource('productos', Admin\ProductController::class)
            ->except('show')->parameters(['productos' => 'product'])->names('products');
        Route::resource('banners', Admin\BannerController::class)->except('show')->names('banners');
        Route::resource('cupones', Admin\CouponController::class)
            ->except('show')->parameters(['cupones' => 'coupon'])->names('coupons');

        Route::get('/preguntas', [Admin\InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/preguntas/{inquiry}', [Admin\InquiryController::class, 'show'])->name('inquiries.show');
        Route::put('/preguntas/{inquiry}', [Admin\InquiryController::class, 'update'])->name('inquiries.update');
        Route::post('/preguntas/{inquiry}/responder', [Admin\InquiryController::class, 'reply'])->name('inquiries.reply');

        Route::get('/envios', [Admin\ShippingController::class, 'index'])->name('shipping.index');
        Route::put('/envios/tarima', [Admin\ShippingController::class, 'updatePallet'])->name('shipping.pallet');
        Route::get('/envios/{rate}', [Admin\ShippingController::class, 'edit'])->whereNumber('rate')->name('shipping.edit');
        Route::put('/envios/{rate}', [Admin\ShippingController::class, 'update'])->whereNumber('rate')->name('shipping.update');

        Route::get('/nosotros', [Admin\AboutController::class, 'index'])->name('about.index');
        Route::get('/nosotros/{section}', [Admin\AboutController::class, 'edit'])->name('about.edit');
        Route::put('/nosotros/{section}', [Admin\AboutController::class, 'update'])->name('about.update');

        Route::get('/ajustes', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/ajustes', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
