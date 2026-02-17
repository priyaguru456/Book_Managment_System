<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [BookController::class, 'index']);

// Add Book
Route::get('/add', [BookController::class, 'add']);
Route::post('/store', [BookController::class, 'store']);

// Edit Book
Route::get('/edit/{id}', [BookController::class, 'edit']);
Route::post('/update/{id}', [BookController::class, 'update']);

// Delete Book
Route::get('/delete/{id}', [BookController::class, 'delete']);
Route::post('/destroy/{id}', [BookController::class, 'destroy']);
