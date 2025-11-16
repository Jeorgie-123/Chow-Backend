<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDish;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function index(){
        $orders = Order::with('dishes', 'user')->orderBy('created_at','desc')->get();
        return view('admin.orders', compact('orders'));
    }

    public function updatePlace(Request $request, OrderDish $dish)
    {
        $request->validate([
            'place' => 'required|in:Processing,On the way,Delivered,Cancelled',
        ]);

        $dish->place = $request->place;
        $dish->save();

        return redirect()->back()->with('success', 'Order place updated successfully.');
    }
}
