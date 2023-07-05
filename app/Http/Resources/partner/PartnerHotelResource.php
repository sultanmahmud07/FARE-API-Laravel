<?php

namespace App\Http\Resources\partner;

use App\Http\Resources\HotelImageResource;
use App\Models\HotelLocation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerHotelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $logoPath = 'images/uploads/logo/';
        return [
            "id" => $this->id,
            "name" => $this->name,
            "contact" => $this->contact,
            "email" => $this->email,
            "address" => $this->address,
            "hotel_location" => HotelLocation::where('id', $this->hotel_location_id)->get(),
            "category" => $this->category,
            "logo" => url($logoPath . $this->logo),
            "rating" => $this->rating,
            "order" => $this->order,
            "admin_commission" => $this->admin_commission,
            "policy" => HotelPolicyResource::collection($this->policy),
//            "hotel_image" => HotelImageResource::collection($this->hotel_image),
        ];
    }
}
