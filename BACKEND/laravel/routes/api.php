<?php

use App\Http\Controllers\Api\ApplyingController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InstalmentCarController;
use App\Http\Controllers\Api\ValidationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware("auth:sanctum");

Route::post('/validation', [ValidationController::class, 'store'])->middleware("auth:sanctum");
Route::get('/validations', [ValidationController::class, 'get'])->middleware("auth:sanctum");

Route::get('/instalment_cars', [InstalmentCarController::class, 'getAll'])->middleware("auth:sanctum");
Route::get('/instalment_cars/{id}', [InstalmentCarController::class, 'getById'])->middleware("auth:sanctum");

Route::post("/applications", [ApplyingController::class, "applyInstalment"])->middleware("auth:sanctum");
Route::get("/applications", [ApplyingController::class, "getApplicationSociety"])->middleware("auth:sanctum");
