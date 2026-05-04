<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DraftController;
use App\Http\Controllers\EmailsController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\SentEmailController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── AUTH ──
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── PROTECTED (semua user yang login) ──
Route::middleware('admin')->group(function () {
    Route::get('/swiftmail', function () {
        return view('swiftmail');
    })->name('swiftmail');

    Route::post('/send-mail',              [EmailsController::class,    'welcomeEmail'])->name('send.mail');
    Route::get('/inbox/emails',            [InboxController::class,     'index']);
    Route::get('/inbox/emails/{uid}',      [InboxController::class,     'show']);
    Route::get('/sent/emails',             [SentEmailController::class, 'index']);
    Route::get('/drafts',                  [DraftController::class,     'index']);
    Route::post('/drafts',                 [DraftController::class,     'store']);
    Route::delete('/drafts/{id}',          [DraftController::class,     'destroy']);

    // ── SUPER ADMIN ONLY ──
    Route::middleware('superadmin')->group(function () {
        Route::get('/users',         [UserController::class,       'index']);
        Route::post('/users',        [UserController::class,       'store']);
        Route::delete('/users/{id}', [UserController::class,       'destroy']);
        Route::get('/admin/sent',    [SentEmailController::class,  'index']);
    });
});

Route::get('/', function () {
    return redirect()->route('swiftmail');
});