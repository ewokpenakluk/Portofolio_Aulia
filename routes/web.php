<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/cv', [CvController::class, 'show'])->name('cv.show');

Route::get('/cv/unduh', [CvController::class, 'download'])->name('cv.download');

Route::post('/kontak', ContactController::class)
    ->middleware('throttle:5,1')
    ->name('contact.send');
