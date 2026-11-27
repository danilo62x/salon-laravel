<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer) ───────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/servicos', [SiteController::class, 'services'])->name('services');
Route::get('/profissionais', [SiteController::class, 'professionals'])->name('professionals');
Route::get('/agendar', [SiteController::class, 'booking'])->name('booking');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only, blank layout) ─────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (recepção/gestão — sidebar + topbar, auth-gated mock) ─────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/agenda', [AppController::class, 'agenda'])->name('app.agenda');
    Route::get('/app/comandas', [AppController::class, 'commands'])->name('app.commands');
    Route::get('/app/servicos', [AppController::class, 'services'])->name('app.services');
    Route::get('/app/profissionais', [AppController::class, 'professionals'])->name('app.professionals');
    Route::get('/app/clientes', [AppController::class, 'clients'])->name('app.clients');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
