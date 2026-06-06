<?php

// container a dokar jonno
// docker compose exec app bash
// https://www.youtube.com/@ITSKILLSACADEMY/playlists

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductCategoryController;
<<<<<<< HEAD
=======
use App\Http\Controllers\ProductController;
>>>>>>> origin/main
use App\Http\Controllers\SupplierController;



Route::get('/', function () {
    return view('welcome');
});



// Dashboard page (top-menu layout)
Route::get('/dashboard', function () {
    return view('dashboard'); // resources/views/dashboard.blade.php
})->name('dashboard');

//productcategories 
Route::get('productcategory', [ProductCategoryController::class, 'index'])->name('productcategory.index');
Route::post('productcategory', [ProductCategoryController::class, 'store'])->name('productcategory.store');
Route::post('productcategoryUpdate', [ProductCategoryController::class, 'update'])->name('productcategory.update');
Route::post('productcategoryDestroy', [ProductCategoryController::class, 'destroy'])->name('productcategory.destroy');

<<<<<<< HEAD
// Supplier

Route::get('suppliers' , [SupplierController::class, 'index'])->name('supplier.index');
Route::post('suppliers' , [SupplierController::class, 'store'])->name('supplier.store');
Route::post('supplierUpdate', [SupplierController::class, 'update'])->name('supplier.update');
Route::post('supplierDestroy', [SupplierController::class, 'destroy'])->name('supplier.destroy');

=======
// products

Route::get('products', [ProductController::class, 'index'])->name('product.index');
Route::post('products', [ProductController::class, 'store'])->name('product.store');
Route::post('productUpdate', [ProductController::class, 'update'])->name('product.update');
Route::post('productDestroy', [ProductController::class, 'destroy'])->name('product.destroy');

// Suppliers 

Route::get('suppliers' , [SupplierController::class, 'index'])->name('supplier.index');
Route::post('suppliers', [SupplierController::class, 'store'])->name('supplier.store');
Route::post('supplierUpdate', [SupplierController::class, 'update'])->name('supplier.update');
Route::post('supplierDestroy', [SupplierController::class, 'destroy'])->name('supplier.destroy');



>>>>>>> origin/main













