<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\ProductFeedController;
use App\Http\Controllers\ServicePageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Public Universe: Leña & Calor (default)
Route::get('/', [HomeController::class, 'lena'])->name('home.lena');
Route::get('/c/{slug}', [CatalogController::class, 'category'])->name('lena.category');
Route::get('/buscar', [CatalogController::class, 'search'])->name('lena.search');
Route::get('/p/{slug}', [CatalogController::class, 'product'])->name('lena.product');
Route::post('/productos/{product}/opiniones', [CatalogController::class, 'storeReview'])
    ->middleware('throttle:forms')
    ->name('products.reviews.store');

// Public Universe: PlayStation 5 (/ps5 and /ps5/*)
Route::prefix('ps5')->group(function () {
    Route::get('/', [HomeController::class, 'ps5'])->name('home.ps5');
    Route::get('/c/{slug}', [CatalogController::class, 'category'])->name('ps5.category');
    Route::get('/buscar', [CatalogController::class, 'search'])->name('ps5.search');
    Route::get('/p/{slug}', [CatalogController::class, 'product'])->name('ps5.product');
    Route::post('/pack/agregar', [CartController::class, 'addPack'])->name('ps5.pack.add');
});

// Unified Cart & Checkout
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrito/actualizar', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/eliminar', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::get('/checkout/totales', [CheckoutController::class, 'totals'])->name('checkout.totals');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:checkout')
    ->name('checkout.store');
Route::get('/pedido/{order}/confirmacion', [CheckoutController::class, 'confirmation'])->name('orders.confirmation');
Route::get('/seguimiento/{token}', [CheckoutController::class, 'track'])->name('orders.track');
Route::get('/admin-comprobantes/{payment}', [PaymentProofController::class, 'show'])
    ->middleware('auth')
    ->name('admin.payment-proof');
Route::get('/facturas/{uuid}/pdf', [AccountController::class, 'downloadPublicInvoice'])->name('invoices.public.pdf');

// Customer Account & Auth
Route::middleware('guest')->group(function () {
    Route::get('/entrar', [AccountController::class, 'loginForm'])->name('login');
    Route::post('/entrar', [AccountController::class, 'login'])->middleware('throttle:auth');
    Route::get('/registro', [AccountController::class, 'registerForm'])->name('register');
    Route::post('/registro', [AccountController::class, 'register'])->middleware('throttle:auth');
});

Route::middleware('auth')->group(function () {
    Route::get('/cuenta', [AccountController::class, 'index'])->name('account.index');
    Route::post('/salir', [AccountController::class, 'logout'])->name('logout');
    Route::get('/cuenta/facturas/{invoice}/pdf', [AccountController::class, 'downloadInvoice'])->name('account.invoices.pdf');
});

// Services, Forms & Editorial Pages
Route::get('/plan-invierno', [ServicePageController::class, 'winterPlanForm'])->name('winter-plan.form');
Route::post('/plan-invierno', [ServicePageController::class, 'storeWinterPlan'])->middleware('throttle:forms');

Route::get('/asesoramiento-estufas', [ServicePageController::class, 'stoveAdviceForm'])->name('stove-advice.form');
Route::post('/asesoramiento-estufas', [ServicePageController::class, 'storeStoveAdvice'])->middleware('throttle:forms');

Route::get('/contacto', [ServicePageController::class, 'contactForm'])->name('contact.form');
Route::post('/contacto', [ServicePageController::class, 'storeContact'])->middleware('throttle:forms');

Route::post('/newsletter', [ServicePageController::class, 'storeNewsletter'])->middleware('throttle:forms');
Route::post('/alertas-stock', [ServicePageController::class, 'storeStockAlert'])->middleware('throttle:forms');

Route::get('/faq', [ServicePageController::class, 'faq'])->name('faq.index');
Route::get('/paginas/{slug}', [ServicePageController::class, 'page'])->name('pages.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/productos.xml', [ProductFeedController::class, 'index'])->name('products.feed');

// Site statistics beacons (resources/js/analytics.js), read in the admin "Statistiques" page
Route::middleware('throttle:analytics')->group(function () {
    Route::post('/estadisticas/visita', [AnalyticsController::class, 'hit'])->name('analytics.hit');
    Route::post('/estadisticas/formulario', [AnalyticsController::class, 'formEvent'])->name('analytics.form');
});
