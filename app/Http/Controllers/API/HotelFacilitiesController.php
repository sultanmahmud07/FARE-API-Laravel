<?php

namespace App\Http\Controllers\API;

use App\Models\RoomFacility;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class HotelFacilitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return RoomFacility::all();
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
            'facility_id' => 'required',
            'facility_item_id' => 'required'
        ]);

        RoomFacility::create($request->all());
        return response()->json(['msg' => 'Hotel Facility created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(RoomFacility $hotelFacility)
    {
        return $hotelFacility;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RoomFacility $hotelFacility)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoomFacility $hotelFacility)
    {
        $this->validate($request, [
            'hotel_id' => 'required',
            'facility_id' => 'required',
            'facility_item_id' => 'required'
        ]);

        $hotelFacility->update($request->all());
        return response()->json(['msg' => 'Hotel Facility updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoomFacility $hotelFacility)
    {
        $hotelFacility->delete();
        return response()->json(['msg' => 'Hotel Facilities Deleted']);
    }
}
