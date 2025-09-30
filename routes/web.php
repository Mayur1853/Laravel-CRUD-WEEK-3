<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Models\Student;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', function () {
    return view('product');
});

Route::get('/login', function () {
    return response("<h1>Good Morning</h1>", 200);
});

// Route::view('/mayur', 'welcome', ["name" => "Mayur"]);


// Route::get('/register', [AdminController::class, 'open_register']);
// Route::post('/register_user', [AdminController::class, 'register']);


Route::get('/student', [StudentController::class, 'getStudent']);



Route::resource('/category', CategoryController::class);
