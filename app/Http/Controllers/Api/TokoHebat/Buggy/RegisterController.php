<?php

namespace App\Http\Controllers\Api\TokoHebat\Buggy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Buggy\User;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            // BUG 3:
            // password disimpan tanpa hashing
            'password' => $request->password,

            'role' => 'user'
        ]);

        return response()->json([

            'message' => 'Register berhasil',

            'data' => $user
        ]);
    }
}