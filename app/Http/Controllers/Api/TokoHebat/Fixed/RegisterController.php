<?php

namespace App\Http\Controllers\Api\TokoHebat\Fixed;

use App\Http\Controllers\Controller;

use App\Http\Requests\TokoHebat\RegisterRequest;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([

            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make(
                $request->password
            ),

            'role' => 'user'
        ]);

        return response()->json([

            'message' => 'Register berhasil',

            'data' => $user
        ]);
    }
}