<?php

use App\Http\Controllers\MailController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.pages.hero');
})->name('accueil');
Route::get('/contact', function () {
    return view('layouts.pages.contact');
})->name('contact');
Route::get('/services', function () {
    return view('layouts.pages.services');
})->name('services');
Route::get('/formations', function () {
    return view('layouts.pages.formation');
})->name('formations');
Route::get('/about', function () {
    return view('layouts.pages.about');
})->name('about');
Route::get('/realisations', function () {
    return view('layouts.pages.realisation');
})->name('realisations');
Route::post('/notification', [MailController::class, 'index'])->name('notification');

Route::controller(MailController::class)->group(function () {
    Route::post('/notification', [MailController::class, 'index'])->name('notification');
    Route::post('/notification-1', [MailController::class, 'index1'])->name('notification-1');
    Route::post('/notification-2', [MailController::class, 'index2'])->name('notification-2');
});
