<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\RoomCategoryResource;
use App\Http\Resources\RoomDetailsResource;
use App\Models\Role;
use App\Models\RoomCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class RoomCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hotel_id = Role::where('partner_id', auth()->user()->id)->value('hotel_id');
        return RoomCategory::where('hotel_id', $hotel_id)->get();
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
            'name' => 'required',
            'hotel_id' => 'required',
        ]);
        $duplicate = RoomCategory::where('name', $request->input('name'))->first();
        if($duplicate){
            return response()->json(['msg' => 'Room Category already exist']);
        }
        RoomCategory::create($request->all());
        return response()->json(['msg' => 'Room Category added']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = RoomCategory::findOrFail($id);
//        return typeOf($data);
        return new RoomCategoryResource($data);
//        return RoomCategoryResource::collection($data);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RoomCategory $roomCategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoomCategory $roomCategory)
    {
        $this->validate($request, [
            'name' => 'required',
            'hotel_id' => 'required',
        ]);

        $roomCategory->update($request->all());
        return response()->json(['msg' => 'Room Category updated']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoomCategory $roomCategory)
    {
        $roomCategory->delete();
        return response()->json(['msg' => 'Room Category Deleted']);
    }
}
