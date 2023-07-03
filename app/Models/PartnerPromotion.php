<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerPromotion extends Model
{
    use HasFactory;
    protected $fillable = ['hotel_id', 'title', 'image', 'side_no', 'description', 'link', 'order', 'status'];

}
