<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class RoomImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $fileName = $this->image;
        $imagePath = 'images/uploads/rooms/';
//        $image = Storage::disk('public')->path('images/uploads/rooms/'. $fileName);
        $image = url($imagePath . $fileName);

        return [
            "id" => $this->id,
            "room_details_id" => $this->room_details_id,
            "image" => $image,
            "order" => $this->order,
            "status" => $this->status,
        ];
    }
}
