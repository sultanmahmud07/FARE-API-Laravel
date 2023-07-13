<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'contact',
        'email',
        'address',
        'hotel_location_id',
        'category',
        'logo',
        'rating',
        'admin_commission'
    ];

//    public function facility(){
//        return $this->hasMany(RoomFacility::class);
//    }

    public function location(){
        return $this->belongsTo(HotelLocation::class, 'id');
    }

    public function policy(){
        return $this->hasMany(HotelPolicy::class);
    }

    public function hotel_image(){
        return $this->hasMany(HotelImage::class);
    }

    public function rooms(){
        return $this->hasMany(RoomDetails::class);
    }

    public function offers(){
        return $this->belongsToMany(AdminOffer::class);
    }

//    public function category(){
//        return $this->hasMany(RoomCategory::class);
//    }

}
