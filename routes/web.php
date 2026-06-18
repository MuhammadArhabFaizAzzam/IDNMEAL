<?php

use App\Http\Controllers\JobApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JobApplicationController::class, 'create'])->name('home');
Route::post('/lamar', [JobApplicationController::class, 'store'])->name('job-applications.store');
