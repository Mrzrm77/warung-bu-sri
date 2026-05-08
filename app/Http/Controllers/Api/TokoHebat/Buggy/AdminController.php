<?php

namespace App\Http\Controllers\Api\TokoHebat\Buggy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buggy\User;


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
