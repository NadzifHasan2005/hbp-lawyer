<?php

use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ServiceController;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

/* ─────────────────────────────────────────
   Public pages
───────────────────────────────────────── */
Route::get('/home', function () {
    $services = Service::where('is_active', true)->latest()->get();
    $clients = Client::where('is_active', true)->latest()->get();

    return view('home', compact('services', 'clients'));
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    $services = Service::where('is_active', true)->latest()->get();

    return view('services', compact('services'));
})->name('services');

Route::get('/team', function () {
    return view('team');
})->name('team');

Route::get('/client', function () {
    $clients = Client::where('is_active', true)->latest()->get();

    return view('client', compact('clients'));
})->name('client');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

/* ─────────────────────────────────────────
   Admin — guest only (login)
───────────────────────────────────────── */
Route::prefix('admin')->name('admin.')->middleware('guest')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.post');
});

/* ─────────────────────────────────────────
   Admin — authenticated only
───────────────────────────────────────── */
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalServices = Service::count();
        $activeServices = Service::where('is_active', true)->count();
        $totalClients = Client::count();
        $activeClients = Client::where('is_active', true)->count();
        $latestServices = Service::latest()->limit(5)->get();
        $latestClients = Client::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalServices', 'activeServices',
            'totalClients', 'activeClients',
            'latestServices', 'latestClients'
        ));
    })->name('dashboard');

    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::resource('services', ServiceController::class);
    Route::resource('clients', ClientController::class);
});
