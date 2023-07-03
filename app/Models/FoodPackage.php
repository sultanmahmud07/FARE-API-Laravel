<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodPackage extends Model
{
    use HasFactory;
    protected  $fillable = ['name'];

    public function food_for_rooms(){
        return $this->belongsTo(RoomDetails::class);
    }
}
