<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelLocation extends Model
{
    use HasFactory;
    protected $fillable = [
        'country',
        'district',
        'city',
        'area',
        'address',
        'postal_code'
    ];

    public function hotels(){
        return $this->hasMany(Hotel::class);
    }
}
