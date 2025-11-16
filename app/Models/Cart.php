<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'dish_id', 'quantity', 'price'];

    public function dish()
    {
        return $this->belongsTo(Dish::class);
    }
}
