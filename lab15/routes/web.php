<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewsController::class, 'index'])->name('news.index');

Route::middleware('auth')->group(function () {
    Route::resource('news', NewsController::class)->only(['create', 'store']);
    Route::resource('news.comments', CommentController::class)->only(['store']);
});

Route::resource('news', NewsController::class)->only(['show']);

require __DIR__.'/auth.php';
