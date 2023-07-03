<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Role;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
class PartnerAuthController extends Controller
{
    public function partner_login(Request $request){
        $request->validate([
            'partnerEmail' => 'required|email',
            'partnerPassword' => 'required',
        ]);

        $partner = Partner::where('email', $request->partnerEmail)->orWhere('phone', $request->partnerEmail)->first();

        if (!$partner || !Hash::check($request->partnerPassword, $partner->password)) {
            throw ValidationException::withMessages([
                'success' => false,
                'msg' => 'Credentials are incorrect.',
            ]);
        }

        $success['token'] = $partner->createToken('fare')->plainTextToken;
        $success['name'] = $partner->name;
        $success['id'] = $partner->id;
        $success['hotel_id'] = Role::where('partner_id', $partner->id)->value('hotel_id');

        $response = [
            'success' => true,
            'data' => $success,
            'msg' => 'Partner login successfully'
        ];
        return response()->json($response, 200);

    }

    public function partner_logout(Request $request)
    {
        auth()->user()->tokens()->delete();
        return  response()->json(['msg' => 'logged out  successfully'], 200);
    }
}
