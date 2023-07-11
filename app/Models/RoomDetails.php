<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomDetails extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'hide', 'order', 'hotel_id', 'room_category_id', 'food_package', 'size', 'smoking', 'language', 'parking', 'adult', 'child', 'price', 'discount', 'available', 'status'];
    protected $guarded;

    public function room_category(){
        return $this->belongsTo(RoomCategory::class);
    }

    public function facility(){
        return $this->belongsToMany(Facility::class, 'room_facilities', 'room_details_id', 'facilities_id')
            ->with('facility_items');
    }

    public function room_image(){
        return $this->hasMany(RoomImage::class);
    }

    public function hotel(){
        return $this->belongsTo(Hotel::class);
    }
}
