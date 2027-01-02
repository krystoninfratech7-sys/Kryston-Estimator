<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\InteriorController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('estimator');
});

Route::redirect('/estimator', '/');

Route::get('/interior', function () {
    return view('interior.index');
})->middleware('auth');

Route::get('/sso', [AuthController::class, 'sso']);

Route::prefix('api')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/bootstrap', [AuthController::class, 'me']);
        Route::post('/account/password', [AuthController::class, 'changePassword']);

        Route::get('/projects', [ProjectController::class, 'index']);
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::get('/projects/next-number', [ProjectController::class, 'nextNumber']);
        Route::get('/projects/{project}', [ProjectController::class, 'show']);
        Route::put('/projects/{project}', [ProjectController::class, 'update']);
        Route::post('/projects/{project}/approve', [ProjectController::class, 'approve']);

        Route::get('/documents', [DocumentController::class, 'index']);
        Route::post('/documents', [DocumentController::class, 'store']);
        Route::post('/projects/{project}/documents', [DocumentController::class, 'store']);
        Route::get('/documents/{document}', [DocumentController::class, 'show']);
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy']);
        Route::get('/stats', [DocumentController::class, 'stats']);

        Route::get('/interior/estimates', [InteriorController::class, 'index']);
        Route::get('/interior/next-number', [InteriorController::class, 'nextNumber']);
        Route::post('/interior/estimates', [InteriorController::class, 'store']);
        Route::delete('/interior/estimates/{estimate}', [InteriorController::class, 'destroy']);
        Route::get('/interior/rates', [InteriorController::class, 'rates']);
        Route::get('/interior/meta', [InteriorController::class, 'getMeta']);

        Route::middleware(EnsureAdmin::class)->group(function () {
            Route::put('/interior/rates', [InteriorController::class, 'saveRates']);
            Route::post('/interior/rates', [InteriorController::class, 'saveRates']);
            Route::post('/interior/meta', [InteriorController::class, 'saveMeta']);
            Route::post('/projects/{project}/unlock', [ProjectController::class, 'unlock']);
            Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);
            Route::put('/admin/master/{key}', [AdminController::class, 'updateMaster']);
            Route::get('/admin/users', [AdminController::class, 'listUsers']);
            Route::post('/admin/users', [AdminController::class, 'createUser']);
            Route::put('/admin/users/{user}', [AdminController::class, 'updateUser']);
            Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser']);
            Route::get('/admin/audit', [AdminController::class, 'auditLogs']);
        });
    });
});
