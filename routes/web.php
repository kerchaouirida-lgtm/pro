<?php

use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ServiceController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'services'])->name('services');
Route::get('/contact', [ServiceController::class, 'contact'])->name('contact');
Route::post('/contact', [ServiceController::class, 'submitContact'])->name('contact.submit');
