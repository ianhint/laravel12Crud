<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [StudentController::class, 'index']);

Route::get('/students/create', [StudentController::class, 'create'])->name("students.create");

Route::post('/students/store', [StudentController::class, 'store'])->name("students.store");

Route::post('/students/destroy/{id}', [StudentController::class, 'destroy'])->name("students.delete");
Route::get('/students/edit/{id}', [StudentController::class, 'edit'])->name("students.edit");
Route::post('/students/update/{id}', [StudentController::class, 'update'])->name("students.update");


// Route::resource('students', StudentController::class);
