<?php

namespace App\Http\Controllers\API;

use App\Models\FacilityItem;
use App\Models\RoomFacility;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class FacilityItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return FacilityItem::all();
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
           'facility_id' => 'required',
           'name' => 'required'
        ]);

        FacilityItem::create($request->all());
        return response()->json(['msg' => 'Facility Item added']);
    }

    /**
     * Display the specified resource.
     */
    public function show(FacilityItem $facilityItem)
    {
        return $facilityItem;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FacilityItem $facilityItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FacilityItem $facilityItem)
    {
        $this->validate($request, [
            'facility_id' => 'required',
            'name' => 'required'
        ]);

        $facilityItem->update($request->all());
        return response()->json(['msg' => 'Facility Item Updated']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FacilityItem $facilityItem)
    {
        RoomFacility::where('facility_item_id', $facilityItem->id)->delete();
        $facilityItem->delete();
        return response()->json(['msg' => 'Facility Item Deleted']);

    }
}
