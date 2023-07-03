<?php

namespace App\Http\Controllers;

use App\Http\Resources\LiveSearchResource;
use App\Http\Resources\SearchResultResource;
use App\Models\Hotel;
use App\Models\HotelLocation;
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
            if($startDate){
                return 'hello';
            }else{
                $location_id = HotelLocation::where('country', 'LIKE', "%$place%")
                    ->orWhere('city', 'LIKE', "%$place%")
                    ->orWhere('district', 'LIKE', "%$place%")
                    ->orWhere('area', 'LIKE', "%$place%")->pluck('id');
                $collect = collect([]);
                foreach ($location_id as $id){
                    $hotel = Hotel::where('hotel_location_id', $id)->get();
                    $collection = $collect->push(SearchResultResource::collection($hotel));
                }
                return $collection;
//                Hotel::where('id', $hotel_id)->get();
            }
        }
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
