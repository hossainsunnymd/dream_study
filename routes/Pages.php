<?php

use App\Http\Controllers\FrontEnd\CountryPageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEnd\PageController;
use App\Http\Controllers\FrontEnd\ServicePageController;
use App\Http\Middleware\TokenVerificationMiddleware;

Route::get('/profile', [PageController::class, 'profile'])->name('profile')->middleware(TokenVerificationMiddleware::class);
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/travel-booking', [PageController::class, 'travelBooking'])->name('travel-booking');
Route::get('/services', [PageController::class, 'services'])->name('services');




Route::get('/page-view/{page}',[PageController::class,'page'])->name('page');



//service by category

Route::get('/service-by-category/{id}', [ServicePageController::class, 'serviceByCategory'])->name('service-by-category');


//country by id

Route::get('/country-by-id/{id}', [CountryPageController::class, 'countryById'])->name('country-by-id');
