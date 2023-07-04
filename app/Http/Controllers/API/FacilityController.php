<?php

namespace App\Http\Controllers\API;

use App\Models\Facility;
use App\Models\FacilityItem;
use App\Models\RoomFacility;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class FacilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Facility::with('facility_item')->get();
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
           'title' => 'required'
        ]);

        Facility::create($request->all());
        return response()->json(['msg' => 'Facility added']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Facility::with('facility_item')->findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facility $facility)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facility $facility)
    {
        $this->validate($request, [
           'title' => 'required'
        ]);

        $facility->update($request->all());
        return response()->json(['msg' => 'Facility updated']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facility $facility)
    {
        $id = $facility->id;
        FacilityItem::where('facility_id', $id)->delete();
        RoomFacility::where('facility_id', $id)->delete();
//        $items->delete();
        $facility->delete();
        return response()->json(['msg' => 'Facility Deleted']);
    }
}
