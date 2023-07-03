<?php

namespace App\Http\Resources;

use App\Models\RoomFacility;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $roomFacility = RoomFacility::where('room_details_id', $this->id)->get();
        $roomImage = RoomImage::where('room_details_id', $this->id)->get();
        return [
            "id" => $this->id,
            "title" => $this->title,
            "hide" => $this->hide,
            "order" => $this->order,
            "room_category_id" => $this->room_category_id,
            "food_package" => $this->food_package,
            "size" => $this->size,
            "smoking" => $this->smoking,
            "language" => $this->language,
            "parking" => $this->parking,
            "adult" => $this->adult,
            "child" => $this->child,
            "price" => $this->price,
            "discount" => $this->discount,
            "available" => $this->available,
            "status" => $this->status,
//            "room_facility" => new RoomFacilityResource(collect($this->room_facility)),
            "room_facility" => RoomFacilityResource::collection($roomFacility),
//            "room_image" => new RoomImageResource(collect($this->room_image)),
            "room_image" => RoomImageResource::collection($roomImage),
        ];
    }
}
