<?php

namespace App\Http\Controllers\partner;

use App\Http\Controllers\Controller;
use App\Http\Resources\partner\PartnerHotelResource;
use App\Models\Hotel;
use App\Models\Role;
use Illuminate\Http\Request;

class PartnerHotelUpdateController extends Controller
{
    public function hotel(){
        $partner = auth()->user()->id;
        $hotel_id = Role::where('partner_id', $partner)->value('hotel_id');
        $hotel = Hotel::with('policy')->where('id', $hotel_id)->get();
        return PartnerHotelResource::collection($hotel);
    }
    public function update_hotel(Request $request){
        $this->validate($request,[
            'email' => 'required',
            'contact' => 'required',

        ]);
    }
}
