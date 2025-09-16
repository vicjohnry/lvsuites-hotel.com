<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoorLogController;

Route::post('/doorlogs', [DoorLogController::class, 'store']);
Route::post('/rfid-access', [DoorLogController::class, 'rfidAccess']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
