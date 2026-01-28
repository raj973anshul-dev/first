<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin/index');
});


Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');


    Route::get('/admin/category', [ProductController::class, 'category'])->name('category');
    Route::post('/admin/category', [ProductController::class, 'Category_Store'])->name('category.store');

    Route::get('/category/edit/{id}', [ProductController::class, 'category_edit'])->name('category.edit');
    Route::post('/category/update/{id}', [ProductController::class, 'Category_Update'])->name('category.update');
    Route::get('/category/delete/{id}', [ProductController::class, 'Category_Delete'])->name('category.delete');
    
    
    
    Route::get('/admin/sub-category', [ProductController::class, 'SubCategory'])->name('sub_category');
    Route::post('/admin/sub-category', [ProductController::class, 'SubCategory_Store'])->name('sub_category.store');

Route::get('/sub-category/edit/{id}', [ProductController::class, 'sub_category_edit'])->name('sub_category.edit');
Route::post('/sub-category/update/{id}', [ProductController::class, 'sub_category_update'])->name('sub_category.update');
Route::get('/sub-category/delete/{id}', [ProductController::class, 'sub_category_delete'])->name('sub_category.delete');

    
    
    Route::get('/product', [ProductController::class, 'Product'])->name('product');
    Route::post('/get_subcategory', [ProductController::class, 'get_subcategory'])->name('get_subcategory');
    Route::post('/product/store', [ProductController::class, 'Product_Store'])->name('product.store');
    Route::get('/product/{id}/edit', [ProductController::class, 'product_edit'])->name('product.edit');
    Route::post('/product/update/{id}', [ProductController::class, 'Product_Update'])->name('product.update');
    Route::get('/product/{id}', [ProductController::class, 'product_delete'])
    ->name('product.delete');

});





