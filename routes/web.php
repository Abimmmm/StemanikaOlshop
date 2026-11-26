<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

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

// View Admin
Route::get('/admin', [\App\Http\Controllers\AdminAuthController::class, "login"])->name("adminLogin");
Route::post('/adminVerify', [\App\Http\Controllers\AdminAuthController::class, "verify"])->name("adminVerify");
Route::get('/adminHome', [\App\Http\Controllers\AdminController::class, "index"])->name("admin");
Route::get('/adminHome/viewCustomers', [\App\Http\Controllers\AdminController::class, "viewCustomers"])->name('viewCustomers');
Route::get('/adminHome/viewCategories', [\App\Http\Controllers\AdminController::class, "viewCategories"])->name('viewCategories');
Route::get('/adminHome/viewAllProduct', [\App\Http\Controllers\AdminController::class, "viewAllProduct"])->name('viewAllProduct');
Route::get('/adminHome/viewAllRating', [\App\Http\Controllers\AdminController::class, "viewAllRating"])->name('viewAllRating');
Route::get('/adminHome/viewAllOrders', [\App\Http\Controllers\AdminController::class, "viewAllOrders"])->name('viewAllOrders');
Route::get('/adminHome/viewAllProductVariant/{id}', [\App\Http\Controllers\AdminController::class, "viewAllProductVariant"])->name('viewAllProductVariant');

// Autentifikasi akun user
Route::get('/login', [\App\Http\Controllers\AuthController::class, "login"])->name("login");
Route::post('/customLogin', [\App\Http\Controllers\AuthController::class, "customLogin"])->name("customLogin");
Route::get('/register', [\App\Http\Controllers\AuthController::class, "registration"])->name("register");
Route::post('/customRegistration', [\App\Http\Controllers\AuthController::class, "customRegistration"])->name("customRegistration");
Route::get('/signOut', [\App\Http\Controllers\AuthController::class, 'signOut'])->name('signOut');

// View User
Route::get('/', [\App\Http\Controllers\TokoController::class, 'index'])->name('home');
Route::get('/cart', [\App\Http\Controllers\TokoController::class, 'cart'])->name('cart');
Route::get('/gallery/{page}', [\App\Http\Controllers\TokoController::class, 'gallery'])->name('gallery');
Route::get('/search', [\App\Http\Controllers\TokoController::class, 'search'])->name('search');
Route::get('/searchPaginate/{page}', [\App\Http\Controllers\TokoController::class, 'searchPaginate'])->name('searchPaginate');
Route::post('/category', [\App\Http\Controllers\TokoController::class, 'category'])->name('category');
Route::get('/show/{id}', [\App\Http\Controllers\TokoController::class, 'showProduct'])->name('show');
Route::get('/akun/{id}', [\App\Http\Controllers\TokoController::class, 'akun'])->name('akun');
Route::get('/order', [\App\Http\Controllers\TokoController::class, 'order'])->name('order');
Route::get('/orderDetails/{id}', [\App\Http\Controllers\TokoController::class, 'orderDetails'])->name('orderDetails');


// require __DIR__.'/api.php';






// require __DIR__.'/auth.php';