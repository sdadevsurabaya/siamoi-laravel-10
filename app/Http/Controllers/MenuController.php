<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserMenu;
use App\Models\UserSubMenu;

class MenuController extends Controller
{
    public function __construct()
    {
        // kalau ada middleware login, pasang di sini
        // $this->middleware('auth');
    }

    // =========================
    // MENU: index & list
    // =========================
    public function index(Request $request)
    {
        $nik  = session('nik');
        $user = $nik ? User::where('nik', $nik)->first() : $request->user();

        $menus = UserMenu::orderBy('id')->get();

        return view('menu.index', [
            'title' => 'Menu Management',
            'user'  => $user,
            'menu'  => $menus,  // sama seperti $data['menu'] di CI
        ]);
    }

    // CI: insert di method index -> aku pecah ke store
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu' => ['required','string','max:128'],
            'icon' => ['nullable','string','max:255'],
        ]);

        UserMenu::create($data);

        return redirect()
            ->route('menu.index')
            ->with('message', '<div class="alert alert-success" role="alert">Data succesfully inserted!</div>');
    }

    // =========================
    // MENU: Update & Delete
    // =========================
    // CI: MenuUpdate()
    public function menuUpdate(Request $request)
    {
        $data = $request->validate([
            'id'   => ['required','integer','exists:user_menu,id'],
            'menu' => ['required','string','max:128'],
            'icon' => ['nullable','string','max:255'],
        ]);

        $menu = UserMenu::findOrFail($data['id']);
        $menu->menu = $data['menu'];
        $menu->icon = $data['icon'] ?? null;
        $menu->save();

        return redirect()
            ->route('menu.index')
            ->with('message', '<div class="alert alert-success" role="alert">Menu has been changed!</div>');
    }

    // CI: MenuDelete()
    public function menuDelete(Request $request)
    {
        $request->validate([
            'id' => ['required','integer','exists:user_menu,id'],
        ]);

        // optional: ikut hapus sub menu kalau ingin bersih
        // UserSubMenu::where('menu_id', $request->id)->delete();

        UserMenu::whereKey($request->id)->delete();

        return redirect()
            ->route('menu.index')
            ->with('message', '<div class="alert alert-success" role="alert">Menu has been deleted!</div>');
    }

    // =========================
    // SUBMENU: index & list
    // =========================
    public function submenu(Request $request)
    {
        $nik  = session('nik');
        $user = $nik ? User::where('nik', $nik)->first() : $request->user();

        // CI: $this->menu->getSubMenu() -> join menu
        $submenus = UserSubMenu::with(['menu:id,menu'])
            ->orderBy('id')
            ->get();

        $menus = UserMenu::orderBy('id')->get();

        return view('menu.submenu', [
            'title'   => 'Submenu Management',
            'user'    => $user,
            'Submenu' => $submenus, // kapital S menyesuaikan CI
            'menu'    => $menus,    // untuk dropdown
        ]);
    }

    // CI: insert di method submenu() -> aku pecah ke subMenuStore()
    public function subMenuStore(Request $request)
    {
        $data = $request->validate([
            'title'     => ['required','string','max:128'],
            'menu_id'   => ['required','integer','exists:user_menu,id'],
            'url'       => ['required','string','max:128'],
            'icon'      => ['required','string','max:128'],
            'is_active' => ['required','integer'], // 0/1
        ]);

        UserSubMenu::create($data);

        return redirect()
            ->route('menu.submenu')
            ->with('message', '<div class="alert alert-success" role="alert">Data succesfully inserted!</div>');
    }

    // CI: SubMenuUpdate()
    public function subMenuUpdate(Request $request)
    {
        $data = $request->validate([
            'id'        => ['required','integer','exists:user_sub_menu,id'],
            'title'     => ['required','string','max:128'],
            'menu_id'   => ['required','integer','exists:user_menu,id'],
            'url'       => ['required','string','max:128'],
            'icon'      => ['required','string','max:128'],
            'is_active' => ['required','integer'],
        ]);

        $sm = UserSubMenu::findOrFail($data['id']);
        $sm->title     = $data['title'];
        $sm->menu_id   = $data['menu_id'];
        $sm->url       = $data['url'];
        $sm->icon      = $data['icon'];
        $sm->is_active = (int) $data['is_active'];
        $sm->save();

        return redirect()
            ->route('menu.submenu')
            ->with('message', '<div class="alert alert-success" role="alert">SubMenu has been changed!</div>');
    }

    // CI: SubMenuDelete()
    public function subMenuDelete(Request $request)
    {
        $request->validate([
            'id' => ['required','integer','exists:user_sub_menu,id'],
        ]);

        UserSubMenu::whereKey($request->id)->delete();

        return redirect()
            ->route('menu.submenu')
            ->with('message', '<div class="alert alert-success" role="alert">SubMenu has been deleted!</div>');
    }
}
