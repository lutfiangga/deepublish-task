<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('tasks', TaskController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/name', [ProfileController::class, 'updateName'])->name('profile.update.name');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.update.email');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');
});
