<?php

// container a dokar jonno
// docker compose exec app bash
// https://www.youtube.com/@ITSKILLSACADEMY/playlists

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductCategoryController;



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














