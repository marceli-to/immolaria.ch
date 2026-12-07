<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\RatgeberController;
use App\Http\Controllers\RobotsController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', RobotsController::class)->name('robots');

// The five pages, in the order of the navigation (config/immolaria.php → pages).
Route::view('/', 'pages.home')->name('home');
Route::view('/leistungen', 'pages.leistungen')->name('leistungen');
Route::view('/ueber-uns', 'pages.ueber-uns')->name('ueber-uns');
Route::get('/ratgeber/{occasion?}', RatgeberController::class)->name('ratgeber');
Route::view('/kontakt', 'pages.kontakt')->name('kontakt');

Route::view('/impressum', 'pages.impressum')->name('impressum');
Route::view('/datenschutz', 'pages.datenschutz')->name('datenschutz');

Route::post('/kontakt', [ContactController::class, 'store'])
	->middleware('throttle:5,1')
	->name('contact.store');

// Source page for the Open Graph image; only reachable during local development.
if (app()->isLocal()) {
	Route::view('/og-image', 'og-image');
}
