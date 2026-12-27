<?php

use App\Http\Controllers\AuthController;
use App\Livewire\HealthConsultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/login', function () {
    return view('auth.login', ['tab' => 'login']);
})->middleware('guest')->name('login');

Route::get('/register', function () {
    return view('auth.login', ['tab' => 'register']);
})->middleware('guest')->name('register.form');

Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register');

Route::get('/konsultasi', HealthConsultation::class)
    ->middleware('auth')
    ->name('consultation');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('landing');
})->name('logout');
