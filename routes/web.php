<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});

// Students Routes
// Display All Students
Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
// Route To Display The Form For Creating A Student
Route::get('/students/create', [StudentsController::class, 'create'])->name('students.create');
// Store A Student In The Students Table
Route::post('/students', [StudentsController::class, 'store'])->name('students.store');
// Show Details Of A Specific Student By ID
Route::get('/students/{student}', [StudentsController::class, 'show'])->name('students.show');
// Edit An Existing Student
Route::get('/students/{student}/edit', [StudentsController::class, 'edit'])->name('students.edit');
// Update An Existing Student
Route::put('/students/{student}', [StudentsController::class, 'update'])->name('students.update');
// Delete A Student
Route::delete('/students/{student}', [StudentsController::class, 'destroy'])->name('students.destroy');
