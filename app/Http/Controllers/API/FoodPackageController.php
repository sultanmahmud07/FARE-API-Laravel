<?php

namespace App\Http\Controllers\API;

use App\Models\FoodPackage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class FoodPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return FoodPackage::all();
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
        $this->validate($request, ['name' => 'required']);
        FoodPackage::create($request->all());
        return response()->json(['msg' => 'Food Package added']);
    }

    /**
     * Display the specified resource.
     */
    public function show(FoodPackage $foodPackage)
    {
        return $foodPackage;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FoodPackage $foodPackage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FoodPackage $foodPackage)
    {
        $this->validate($request, ['name' => 'required']);
        $foodPackage->update($request->all());
        return response()->json(['msg' => 'Food Package updated']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FoodPackage $foodPackage)
    {
        $foodPackage->delete();
        return response()->json(['msg' => 'Food Package Deleted']);
    }
}
