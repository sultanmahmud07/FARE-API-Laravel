<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerPromotionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imageName = $this->image;
        $imagePath = 'images/uploads/partnerPromotion/';
        $image = url($imagePath . $imageName);

        return [
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'title' => $this->title,
            'image' => $image,
            'side_no' => $this->side_no,
            'description' => $this->description,
            'link' => $this->link,
            'order' => $this->order,
            'status' => $this->status,
        ];
    }
}
