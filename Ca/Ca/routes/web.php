<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;

Route::get('/employee', [EmployeeController::class, 'showEmployee']);



Route::get('/order/{id}/{product}', function ($id, $product) {
    return "Order ID: " . $id . "<br>" . "Product: " . $product;
});

Route::get('/user/create', [UserController::class, 'create']);
Route::post('/user/store', [UserController::class, 'store']);
Route::get('/user/edit/{id}', [UserController::class, 'edit']);
Route::post('/user/update/{id}', [UserController::class, 'update']);