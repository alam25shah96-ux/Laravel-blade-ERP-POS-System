<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\role;
use App\Models\Users;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseItemController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CartController;


Route::get('/', [ProductController::class, 'welcome'])->name('welcome');

// // Cart routes
// Route::get('/cart', [CartController::class, 'index'])->name('cart');
// Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add.to.cart');
// Route::get('/remove-cart/{id}', [CartController::class, 'remove'])->name('remove.cart');
// Route::get('/clear-cart', [CartController::class, 'clear'])->name('clear.cart');

// Route::get('/invoice', [CartController::class, 'invoice'])->name('invoice.cart');
// Route::post('/invoice/store', [CartController::class, 'storeInvoice'])->name('invoice.store');
// // route/web.php
// // Route::get('/invoice/{id}', [CartController::class, 'invoice'])->name('invoice.show');

// Route::get('/sales/{id}', [CartController::class, 'show'])->name('sales.show');





Route::get('/welcome', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('welcome.page');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/dashBoard', function () {
    return view('pages.dashBoard');
});

Route::middleware('guest')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/usershow/{id}', [UserController::class, 'show'])->name('users.show');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::patch('/users/{id}/update', [UserController::class, 'update'])->name('users.update');

Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/roles/show{id}', [RoleController::class, 'show'])->name('roles.show');
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
Route::get('/roles/edit/{id}', [RoleController::class, 'edit'])->name('roles.edit');
Route::patch('/roles/update/{id}', [RoleController::class, 'update'])->name('roles.update');
Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/show/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/show/{id}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
Route::patch('/categories/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');


Route::get('/units', [UnitController::class, 'index'])->name('units.index');
Route::get('/units/create', [UnitController::class, 'create'])->name('units.create');
Route::post('/units', [UnitController::class, 'store'])->name('units.store');
Route::get('/units/show/{id}', [UnitController::class, 'show'])->name('units.show');
Route::get('/units/edit/{id}', [UnitController::class, 'edit'])->name('units.edit');
Route::patch('/units/update/{id}', [UnitController::class, 'update'])->name('units.update');
Route::delete('/units/{id}', [UnitController::class, 'destroy'])->name('units.destroy');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/create', [GalleryController::class, 'create'])->name('gallery.create');
Route::post('/gallery/store', [GalleryController::class, 'store'])->name('gallery.store');

Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
Route::get('/purchases/items', [PurchaseItemController::class, 'index'])->name('purchases.items');

Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/list', [InvoiceController::class, 'list'])->name('invoices.list');
Route::get('/invoices/report', [InvoiceController::class, 'report'])->name('invoices.report');
Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
Route::post('/invoices/store', [InvoiceController::class, 'store'])->name('invoices.store');
Route::post('/cart/increment/{id}', [InvoiceController::class, 'increment'])->name('cart.increment');
Route::post('/cart/decrement/{id}', [InvoiceController::class, 'decrement'])->name('cart.decrement');
Route::get('/invoices/show/{id}', [InvoiceController::class, 'show'])->name('invoices.show');




// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add.to.cart');
Route::get('/remove-cart/{id}', [CartController::class, 'remove'])->name('remove.cart');
Route::get('/clear-cart', [CartController::class, 'clear'])->name('clear.cart');

Route::get('/invoice', [CartController::class, 'invoice'])->name('invoice.cart');
Route::post('/invoice/store', [CartController::class, 'storeInvoice'])->name('invoice.store');
// route/web.php
// Route::get('/invoice/{id}', [CartController::class, 'invoice'])->name('invoice.show');

Route::get('/sales/{id}', [CartController::class, 'show'])->name('sales.show');




require __DIR__.'/auth.php';
