<?php

namespace App\Services;

use App\Models\Menu;

class MenuService
{
  public function getAllMenus()
  {
    return Menu::all();
  }

  public function getMenuById($id)
  {
    return Menu::findOrFail($id);
  }

  public function createMenu(array $data)
  {
    return Menu::create($data);
  }

  public function deleteMenu($id)
  {
    $menu = Menu::find($id);

    if(!$menu) {
      return null;
    }

    $menu->delete();

    return $menu;
  }
}