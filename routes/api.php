<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/generate-report', [ReportController::class, 'generateReport']);
    Route::get('/get-report/{report_id}', [ReportController::class, 'getReport']);
    Route::get('/list-reports', [ReportController::class, 'listReports']);
});
