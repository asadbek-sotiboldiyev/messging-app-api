<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if( !$user or !Hash::check($request->password, $user->password) ){
            return response()->json([
                'ok' => false,
                'message' => 'Email for passwrod is incorrect'
            ]);
        }
        return response()->json([
            'ok' => true,
            'token' => $this->generateAuthToken($user)
        ]);
    }

    /**
     * Create new account
     * @param AuthRegisterRequest:
     */
    public function register(AuthRegisterRequest $request){
        $validated_data = $request->validated();
        $user = User::create([
            'name' => $validated_data['name'],
            'email' => $validated_data['email'],
            'password' => Hash::make($validated_data['password']),
        ]);

        return response()->json([
            'ok' => true,
            'token' => $this->generateAuthToken($user)
        ]);
    }

    public function generateAuthToken (User $user) {
        return $user->createToken($user->email)->plainTextToken;
    }
}
