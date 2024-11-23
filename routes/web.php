<?php

use App\Http\Controllers\Frontend\ProfileController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/backend.php';
require __DIR__.'/frontend.php';



require __DIR__.'/auth.php';

Route::post('/profile/update', [ProfileController::class, 'UpdateProfile'])->name('profile.update');
