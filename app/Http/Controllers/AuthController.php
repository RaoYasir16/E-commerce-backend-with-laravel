<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{

    // Register User
    public function signup(Request $request)
    {
        $request->validate([
            'name'=>'required | string',
            'email'=>'required | string',
            'password'=>'required | string',
            'role'=>'required | in:admin,reseller,user'
        ]);

        $existUser = User::where('email',$request->email)->exists();

        if($existUser){
            return response()->json([
                'message'=>'email already register'
            ],403);
        }

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=> Hash::make($request->password),
            'role'=>$request->role,
        ]);

        return response()->json($user,201);
    }

    // Login User
    public function login(Request $request)
    {
        $validate = $request->validate([
            'email'=>'required | email',
            'password' => 'required',
        ]);

        if(!Auth::attempt($request->only('email','password'))){
            return response()->json(['message'=>'invalid credentials']);
        }

        $user = User::where('email',$request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'=>'Login Successfylly',
            'token'=>$token
        ],200);
    }


    // logOut
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message'=>'Logged Out Successfylly']);
    }
}
