<?php

namespace App\Http\Resources;

use App\Models\HotelImage;
use App\Models\HotelLocation;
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
//        $logoName = $this->logo;
//        $logoPath = 'images/uploads/logo/';
//        $logo = url($logoPath . $logoName);
        $hotelImages = HotelImage::where('hotel_id', $this->id)->take(1)->get();
        $location = HotelLocation::findOrFail($this->hotel_location_id);
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'city' => $location->city,
            'area' => $location->area,
            'category' => $this->category,
            'rating' => $this->rating,
            'images' => HotelImageResource::collection($hotelImages),
        ];
    }
}
