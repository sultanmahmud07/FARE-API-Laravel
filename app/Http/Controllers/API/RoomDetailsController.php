<?php

namespace App\Http\Controllers\API;

use App\Models\Hotel;
use App\Models\RoomDetails;
use App\Models\RoomFacility;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;

class RoomDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return RoomDetails::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'hide' => 'required',
            'order' => 'required',
            'hotel_id' => 'required',
            'room_category_id' => 'required',
            'food_package' => 'required',
            'size' => 'required',
            'smoking' => 'required',
            'language' => 'required',
            'parking' => 'required',
            'adult' => 'required',
            'child' => 'required',
            'price' => 'required',
            'available' => 'required',
            'images' => 'required',
            'facilities' => 'required',
        ]);
        $roomData['title'] = $request->input('title');
        $roomData['hide'] = $request->input('hide');
        $roomData['order'] = $request->input('order');
        $roomData['hotel_id'] = $request->input('hotel_id');
        $roomData['room_category_id'] = $request->input('room_category_id');
        $roomData['food_package'] = $request->input('food_package');
        $roomData['size'] = $request->input('size');
        $roomData['smoking'] = $request->input('smoking');
        $roomData['language'] = $request->input('language');
        $roomData['parking'] = $request->input('parking');
        $roomData['adult'] = $request->input('adult');
        $roomData['child'] = $request->input('child');
        $roomData['price'] = $request->input('price');
        $roomData['discount'] = $request->input('discount');
        $roomData['available'] = $request->input('available');
        $roomDetails = RoomDetails::create($roomData);

        $facilities = $request->input('facilities');
        $images = $request->input('images');
        foreach ($images as $key => $image){
            $data['room_details_id'] =  $roomDetails->id;
            if (isset($image)) {
                $name = $request->input('title');
                $imageName  = str_replace(' ', '-', $name) . $key . '.webp';
                $height = 800;
                $width = 800;
                $path = 'images/uploads/rooms/';
                Image::make($image)->fit($width, $height)->save(public_path($path) . $imageName, 50, 'webp');
                $data['image'] = $imageName;
                RoomImage::create($data);
            }

        }
        foreach ($facilities as $facility){
            $roomFacility = [
                'room_details_id' => $roomDetails->id,
                'facilities_id' => $facility['facility_id'],
                'facility_items_id' => $facility['facility_item_id'],
            ];
            RoomFacility::create($roomFacility);
        }
        return response()->json(['msg' => 'Room Details added']);
    }

    /**
     * Display the specified resource.
     */
    public function show(RoomDetails $roomDetails)
    {
        return $roomDetails;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RoomDetails $roomDetails)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoomDetails $roomDetails)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $roomDetails = RoomDetails::findOrFail($id);
        RoomFacility::where('room_details_id', $id)->delete();
        $images = RoomImage::where('room_details_id', $id)->get();
        foreach ($images as $image)
        {
            $imagePath = 'images/uploads/rooms/';
            $imageName = $image->image;
            $filePath = public_path($imagePath . $imageName);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $image->delete();
        }
        $roomDetails->delete();
        return response()->json(['msg' => 'Room Details Deleted']);
    }
}
