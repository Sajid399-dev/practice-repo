<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        //handle register logic there please
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;

        return ResponseHelper::success([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 'User registered successfully', Response::HTTP_CREATED);
    }
    public function login(Request $request)
    {
        //handle login logic there please
        $credentials = $request->only('email', 'password');
        if (!auth()->attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        $token = auth()->user()->createToken('auth_token')->plainTextToken;

        return ResponseHelper::success([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 'User logged in successfully', Response::HTTP_OK);
    }
    public function refresh()
    {
        try {
            $newToken = auth('api')->refresh();

            return ResponseHelper::success([
                'refresh_token' => $newToken,
                'token_type' => 'Bearer',
            ], 'Token refreshed successfully', Response::HTTP_OK);

        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            
            return ResponseHelper::error('Token cannot be refreshed', Response::HTTP_UNAUTHORIZED);
        }
    }
}
