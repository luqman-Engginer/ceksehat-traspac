<?php

use App\Http\Controllers\AuthController;
use App\Livewire\HealthConsultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login', ['tab' => 'login']))->name('login');
    Route::get('/register', fn () => view('auth.login', ['tab' => 'register']))->name('register.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/konsultasi', HealthConsultation::class)->name('consultation');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    })->name('logout');
});
