<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\imageController;


Route::get('/', [imageController::class, 'showForm'])->name('form.show');
Route::post('/', [imageController::class, 'store'])->name('form.submit');