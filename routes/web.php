<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Models\Template;

Route::get('/', function () {
    $templates = Template::take(3)->get();
    return view('welcome', compact('templates'));
})->name('home');

// Pages publiques
Route::view('/features', 'features')->name('features');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact.index');
Route::post('/contact', [\App\Http\Controllers\ContactMessageController::class, 'store'])->name('contact.store');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/template/{id}', [DashboardController::class, 'editTemplate'])->name('template.edit');
    Route::post('/dashboard/template/{id}/save', [DashboardController::class, 'saveTemplateSource'])->name('template.save_source');
});

// Admin Dashboard
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/template', [AdminController::class, 'storeTemplate'])->name('admin.template.store');
    Route::put('/template/{id}', [AdminController::class, 'updateTemplate'])->name('admin.template.update');
    Route::post('/template/{id}/thumbnail', [AdminController::class, 'updateThumbnail'])->name('admin.template.update_thumbnail');
    Route::delete('/template/{id}/thumbnail', [AdminController::class, 'deleteThumbnail'])->name('admin.template.delete_thumbnail');
    Route::delete('/template/{id}', [AdminController::class, 'deleteTemplate'])->name('admin.template.delete');
    Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');

    // Contact messages
    Route::post('/message/{id}/read', [\App\Http\Controllers\ContactMessageController::class, 'markAsRead'])->name('admin.message.read');
    Route::delete('/message/{id}', [\App\Http\Controllers\ContactMessageController::class, 'destroy'])->name('admin.message.delete');
});
