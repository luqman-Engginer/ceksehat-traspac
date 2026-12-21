<?php

use App\Livewire\HealthConsultation;
use Illuminate\Support\Facades\Route;

Route::get('/', HealthConsultation::class)->name('home');

Route::view('/', 'landing')->name('landing');
Route::get('/konsultasi', HealthConsultation::class)->name('consultation');
