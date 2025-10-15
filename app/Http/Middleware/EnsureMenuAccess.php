<?php
namespace App\Http\Middleware;

use App\Models\UserAccessMenu;
use App\Models\UserMenu;
use App\Models\UserSubMenu;
use Closure;
use Illuminate\Http\Request;

class EnsureMenuAccess
{
    public function handle(Request $request, Closure $next, string $mode = 'segment')
    {
        // 1) cek login ala CI
        if (! session()->has('nik')) {
            return redirect('auth');
        }
        $roleId = (int) session('role_id');

        // 2) ambil kunci menu dari segment(1) (atau prefix route name)
        $menuKey = $mode === 'route'
            ? strtolower(explode('.', (string) optional($request->route())->getName())[0] ?? '')
            : strtolower((string) $request->segment(1));

        // 3) validasi akses untuk menu saat ini (jika ada)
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

        // 4) daftar menu yang boleh diakses user
        $menuIds = UserAccessMenu::where('role_id', $roleId)->pluck('menu_id');

        $accessibleMenus = $menuIds->isNotEmpty()
            ? UserMenu::whereIn('id', $menuIds)
            ->orderBy('id')
            ->get(['id', 'menu', 'icon'])
            : collect();

        // 5) ambil seluruh sub menu aktif untuk menu-menu di atas, lalu group by menu_id
        $submenusGrouped = $menuIds->isNotEmpty()
            ? UserSubMenu::whereIn('menu_id', $menuIds)
            ->where('is_active', 1)
            ->orderBy('title')
            ->get(['id', 'menu_id', 'title', 'url', 'icon', 'is_active'])
            ->groupBy('menu_id')
            : collect();

        // 6) bentuk struktur $menu = list array (tiap item mengandung submenus[])
        $menuList = $accessibleMenus->map(function ($m) use ($submenusGrouped) {
            $subs = ($submenusGrouped->get($m->id) ?? collect())->map(function ($s) {
                return [
                    'id'    => $s->id,
                    'title' => $s->title,
                    'url'   => $s->url, // biarkan apa adanya (view bisa pakai url($url) saat render)
                    'icon'  => $s->icon ?? 'fas fa-fw fa-circle',
                ];
            })->values()->all();

            return [
                'id'       => $m->id,
                'menu'     => $m->menu,
                'icon'     => $m->icon ?? 'fas fa-fw fa-folder',
                'submenus' => $subs,
            ];
        })->values()->all();

        // (opsional) juga sediakan map submenu per menu_id jika ada view lama yang butuh
        $submenuMap = [];
        foreach ($menuList as $item) {
            $submenuMap[$item['id']] = $item['submenus'];
        }

        // 7) share ke semua view
        view()->share('menuKey', $menuKey);
        view()->share('currentMenu', $currentMenu);      // objek single (kalau perlu)
        view()->share('sidebarMenus', $accessibleMenus); // collection Eloquent (opsional)
        view()->share('menu', $menuList);                // <-- dipakai sidebar lama
        view()->share('submenu', $submenuMap);           // <-- opsional (per menu_id)

        // simpan juga ke request
        $request->attributes->set('currentMenu', $currentMenu);
        $request->attributes->set('menuKey', $menuKey);

        return $next($request);
    }
}
