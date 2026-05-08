<?php

namespace App\Http\Controllers\Api\TokoHebat\Buggy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buggy\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
        $user = User::where(

            'email',
            $request->email,

        )->first();

        // BUG 1:
        // password tidak dicek sama sekali

        if (!$user) {

            return response()->json([

                'message' => 'User tidak ditemukan',
            ],404);
        }

        $token = $user->createToken('buggy-token')->plainTextToken;
        return response()->json([

            'message' => 'Berhasil Login',
            'roken'=>$token,
            'data' => $user

        ]);
    }
}