<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class AuthController extends Controller
{
    public function login(Request $request)
     {
         $credentials = $request->only('email', 'password');
         if (! $token = auth()->attempt($credentials)) {
             return response()->json(['error' => 'Unauthorized'], 401);
         }

         return response()->json([
             'token' => $token,
             'token_type' => 'bearer',
             'expires_in' => auth()->factory()->getTTL() * 60
         ]);
     }

     public function logout()
     {
         try {
             auth()->logout(); // Invalidates the current token

             return response()->json([
                 'message' => 'Successfully logged out'
             ]);
         } catch (\Exception $e) {
            Log::debug('Logout Error: ' . $e->getMessage());
             return response()->json([
                 'error' => 'Failed to logout'
             ], 500);
         }
     }


}
