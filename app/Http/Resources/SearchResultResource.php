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
        $hotelImage = HotelImage::where('hotel_id', $this->id)->value('image');
        $location = HotelLocation::findOrFail($this->hotel_location_id);
        $path = 'images/uploads/hotels/';

        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'city' => $location->city,
            'area' => $location->area,
            'category' => $this->category,
            'rating' => $this->rating,
            'images' => url($path . $hotelImage),
        ];
    }
}
