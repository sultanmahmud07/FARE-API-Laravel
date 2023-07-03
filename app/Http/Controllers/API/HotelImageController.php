<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\HotelImageResource;
use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\Role;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;

class HotelImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hotel_id = Role::where('partner_id', auth()->user()->id)->value('hotel_id');
        $hotelImages = HotelImage::where('hotel_id', $hotel_id)->get();
        return HotelImageResource::collection($hotelImages);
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
           'hotel_id' => 'required',
           'images' => 'required',
        ]);
        $images = $request->input('images');
        $hotelName = Hotel::where('id', $request->input('hotel_id'))->value('name');
        foreach ($images as $key => $image){
            if (isset($image)) {
                $imageName  = str_replace(' ', '-', $hotelName) . $key . '.webp';
                $height = 800;
                $width = 800;
                $path = 'images/uploads/hotels/';
                Image::make($image)->fit($width, $height)->save(public_path($path) . $imageName, 50, 'webp');
                $data['image'] = $imageName;
                $data['hotel_id'] = $request->input('hotel_id');
                HotelImage::create($data);
            }
        }
        return response()->json(['msg' => 'Hotel Images uploaded successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(HotelImage $hotelImage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HotelImage $hotelImage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HotelImage $hotelImage)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = 'imarn';
//            $path ='images/uploads/test';
            $image->move('images/uploads/test',$name . '.webp');
//            Image::make($image)->save(public_path($path) . $name,50, 'webp');
            return response()->json(['success' => true, 'message' => 'Image uploaded successfully']);
        }


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HotelImage $hotelImage)
    {
        //
    }
}
