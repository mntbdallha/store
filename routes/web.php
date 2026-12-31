<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ServiceRequestController;
//Dashboard Routes
Route::middleware('auth')->group(function () {
Route::get('products', [ProductController::class, 'index']);
Route::get('products/create', [ProductController::class, 'create'])->name('product_create');
Route::post('products/store', [ProductController::class, 'store']);
Route::get('products/edit/{id}', [ProductController::class, 'edit']);
Route::get('products/delete/{id}', [ProductController::class, 'destroy']);
Route::patch('products/update/{id}', [ProductController::class, 'update']);

Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/create', [CategoryController::class, 'create']);
Route::post('categories/store', [CategoryController::class, 'store']);
Route::get('categories/edit/{id}', [CategoryController::class, 'edit']);
Route::get('categories/delete/{id}', [CategoryController::class, 'destroy']);
Route::patch('categories/update/{id}', [CategoryController::class, 'update']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('service-requests', [ServiceRequestController::class, 'index'])
        ->name('service_requests.index');
    Route::patch('service-requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus'])
        ->name('service_requests.status');
    Route::delete('service-requests/{serviceRequest}', [ServiceRequestController::class, 'destroy'])
        ->name('service_requests.destroy');
});

});

//Front Page Routrs 
Route::get('/', [FrontController::class,'index']);
Route::post('/request-service', [FrontController::class, 'submitServiceRequest'])
    ->name('front.service_request.store');


Auth::routes();


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
