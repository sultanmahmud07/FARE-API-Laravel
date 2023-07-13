<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminOffer extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'image', 'link', 'description', 'hotel_id', 'side', 'order', 'status'];

    public function hotel(){
        return $this->hasMany(Hotel::class);
    }
}
