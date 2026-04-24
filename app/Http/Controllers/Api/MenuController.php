<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Menuservice;

class MenuController extends Controller
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index()
    {
        $menus = $this->menuService->getAllMenus();

        return response()->json([
            'succes' => true,
            'data' => $menus
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'harga' =>'required|integer|min:0'
        ]);

        $menu = $this->menuService->createMenu($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan',
            'data' => $menu
        ], 201);
    }

    public function destroy($id)
    {
        $deleted = $this->menuService->deleteMenu($id);

        if (!$deleted){
            return response()->json([
                'success' => false,
                'message' =>'Menu tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => "Menu {$deleted->name} berhasil dihapus"
        ]);
    }
}
