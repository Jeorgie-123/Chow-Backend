<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDish extends Model
{
    protected $fillable = [
        "order_id",
        "dish_id",
        "quantity",
        "price",
        "status",
        "notes",
        'place'
    ];

    public function dish(){
        return $this->belongsTo(Dish::class);
    }

    // OrderDish.php
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

}
