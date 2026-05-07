<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\SupportController;

// Главная страница
Route::get('/', [EmailController::class, 'inbox'])->name('home');

// Аутентификация (доступна всем)
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Все маршруты для работы с письмами требуют авторизации
Route::middleware('auth')->group(function () {
    Route::get('/emails/inbox', [EmailController::class, 'inbox'])->name('emails.inbox');
    Route::get('/emails/sent', [EmailController::class, 'sent'])->name('emails.sent');   // <-- Добавлен
    Route::get('/emails/starred', [EmailController::class, 'starred'])->name('emails.starred');
    Route::get('/emails/trash', [EmailController::class, 'trash'])->name('emails.trash');
    Route::post('/emails/send', [EmailController::class, 'send'])->name('emails.send');
    Route::patch('/emails/{id}/star', [EmailController::class, 'toggleStar'])->name('emails.toggleStar');
    Route::delete('/emails/{id}', [EmailController::class, 'destroy'])->name('emails.destroy');
    Route::get('/emails/search', [EmailController::class, 'search'])->name('emails.search');
    
    // Просмотр отдельного письма (обязательно после всех префиксных маршрутов)
    Route::get('/emails/{id}', [EmailController::class, 'show'])->name('emails.show');
});

// Поддержка (отдельно, можно под auth или без)
Route::post('/support', [SupportController::class, 'send'])->name('support.send');
Route::delete('/emails/{id}/force', [EmailController::class, 'forceDestroy'])->name('emails.forceDestroy');