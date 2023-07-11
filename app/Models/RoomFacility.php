<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomFacility extends Model
{
    use HasFactory;
    protected $fillable = [
        'room_details_id',
        'facilities_id',
        'facility_items_id'
    ];

    public function room(){
        return $this->belongsTo(RoomDetails::class);
    }

    public function facilities(){
        return $this->belongsTo(Facility::class);
    }

    public function facility_item(){
        return $this->belongsTo(FacilityItem::class);
    }
}
