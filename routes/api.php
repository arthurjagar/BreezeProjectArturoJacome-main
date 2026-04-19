<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\Test;

/***********************
 * API Routes
 ***********************/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/test', [Test::class, 'index']);
Route::get('/test/{id}', [Test::class, 'getUniverse']);
Route::post('/create-universe', [Test::class, 'createUniverse']);
