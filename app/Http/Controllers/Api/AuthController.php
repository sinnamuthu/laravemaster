<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    //

        public function login(Request $request)
        {
            try {

                Log::info('Login attempt', $request->only('email'));

                if (!Auth::attempt($request->only('email', 'password'))) {

                    Log::warning('Invalid login attempt', $request->only('email'));

                    return response()->json([
                        'message' => 'Invalid login'
                    ], 401);
                }

                $user = Auth::user();

                Log::info('Login successful', ['user_id' => $user->id]);

                $token = $user->createToken('api-token')->plainTextToken;

                return response()->json([
                    'token' => $token,
                    'user' => $user
                ]);

            } catch (\Exception $e) {

                Log::error('Login error', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile()
                ]);

                return response()->json([
                    'message' => 'Something went wrong'
                ], 500);
            }
        }
}
