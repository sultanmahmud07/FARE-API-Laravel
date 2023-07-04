<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelPolicy;
use App\Models\Partner;
use App\Models\Role;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Validator;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Hotel::with('location', 'policy')->get();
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

        // return "hello";
    //    return $request->input('image');
        $this->validate($request, [
            'name' => 'required',
            'contact' => 'required',
            'email' => 'required',
            'category' => 'required',
            'logo' => 'required',
        ]);

        $logo = $request->input('logo');
        $data = $request->all();
        if (isset($logo)) {
            $name = $request->input('name');
            $logoName  = str_replace(' ', '-', $name) . '.webp';
            $height = 200;
            $width = 200;
            $path = 'images/uploads/logo/';
            Image::make($logo)->fit($width, $height)->save(public_path($path) . $logoName, 50, 'webp');
            $data['logo'] = $logoName;
        }
        Hotel::create($data);
        return response()->json(['msg' => 'Hotel added successfully']);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Hotel::with('location', 'facility', 'policy', 'category')->findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hotel $hotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hotel $hotel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hotel $hotel)
    {
        $partner_id = Role::where('hotel_id', $hotel->id)->value('partner_id');
        Role::where('hotel_id', $hotel->id)->delete();
        HotelPolicy::where('hotel_id', $hotel->id)->delete();
        Partner::where('id', $partner_id)->delete();
        $logoPath = 'images/uploads/logo/';
        $logoName = $hotel->logo;
        $logo = public_path($logoPath . $logoName);
        if (file_exists($logo)) {
            unlink($logo);
        }
        $hotel->delete();
        return response()->json(['msg' => 'Hotel Deleted']);
    }
}
