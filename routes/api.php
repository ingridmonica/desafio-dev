<?php

use Illuminate\Support\Facades\Route;

Route::get('/employees', [App\Http\Controllers\EmployeeController::class, 'read']);
Route::post('/employees', [App\Http\Controllers\EmployeeController::class, 'create']);
Route::get('/top-countries', [App\Http\Controllers\EmployeeController::class, 'getTopCountries']);
Route::get('/salary-avg', [App\Http\Controllers\EmployeeController::class, 'getAvgSalaryByGroup']);
Route::get('/employees-by-roles', [App\Http\Controllers\EmployeeController::class, 'getQntdEmployeesByRoles']);

