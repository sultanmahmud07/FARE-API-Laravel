<?php

namespace App\Http\Controllers;

use App\Http\Resources\LiveSearchResource;
use App\Http\Resources\SearchResultResource;
use App\Models\Hotel;
use App\Models\HotelLocation;
use App\Models\RoomCategory;
use App\Models\RoomDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function search_result(Request $request){
        $place = $request->input('place');
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $room = $request->input('room');
        $adult = $request->input('adult');
        $child = $request->input('child');
        if($place){
            $hotels = Hotel::join('hotel_locations', 'hotels.hotel_location_id', '=', 'hotel_locations.id')
                ->where('hotel_locations.country', 'LIKE', "%{$place}%")
                ->orWhere('hotel_locations.city', 'LIKE', "%{$place}%")
                ->orWhere('hotel_locations.area', 'LIKE', "%{$place}%")
                ->select('hotels.id', 'hotels.name', 'hotels.address', 'hotels.hotel_location_id', 'hotels.category', 'hotels.rating')
                ->get();
            }else{
                $hotels = Hotel::all();
            }
        return SearchResultResource::collection($hotels);
        }

    public function live_search($location){
//     $location = Str::lower($location);
       $data = HotelLocation::where('country', 'LIKE', "%$location%")
           ->orWhere('city', 'LIKE', "%$location%")
           ->orWhere('district', 'LIKE', "%$location%")
           ->orWhere('area', 'LIKE', "%$location%")->get();

       return LiveSearchResource::collection($data);
    }

}
