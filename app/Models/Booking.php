<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'hotel_id',
        'room_type_id',
        'checkin',
        'checkout',
        'quantity',
        'payment_status',
        'status',
        'paid_amount',
        'due_amount',
    ];

}
