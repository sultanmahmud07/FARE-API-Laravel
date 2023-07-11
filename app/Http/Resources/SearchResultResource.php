<?php

namespace App\Http\Resources;

use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\HotelLocation;
use App\Models\RoomDetails;
use App\Models\RoomFacility;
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
        $room = RoomDetails::select('id', 'price', 'discount')
            ->where('hotel_id', $this->id)
            ->orderBy('price')
            ->orderBy('discount')
            ->first();

        if($room){
            $price = $room->price;
            $discount = $room->discount;
            $details = RoomFacility::where('room_details_id', $room->id)
                ->distinct('facilities_id')
                ->take(3)
                ->join('facilities', 'room_facilities.facilities_id', '=', 'facilities.id')
                ->pluck('facilities.title');
        }else{
            $price = 0;
            $discount = 0;
            $details = null;
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'city' => $location->city,
            'area' => $location->area,
            'category' => $this->category,
            'facilities' => $details,
            'price' => $price,
            'discount' => $discount,
            'cost' => floor($price - ($price * $discount)/100),
            'rating' => $this->rating,
            'images' => url($path . $hotelImage),
        ];
    }
}
