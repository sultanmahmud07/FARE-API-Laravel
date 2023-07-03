<?php

namespace App\Http\Controllers\API;

use App\Models\HotelLocation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class HotelLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return HotelLocation::all();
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
           'country' => 'required',
           'division' => 'required',
           'district' => 'required',
           'thana' => 'required',
            'area' => 'required'
        ]);

        HotelLocation::create($request->all());
        return response()->json(['msg' => 'Hotel location added successfully']);

    }

    /**
     * Display the specified resource.
     */
    public function show(HotelLocation $hotelLocation)
    {
        return $hotelLocation;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HotelLocation $hotelLocation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HotelLocation $hotelLocation)
    {
        $this->validate($request, [
            'hotel_id' => 'required',
            'country' => 'required',
            'city' => 'required',
        ]);

        $hotelLocation->update($request->all());
        return response()->json(['msg' => 'Hotel location added successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HotelLocation $hotelLocation)
    {
        $hotelLocation->delete();
        return response()->json(['msg' => 'Hotel location Deleted successfully']);

    }
}
