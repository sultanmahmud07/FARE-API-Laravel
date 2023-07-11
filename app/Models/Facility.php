<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;
    protected $fillable = ['title'];

    public function facility_items(){
        return $this->hasMany(FacilityItem::class);
    }

    public function hotel_facility(){
        return $this->hasMany(RoomFacility::class);
    }
}
