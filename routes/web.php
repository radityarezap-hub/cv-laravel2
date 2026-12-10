<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'showLogin'])->name('login');
Route::post('/', [AdminController::class, 'login'])->middleware('throttle:login')->name('login.submit');
Route::get('/daftar', [AdminController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AdminController::class, 'register'])->name('register.submit');

Route::middleware('auth.session')->group(function () {
    Route::get('/pilih-peran', [AdminController::class, 'showRoleSelection'])->name('role.select');
    Route::post('/pilih-peran', [AdminController::class, 'chooseRole'])->name('role.choose');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard', [PortfolioController::class, '
        '])->name('dashboard');
        Route::post('/contact', [PortfolioController::class, 'contact'])->name('contact.send');
    });

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
            Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
            Route::get('/content', [AdminController::class, 'editContent'])->name('content.edit');
            Route::put('/content', [AdminController::class, 'updateContent'])->name('content.update');

            Route::get('/skills/create', [SkillController::class, 'create'])->name('skills.create');
            Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
            Route::get('/skills/{skill}/edit', [SkillController::class, 'edit'])->name('skills.edit');
            Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
            Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');
        });
});
