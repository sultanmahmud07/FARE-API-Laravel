<?php

namespace App\Http\Controllers;

use App\Http\Resources\PartnerPromotionResource;
use App\Models\PartnerPromotion;
use App\Models\Role;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class PartnerPromotionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
//        return auth()->user()->name;
        $hotel_id = Role::where('partner_id', auth()->user()->id)->value('hotel_id');
        return PartnerPromotion::where('hotel_id', $hotel_id)->get();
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
           'title' => 'required',
           'image' => 'required',
           'side_no' => 'required',
           'description' => 'required',
        ]);
        $image = $request->input('image');
        $data = $request->all();
        if(isset($image)){
            $name = $request->input('title');
            $imageName  = str_replace(' ', '-', $name) . '.webp';
            $height = 150;
            $width = 200;
            $path = 'images/uploads/partnerPromotion/';
            Image::make($image)->fit($width, $height)->save(public_path($path) . $imageName, 50, 'webp');
            $data['image'] = $imageName;
        }
        PartnerPromotion::create($data);
        return response()->json(['msg' => 'Promotion added successfully']);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $hotel_id = Role::where('partner_id', auth()->user()->id)->value('hotel_id');
        $partnerPromotion = PartnerPromotion::where('hotel_id', $hotel_id)->where('side_no', $id)->latest()->get();
        return PartnerPromotionResource::collection($partnerPromotion);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PartnerPromotion $partnerPromotion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PartnerPromotion $partnerPromotion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PartnerPromotion $partnerPromotion)
    {
        $hotel_id = Role::where('partner_id', auth()->user()->id)->value('hotel_id');
        if($hotel_id == $partnerPromotion->hotel_id)
        {
            $path = 'images/uploads/partnerPromotion/';
            $promotionImageName = $partnerPromotion->image;
            $image = public_path($path . $promotionImageName);
            if(file_exists($image))
            {
                unlink($image);
            }
            $partnerPromotion->delete();
            return response()->json(['msg' => 'Promotion deleted successfully']);
        }else{
            return response()->json(['msg' => 'Unauthenticated']);
        }

    }
}
