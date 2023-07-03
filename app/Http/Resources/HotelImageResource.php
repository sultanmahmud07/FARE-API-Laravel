<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imageName = $this->image;
        $path = 'images/uploads/hotels/';
        $image = url($path . $imageName);
        return [
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'image' => $image              ,
            'order' => $this->order,
            'status' => $this->status,
        ];
    }
}
