<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'amount',
        'method',
        'status',
        'transaction_id',
        'payment_details',
        'sender_name',
        'sender_account',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
