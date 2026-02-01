<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'] )->name('home');
Route::get('/insert-review', [PublicController::class, 'insertReview'])->name('insert.review');
Route::post('/insert-review/submit', [PublicController::class, 'submitReview'])->name('submit.review');

Route::get('/insert-review/review-received', [PublicController::class, 'thankYouReview'])->name('thanks.review');