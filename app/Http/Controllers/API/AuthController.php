<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request){
        $validateUser = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'reuired',
            ]
        );
        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validateUser->errors()->all()
            ],401);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User Created Successfully',
            'user' => $user,
        ],200);
    }

    public function login(Request $request){
        $loggedInUser = Validator::make(request()->all(), [
            'email' => 'required|email',
            'passwor' => 'required',
        ]);
        if($loggedInUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Cannnot logIn',
                'errors' => $loggedInUser->errors()->all(),
            ],201);
        }
    }
}
