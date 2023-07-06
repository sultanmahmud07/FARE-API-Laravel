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
        $collection = null;


        $hotels = Hotel::whereHas('location', function ($query) use ($place) {
            $query->where('country', 'LIKE', "%$place%")
                ->orWhere('city', 'LIKE', "%$place%")
                ->orWhere('district', 'LIKE', "%$place%")
                ->orWhere('area', 'LIKE', "%$place%");
        })->get();

        return SearchResultResource::collection($hotels);

        return response()->json($hotels);

        if($place){
            $location_id = HotelLocation::Where('city', 'LIKE', "%$place%")
                ->orWhere('district', 'LIKE', "%$place%")
                ->orWhere('area', 'LIKE', "%$place%")->pluck('id');
            $collect = collect();
            if(count($location_id) > 0){
//            $count = 0;
//            $object = [];
                foreach ($location_id as $id){
                    if($room){
//                        $hotels = Hotel::where('hotel_location_id', $id)->get();
//                        foreach ($hotels as $hotel){
//                            $categories = RoomCategory::where('hotel_id', $hotel->id)->pluck('id');
//                            foreach ($categories as $category){
//                                $availableRoom = RoomDetails::where('room_category_id', $category)->sum('available');
//                                if($availableRoom >= $room)
//                                {
//                                    return $hotel;
////                                $object = $object->push($hotel);
////                                $collection = $collect->push(SearchResultResource::collection($hotel));
//                                }else{
//                                    return response()->json(['msg' => 'nothing found']);
//                                }
//                            }
//                        }
//                    return $object;
                    }
                    else{
                        $hotels = Hotel::where('hotel_location_id', $id)->get();
                        $collection = $collect->push(SearchResultResource::collection($hotels));
                    }
                }
//            $collectionArray = $collection->toArray();
//            $result = [];
//            foreach ($collectionArray as $array){
//                $data = $array->toArray();
//                    if (is_array($data)) {
//                        $result = array_merge($result, array_flatten($data));
//                }
//            }.+

//            $result = call_user_func_array('array_merge', $flattenedArray);
//            return $count;
//            $flattenedArray = $collection->flatten(1);
//            $collection = $collection->collapse();
            }else{
                $hotels = Hotel::all();
                $collection = $collect->push(SearchResultResource::collection($hotels));
            }
            return $collection;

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
