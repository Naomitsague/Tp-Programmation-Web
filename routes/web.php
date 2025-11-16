<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Liste tous les produits
Route::get('/produits', [ProductController::class, 'index'])->name('produits.index');

// Détail d'un produit
Route::get('/produits/{id}', [ProductController::class, 'show'])->name('produits.show');

// Produits par catégorie
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');


// Route::get('/', function () {
//     return view('welcome');
// });


// routes/web.php
Route::get('/art-abstrait', function () {
    return view('products.artAbstrait');
});

Route::get('/peinture-paysage', function () {
    return view('products.peinturePaysage');
});

Route::get('/pop-art', function () {
    return view('products.popart');
});

Route::get('/toiles', function () {
    return view('products.toiles');
});

Route::get('/pinceaux', function () {
    return view('products.pinceaux');
});


Route::get('/pots-de-peinture', function () {
    return view('products.potsDePeinture');
});

Route::get('/dessin-portrait', function () {
    return view('products.dessinPortrait');
});

Route::get('/dessin-rue', function () {
    return view('products.dessinRue');
});

Route::get('/dessin-eau', function () {
    return view('products.dessinEau');
});
