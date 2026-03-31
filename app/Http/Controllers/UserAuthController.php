<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\UserAuthRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserAuthController extends Controller
{
    use ApiResponse;
    public function register(UserAuthRequest $userAuthRequest){
        $validated=$userAuthRequest->validated();
        $user=User::create($validated);
        $token=$user->createToken('auth-Token')->plainTextToken;
        return $this->success('User registered successfully',200,['token'=>$token]);
    }
    public function login(Request $request){
        $credentials=$request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if(!auth()->attempt($credentials)){
            return $this->error('Invalid credentials',401);
        }
        $token=auth('api')->user()->createToken('auth-Token')->plainTextToken;
        return $this->success('User logged in successfully',200,['token'=>$token]);
    }
    public function logout(){
        $user=auth('api')->user();
        $user->tokens()->delete();
        return $this->success('User logged out successfully',200);
    }

}
