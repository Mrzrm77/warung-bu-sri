<?php

namespace App\Http\Controllers\Api\TokoHebat\Fixed;

use App\Http\Controllers\Controller;

use App\Models\User;

class AdminController extends Controller
{
    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json([

            'message' => 'Data user berhasil diambil',

            'data' => $user
        ]);
    }
}