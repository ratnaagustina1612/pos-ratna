<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ControllerCustomers;
use App\Http\Controllers\ProductsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
//category
//tampilan semua kategori
Route::get('/category', [CategoriesController::class, 'index'])->name('category.index');
//form tambah kategori
Route::get('/category/create', [CategoriesController::class, 'create'])->name('category.create');
//simpan kategori baru
Route::post('/category', [CategoriesController::class, 'store'])->name('category.store');
//form edit kategori baru
Route::get('/category/{id}/edit', [CategoriesController::class, 'edit'])->name('category.edit');
//update kategori
Route::put('/category/{id}', [CategoriesController::class, 'update'])->name('category.update');
//hapus kategori
Route::delete('/category/{id}', [CategoriesController::class, 'destroy'])->name('category.destroy');

//customers
//tampilan semua customer
Route::get('/customer', [ControllerCustomers::class, 'index'])->name('customer.index');
//form tambah customer
Route::get('/customer/create', [ControllerCustomers::class, 'create'])->name('customer.create');
//simpan customer
Route::post('/customer', [ControllerCustomers::class, 'store'])->name('customer.store');
//form edit customer baru
Route::get('/customer/{id}/edit', [ControllerCustomers::class, 'edit'])->name('customer.edit');
//update customer
Route::put('/customer/{id}', [ControllerCustomers::class, 'update'])->name('customer.update');
//hapus customer
Route::delete('/customer/{id}', [ControllerCustomers::class, 'destroy'])->name('customer.destroy');

//PRODUCT Route
//untuk menampilkan data product
 Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
 Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
 Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
 Route::get('/products/{id}/edit', [ProductsController::class, 'edit'])->name('products.edit');
 Route::put('/products/{id}', [ProductsController::class, 'update'])->name('products.update');
 Route::delete('/products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');
