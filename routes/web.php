<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Video management web routes
Route::resource('videos', VideoController::class);

// Collection management routes
Route::get('/collections', [VideoController::class, 'collections'])->name('videos.collections');
Route::post('/collections', [VideoController::class, 'createCollection'])->name('videos.collections.create');
Route::post('/videos/upload-to-collection', [VideoController::class, 'uploadToCollection'])->name('videos.upload.collection');

// Additional web routes for better user experience
Route::get('/upload', [VideoController::class, 'create'])->name('upload');
Route::get('/library', [VideoController::class, 'index'])->name('library');
