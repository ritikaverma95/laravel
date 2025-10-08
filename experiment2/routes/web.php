<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Route::get('/', function () {
//     return view('welcome');
// });


// Basic Route
Route::get('/', [StudentController::class, 'home'])->name('homepage');

Route::get('/students', [StudentController::class, 'index'])->name('student.record');

//  Route with Parameter
Route::get('/student/{id}', [StudentController::class, 'show']);

// Named Route Redirect
Route::get('/go-home', [StudentController::class, 'redirectToHome']);