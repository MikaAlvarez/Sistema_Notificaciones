<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard protegido
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas protegidas
Route::middleware('auth')->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Mensajes
    Route::get('/mensajes', [MessageController::class, 'index'])->name('mensajes.index');
    Route::get('/mensajes/{id}', [MessageController::class, 'show'])->name('mensajes.chat');
    Route::post('/mensajes', [MessageController::class, 'store'])->name('mensajes.store');

    // 🔔 Notificaciones
    Route::post('/notificar', [MessageController::class, 'notifyAll'])->name('notificar');

    Route::get('/notificaciones-cargadas', function () {
        return auth()->user()->notifications
            ->whereNull('read_at')
            ->pluck('data');
    });

    // 🔔 Marcar notificaciones como leídas
    Route::post('/notificaciones/leer', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['ok' => true]);
    })->name('notificaciones.leer');

});

require __DIR__.'/auth.php';
Broadcast::routes();
