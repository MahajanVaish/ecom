<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/register',[AuthController::class,'register'])->name('user-register');
Route::post('/register-user', [AuthController::class, 'registerUser'])->name('user-register-post');

Route::get('/login',[AuthController::class,'login'])->name('login');   
Route::post('/login-user', [AuthController::class, 'loginUser'])->name('login-post');

Route::get('/dashboard',[UserController::class,'dashboard'])->name('dashboard')->middleware('isAdmin');
Route::get('/users',[UserController::class,'users'])->name('users');

Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
Route::get('/projects',[UserController::class,'projects']);
// products
Route::get('/products',[ProductController::class,'product'])->name('products');
Route::post('/add-products',[ProductController::class,'addProducts'])->name('add-products');
Route::get('/add-to-cart/{id}',[UserController::class,'addToCart'])->name('add-to-cart');
Route::get('/cart',[UserController::class,'cart'])->name('cart');
// show products

Route::get('/show-products',[ProductController::class,'showPorducts'])->name('show-products');
Route::get('/edit-product/{id}',[ProductController::class,'editProduct'])->name('edit-product');
Route::post('/update-products/{product}',[ProductController::class,'updateProduct'])->name('update-products');
Route::delete('/delete-product/{id}',[ProductController::class,'deleteProduct'])->name('delete-product');
Route::get('/toggle-status/{id}', [ProductController::class, 'toggleStatus'])->name('toggle-status');
//order placed
Route::get('/order-form',[UserController::class,'orderForm'])->name('order-form');
Route::post('/store-form',[UserController::class,'storeForm'])->name('storeForm');

Route::post('fetch-states', [UserController::class, 'fetchState']);
Route::post('fetch-cities', [UserController::class, 'fetchCity']);

Route::get('/',[UserController::class,'index'])->name('user-dashboard');