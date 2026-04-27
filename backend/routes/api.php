<?php

use App\Http\Controllers\SzavakController;
use App\Http\Controllers\TemaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/szavak',[SzavakController::class, 'index']);
Route::get('/szavak/tema/{id}', [SzavakController::class, 'byTema']);
Route::get('/tema',[TemaController::class, 'index']);
Route::get('/tema/{id}', [TemaController::class, 'show']);
//Route::post('/szavak',[SzavakController::class, 'store']);

//Route::put('/szavak/{id}',[SzavakController::class, 'update']);

//Route::delete('/szavak/{id}', [SzavakController::class, 'destroy']);


