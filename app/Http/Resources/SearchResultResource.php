<?php

namespace App\Http\Resources;

use App\Models\HotelImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchResultResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $logoName = $this->logo;
        $logoPath = 'images/uploads/logo/';
        $logo = url($logoPath . $logoName);
        $hotelImages = HotelImage::where('hotel_id', $this->id)->get();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'contact' => $this->contact,
            'email' => $this->email,
            'address' => $this->address,
            'category' => $this->category,
            'logo' => $logo,
            'rating' => $this->rating,
            'images' => HotelImageResource::collection($hotelImages),
        ];
    }
}
