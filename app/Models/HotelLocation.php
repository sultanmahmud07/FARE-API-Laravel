<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelLocation extends Model
{
    use HasFactory;
    protected $fillable = [
        'hotel_id',
        'country',
        'division',
        'district',
        'thana',
        'area',
        'address',
        'postal_code'
    ];

    public function hotels(){
        return $this->hasMany(Hotel::class);
    }
}
