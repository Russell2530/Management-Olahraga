<?php

use App\Models\Product;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::where('status_barang', 1)->get();
    return view('welcome', compact('products'));
});

// Resource form
Route::resource('form', FormController::class);


Route::post('/form/{id}/approve', [FormController::class, 'approve'])->name('form.approve');
Route::post('/form/{id}/decline', [FormController::class, 'decline'])->name('form.decline');



// Dashboard diarahkan ke ProductController@index
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
