<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\TemplateController as AdminTemplateController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::post('/contact', [ContactMessageController::class, 'store'])->middleware('throttle:6,1');

Route::get('/templates', [TemplateController::class, 'index']);
Route::get('/templates/{template}', [TemplateController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Routes authentifiées (cookie de session Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Espace client : ses propres documents
    Route::apiResource('documents', DocumentController::class);

    /*
    |----------------------------------------------------------------------
    | Espace administration (rôle admin requis)
    |----------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::apiResource('categories', AdminCategoryController::class);
        Route::apiResource('templates', AdminTemplateController::class);
        Route::get('users', [AdminUserController::class, 'index']);
        Route::get('contact-messages', [AdminContactMessageController::class, 'index']);
        Route::patch('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'update']);
        Route::delete('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy']);
    });
});
