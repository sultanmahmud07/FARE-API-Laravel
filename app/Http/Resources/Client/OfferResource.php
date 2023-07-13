<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $path = 'images/uploads/offers/';
        return [
            'id' => $this->id,
            'title' => $this->title,
            'image' => url($path . $this->image),
            'link' => $this->link,
            'description' => $this->description,
            'side' => $this->side,
            'hotel_id' => $this->hotel_id,
        ];
    }
}
