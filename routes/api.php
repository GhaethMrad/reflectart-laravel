<?php

use App\Http\Controllers\Api\BriefController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\InformationController;
use App\Http\Controllers\Api\ProjectsController;
use App\Http\Controllers\Api\ServicesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MessageController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::get('/categories', [CategoriesController::class, 'index']);

Route::get('/projects', [ProjectsController::class, 'index']);

Route::get('/services', [ServicesController::class, 'index']);

Route::get('/information', [InformationController::class, 'index']);

Route::post('/brief', [BriefController::class, 'store']);

Route::post('/Message', [MessageController::class, 'send']);

Route::get('/client', [ClientController::class, 'index']);




