<?php
namespace App\Http\Middleware;

use App\Models\UserAccessMenu;
use App\Models\UserMenu;
use Closure;
use Illuminate\Http\Request;

class EnsureMenuAccess
{
    public function handle(Request $request, Closure $next, string $mode = 'segment')
    {
        if (! session()->has('nik')) {
            return redirect('auth');
        }

        $roleId = (int) session('role_id');

        $menuKey = $mode === 'route'
            ? strtolower(explode('.', (string) optional($request->route())->getName())[0] ?? '')
            : strtolower((string) $request->segment(1));

        $currentMenu = null;

        if ($menuKey !== '') {
            $currentMenu = UserMenu::whereRaw('LOWER(menu) = ?', [$menuKey])->first();

            if (! $currentMenu) {
                return redirect('auth/blocked');
            }

            $hasAccess = UserAccessMenu::where('role_id', $roleId)
                ->where('menu_id', $currentMenu->id)
                ->exists();

            if (! $hasAccess) {
                return redirect('auth/blocked');
            }
        }

        // Ambil semua menu yang boleh diakses + submenus sudah terurut by title (case-insensitive)
        $menuIds = UserAccessMenu::where('role_id', $roleId)->pluck('menu_id');

        $menus = $menuIds->isNotEmpty()
            ? UserMenu::whereIn('id', $menuIds)
            ->orderBy('id')    // urutkan urutan grup menu (opsional)
            ->with('submenus') // order submenus sudah di model
            ->get(['id', 'menu', 'icon'])
            : collect();

        // Share ke view
        view()->share('menuKey', $menuKey);
        view()->share('currentMenu', $currentMenu);
        view()->share('sidebarMenus', $menus);

        // Simpan juga ke request kalau perlu dipakai di controller
        $request->attributes->set('currentMenu', $currentMenu);
        $request->attributes->set('menuKey', $menuKey);

        return $next($request);
    }
}
