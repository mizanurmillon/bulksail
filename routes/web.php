<?php

use App\Http\Controllers\Frontend\ProfileController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/backend.php';
require __DIR__.'/frontend.php';



require __DIR__.'/auth.php';

Route::post('/profile/update', [ProfileController::class, 'UpdateProfile'])->name('profile.update');

//password rest routes
Route::get('/password/reset', [ProfileController::class, 'ResetPassword'])->name('password.request');
Route::post('/password/reset/email', [ProfileController::class, 'ResetPasswordPost'])->name('password.reset.email');
Route::get('/password/reset/from/{token}', [ProfileController::class, 'ResetPasswordFrom'])->name('password.reset.from');
Route::post('/password/reset/update/{token}', [ProfileController::class, 'passwordUpdate'])->name('password.reset.update');
