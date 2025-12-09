<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (affiche tous les produits)
Route::get('/dashboard', [ProductController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici se trouvent toutes les routes de votre application.
| Elles utilisent le middleware "web".
|
*/

// Page d'accueil --> redirection vers login
Route::get('/', function () {
    return redirect()->route('login');
});




Route::resource('products', ProductController::class)
    ->middleware('auth');




// Gestion des produits (CRUD)
Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
});

// Profil utilisateur
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');
    Route::resource('produits', ProductController::class); // ← crée automatiquement produits.index
});

// Routes d'authentification générées par Laravel Breeze / Jetstream
require __DIR__.'/auth.php';
