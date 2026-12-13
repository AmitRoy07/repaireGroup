<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home']);
Route::get('/services', [SiteController::class, 'categoriesPage']);
Route::get('/services/{category:slug}', [SiteController::class, 'service']);
Route::get('/reviews', [SiteController::class, 'reviews']);
Route::view('/about', 'about');
Route::view('/privacy-policy', 'legal', ['page' => 'privacy_policy'])->name('privacy-policy');
Route::view('/terms-and-conditions', 'legal', ['page' => 'terms_and_conditions'])->name('terms-and-conditions');
Route::get('/commercial', [SiteController::class, 'commercial']);
Route::get('/amc', [SiteController::class, 'amc']);
Route::view('/contact', 'contact');
Route::post('/enquiries/{type}', EnquiryController::class)->whereIn('type', ['amc', 'commercial', 'contact'])->middleware('throttle:5,1');
Route::get('/book/{service}', [BookingController::class, 'create']);
Route::post('/book/{service}', [BookingController::class, 'store'])->middleware('throttle:8,1');
Route::get('/confirmation', [BookingController::class, 'show']);
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);
