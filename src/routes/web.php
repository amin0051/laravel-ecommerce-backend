<?php

// container a dokar jonno
// docker compose exec app bash
// https://www.youtube.com/@ITSKILLSACADEMY/playlists

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\SupplierController;



Route::get('/', function () {
    return view('welcome');
});



// Dashboard page (top-menu layout)
Route::get('/dashboard', function () {
    return view('dashboard'); // resources/views/dashboard.blade.php
})->name('dashboard');


Route::get('productcategory', [ProductCategoryController::class, 'index'])->name('productcategory.index');
Route::post('productcategory', [ProductCategoryController::class, 'store'])->name('productcategory.store');
Route::post('productcategoryUpdate', [ProductCategoryController::class, 'update'])->name('productcategory.update');
Route::post('productcategoryDestroy', [ProductCategoryController::class, 'destroy'])->name('productcategory.destroy');

// Supplier

Route::get('suppliers' , [SupplierController::class, 'index'])->name('supplier.index');
Route::post('suppliers' , [SupplierController::class, 'store'])->name('supplier.store');
Route::post('supplierUpdate', [SupplierController::class, 'update'])->name('supplier.update');
Route::post('supplierDestroy', [SupplierController::class, 'destroy'])->name('supplier.destroy');














