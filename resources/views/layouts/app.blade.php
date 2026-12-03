
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIPEKA') - PT Sirkula Hijau Nusantara</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F5F3FC;
            color: #19152F;
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 265px;
            background: #19152F;
            color: white;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 32px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #7657F6;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: bold;
        }

        .brand-text strong {
            display: block;
            font: 700 19px 'Space Grotesk';
        }

        .brand-text small {
            font-size: 9px;
            color: #B9A5FF;
        }

        .menu-label {
            color: #827B9D;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .menu {
            display: grid;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 12px;
            border-radius: 10px;
            color: #BDB8D0;
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #7657F6;
            color: white;
        }

        .menu-icon {
            width: 22px;
            flex-shrink: 0;
            text-align: center;
            font-size: 17px;
        }

        /* BADGE JUMLAH PENDAFTAR */
        .menu-badge {
            margin-left: auto;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: #E45D70;
            color: white;
            font-size: 9px;
            font-weight: 800;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 15px 10px;
            border-top: 1px solid #39334F;
            color: #827B9D;
            font-size: 10px;
            line-height: 1.7;
        }

        .logout-button {
            width: 100%;
            border: 1px solid #51486E;
            border-radius: 10px;
            padding: 12px;
            background: transparent;
            color: #FF9DB4;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            text-align: left;
            margin-top: 15px;
        }

        .logout-button:hover {
            background: #302744;
        }

        .main-content {
            margin-left: 265px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 82px;
            background: white;
            border-bottom: 1px solid #EBE7F5;
            padding: 17px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar-title {
            font: 700 18px 'Space Grotesk';
        }

        .topbar-date {
            font-size: 11px;
            color: #9993AD;
            margin-top: 5px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #EAE5FF;
            color: #7657F6;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            font-size: 10px;
            color: #9993AD;
            margin-top: 3px;
        }

        .page-content {
            padding: 28px 30px;
        }

        .guest-auth {
            display: flex;
            gap: 10px;
        }

        .guest-auth a {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .guest-login {
            color: #7657F6;
            background: #EEE9FF;
        }

        .guest-register {
            color: white;
            background: #7657F6;
        }

        /* MODAL AKSES GUEST */
        .guest-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(25,21,47,.60);
            backdrop-filter: blur(5px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .guest-modal-overlay.active {
            display: flex;
        }

        .guest-modal {
            width: 100%;
            max-width: 420px;
            padding: 32px;
            background: white;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 20px 70px rgba(0,0,0,.2);
            animation: guestModalAppear .2s ease;
        }

        @keyframes guestModalAppear {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .guest-modal-icon {
            width: 70px;
            height: 70px;
            background: #EEE9FF;
            border-radius: 20px;
            display: grid;
            place-items: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        .guest-modal h3 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .guest-modal p {
            color: #88849A;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .guest-modal-buttons {
            display: grid;
            gap: 10px;
        }

        .guest-modal-buttons a,
        .guest-modal-buttons button {
            padding: 14px;
            border-radius: 12px;
            border: none;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .guest-modal-login {
            color: white;
            background: #7657F6;
        }

        .guest-modal-register {
            color: #7657F6;
            background: #EEE9FF;
        }

        .guest-modal-close {
            background: #F4F2F8;
            color: #77738A;
        }

        /* RESPONSIVE */
        @media(max-width: 650px) {
            .sidebar {
                width: 68px;
                padding: 20px 8px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 30px;
            }

            .brand-text,
            .menu-label,
            .menu-text {
                display: none;
            }

            .sidebar-footer {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 14px 5px;
                position: relative;
            }

            .menu-icon {
                font-size: 20px;
            }

            .menu-badge {
                position: absolute;
                top: 3px;
                right: 0;
                min-width: 16px;
                height: 16px;
                padding: 0 4px;
                font-size: 8px;
            }

            .main-content {
                margin-left: 68px;
            }

            .topbar {
                padding: 13px;
                min-height: 70px;
            }

            .topbar-title {
                font-size: 14px;
            }

            .topbar-date,
            .user-role {
                display: none;
            }

            .user-profile {
                padding: 5px;
            }

            .user-name {
                max-width: 100px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .page-content {
                padding: 18px 12px;
            }

            .guest-auth a {
                padding: 9px 10px;
                font-size: 10px;
            }

            .guest-modal {
                padding: 25px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $user = auth()->user();

    $role = $user->role ?? null;

    // JUMLAH PENDAFTAR PETUGAS YANG MENUNGGU VERIFIKASI
    $pendingApplicantsCount = 0;

    if ($role === 'admin') {
        $pendingApplicantsCount = \App\Models\User::where('role', 'petugas')
            ->where('application_status', 'pending')
            ->count();
    }

    $prefix = $role === 'admin' ? 'admin' : 'petugas';

    $roleName = $role === 'admin'
        ? 'Administrator'
        : 'Petugas Operasional';

    $currentPageTitle = 'Dasbor';

    if ($user) {

        if (request()->routeIs($prefix . '.waste.*')) {
            $currentPageTitle = 'Data Sampah';

        } elseif (
            request()->routeIs($prefix . '.transport.*') ||
            request()->routeIs($prefix . '.pengangkutan')
        ) {
            $currentPageTitle = 'Pengangkutan';

        } elseif (request()->routeIs($prefix . '.pemilahan.*')) {
            $currentPageTitle = 'Pemilahan Sampah';

        } elseif (request()->routeIs($prefix . '.daur-ulang.*')) {
            $currentPageTitle = 'Daur Ulang';

        } elseif (request()->routeIs($prefix . '.laporan')) {
            $currentPageTitle = 'Laporan Operasional';

        } elseif (request()->routeIs('admin.applicants.*')) {
            $currentPageTitle = 'Verifikasi Petugas';

        } elseif (request()->routeIs('admin.tracking.*')) {
            $currentPageTitle = 'Monitoring GPS';
        }
    }

    $menus = [];

    if ($user) {

        $transportRoute = $role === 'admin'
            ? 'admin.transport.index'
            : 'petugas.transport.index';

        $transportActive = $role === 'admin'
            ? request()->routeIs('admin.transport.*')
            : (
                request()->routeIs('petugas.transport.*') ||
                request()->routeIs('petugas.pengangkutan')
            );

        $menus = [
            [
                'label' => 'Dasbor',
                'icon' => '▦',
                'url' => route($prefix . '.dashboard'),
                'active' => request()->routeIs($prefix . '.dashboard'),
            ],
            [
                'label' => 'Data Sampah',
                'icon' => '♻',
                'url' => route($prefix . '.waste.index'),
                'active' => request()->routeIs($prefix . '.waste.*'),
            ],
            [
                'label' => 'Pengangkutan',
                'icon' => '▰',
                'url' => route($transportRoute),
                'active' => $transportActive,
            ],
            [
                'label' => 'Pemilahan',
                'icon' => '⟳',
                'url' => route($prefix . '.pemilahan.index'),
                'active' => request()->routeIs($prefix . '.pemilahan.*'),
            ],
            [
                'label' => 'Daur Ulang',
                'icon' => '♻',
                'url' => route($prefix . '.daur-ulang.index'),
                'active' => request()->routeIs($prefix . '.daur-ulang.*'),
            ],
            [
                'label' => 'Laporan Operasional',
                'icon' => '▤',
                'url' => route($prefix . '.laporan'),
                'active' => request()->routeIs($prefix . '.laporan'),
            ],
        ];

        // MENU KHUSUS ADMIN
        if ($role === 'admin') {

            // MENU VERIFIKASI PETUGAS
            array_splice($menus, 1, 0, [[
                'label' => 'Verifikasi Petugas',
                'icon' => '♙',
                'url' => route('admin.applicants.index'),
                'active' => request()->routeIs('admin.applicants.*'),
                'badge' => $pendingApplicantsCount,
            ]]);

            // MENU MONITORING GPS
            array_splice($menus, 2, 0, [[
                'label' => 'Monitoring GPS',
                'icon' => '📍',
                'url' => route('admin.tracking.index'),
                'active' => request()->routeIs('admin.tracking.*'),
            ]]);
        }

    } else {

        $menus = [
            [
                'label' => 'Dashboard',
                'icon' => '▦',
                'url' => '#',
                'active' => request()->routeIs('home')
            ],
            [
                'label' => 'Data Sampah',
                'icon' => '♻',
                'url' => '#',
                'active' => false
            ],
            [
                'label' => 'Pengangkutan',
                'icon' => '▰',
                'url' => '#',
                'active' => false
            ],
            [
                'label' => 'Pemilahan',
                'icon' => '⟳',
                'url' => '#',
                'active' => false
            ],
            [
                'label' => 'Daur Ulang',
                'icon' => '♻',
                'url' => '#',
                'active' => false
            ],
            [
                'label' => 'Laporan Operasional',
                'icon' => '▤',
                'url' => '#',
                'active' => false
            ],
        ];
    }
@endphp


{{-- SIDEBAR --}}
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">♻</div>

        <div class="brand-text">
            <strong>SIPEKA</strong>
            <small>SIRKULA HIJAU NUSANTARA</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">

        @foreach($menus as $menu)

            <a href="{{ $menu['url'] }}"
               class="{{ $menu['active'] ? 'active' : '' }}"
               @if(!$user) data-guest-access="true" @endif>

                <span class="menu-icon">{{ $menu['icon'] }}</span>

                <span class="menu-text">
                    {{ $menu['label'] }}
                </span>

                @if(!empty($menu['badge']) && $menu['badge'] > 0)
                    <span class="menu-badge">
                        {{ $menu['badge'] > 99 ? '99+' : $menu['badge'] }}
                    </span>
                @endif

            </a>

        @endforeach

    </nav>


    {{-- FOOTER KHUSUS USER LOGIN --}}
    @if($user)

        <div class="sidebar-footer">

            <strong>PT Sirkula Hijau Nusantara</strong><br>

            Kelola Sampah, Wujudkan Lingkungan Bersih.

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    ↪ <span class="logout-text">Keluar dari Sistem</span>
                </button>
            </form>

        </div>

    @endif

</aside>


{{-- MAIN CONTENT --}}
<main class="main-content">

    <header class="topbar">

        <div>

            <div class="topbar-title">
                @yield('page-title', $currentPageTitle)
            </div>

            <div class="topbar-date">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

        </div>


        {{-- PROFIL HANYA UNTUK USER LOGIN --}}
        @if($user)

            <div class="user-profile">

                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <div class="user-name">
                        {{ $user->name }}
                    </div>

                    <div class="user-role">
                        {{ $roleName }}
                    </div>
                </div>

            </div>

        @else

            <div class="guest-auth">

                <a href="{{ route('login') }}" class="guest-login">
                    Login
                </a>

                <a href="{{ route('register') }}" class="guest-register">
                    Daftar
                </a>

            </div>

        @endif

    </header>


    <div class="page-content">
        @yield('content')
    </div>

</main>


{{-- MODAL AKSES GUEST --}}
@if(!$user)

<div class="guest-modal-overlay" id="guestAccessModal">

    <div class="guest-modal">

        <div class="guest-modal-icon">🔐</div>

        <h3>Login Diperlukan</h3>

        <p>
            Kamu belum login ke SIPEKA.<br>
            Silakan login atau daftar terlebih dahulu
            untuk mengakses fitur ini.
        </p>

        <div class="guest-modal-buttons">

            <a href="{{ route('login') }}" class="guest-modal-login">
                Login Sekarang
            </a>

            <a href="{{ route('register') }}" class="guest-modal-register">
                Daftar Akun
            </a>

            <button type="button"
                    class="guest-modal-close"
                    id="closeGuestModal">
                Kembali ke Dashboard
            </button>

        </div>

    </div>

</div>

@endif


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


@if(!$user)

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('guestAccessModal');
    const closeButton = document.getElementById('closeGuestModal');

    function openGuestModal() {
        modal.classList.add('active');
    }

    function closeGuestModal() {
        modal.classList.remove('active');
    }

    // Semua menu sidebar guest
    document.querySelectorAll('[data-guest-access]').forEach(function (link) {

        link.addEventListener('click', function (event) {

            event.preventDefault();

            openGuestModal();

        });

    });

    // Kartu fitur di halaman home
    document.querySelectorAll('.guest-feature').forEach(function (feature) {

        feature.addEventListener('click', function (event) {

            event.preventDefault();

            openGuestModal();

        });

    });

    closeButton.addEventListener('click', closeGuestModal);

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closeGuestModal();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeGuestModal();
        }

    });

});
</script>

@endif


@stack('scripts')

</body>
</html>
