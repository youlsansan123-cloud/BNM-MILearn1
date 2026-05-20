<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OfflineSyncController;

Route::middleware('auth')->group(function () {
    Route::get('/offline/resources', [OfflineSyncController::class, 'syncResources']);
    Route::post('/offline/annotations', [OfflineSyncController::class, 'syncAnnotations']);
});
