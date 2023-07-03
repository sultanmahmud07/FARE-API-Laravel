<?php

namespace App\Http\Controllers\API;

use App\Models\Partner;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Partner::all();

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
                'email' => 'required|email',
                'phone' => 'required|digits:11',
                'password' => 'required|min:8',
                'hotel_id' => 'required',
            ]);

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $partner = Partner::create($input);

        $data['hotel_id'] = $request->input('hotel_id');
        $data['partner_id'] = $partner->id;
        $data['role'] = '1';
        Role::create($data);
        return response()->json(['msg' => 'Partner created successfully']);

    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        return $partner;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partner $partner)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partner $partner)
    {
        $partner->delete();
        return response()->json(['msg' => 'Partner Removed']);
    }
}
