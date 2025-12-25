<?php

use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TranscriptController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['status' => 'ok']);

Route::middleware('api_token')->group(function () {
    Route::get('/me', fn () => request()->user());
    Route::get('/student/transcript', [TranscriptController::class, 'show']);
    Route::get('/reports/rankings', [ReportController::class, 'rankings']);
    Route::get('/reports/subjects', [ReportController::class, 'subjectStats']);
});
