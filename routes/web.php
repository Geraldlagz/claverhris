<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/employees', [EmployeeController::class, 'index']);
Route::get('/employees/create', [EmployeeController::class, 'create']);
Route::post('/employees/store', [EmployeeController::class, 'store']);
Route::get('/employees/edit/{id}', [EmployeeController::class, 'edit']);
Route::delete('/employees/delete/{id}', [EmployeeController::class, 'destroy']);
Route::get('/employees/profile/{id}', [EmployeeController::class, 'profile']);
Route::put('/employees/{id}', [EmployeeController::class, 'update']);
Route::get('/employees/profile/{id}', [EmployeeController::class, 'profile']);