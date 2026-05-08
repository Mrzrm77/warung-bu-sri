<?php

namespace App\Http\Controllers\Api\TokoHebat\Fixed;

use App\Http\Controllers\Controller;

use App\Http\Requests\TokoHebat\LoginRequest;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where(
            'email',
            $request->email
        )->first();

        if (
            !$user ||
            !Hash::check(
                $request->password,
                $user->password
            )
        ) {

            return response()->json([

                'message' => 'Email atau password salah'

            ], 401);
        }

        $token = $user
            ->createToken('fixed-token')
            ->plainTextToken;

        return response()->json([

            'message' => 'Login berhasil',

            'token' => $token,

            'data' => $user
        ]);
    }
}