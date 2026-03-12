<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailsController;
use Illuminate\Support\Facades\Route;

// ── AUTH ──
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── PROTECTED (admin only) ──
Route::middleware('admin')->group(function () {
    Route::get('/swiftmail', function () {
        return view('swiftmail');
    })->name('swiftmail');

    Route::post('/send-mail', [EmailsController::class, 'welcomeEmail'])->name('send.mail');
});

// Redirect root ke swiftmail
Route::get('/', function () {
    return redirect()->route('swiftmail');
});