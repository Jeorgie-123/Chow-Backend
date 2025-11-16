<?php

use App\Models\Dish;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\OrderDish;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DishController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminAuthController;

//ADMIN LOGIN
Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

//PROTECTED ROUTES
Route::middleware(['adminAuth'])->group(function(){
    Route::get('/admin/dashboard', function(){

        $categoriesCount = Category::count();
        $usersCount = User::count();
        $dishCount = Dish::count();
        $OrdersCount = Order::count();

        //place from orderDish
        $processingCount = OrderDish::where('place', 'Processing')->count();
        $onTheWayCount   = OrderDish::where('place', 'On the way')->count();
        $deliveredCount  = OrderDish::where('place', 'Delivered')->count();
        $cancelledCount  = OrderDish::where('place', 'Cancelled')->count();
        
        
        return view('admin.dashboard', compact('categoriesCount', 'usersCount', 'dishCount', 'OrdersCount', 'processingCount', 'onTheWayCount', 'deliveredCount', 'cancelledCount'));
    })->name('admin.dashboard');

    //USERS
    Route::get('/admin/users', [UserController::class, 'showUsers'])->name('admin.users');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');


    //CATEGORIES
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index'); //allCat
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');//addCat
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    //EDIT CATEGORY
    Route::get('/categories/{id}', [CategoryController::class, 'showEditCategory'])->name('admin.categories.showEdit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');

    //SEARCH DISH - ALLDISH
    Route::get('/dishes/search', [DishController::class, 'search'])->name('search.menu');

    //DISHES
    Route::get('/dishes', [DishController::class, 'index'])->name('admin.dishes.index'); 
    Route::get('/dishes/create', [DishController::class, 'create'])->name('admin.dishes.create');
    Route::post('/dishes', [DishController::class, 'store'])->name('admin.dishes.store');
    Route::delete('/dishes/{id}', [DishController::class, 'destroy'])->name('admin.dishes.destroy');
    //EDIT DISH
    Route::get('/dishes/{id}', [DishController::class, 'showEditDish'])->name('admin.dish.showEdit');
    Route::put('/dishes/{id}', [DishController::class, 'updateDish'])->name('admin.dish.updateDish');

    //ORDERS
    Route::get('/orders',[OrdersController::class, 'index'])->name('admin.orders');

    //NOTIFICATIONS
    Route::patch('/notifications/{notification}/read', function (\Illuminate\Notifications\DatabaseNotification $notification) {
        $notification->markAsRead();
        return response()->json(['success' => true]);
    });

    Route::patch('/order-dish/{dish}/place', [OrdersController::class, 'updatePlace'])->name('orderDish.updatePlace');



});