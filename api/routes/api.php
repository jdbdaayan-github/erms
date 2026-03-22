<?php

use App\Http\Controllers\Api\AccessController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Lib_ClassificationController;
use App\Http\Controllers\Api\Lib_RecordSeriesController;
use App\Http\Controllers\Api\OfficeController;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    // Load the access relationship so we get the role name!
    return $request->user()->load('access:access_id,access_name');
});

Route::get('/classifications', [Lib_ClassificationController::class, 'index'] );
Route::get('/record-series', [Lib_RecordSeriesController::class, 'index'] );
Route::post('/record-series', [Lib_RecordSeriesController::class, 'store'] );
Route::delete('/record-series/{id}', [Lib_RecordSeriesController::class, 'destroy']);
Route::patch('/record-series/{id}', [Lib_RecordSeriesController::class, 'update']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::post('/register', [AuthController::class, 'register']);
Route::get('/accesses', [AccessController::class, 'index'] );
Route::get('/users', [UserController::class, 'index'] );
Route::post('/users', [UserController::class, 'store'] );
Route::put('/users/{id}', [UserController::class, 'update'] );
Route::patch('/users/{id}/toggle-status',[UserController::class,'toggleStatus'] );
Route::get('/regions', [RegionController::class, 'index'] );
Route::get('/offices', [OfficeController::class, 'index'] );


