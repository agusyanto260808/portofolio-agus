<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\pengaturanHalamanController;
use App\Http\Controllers\depanController;



Route::get('/', [depanController::class, 'index'])->name('depan.index');

Route::redirect('/home', '/dashboard');

// AUTH
Route::get('/auth', [AuthController::class, 'index'])
    ->name('login')
    ->middleware('guest');

Route::get('/auth/redirect', [AuthController::class, 'redirectToGoogle'])->middleware('guest');
Route::get('/auth/callback', [AuthController::class, 'handleGoogleCallback'])->middleware('guest');

Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('dashboard')->middleware('auth')->group(function () {

    Route::get('/', [HalamanController::class, 'index'])->name('dashboard');

    Route::resource('halaman', HalamanController::class);
    Route::resource('experience', ExperienceController::class);
    Route::resource('education', EducationController::class);

    Route::get('skill', [SkillController::class, 'index'])->name('skill.index');
    Route::post('skill', [SkillController::class, 'update'])->name('skill.update');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::get('pengaturanhalaman', [pengaturanHalamanController::class, 'index'])->name('pengaturanhalaman.index');
    Route::post('pengaturanhalaman', [pengaturanHalamanController::class, 'update'])
        ->name('pengaturanhalaman.update');
});
