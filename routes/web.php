<?php

use App\Http\Controllers\ArticolController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	return redirect()->route('articole.index');
});

Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// Quick delete route (GET) for local/dev convenience — confirms and deletes without CSRF.
Route::get('articole/{articol}/sterge', [ArticolController::class, 'sterge'])->name('articole.sterge');

Route::resource('articole', ArticolController::class)->parameters(['articole' => 'articol']);