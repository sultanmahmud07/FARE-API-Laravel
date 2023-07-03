<?php

namespace App\Http\Resources;

use App\Models\RoomDetails;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use mysql_xdevapi\Collection;

class RoomCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $roomDetails = RoomDetails::where('room_category_id', $this->id)->get();
        return [
            "id" => $this->id,
            "name"=> $this->name,
            "hotel_id" => $this->hotel_id,
            "order" => $this->order,
            "status" => $this->status,
//            "room_details" => $object,
//            "room_details" => new RoomDetailsResource($roomDetails),
            "room_details" => RoomDetailsResource::collection($roomDetails),
        ];
    }
}
