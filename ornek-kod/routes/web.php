<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;


// ==========================================
// HERKESE AÇIK SAYFALAR
// ==========================================

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/hakkimizda', function () {
    return view('pages.about');
})->name('about');

Route::get('/hizmetler', function () {
    $services = \App\Models\Service::published()->orderBy('order')->get();
    return view('pages.services', compact('services'));
})->name('services');

/*Route::get('/galeri', function () {
    return view('pages.gallery');
})->name('gallery'); */

Route::get('/uygulama', function () {
    return view('pages.application');
})->name('application');


Route::get('/iletisim', [ContactController::class, 'show'])->name('contact');
Route::post('/iletisim', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/gizlilik-politikasi', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('/kullanim-kosullari', function () {
    return view('pages.terms');
})->name('terms');

// ==========================================
// AUTH (GİRİŞ/ÇIKIŞ)
// ==========================================

Route::get('/giris', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/giris', [LoginController::class, 'login'])->name('login.post');
Route::post('/cikis', [LoginController::class, 'logout'])->name('logout');

// ==========================================
// MÜŞTERİ PANELİ (Giriş gerekli)
// ==========================================

use App\Http\Controllers\Musteri\DashboardController;
use App\Http\Controllers\Musteri\ProjectController;

Route::middleware(['auth'])->prefix('musteri')->name('musteri.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/projeler', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projeler/{id}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projeler/{id}/indir', [ProjectController::class, 'downloadAll'])->name('projects.downloadAll');
    Route::get('/fotograf/{id}/indir', [ProjectController::class, 'downloadImage'])->name('projects.downloadImage');
});
