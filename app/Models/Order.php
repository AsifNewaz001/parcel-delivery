<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_name',
        'sender_phone',
        'pickup_address',
        'receiver_name',
        'receiver_phone',
        'delivery_address',
        'parcel_type',
        'weight',
        'description',
        'amount_collect',
        'payment_method',
        'who_pays',
        'status',
    ];
}


