<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DishController;

Route::get('/dishes', [DishController::class, 'getDishes']);

Route::get('/categories', [CategoryController::class, 'getCategories']);
