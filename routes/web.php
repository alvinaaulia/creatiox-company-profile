<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CompanyProfileController::class, 'index']);

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
