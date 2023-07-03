<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Auth;
use Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
// use Session;

class AuthController extends Controller
{
    public function user_register(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|digits:11',
            'password' => 'required|min:8'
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
        $user = User::create($input);

        $success['token'] = $user->createToken('fare')->plainTextToken;
        $success['name'] = $user->name;
        $success['id'] = $user->id;

        $response = [
            'success' => true,
            'data' => $success,
            'msg' => 'User registered successfully'
        ];
        return response()->json($response, 200);
    }


    public  function user_login(Request $request){

        if(Auth::attempt(['email'=>$request->userEmail,  'password'=>$request->userPassword]) || Auth::attempt(['phone'=>$request->userEmail,  'password'=>$request->userPassword])){
            $user = Auth::user();
            $success['token'] = $user->createToken('fare')->plainTextToken;
            $success['name'] = $user->name;
            $success['id'] = $user->id;

            $response = [
                'success' => true,
                'data' => $success,
                'msg' => 'User login successfully'
            ];
            return response()->json($response, 200);
            }else{
                $response = [
                    'success' => false,
                    'msg' => 'Unauthorised'
                ];
                return response()->json($response);
            }
    }


    public function user_logout(Request $request)
    {
        auth()->user()->tokens()->delete();
        return  response()->json(['msg' => 'logged out  successfully'], 200);
    }


    public function user_change_password(Request $request)
    {
        $this->validate($request, [
            'newPassword'=>'required|min:8|confirmed'
        ]);
        $user = User::findOrFail(auth()->user()->id);
        $password['password'] = Hash::make($request->input('password'));
        $user?->update($password);
        return response()->json(['msg'=>'Password Updated Successfully']);
    }

}
