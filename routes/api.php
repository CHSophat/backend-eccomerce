<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;


Route::get('/users', [UserController::class, 'index']);      
Route::post('/users', [UserController::class, 'store']);     
Route::get('/users/{id}', [UserController::class, 'show']);   
Route::put('/users/{id}', [UserController::class, 'update']); 
Route::delete('/users/{id}', [UserController::class, 'destroy']);



use App\Http\Controllers\Api\CategoryController;

Route::get('/categories', [CategoryController::class, 'index']);       
Route::post('/categories', [CategoryController::class, 'store']);     
Route::get('/categories/{id}', [CategoryController::class, 'show']);   
Route::put('/categories/{id}', [CategoryController::class, 'update']); 
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']); 

use App\Http\Controllers\Api\ProductController;

// Product API Routes
Route::get('/products', [ProductController::class, 'index']);        
Route::post('/products', [ProductController::class, 'store']);      
Route::get('/products/{id}', [ProductController::class, 'show']);    
Route::put('/products/{id}', [ProductController::class, 'update']);  
Route::delete('/products/{id}', [ProductController::class, 'destroy']); 



use App\Http\Controllers\Api\ProductImageController;

Route::get('/product-images', [ProductImageController::class, 'index']);        
Route::post('/product-images', [ProductImageController::class, 'store']);      
Route::get('/product-images/{id}', [ProductImageController::class, 'show']);    
Route::put('/product-images/{id}', [ProductImageController::class, 'update']);  
Route::delete('/product-images/{id}', [ProductImageController::class, 'destroy']); 


use App\Http\Controllers\Api\InventoryController;

Route::get('/inventories', [InventoryController::class, 'index']);        
Route::post('/inventories', [InventoryController::class, 'store']);       
Route::get('/inventories/{id}', [InventoryController::class, 'show']);    
Route::put('/inventories/{id}', [InventoryController::class, 'update']);  
Route::delete('/inventories/{id}', [InventoryController::class, 'destroy']); 



use App\Http\Controllers\Api\CartController;

Route::get('/carts', [CartController::class, 'index']);        
Route::post('/carts', [CartController::class, 'store']);       
Route::get('/carts/{id}', [CartController::class, 'show']);   
Route::put('/carts/{id}', [CartController::class, 'update']);  
Route::delete('/carts/{id}', [CartController::class, 'destroy']); 



use App\Http\Controllers\Api\CartItemController;

Route::get('/cart-items', [CartItemController::class, 'index']);        
Route::post('/cart-items', [CartItemController::class, 'store']);       
Route::get('/cart-items/{id}', [CartItemController::class, 'show']);   
Route::put('/cart-items/{id}', [CartItemController::class, 'update']);  
Route::delete('/cart-items/{id}', [CartItemController::class, 'destroy']); 



use App\Http\Controllers\Api\OrderController;

Route::get('/orders', [OrderController::class, 'index']);        
Route::post('/orders', [OrderController::class, 'store']);       
Route::get('/orders/{id}', [OrderController::class, 'show']);    
Route::put('/orders/{id}', [OrderController::class, 'update']);  
Route::delete('/orders/{id}', [OrderController::class, 'destroy']); 



use App\Http\Controllers\Api\OrderItemController;

Route::get('/order-items', [OrderItemController::class, 'index']);        
Route::post('/order-items', [OrderItemController::class, 'store']);      
Route::get('/order-items/{id}', [OrderItemController::class, 'show']);    
Route::put('/order-items/{id}', [OrderItemController::class, 'update']);  
Route::delete('/order-items/{id}', [OrderItemController::class, 'destroy']); 


use App\Http\Controllers\Api\PaymentController;

Route::get('/payments', [PaymentController::class, 'index']);        
Route::post('/payments', [PaymentController::class, 'store']);       
Route::get('/payments/{id}', [PaymentController::class, 'show']);    
Route::put('/payments/{id}', [PaymentController::class, 'update']);  
Route::delete('/payments/{id}', [PaymentController::class, 'destroy']); 


use App\Http\Controllers\Api\AddressController;

Route::get('/addresses', [AddressController::class, 'index']);        
Route::post('/addresses', [AddressController::class, 'store']);      
Route::get('/addresses/{id}', [AddressController::class, 'show']);   
Route::put('/addresses/{id}', [AddressController::class, 'update']);  
Route::delete('/addresses/{id}', [AddressController::class, 'destroy']); 


use App\Http\Controllers\Api\CouponController;

Route::get('/coupons', [CouponController::class, 'index']);        
Route::post('/coupons', [CouponController::class, 'store']);      
Route::get('/coupons/{id}', [CouponController::class, 'show']);    
Route::put('/coupons/{id}', [CouponController::class, 'update']);  
Route::delete('/coupons/{id}', [CouponController::class, 'destroy']); 



use App\Http\Controllers\Api\ReviewController;

Route::get('/reviews', [ReviewController::class, 'index']);     
Route::post('/reviews', [ReviewController::class, 'store']);      
Route::get('/reviews/{id}', [ReviewController::class, 'show']);   
Route::put('/reviews/{id}', [ReviewController::class, 'update']);  
Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']); 

// routes/api.php
use App\Http\Controllers\Api\OrderStatusLogController;

Route::get('/order-status-logs', [OrderStatusLogController::class, 'index']);
Route::post('/order-status-logs', [OrderStatusLogController::class, 'store']);
Route::delete('/order-status-logs/{id}', [OrderStatusLogController::class, 'destroy']);


Route::get('/orders/{orderId}/status-logs', [OrderStatusLogController::class, 'orderLogs']);
