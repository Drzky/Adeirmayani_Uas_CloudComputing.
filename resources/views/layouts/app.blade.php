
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

        :root {
            --galaxy-purple: #9476F5;
            --galaxy-pink: #FF9ED2;
            --galaxy-blue: #83CFFF;
            --galaxy-cyan: #8CEDE3;
            --galaxy-lavender: #EDE5FF;
            --galaxy-white: #FFFFFF;
            --galaxy-text: #62537F;
            --galaxy-muted: #A49AB9;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background:
                radial-gradient(ellipse at 5% 5%, rgba(220,201,255,.65), transparent 35%),
                radial-gradient(ellipse at 95% 15%, rgba(255,208,234,.5), transparent 32%),
                radial-gradient(ellipse at 50% 100%, rgba(191,230,255,.6), transparent 40%),
                linear-gradient(135deg,#FBF8FF,#F9F5FF 45%,#F2FAFF);
            color: var(--galaxy-text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -1;
            opacity: .45;
            background-image:
                radial-gradient(2px 2px at 10% 20%, #BBA3FF 50%, transparent),
                radial-gradient(2px 2px at 70% 30%, #FFB4DA 50%, transparent),
                radial-gradient(2px 2px at 35% 75%, #8ACFFF 50%, transparent),
                radial-gradient(3px 3px at 90% 85%, #C7B1FF 50%, transparent),
                radial-gradient(2px 2px at 50% 50%, #B4F3EA 50%, transparent);
            background-size: 220px 220px;
            animation: galaxyStars 45s linear infinite;
        }

        @keyframes galaxyStars {
            from { background-position: 0 0; }
            to { background-position: 220px 440px; }
        }

        @keyframes galaxyFloat {
            0%,100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-13px) rotate(3deg); }
        }

        @keyframes galaxyTwinkle {
            0%,100% { opacity: .35; transform: scale(.7); }
            50% { opacity: 1; transform: scale(1.25); }
        }

        @keyframes galaxyEntrance {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes galaxyShimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 265px;

            background:
                radial-gradient(circle at 10% 5%, rgba(255,255,255,.95), transparent 28%),
                radial-gradient(circle at 100% 90%, rgba(189,226,255,.75), transparent 35%),
                linear-gradient(160deg,#F2E8FF 0%,#FFF0FA 48%,#E5F5FF 100%);

            color: #735AAB;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;

            border-right: 1px solid rgba(255,255,255,.9);
            box-shadow: 10px 0 35px rgba(148,118,245,.09);
        }

        .sidebar::before {
            content: '✦';
            position: absolute;
            top: 115px;
            right: 20px;
            color: #C0A7FF;
            font-size: 20px;
            animation: galaxyTwinkle 3s infinite;
            pointer-events: none;
        }

        .sidebar::after {
            content: '✧';
            position: absolute;
            bottom: 130px;
            right: 22px;
            color: #FFB2DA;
            font-size: 25px;
            animation: galaxyFloat 5s ease-in-out infinite;
            pointer-events: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 32px;
            position: relative;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 16px;

            background: linear-gradient(135deg,#A78BFA,#F4A8D5,#8DD6FF);
            color: white;

            display: grid;
            place-items: center;
            font-size: 22px;
            font-weight: bold;

            box-shadow:
                0 8px 20px rgba(154,122,239,.3),
                inset 0 1px 3px rgba(255,255,255,.8);

            animation: galaxyFloat 6s ease-in-out infinite;
        }

        .brand-text strong {
            display: block;
            font: 700 21px 'Space Grotesk';
            letter-spacing: 1px;
            background: linear-gradient(100deg,#8262DA,#C46EBB,#54B7E7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand-text small {
            font-size: 8px;
            color: #A18ACB;
            font-weight: 800;
            letter-spacing: .7px;
        }

        .menu-label {
            color: #AB9CC9;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .menu {
            display: grid;
            gap: 8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 12px;
            border-radius: 15px;

            color: #8D7AAE;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;

            transition: all .35s ease;
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .menu a::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg,transparent,rgba(255,255,255,.6),transparent);
            transform: translateX(-100%);
            transition: .5s;
        }

        .menu a:hover::before {
            transform: translateX(100%);
        }

        .menu a:hover,
        .menu a.active {
            background: linear-gradient(110deg,#A78BFA,#D8B8FF,#A9E1FF);
            color: white;
            border-color: rgba(255,255,255,.75);

            box-shadow:
                0 8px 20px rgba(148,118,245,.22),
                inset 0 1px 0 rgba(255,255,255,.5);

            transform: translateX(4px);
        }

        .menu-icon {
            width: 24px;
            flex-shrink: 0;
            text-align: center;
            font-size: 19px;
            transition: .35s;
        }

        .menu a:hover .menu-icon,
        .menu a.active .menu-icon {
            transform: scale(1.16) rotate(-5deg);
        }

        .menu-badge {
            margin-left: auto;
            min-width: 21px;
            height: 21px;
            padding: 0 6px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 20px;
            background: linear-gradient(135deg,#FF91C9,#FFB6D7);
            color: white;
            font-size: 9px;
            font-weight: 800;

            box-shadow: 0 4px 10px rgba(255,145,201,.25);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 12px;
            border-top: 1px solid rgba(185,162,226,.35);
            color: #A18DBD;
            font-size: 10px;
            line-height: 1.8;
        }

        .sidebar-footer strong {
            color: #8C70C5;
        }

        .logout-button {
            width: 100%;
            border: 1px solid #F2CBE5;
            border-radius: 14px;
            padding: 12px;

            background: linear-gradient(135deg,#FFF1F9,#F5EFFF);
            color: #C46EA8;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            text-align: left;
            margin-top: 15px;

            transition: .3s;
        }

        .logout-button:hover {
            background: linear-gradient(135deg,#FFD9EE,#E8D9FF);
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(217,139,195,.2);
        }

        /* MOBILE LOGOUT */

        .mobile-logout-form {
            display: none;
        }

        .mobile-logout-button {
            border: 1px solid rgba(255,255,255,.95);
            border-radius: 18px;
            padding: 10px 15px;

            background: linear-gradient(120deg,#F8DDF2,#E6DFFF,#D9F2FF);
            color: #8969BD;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 900;

            box-shadow:
                0 5px 0 rgba(153,125,213,.12),
                0 10px 22px rgba(153,125,213,.2),
                inset 0 1px 2px rgba(255,255,255,.95);

            cursor: pointer;
            transition: all .3s ease;
        }

        .mobile-logout-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(153,125,213,.25);
        }

        .mobile-logout-button:active {
            transform: scale(.94);
        }

        .mobile-logout-icon {
            width: 23px;
            height: 23px;
            border-radius: 9px;

            background: linear-gradient(135deg,#B49AFF,#F3A8D7);
            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 16px;
            font-weight: 900;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: 265px;
            min-height: 100vh;
            position: relative;
        }

        .main-content::before {
            content: '✦';
            position: fixed;
            top: 110px;
            right: 45px;
            color: rgba(177,151,255,.55);
            font-size: 24px;
            pointer-events: none;
            animation: galaxyTwinkle 4s infinite;
            z-index: -1;
        }

        .topbar {
            min-height: 82px;

            background: rgba(255,255,255,.75);
            backdrop-filter: blur(22px);

            border-bottom: 1px solid rgba(229,218,255,.8);
            padding: 17px 30px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            position: sticky;
            top: 0;
            z-index: 900;

            box-shadow: 0 8px 25px rgba(148,118,245,.045);
        }

        .topbar-title {
            font: 700 19px 'Space Grotesk';
            color: #735D9D;
        }

        .topbar-date {
            font-size: 11px;
            color: #AA9DBD;
            margin-top: 5px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 8px 14px 8px 8px;
            border: 1px solid #EAE0FF;
            border-radius: 18px;
            background: linear-gradient(135deg,#FFFFFF,#F7F0FF,#F0FAFF);

            box-shadow: 0 5px 16px rgba(148,118,245,.08);
            transition: .3s;
        }

        .user-profile:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(148,118,245,.15);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 15px;

            background: linear-gradient(135deg,#B9A2FF,#F5B7DB,#9EDFFF);
            color: white;

            display: grid;
            place-items: center;
            font-weight: 900;
            font-size: 16px;

            box-shadow: 0 5px 13px rgba(148,118,245,.2);
        }

        .user-name {
            font-size: 12px;
            font-weight: 800;
            color: #75618F;
        }

        .user-role {
            font-size: 10px;
            color: #AA9DBD;
            margin-top: 3px;
        }

        .page-content {
            padding: 30px;
            animation: galaxyEntrance .6s ease both;
            position: relative;
        }

        /* GUEST AUTH */

        .guest-auth {
            display: flex;
            gap: 10px;
        }

        .guest-auth a {
            text-decoration: none;
            padding: 11px 19px;
            border-radius: 14px;
            font-size: 12px;
            font-weight: 800;
            transition: .3s;
        }

        .guest-login {
            color: #9072DA;
            background: linear-gradient(135deg,#F1E9FF,#EAF6FF);
            border: 1px solid #E2D5FF;
        }

        .guest-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(148,118,245,.15);
        }

        .guest-register {
            color: white;
            background: linear-gradient(110deg,#9876F5,#C38BEF,#83CFFF);
            background-size: 200% 100%;
            box-shadow: 0 6px 15px rgba(148,118,245,.2);
        }

        .guest-register:hover {
            transform: translateY(-3px);
            background-position: 100% 0;
            box-shadow: 0 10px 22px rgba(148,118,245,.3);
        }

        /* GUEST MODAL */

        .guest-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;

            background: rgba(175,154,217,.25);
            backdrop-filter: blur(12px);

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
            padding: 34px;

            background:
                radial-gradient(circle at top right,#F8E5FF,transparent 40%),
                linear-gradient(135deg,#FFFFFF,#FBF7FF,#F2FAFF);

            border: 1px solid rgba(255,255,255,.95);
            border-radius: 28px;
            text-align: center;

            box-shadow:
                0 30px 90px rgba(123,93,190,.22),
                inset 0 1px 0 white;

            animation: guestModalAppear .4s cubic-bezier(.2,.8,.2,1);
        }

        @keyframes guestModalAppear {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.9) rotate(-2deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1) rotate(0);
            }
        }

        .guest-modal-icon {
            width: 80px;
            height: 80px;

            background: linear-gradient(135deg,#C6B3FF,#F7B9DF,#9FE1FF);
            border-radius: 25px;

            display: grid;
            place-items: center;
            font-size: 35px;

            margin: 0 auto 20px;

            box-shadow: 0 12px 25px rgba(148,118,245,.22);
            animation: galaxyFloat 5s ease-in-out infinite;
        }

        .guest-modal h3 {
            font: 700 24px 'Space Grotesk';
            color: #765DA5;
            margin-bottom: 12px;
        }

        .guest-modal p {
            color: #A39AB6;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .guest-modal-buttons {
            display: grid;
            gap: 11px;
        }

        .guest-modal-buttons a,
        .guest-modal-buttons button {
            padding: 14px;
            border-radius: 15px;
            border: none;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .3s;
        }

        .guest-modal-login {
            color: white;
            background: linear-gradient(110deg,#9876F5,#C38BEF,#83CFFF);
            background-size: 200% 100%;
            box-shadow: 0 8px 18px rgba(148,118,245,.2);
        }

        .guest-modal-login:hover {
            transform: translateY(-3px);
            background-position: 100% 0;
            box-shadow: 0 12px 24px rgba(148,118,245,.3);
        }

        .guest-modal-register {
            color: #9276D3;
            background: linear-gradient(135deg,#F1E8FF,#EAF8FF);
            border: 1px solid #E6DAFF !important;
        }

        .guest-modal-register:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg,#E9DAFF,#DDF3FF);
        }

        .guest-modal-close {
            background: #F7F1FF;
            color: #A397B9;
        }

        .guest-modal-close:hover {
            background: #EEE4FF;
            color: #8065C0;
        }

        /* BOOTSTRAP OVERRIDE */

        .page-content .card {
            border: 1px solid rgba(231,220,255,.9);
            border-radius: 22px;
            box-shadow: 0 10px 28px rgba(148,118,245,.07);
        }

        .page-content .btn-primary {
            border: none;
            background: linear-gradient(110deg,#9876F5,#C38BEF,#83CFFF);
            box-shadow: 0 7px 18px rgba(148,118,245,.2);
            transition: .3s;
        }

        .page-content .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(148,118,245,.3);
        }

        .page-content .form-control,
        .page-content .form-select {
            border: 1px solid #E5DDF5;
            border-radius: 13px;
            padding: 11px 13px;
            color: #695A82;
            background-color: rgba(255,255,255,.9);
        }

        .page-content .form-control:focus,
        .page-content .form-select:focus {
            border-color: #B8A1FF;
            box-shadow: 0 0 0 4px rgba(184,161,255,.15);
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .page-content {
                padding: 22px;
            }

            .topbar {
                padding: 15px 22px;
            }
        }

        @media(max-width: 650px) {

            /* Sidebar icon-only di HP */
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

            /* Footer sidebar tetap disembunyikan di mobile */
            .sidebar-footer {
                display: none;
            }

            .sidebar::before,
            .sidebar::after {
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
                padding-right: 125px;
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
                border: none;
                background: transparent;
                box-shadow: none;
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

            /* Logout mobile selalu tampil di kanan atas */
            .mobile-logout-form {
                display: block;
                position: fixed;
                top: 12px;
                right: 12px;
                z-index: 99999;
                margin: 0;
            }
        }

        @media(max-width: 380px) {
            .topbar {
                padding-right: 115px;
            }

            .mobile-logout-button {
                padding: 8px 10px;
                font-size: 10px;
            }

            .mobile-logout-icon {
                width: 21px;
                height: 21px;
                font-size: 14px;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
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

    <div class="menu-label">MENU UTAMA ✦</div>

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

           

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    ↪ <span class="logout-text">Keluar dari Sistem</span>
                </button>
            </form>

        </div>

    @endif

</aside>


{{-- LOGOUT KHUSUS MOBILE --}}
@if($user)
    <form action="{{ route('logout') }}" method="POST" class="mobile-logout-form">
        @csrf

        <button type="submit" class="mobile-logout-button">
            
            <span>Logout</span>
        </button>
    </form>
@endif


{{-- MAIN CONTENT --}}
<main class="main-content">

    <header class="topbar">

        <div>

            <div class="topbar-title">
                @yield('page-title', $currentPageTitle)
            </div>

            <div class="topbar-date">
                {{ now()->translatedFormat('l, d F Y') }} ✦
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

        <h3>Login Diperlukan </h3>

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
