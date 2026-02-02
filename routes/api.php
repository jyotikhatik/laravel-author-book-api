<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;

Route::get('/test', function () {
    return response()->json(['message' => 'API working']);
});

Route::apiResource('authors', AuthorController::class);

Route::apiResource('books', BookController::class);
