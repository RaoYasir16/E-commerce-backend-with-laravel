<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('register', [AuthController::class, 'signup']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    // for logOut
    Route::post('logout', [AuthController::class, 'logout']);

    // Only Admin can access these routes
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        // Category
        Route::post('category', [CategoryController::class, 'createCategory']);
        Route::put('category/{id}', [CategoryController::class, 'updateCategory']);
        Route::delete('category/{id}', [CategoryController::class, 'deleteCategory']);

        //cart Routes
        Route::get('admin-cart', [CartController::class, 'index']);
        //Order
        Route::get('admin-order',[OrderController::class,'index']);
    });


    // Admin and resallers can access these routes
    Route::middleware(['auth:sanctum', 'role:admin,reseller'])->group(function () {
        // Categorys
        Route::get('category', [CategoryController::class, 'getCategorys']);
        Route::get('category/{id}', [CategoryController::class, 'getSingleCategory']);
        // Products
        Route::delete('product/{id}', [ProductController::class, 'deleteProduct']);
    });

    // Only resallers can access these routes
    Route::middleware(['auth:sanctum', 'role:reseller'])->group(function () {
        // Products
        Route::post('product', [ProductController::class, 'addProduct']);
        Route::put('product/{id}', [ProductController::class, 'updateProduct']);
        //Cart
        Route::get('reseller-cart', [CartController::class, 'ResellerCart']);
        // Order
        Route::get('reseller-order',[OrderController::class,'resellerOrders']);
        Route::post('reseller-order',[OrderController::class,'changeStatus']);
    });


    // Every One can access these routes
    Route::get('product', [ProductController::class, 'index']);
    Route::get('product/{id}', [ProductController::class, 'singleProduct']);
    //Cart
    Route::get('cart', [CartController::class, 'OwnCart']);
    Route::post('cart', [CartController::class, 'AddCart']);
    Route::delete('cart/{id}', [CartController::class, 'RemoveCart']);
    // Order
    Route::get('order',[OrderController::class,'userOrders']);
    Route::post('order',[OrderController::class,'placeOrder']);
    Route::put('order',[OrderController::class,'cancelOrder']);

});
