<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    $services = \App\Models\Service::where('is_active', true)->latest()->get();
    $clients  = \App\Models\Client::where('is_active', true)->latest()->get();
    return view('home', compact('services', 'clients'));
})->name('home');


Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/team', function () {
    return view('team');
})->name('team');

Route::get('/client', function () {
    return view('client');
})->name('client');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
    Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class);

});
