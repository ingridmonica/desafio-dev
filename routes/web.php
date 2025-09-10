<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route::get('/employees', [App\Http\Controllers\EmployeeController::class, 'read'])->name('employees.read');
// Route::post('/employees', [App\Http\Controllers\EmployeeController::class, 'create'])->name('employees.create');
// Route::get('/employees/top-countries', [App\Http\Controllers\EmployeeController::class, 'getTopCountries'])->name('employees.top-countries');