<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $fillable = [
        "user_id",
        "amount",
        "status",
        "strpe_id",
        "transaction_id", // <- inclulde this
    ];

    public function dishes(){
        return $this->hasMany(OrderDish::class);
    }

    public function getStatusLabelAttribute()
    {
        return $this->status == 1 ? 'paid' : 'unpaid';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
