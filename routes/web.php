<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

 
Route::get('/',[IndexController::class ,'welcome'])->name ('welcome');

Route::get('/dashboard',[UserController::class ,'dashboard'])->name('dashboard');
Route::get('/login',[UserController::class ,'login'])->name('login');
Route::get('/register',[UserController::class ,'register'])->name('register');
Route::post('/userlogin',[UserController::class ,'userLogin'])->name('user.login');
Route::post('/userregister',[UserController::class ,'userRegister'])->name('user.register');
Route::post('/userlogout',[UserController::class ,'userLogout'])->name('user.logout');

// yaha se age admin panal product addkerne  ke routs aye ge 
Route::get('/product', [ProductController::class, 'product'])->name('product');
Route::post('/products/store',[ProductController::class, 'store'])->name('product.store');

// yaha se age category add kerne ke routes aye ge 
Route::get('category',[CategoriesController::class, 'category'])->name('category');
Route::post('/storecategory',[CategoriesController::class, 'store'])->name('category.store');

// ya routes products or categores ko fetch kervane ke ye he ok jani 
Route::get('/allproducts',[ProductController::class, 'allProducts'])->name('products.all');
Route::get('/allcategories',[CategoriesController::class, 'allcategories'])->name('categories.all');

// yaha se age category ko delete edit or update keya gata ha 
Route::get('deletecategory/{id}',[CategoriesController::class, 'deleteCategory'])->name('category.delete');
Route::get('editcategory/{id}',[CategoriesController::class, 'editCategory'])->name('category.edit');
Route::post('updatecategory/{id}',[CategoriesController::class, 'updateCategory'])->name('category.update');

// yaha se age product ko delete edit or update keya gata ha 
Route::get('deleteproduct/{id}',[ProductController::class, 'deleteProduct'])->name('product.delete');
Route::get('editproduct/{id}',[ProductController::class, 'editProduct'])->name('product.edit');
Route::post('updateproduct/{id}',[ProductController::class, 'updateProduct'])->name('product.update');

// jab product buy kerne he us ke leye he ya routes 
Route::get('/buy/{id}', [OrderController::class, 'showBuyForm'])->name('product.buy.form');
Route::post('/buy/{id}', [OrderController::class, 'buyNow'])->name('product.buy');

// yaha se ju order aye ga use admin panal me fetch kerne ka route ha
Route::get('orderlist',[OrderController::class, 'fetchOrder'])->name('order.list');
Route::get('/orders/delivered/{id}', [OrderController::class, 'markDelivered'])->name('admin.orders.delivered');


// ya search ke leye ha jani
Route::get('/search', [ProductController::class, 'search'])->name('products.search');


// ya prodect per click hu ga tu sare details show hu ge 
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// ya rote contact page keleye ha ok 
Route::get('contact',[productController::class, 'contact'])->name('contact');

// ya add tu cart ke leye ha jani 

Route::get('/cart', function () {
    return view('cart');
})->name('cart.view');
Route::post('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

