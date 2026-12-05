<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\ApiAuthMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/users', [UserController::class, 'register']);
Route::post('/users/login', [UserController::class, 'login']);

Route::middleware(ApiAuthMiddleware::class)->group(function () { //routing-routing yang menggunakan ApiAuthMiddleware 
  Route::get('/users/current', [UserController::class, 'get']);
  Route::patch('/users/current', [UserController::class, 'update']);
  Route::delete('/users/logout', [UserController::class, 'logout']);

  Route::post('/contacts', [ContactController::class, 'create']);
  Route::get('/contacts', [ContactController::class, 'search']);
  Route::get('/contacts/{id}', [ContactController::class, 'get'])->where('id', '[0-9]+'); // regex number untuk memastikan inputan id adalah angka
  Route::put('/contacts/{id}', [ContactController::class, 'update'])->where('id', '[0-9]+');
  Route::delete('/contacts/{id}', [ContactController::class, 'delete'])->where('id', '[0-9]+');

  Route::post('/contacts/{idContact}/addresses', [AddressController::class, 'create'])->where('idContact', '[0-9]+');
});
