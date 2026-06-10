<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/api-service', function () {
    return response()->json([

        'message' => 'Halo! Ini adalah response JSON dari API Laravel 13',

    ],);
});


Route::apiResource('students', StudentController::class);
Route::apiResource('books', App\Http\Controllers\Api\BookController::class);
Route::apiResource('products', ProductController::class);

Route::get('/tugas-mandiri', function () {
    return response()->json([
        'success' => true,
        'message' => 'Halo! Ini JSON statis dari Laravel 13',
        'status_code' => 200
    ], 200);
});
