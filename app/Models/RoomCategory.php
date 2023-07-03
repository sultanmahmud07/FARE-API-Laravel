<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomCategory extends Model
{
    use HasFactory;
    protected $guarded;
    protected $fillable = ['name', 'hotel_id'];

    public function hotel(){
        return $this->belongsTo(Hotel::class);
    }

    public function room_details(){
        return $this->hasMany(RoomDetails::class)->with('room_facility', 'room_image')->orderBy('order');
    }
}

