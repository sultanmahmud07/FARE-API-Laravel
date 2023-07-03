<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;



class AdminAuthController extends Controller
{
    public function admin_register(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|digits:11',
            'password' => 'required'
        ]);

        if($validator->fails()){
            $response = [
                'success' => false,
                'msg' => $validator->errors()
            ];
            return response()->json($response, 400);
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        // $input['status'] = 0;
        $admin = Admin::create($input);

        $success['token'] = $admin->createToken('fare')->plainTextToken;
        $success['name'] = $admin->name;
        $success['id'] = $admin->id;

        $response = [
            'success' => true,
            'data' => $success,
            'msg' => 'User registered successfully'
        ];
        return response()->json($response, 200);
    }


    public  function admin_login(Request $request){
        $request->validate([
            'userEmail' => 'required|email',
            'userPassword' => 'required',
        ]);

        $admin = Admin::where('email', $request->userEmail)->orWhere('phone', $request->userEmail)->first();

        if (!$admin || !Hash::check($request->userPassword, $admin->password)) {
            throw ValidationException::withMessages([
                'success' => false,
                'msg' => 'Credentials are incorrect.',
            ]);
        }

        $success['token'] = $admin->createToken('fare')->plainTextToken;
        $success['name'] = $admin->name;
        $success['id'] = $admin->id;

        $response = [
            'success' => true,
            'data' => $success,
            'msg' => 'Admin login successfully'
        ];
        return response()->json($response, 200);

    }


    public function admin_logout(Request $request)
    {
        auth()->user()->tokens()->delete();
        return  response()->json(['msg' => 'logged out  successfully'], 200);
    }
}
