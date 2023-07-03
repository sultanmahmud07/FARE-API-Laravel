<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomImage extends Model
{
    use HasFactory;
    protected $guarded;
    protected $fillable =  ['room_details_id','image'];

    public function room(){
        return $this->belongsTo(RoomDetails::class);
    }
}
