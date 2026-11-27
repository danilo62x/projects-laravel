<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketingController;
use Illuminate\Support\Facades\Route;

// ─── Public site ─────────────────────────────────────────────
Route::get('/', [MarketingController::class, 'landing'])->name('home');
Route::get('/contato', [MarketingController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/esqueci-senha', [AuthController::class, 'showForgotPassword'])->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (auth-gated, mock) ──────────────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/projetos', [AppController::class, 'projects'])->name('app.projects');
    Route::get('/app/quadro/{id}', [AppController::class, 'board'])->whereNumber('id')->name('app.board');
    Route::get('/app/tarefa/{id}', [AppController::class, 'task'])->whereNumber('id')->name('app.task');
    Route::get('/app/minhas-tarefas', [AppController::class, 'myTasks'])->name('app.my-tasks');
    Route::get('/app/calendario', [AppController::class, 'calendar'])->name('app.calendar');
    Route::get('/app/timeline', [AppController::class, 'timeline'])->name('app.timeline');
    Route::get('/app/equipe', [AppController::class, 'team'])->name('app.team');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
