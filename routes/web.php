<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Site público ────────────────────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/leiloes', [SiteController::class, 'auctions'])->name('auctions');
Route::get('/leilao/{slug}', [SiteController::class, 'auction'])->name('auction');
Route::get('/lote/{slug}', [SiteController::class, 'lot'])->name('lot');
Route::get('/meus-lances', [SiteController::class, 'myBids'])->name('my-bids');
Route::get('/como-funciona', [SiteController::class, 'howItWorks'])->name('how-it-works');

// ─── Autenticação (só visitante, layout em branco) ───────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Área do leiloeiro (sidebar + topbar, auth-gated mock) ───
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/leiloes', [AppController::class, 'auctions'])->name('app.auctions');
    Route::get('/app/lotes', [AppController::class, 'lots'])->name('app.lots');
    Route::get('/app/lotes/{id}', [AppController::class, 'lotEditor'])->name('app.lot-editor');
    Route::get('/app/arremates', [AppController::class, 'awards'])->name('app.awards');
    Route::get('/app/participantes', [AppController::class, 'bidders'])->name('app.bidders');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
