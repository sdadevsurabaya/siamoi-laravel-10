{{-- SIDEBAR --}}
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    {{-- Sidebar - Brand --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('admin') }}">
        <img class="img-fluid" src="{{ asset('assets/img/logo-sda-global-putih.png') }}" style="width:65%">
    </a>

    <p class="text-center nav-link" style="text-transform: uppercase; font-size: small; color:#c9c9c9;">
        system information asset management online SDA
    </p>
    <hr class="sidebar-divider">

    {{-- Nav Item - Pages Collapse Menu (menu & submenu disiapkan di middleware) --}}
    @foreach ($sidebarMenus as $m)
        @php
            $collapseId = 'menu-' . $m->id; // hindari ID duplikat/ber-spasi
        @endphp

        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#{{ $collapseId }}"
                aria-expanded="false" aria-controls="{{ $collapseId }}">
                <i class="{{ $m->icon ?? 'fas fa-fw fa-folder' }}"></i>
                <span>{{ $m->menu }}</span>
            </a>

            <div id="{{ $collapseId }}" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">{{ $m->menu }}</h6>

                    @foreach ($m->submenus as $sm)
                        <a class="collapse-item {{ isset($title) && $title === $sm->title ? 'active' : '' }}"
                            href="{{ url($sm->url) }}">
                            {{-- jika mau pakai icon submenu: <i class="{{ $sm->icon ?? 'fas fa-fw fa-circle' }}"></i> --}}
                            <span>{{ $sm->title }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </li>
    @endforeach

    <li class="nav-item d-none">
        <a class="nav-link" href="{{ url('trademark/daftar_klasifikasi') }}">
            <i class="fas fa-fw fa-trademark"></i>
            <span>Trademark Klasifikasi</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ url('auth/logout') }}">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
