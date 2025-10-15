<style>
    .notif {
        top: 3px;
        right: 10px;
        width: 10px;
        height: 10px;
        position: absolute;
        border-radius: 100%;
        border: 2px solid #ffffff;
    }

    .preview-icon {
        width: 36px;
        height: 36px;
        border-radius: 100%;
        padding: 3px;
        text-align: center;
        font-size: 20px;
        color: white;
    }

    .dropdown-item {
        padding: 0.25rem 1.5rem;
    }
</style>

{{-- TOPBAR --}}
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    {{-- Sidebar Toggle (Topbar) --}}
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    {{-- Topbar Navbar --}}
    <ul class="navbar-nav ml-auto">
        @if (($user['role_id'] ?? null) == 1)
            {{-- trademark --}}
            <li class="nav-item dropdown no-arrow d-none">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                    aria-expanded="true">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-badge-tm" viewBox="0 0 16 16">
                            <path
                                d="M5.295 11V5.995H7V5H2.403v.994h1.701V11h1.19zm3.397 0V7.01h.058l1.428 3.239h.773l1.42-3.24h.057V11H13.5V5.001h-1.2l-1.71 3.894h-.039l-1.71-3.894H7.634V11h1.06z" />
                            <path
                                d="M14 3a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h12zM2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2z" />
                        </svg>
                    </span>
                    <span class="notif"><span class="badge badge-danger">{{ count($dt_leg2 ?? []) }}</span></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="navbarDropdown"
                    style="max-height: 370px; overflow: hidden scroll;">
                    <h6 class="ml-2 sfp-bold mb-0">Notification Trademark</h6>
                    @if (count($dt_leg2 ?? []) > 0)
                        @foreach ($dt_leg2 as $dlg)
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex" style="cursor: pointer;"
                                    href="{{ url('trademark/edit_legalitas2/' . $dlg['id']) }}" title="">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon bg-info"><i class="bi bi-calendar-event"></i></div>
                                    </div>
                                    <div class="preview-item-content flex-column ml-3">
                                        <p class="preview-subject font-weight-bold m-0"
                                            style="text-transform: capitalize;"> {{ $dlg['nama_dok'] }}</p>
                                        <p class="text-gray ellipsis mb-0">Expired :
                                            {{ \Carbon\Carbon::parse($dlg['tgl_expired'])->format('d-m-Y') }}</p>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-center">Belum ada notifikasi</a></li>
                    @endif
                </ul>
            </li>

            {{-- sewa --}}
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                    data-toggle="dropdown" aria-expanded="true">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-bell-fill" viewBox="0 0 16 16">
                            <path
                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zm.995-14.901a1 1 0 1 0-1.99 0A5.002 5.002 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901z" />
                        </svg>
                    </span>
                    <span class="notif"><span class="badge badge-danger">{{ count($sel_sewa ?? []) }}</span></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="navbarDropdown"
                    style="max-height: 370px; overflow: hidden scroll;">
                    <h6 class="ml-2 sfp-bold mb-0">Notification Sewa</h6>
                    @if (count($sel_sewa ?? []) > 0)
                        @foreach ($sel_sewa as $sw)
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex" style="cursor: pointer;"
                                    href="{{ url('sewa/detail_sewa/' . $sw['id']) }}" title="">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon bg-info"><i class="bi bi-clipboard"></i></div>
                                    </div>
                                    <div class="preview-item-content flex-column ml-3">
                                        <p class="preview-subject font-weight-bold m-0"
                                            style="text-transform: capitalize;"> {{ $sw['aset_name'] }}</p>
                                        <p class="text-gray ellipsis mb-0">Expired :
                                            {{ \Carbon\Carbon::parse($sw['akhirsewa_date'])->format('d-m-Y') }}</p>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-center">Belum ada notifikasi</a></li>
                    @endif
                </ul>
            </li>

            {{-- schedule --}}
            @php
                $notif_sch = count($dtschedule ?? []);
                $notif_sch2 = count($dtschedule2 ?? []);
                $totntf = (int) $notif_sch + (int) $notif_sch2;
            @endphp
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                    data-toggle="dropdown" aria-expanded="true">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-bell" viewBox="0 0 16 16">
                            <path
                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z" />
                        </svg>
                    </span>
                    <span class="notif"><span class="badge badge-danger">{{ $totntf }}</span></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="navbarDropdown"
                    style="max-height: 370px; overflow: hidden scroll;">
                    <h6 class="ml-2 sfp-bold mb-0">Notification Schedule</h6>

                    @if (count($dtschedule2 ?? []) > 0)
                        @foreach ($dtschedule2 as $vsch2)
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex" style="cursor: pointer;"
                                    href="{{ url('admin/schedule') }}" title="">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon bg-warning"><i class="bi bi-clipboard"></i></div>
                                    </div>
                                    <div class="preview-item-content flex-column ml-3">
                                        <p class="preview-subject font-weight-bold m-0"
                                            style="text-transform: capitalize;"> {{ $vsch2['schedule_type'] }}</p>
                                        <p class="text-gray ellipsis mb-0"> {{ $vsch2['schedule_notes'] }}
                                            ({{ \Carbon\Carbon::parse($vsch2['schedule_date'])->format('d-m-Y') }})</p>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    @endif

                    @if (count($dtschedule ?? []) > 0)
                        @foreach ($dtschedule as $vsch)
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex" style="cursor: pointer;"
                                    href="{{ url('master/edit_data_aset/' . $vsch['id_data_aset']) }}" title="">
                                    <div class="preview-thumbnail">
                                        @if ($vsch['schedule_type'] == 'inspection')
                                            <div class="preview-icon bg-warning"><i class="bi bi-clipboard"></i></div>
                                        @endif
                                        @if ($vsch['schedule_type'] == 'maintenance')
                                            <div class="preview-icon bg-danger"><i class="bi bi-gear"></i></div>
                                        @endif
                                        @if ($vsch['schedule_type'] == 'repair')
                                            <div class="preview-icon bg-danger"><i class="bi bi-activity"></i></div>
                                        @endif
                                    </div>
                                    <div class="preview-item-content flex-column ml-3">
                                        <p class="preview-subject font-weight-bold m-0"
                                            style="text-transform: capitalize;">
                                            {{ $vsch['schedule_type'] . ' - ' . $vsch['aset_noref'] }}</p>
                                        <p class="text-gray ellipsis mb-0"> {{ $vsch['schedule_notes'] }}
                                            ({{ \Carbon\Carbon::parse($vsch['schedule_date'])->format('d-m-Y') }})</p>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-center">Belum ada notifikasi</a></li>
                    @endif
                </ul>
            </li>

            {{-- service --}}
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                    data-toggle="dropdown" aria-expanded="true">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-tools" viewBox="0 0 16 16">
                            <path
                                d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.356 3.356a1 1 0 0 0 1.414 0l1.586-1.586a1 1 0 0 0 0-1.414l-3.356-3.356a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3c0-.269-.035-.53-.102-.777l-2.14 2.141L12 4l-.364-1.757L13.777.102a3 3 0 0 0-3.675 3.68L7.462 6.46 4.793 3.793a1 1 0 0 1-.293-.707v-.071a1 1 0 0 0-.419-.814L1 0zm9.646 10.646a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708zM3 11l.471.242.529.026.287.445.445.287.026.529L5 13l-.242.471-.026.529-.445.287-.287.445-.529.026L3 15l-.471-.242L2 14.732l-.287-.445L1.268 14l-.026-.529L1 13l.242-.471.026-.529.445-.287.287-.445.529-.026L3 11z" />
                        </svg>
                    </span>
                    <span class="notif"><span
                            class="badge badge-danger">{{ count($urgent_serv ?? []) }}</span></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="navbarDropdown" style="max-height: 370px; overflow: hidden scroll;">
                    <h6 class="ml-2 sfp-bold mb-0">Notification Services</h6>
                    @if (count($urgent_serv ?? []) > 0)
                        @foreach ($urgent_serv as $srvs)
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex" style="cursor: pointer;"
                                    href="{{ url('master/edit_data_aset/' . $srvs['id_data_aset']) }}" title="">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon bg-info"><i class="bi bi-clipboard"></i></div>
                                    </div>
                                    <div class="preview-item-content flex-column ml-3">
                                        <p class="preview-subject font-weight-bold m-0"
                                            style="text-transform: capitalize;"> {{ $srvs['services_type'] }}</p>
                                        <p class="text-gray ellipsis mb-0"> {{ $srvs['services_namedesc'] }}</p>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-center">Belum ada notifikasi</a></li>
                    @endif
                </ul>
            </li>

            <div class="topbar-divider d-none d-sm-block"></div>
            {{-- User --}}
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $user['name'] }}</span>
                    <img class="img-profile rounded-circle" src="{{ asset('assets/img/profile/' . $user['image']) }}">
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="{{ url('user') }}">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" data-toggle="modal" data-target="#logoutModal"
                        style="cursor: pointer;">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                    </a>
                </div>
            </li>
        @elseif (($user['role_id'] ?? null) == 7)
            {{-- (potongan sesuai aslinya, hanya ganti ke Blade/asset/url) --}}
            <div class="topbar-divider d-none d-sm-block"></div>
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $user['name'] }}</span>
                    <img class="img-profile rounded-circle" src="{{ asset('assets/img/profile/' . $user['image']) }}">
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="userDropdown">
                    <a class="dropdown-item" data-toggle="modal" data-target="#logoutModal"
                        style="cursor: pointer;">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                    </a>
                </div>
            </li>
        @else
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $user['name'] }}</span>
                    <img class="img-profile rounded-circle" src="{{ asset('assets/img/profile/' . $user['image']) }}">
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="{{ url('user') }}">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" data-toggle="modal" data-target="#logoutModal"
                        style="cursor: pointer;">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                    </a>
                </div>
            </li>
        @endif
    </ul>
</nav>
