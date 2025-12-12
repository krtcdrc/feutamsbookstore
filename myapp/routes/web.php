<?php

use Illuminate\Support\Facades\Route; 
use Illuminate\Http\Request;

// -------------------------------------------------------------
// HOME PAGE
// -------------------------------------------------------------
Route::get('/', function () {
    return view('home');
})->name('home');


// -------------------------------------------------------------
// AUTH PAGES (SIMULATED)
// -------------------------------------------------------------

// Login form
Route::get('/login', function () {
    return view('login');
})->name('login');


// Register form
Route::get('/register', function () {
    return view('register');
})->name('register');


// Simulated login submit (no real auth yet)
// After "login", redirect to products with ?login_success=1
Route::get('/login-submit', function (Request $request) {
    return redirect()->route('products', ['login_success' => 1]);
})->name('login.submit');


// -------------------------------------------------------------
// PRODUCTS LIST PAGE
// -------------------------------------------------------------
Route::get('/products', function () {
    return view('products');
})->name('products');


// -------------------------------------------------------------
// SINGLE PRODUCT ORDER PAGE (PRODUCT-ORDER UI)
// -------------------------------------------------------------
Route::get('/product/{id}', function ($id) {
    // Static product list
    $products = [
        '1' => [
            'id'    => 1,
            'name'  => 'FEU Mountain Shirt',
            'price' => 450,
            'stock' => 987,
            'image' => 'FEUimages/feu mountation shirt.png',
        ],
        '2' => [
            'id'    => 2,
            'name'  => 'FEU NRH Shirt',
            'price' => 460,
            'stock' => 120,
            'image' => 'FEUimages/feu nrh shirt.png',
        ],
        '3' => [
            'id'    => 3,
            'name'  => 'FEU LetterType Vinyl Shirt',
            'price' => 460,
            'stock' => 80,
            'image' => 'FEUimages/feu lettertype vinyl shirt.png',
        ],
        '4' => [
            'id'    => 4,
            'name'  => 'Tamaraws All Shades Shirt',
            'price' => 460,
            'stock' => 50,
            'image' => 'FEUimages/feu all shades shirt.png',
        ],

        // ID Laces (string IDs)
        'lace-1' => [
            'id'    => 'lace-1',
            'name'  => 'FEU University I.D lace',
            'price' => 120,
            'stock' => 200,
            'image' => 'FEUimages/feu university id lace.png',
        ],
        'lace-2' => [
            'id'    => 'lace-2',
            'name'  => 'FEU Galaxy Lanyard',
            'price' => 120,
            'stock' => 150,
            'image' => 'FEUimages/feu galaxy lanyard.png',
        ],
        'lace-3' => [
            'id'    => 'lace-3',
            'name'  => 'FEU Go Fight Lanyard',
            'price' => 100,
            'stock' => 90,
            'image' => 'FEUimages/feu go fight.png',
        ],
        'lace-4' => [
            'id'    => 'lace-4',
            'name'  => 'FEU Black Lanyard',
            'price' => 120,
            'stock' => 75,
            'image' => 'FEUimages/feu black lanyard.png',
        ],
    ];

    // If product id does not exist -> 404
    abort_unless(isset($products[$id]), 404);

    $product = $products[$id];

    return view('product-order', compact('product'));
})->name('product.show');


// -------------------------------------------------------------
// ORDER STATUS TABS (ALL LINKS)
// -------------------------------------------------------------

// ALL ORDERS (Main entry point)
Route::get('/order-status', function () {
    return view('order-status');
})->name('order.status');


// UNPAID Orders
Route::get('/order-status/unpaid', function () {
    return view('unpaid');
})->name('unpaid');


// COMPLETED Orders
Route::get('/order-status/completed', function () {
    return view('completed');
})->name('completed');


// ORDER STATUS Timeline
Route::get('/order-status/timeline', function () {
    return view('order-status-timeline');
})->name('order.status.timeline');


// My Shirts (Custom Designs)
Route::get('/my-shirts', function () {
    return view('my-shirts');
})->name('my-shirts'); 


// Reviews Page
Route::get('/reviews', function () {
    return view('reviews');
})->name('reviews');


// Cart Page
Route::get('/cart', function () {
    return view('cart');
})->name('cart');

// User Profile page
Route::get('/profile', function () {
    return view('profile');
})->name('profile');

// web.php
// ...
Route::get('/customize-shirt', function () {
    return view('customize_shirt'); // Pointing back to the styled Blade file
})->name('customize.shirt');


Route::get('/profile', function () {
    // TEMPORARY STATIC DATA – pwedeng palitan later pag may database na kayo
    $user = [
        'name'    => 'Juan Dela Cruz',
        'email'   => 'juan.delacruz@feucavite.edu.ph',
        'role'    => 'Student',       // or 'Faculty'
        'contact' => '+63 900 000 0000',
        'avatar'  => 'FEUimages/default-avatar.png', // lagay ka ng image sa public/FEUimages
    ];

    return view('my-profile', compact('user'));
})->name('profile');

Route::get('/products', function () {
    return view('products');
})->name('products');
