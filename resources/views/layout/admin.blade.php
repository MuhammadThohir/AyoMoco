<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $master['title'] ?? 'Inventory Perpustakaan' }}</title>

    {{-- FAVICON --}}
    @php
        $setting = \App\Models\Setting::first();
    @endphp

    <link rel="icon" type="image/png"
        href="{{ $setting && $setting->favicon
            ? \Illuminate\Support\Facades\Storage::url($setting->favicon)
            : asset('assets/images/favicon.png') }}">

    {{-- CSS QUİXLAB --}}
    <link href="{{ asset('assets/plugins/pg-calendar/css/pignose.calendar.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/chartist/css/chartist.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

</head>

<body>

    {{-- PRELOADER --}}
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20"
                    fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>

    <div id="main-wrapper">

        {{-- NAV HEADER --}}
        <div class="nav-header">
            <div class="brand-logo">
                <a href="{{ route('dashboard') }}">
                    <b class="logo-abbr">
                        <i class="icon-book-open text-white"></i>
                    </b>

                    <span class="brand-title">
                        <span class="text-white font-weight-bold">
                             AYOMOCO
                        </span>
                    </span>
                </a>
            </div>
        </div>

        {{-- HEADER --}}
        <div class="header">
            <div class="header-content clearfix">

                <div class="nav-control">
                    <div class="hamburger">
                        <span class="toggle-icon">
                            <i class="icon-menu"></i>
                        </span>
                    </div>
                </div>

                <div class="header-right">
                    <ul class="clearfix">

                        <li class="icons dropdown">
                            <a href="javascript:void(0)" data-toggle="dropdown">
                                <i class="mdi mdi-account"></i>

                                <span class="ml-2">
                                    {{ auth()->user()->name ?? 'Administrator' }}
                                </span>

                                <i class="fa fa-angle-down ml-2"></i>
                            </a>

                            <div class="drop-down dropdown-profile dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>

                                        <li>
                                            <a href="{{ route('profile.edit') }}">
                                                <i class="icon-user"></i>
                                                <span>Profile</span>
                                            </a>
                                        </li>

                                        @if(auth()->user()->role == 'admin')
                                            <li>
                                                <a href="{{ route('settings.index') }}">
                                                    <i class="icon-settings"></i>
                                                    <span>Pengaturan</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li>
                                            <a href="#"
                                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                <i class="icon-key"></i>
                                                <span>Logout</span>
                                            </a>

                                            <form id="logout-form"
                                                action="{{ route('logout') }}"
                                                method="POST"
                                                style="display:none;">
                                                @csrf
                                            </form>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>

            </div>
        </div>

        {{-- SIDEBAR --}}
        <div class="nk-sidebar">
            <div class="nk-nav-scroll">

                <ul class="metismenu" id="menu">

                    {{-- DASHBOARD --}}
                    <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <i class="icon-speedometer menu-icon"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    @if(auth()->user()->role == 'admin')

                        {{-- MASTER DATA --}}
                        <li class="nav-label">MASTER DATA</li>

                        <li class="{{ request()->routeIs('books.*') ? 'active' : '' }}">
                            <a href="{{ route('books.index') }}">
                                <i class="icon-book-open menu-icon"></i>
                                <span class="nav-text">Data Buku</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <a href="{{ route('categories.index') }}">
                                <i class="icon-grid menu-icon"></i>
                                <span class="nav-text">Kategori Buku</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('members.*') ? 'active' : '' }}">
                            <a href="{{ route('members.index') }}">
                                <i class="icon-people menu-icon"></i>
                                <span class="nav-text">Anggota Perpustakaan</span>
                            </a>
                        </li>

                        {{-- TRANSAKSI --}}
                        <li class="nav-label">TRANSAKSI</li>

                        <li class="{{ request()->routeIs('loans.*') ? 'active' : '' }}">
                            <a href="{{ route('loans.index') }}">
                                <i class="icon-notebook menu-icon"></i>
                                <span class="nav-text">Data Peminjaman</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">
                            <a href="{{ route('returns.index') }}">
                                <i class="icon-check menu-icon"></i>
                                <span class="nav-text">Data Pengembalian</span>
                            </a>
                        </li>

                        {{-- LAPORAN --}}
                        <li class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <a href="{{ route('reports.index') }}">
                                <i class="icon-chart menu-icon"></i>
                                <span class="nav-text">Laporan Perpustakaan</span>
                            </a>
                        </li>

                        {{-- PENGATURAN --}}
                        <li class="nav-label">PENGATURAN</li>

                        <li class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}">
                                <i class="icon-user menu-icon"></i>
                                <span class="nav-text">User</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <a href="{{ route('settings.index') }}">
                                <i class="icon-settings menu-icon"></i>
                                <span class="nav-text">Setting</span>
                            </a>
                        </li>

                    @endif

                    {{-- LOGOUT --}}
                    <li>
                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
                            <i class="icon-logout menu-icon"></i>
                            <span class="nav-text">Logout</span>
                        </a>

                        <form id="logout-form-sidebar"
                            action="{{ route('logout') }}"
                            method="POST"
                            style="display:none;">
                            @csrf
                        </form>
                    </li>

                </ul>

            </div>
        </div>

        {{-- CONTENT BODY --}}
        <div class="content-body">
            <div class="container-fluid">

                {{-- KONTEN SETIAP HALAMAN --}}
                @yield('content')

            </div>
        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <div class="copyright">
                <p>
                    Copyright &copy; {{ date('Y') }}
                    <strong>AYOMOCO</strong>
                    Sistem Inventory Perpustakaan.
                </p>
            </div>
        </div>

    </div>

    {{-- JAVASCRIPT QUİXLAB --}}
    <script src="{{ asset('assets/plugins/common/common.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom.min.js') }}"></script>
    <script src="{{ asset('assets/js/settings.js') }}"></script>
    <script src="{{ asset('assets/js/gleek.js') }}"></script>
    <script src="{{ asset('assets/js/styleSwitcher.js') }}"></script>

    <script src="{{ asset('assets/plugins/chartist/js/chartist.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/pg-calendar/js/pignose.calendar.min.js') }}"></script>

</body>
</html>
