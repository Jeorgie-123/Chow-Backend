<?php

namespace App\Http\Controllers;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Order;

class NewOrderNotification extends Notification
{
    use Queueable;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database']; // store in DB for bell notifications
    }

    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'user' => $this->order->user->name,
            'amount' => $this->order->amount,
            'status' => $this->order->status,
            'message' => "New order received from {$this->order->user->name}!"
        ];
    }
}