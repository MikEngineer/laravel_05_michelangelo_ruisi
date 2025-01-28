<?php

use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'])->name('home');
Route::get('/contact-us', [PublicController::class, 'contactUs'])->name('contactUs');
Route::post('/contact-us/submit', [PublicController::class, 'submit'])->name('contactSubmit');