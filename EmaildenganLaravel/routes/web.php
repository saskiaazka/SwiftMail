<?php
use App\Http\Controllers\EmailsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('send-mail', [EmailsController::class, 'welcomeEmail']);
