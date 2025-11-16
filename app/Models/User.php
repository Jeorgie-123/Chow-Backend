<?php


namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * App\Models\User
 *
 * @method bool hasVerifiedEmail()
 * @method bool markEmailAsVerified()
 * @method void sendEmailVerificationNotification()
 */

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

   protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'image',
        'phone',
        'address',
        'payment'
    ];

    /**
     * The attributes that should be hidden for arrays/json.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be type cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Optional: relationship example
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    
}
