<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// PUBLIC HOMEPAGE
Route::get('/', fn () => view('welcome'))->name('home');

// FOODSHARE AI CHATBOT
Route::post('/chatbot/message', [ChatbotController::class, 'message'])
    ->middleware('throttle:10,1')
    ->name('chatbot.message');

// REGISTRATION AND LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// AUTHENTICATED USER ROUTES
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // DONOR ROUTES
    Route::resource('donations', DonationController::class)
        ->except(['show'])
        ->middleware('role:donor');

    Route::get('/donations/{donation}', [DonationController::class, 'show'])
        ->name('donations.show');

    // RECIPIENT AND NGO REQUEST ROUTES
    Route::post('/donations/{donation}/request', [RequestController::class, 'store'])
        ->middleware('role:recipient,ngo')
        ->name('requests.store');

    Route::post('/requests/{request}/cancel', [RequestController::class, 'cancel'])
        ->middleware('role:recipient,ngo')
        ->name('requests.cancel');

    // MATCH ROUTES
    Route::post('/matches/{match}/status', [RequestController::class, 'updateStatus'])
        ->name('matches.status');

    Route::post('/matches/{match}/confirm', [RequestController::class, 'confirm'])
        ->name('matches.confirm');

    // NOTIFICATIONS
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
        ->name('notifications.read');

    // ADMIN SECTION
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/', [AdminController::class, 'index'])
                ->name('index');

            Route::get('/users', [AdminController::class, 'users'])
                ->name('users');

            Route::post('/users/{user}/verify', [AdminController::class, 'verify'])
                ->name('users.verify');

            Route::get('/reports', [AdminController::class, 'reports'])
                ->name('reports');

            // REPORT EXPORTS
            Route::get('/reports/export-csv', [AdminController::class, 'exportCsv'])
                ->name('reports.csv');

            Route::get('/reports/export-pdf', [AdminController::class, 'exportPdf'])
                ->name('reports.pdf');
        });

});
Route::middleware('auth')->group(function () {

    Route::get('/matches/{match}/messages', [\App\Http\Controllers\MessageController::class, 'index'])
        ->name('messages.index');

    Route::post('/matches/{match}/messages', [\App\Http\Controllers\MessageController::class, 'store'])
        ->name('messages.store');

});