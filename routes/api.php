<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BencanaController;

Route::get('/bencana', [BencanaController::class, 'index']);
Route::post('/bencana', [BencanaController::class, 'store']);
Route::put('/bencana/{id}', [BencanaController::class, 'update']);
Route::delete('/bencana/{id}', [BencanaController::class, 'destroy']);