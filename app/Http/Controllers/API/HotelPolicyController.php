<?php

namespace App\Http\Controllers\API;

use App\Models\HotelPolicy;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class HotelPolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return HotelPolicy::all();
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
           'description' => 'required'
        ]);

        HotelPolicy::create($request->all());
        return response()->json(['msg' => 'Hotel policy created successfully']);

    }

    /**
     * Display the specified resource.
     */
    public function show(HotelPolicy $hotelPolicy)
    {
        return $hotelPolicy;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HotelPolicy $hotelPolicy)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HotelPolicy $hotelPolicy)
    {
        $this->validate($request, [
            'hotel_id' => 'required',
            'title' => 'required',
            'description' => 'required'
        ]);

        $hotelPolicy->update($request->all());
        return response()->json(['msg' => 'Hotel policy updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HotelPolicy $hotelPolicy)
    {
        $hotelPolicy->delete();
        return response()->json(['msg' => 'Hotel policy deleted successfully']);
    }
}
