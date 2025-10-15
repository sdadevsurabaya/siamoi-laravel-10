<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\UserMenu,UserSubMenu;

class MenuController extends Controller
{
    public function index()
    {
        return UserMenu::with('subMenus')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['menu' => 'required|string|max:128']);
        return response()->json(UserMenu::create($data), 201);
    }

    public function update(Request $request, UserMenu $menu)
    {
        $data = $request->validate(['menu' => 'required|string|max:128']);
        $menu->update($data);
        return response()->json($menu);
    }

    public function destroy(UserMenu $menu)
    {
        $menu->delete();
        return response()->noContent();
    }

    public function storeSubmenu(Request $request, UserMenu $menu)
    {
        $data = $request->validate([
            'title' => 'required|string|max:128',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:64',
            'is_active' => 'nullable|in:0,1'
        ]);
        $data['menu_id'] = $menu->id;
        return response()->json(UserSubMenu::create($data), 201);
    }

    public function updateSubmenu(Request $request, UserSubMenu $submenu)
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:128',
            'url' => 'sometimes|string|max:255',
            'icon' => 'nullable|string|max:64',
            'is_active' => 'nullable|in:0,1'
        ]);
        $submenu->update($data);
        return response()->json($submenu);
    }

    public function destroySubmenu(UserSubMenu $submenu)
    {
        $submenu->delete();
        return response()->noContent();
    }

}
