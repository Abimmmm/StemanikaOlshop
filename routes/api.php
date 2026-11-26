<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\CartItemsController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// User

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Tabel product
Route::post('/product/add',[ProductController::class, 'store'])->name('product.add');

// rating
Route::post('/rating/add',[RatingController::class, 'store'])->name('rating.add');
Route::post('/rating/delete',[RatingController::class, 'destroy'])->name('rating.delete');
Route::post('/rating/update',[RatingController::class, 'update'])->name('rating.update');

// akun
Route::post('/akun/update', [\App\Http\Controllers\AkunController::class, 'update'])->name('akun.update');

// cart
Route::post('/cart/add', [CartItemsController::class, 'store'])->name('cart.add');
Route::post('/cart/delete', [CartItemsController::class, 'destroy'])->name('cart.delete');

// order
Route::post('/order/add', [OrderController::class, 'store'])->name('order.add');
Route::get('/order/{id}', [\App\Http\Controllers\ItemOrderController::class, 'delete'])->name('order.delete');
Route::get('/payment/{order_id}', [\App\Http\Controllers\PaymentController::class, 'payment'])->name('order.payment');

// Admin

// produk
Route::post('/adminProduct/add', [\App\Http\Controllers\AdminProductController::class, 'store'])->name('adminProduct.add');
Route::get('/adminProduct/{id}', [\App\Http\Controllers\AdminProductController::class, 'delete'])->name('adminProduct.delete');
Route::post('/adminProduct/update', [\App\Http\Controllers\AdminProductController::class, 'update'])->name('adminProduct.update');

// category
Route::post('/adminCategory/add', [\App\Http\Controllers\AdminCategoryController::class, 'store'])->name('adminCategory.add');
Route::post('/adminCategory/update', [\App\Http\Controllers\AdminCategoryController::class, 'update'])->name('adminCategory.update');
Route::get('/adminCategory/{id}', [\App\Http\Controllers\AdminCategoryController::class, 'delete'])->name('adminCategory.delete');

// variant
Route::post('/adminVariant/add', [\App\Http\Controllers\AdminProductVariantController::class, 'store'])->name('adminVariant.add');
Route::get('/adminVariant/{id}', [\App\Http\Controllers\AdminProductVariantController::class, 'delete'])->name('adminVariant.delete');
Route::post('/adminVariant/update', [\App\Http\Controllers\AdminProductVariantController::class, 'update'])->name('adminVariant.update');

// order
Route::get('/adminOrder1/{id}', [\App\Http\Controllers\AdminOrderController::class, 'update'])->name('adminOrder.update');
Route::get('/adminOrder2/{id}', [\App\Http\Controllers\AdminOrderController::class, 'update2'])->name('adminOrder.update2');
Route::get('/adminOrder3/{id}', [\App\Http\Controllers\AdminOrderController::class, 'update3'])->name('adminOrder.update3');
Route::get('/adminOrder4/{id}', [\App\Http\Controllers\AdminOrderController::class, 'update4'])->name('adminOrder.update4');
