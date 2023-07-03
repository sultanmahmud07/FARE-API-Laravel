<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class LiveSearchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
        "country" => Str::lower($this->country),
        "city" => Str::lower($this->city),
        "district" => Str::lower($this->district),
        "area" => Str::lower($this->area),
        "postal_code" => $this->postal_code,
        "order" => $this->order,
        "status" => $this->status,
        ];
    }
}
