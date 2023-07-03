<?php

namespace App\Http\Controllers;

use App\Models\PopularLocation;
use Illuminate\Http\Request;

class PopularLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PopularLocation::all();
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PopularLocation $popularLocation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PopularLocation $popularLocation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PopularLocation $popularLocation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PopularLocation $popularLocation)
    {
        //
    }
}
