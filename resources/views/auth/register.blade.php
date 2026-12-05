
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Petugas | SIPEKA</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple: #9B8BFA;
            --purple-dark: #7866D8;
            --lavender: #E8E1FF;
            --pink: #FFD9EE;
            --blue: #A8D9FF;
            --cyan: #B9F2F4;
            --white: #FFFFFF;
            --text: #4C4770;
            --muted: #8985A5;
            --border: #E9E3FA;
            --danger: #D94A76;
            --shadow: 0 25px 80px rgba(128, 107, 200, .15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
            padding: 45px 20px;
            overflow-x: hidden;
            background:
                radial-gradient(ellipse at 8% 15%, rgba(221, 204, 255, .75), transparent 30%),
                radial-gradient(ellipse at 90% 10%, rgba(190, 230, 255, .75), transparent 30%),
                radial-gradient(ellipse at 85% 85%, rgba(255, 214, 237, .65), transparent 30%),
                radial-gradient(ellipse at 10% 90%, rgba(190, 244, 246, .55), transparent 35%),
                linear-gradient(135deg, #F8F5FF, #F4FAFF 50%, #FFF7FC);
            background-attachment: fixed;
        }

        /* BACKGROUND GALAXY */

        .space-background {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .nebula {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .24;
            animation: nebulaFloat 18s ease-in-out infinite alternate;
        }

        .nebula.one {
            background: #C8B7FF;
            top: -220px;
            left: -180px;
        }

        .nebula.two {
            background: #A6E5FF;
            right: -200px;
            top: 20%;
            animation-delay: -6s;
        }

        .nebula.three {
            background: #FFCAE8;
            left: 30%;
            bottom: -300px;
            animation-delay: -10s;
        }

        .stars {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(2px 2px at 10% 20%, #A99BEA 99%, transparent),
                radial-gradient(2px 2px at 22% 70%, #A7C9F4 99%, transparent),
                radial-gradient(3px 3px at 78% 25%, #C5A8E9 99%, transparent),
                radial-gradient(2px 2px at 85% 60%, #8ACBD9 99%, transparent),
                radial-gradient(2px 2px at 45% 12%, #B3A0E8 99%, transparent),
                radial-gradient(3px 3px at 55% 85%, #DCA9D0 99%, transparent),
                radial-gradient(2px 2px at 92% 90%, #9BC9F1 99%, transparent),
                radial-gradient(2px 2px at 6% 80%, #B8A7E8 99%, transparent);
            animation: twinkle 4s ease-in-out infinite alternate;
        }

        .floating-star {
            position: absolute;
            color: rgba(151, 133, 217, .6);
            font-size: 24px;
            animation: starFloat 5s ease-in-out infinite;
        }

        .star-1 { top: 12%; left: 7%; }
        .star-2 { top: 65%; left: 5%; font-size: 16px; animation-delay: -2s; }
        .star-3 { top: 20%; right: 8%; font-size: 28px; animation-delay: -1s; }
        .star-4 { bottom: 12%; right: 10%; font-size: 20px; animation-delay: -3s; }
        .star-5 { top: 48%; right: 3%; font-size: 15px; animation-delay: -2.5s; }

        .planet {
            position: absolute;
            border-radius: 50%;
            animation: planetFloat 9s ease-in-out infinite;
        }

        .planet-one {
            width: 90px;
            height: 90px;
            top: 9%;
            right: 15%;
            background: linear-gradient(135deg, #E3D5FF, #A9BFFF 60%, #A8E5F2);
            box-shadow: inset -15px -15px 25px rgba(122, 111, 195, .12),
                        0 0 40px rgba(176, 162, 242, .25);
        }

        .planet-one::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 32px;
            border: 4px solid rgba(193, 168, 237, .65);
            border-radius: 50%;
            top: 28px;
            left: -20px;
            transform: rotate(-25deg);
        }

        .planet-two {
            width: 50px;
            height: 50px;
            bottom: 13%;
            left: 13%;
            background: linear-gradient(135deg, #FFDDF0, #C8B8FF);
            box-shadow: 0 0 35px rgba(242, 183, 224, .4);
            animation-delay: -4s;
        }

        .planet-three {
            width: 30px;
            height: 30px;
            top: 45%;
            right: 5%;
            background: linear-gradient(135deg, #D2F6F5, #A9D5FF);
            animation-delay: -2s;
        }

        @keyframes nebulaFloat {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(60px, 40px) scale(1.15); }
        }

        @keyframes twinkle {
            from { opacity: .45; }
            to { opacity: 1; }
        }

        @keyframes starFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: .5; }
            50% { transform: translateY(-15px) rotate(20deg); opacity: 1; }
        }

        @keyframes planetFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-22px) rotate(8deg); }
        }

        /* MAIN CARD */

        .register-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            margin: auto;
            display: grid;
            grid-template-columns: .78fr 1.22fr;
            background: rgba(255, 255, 255, .78);
            backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: var(--shadow);
            animation: cardEnter .8s cubic-bezier(.2,.8,.2,1) both;
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(35px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* LEFT BANNER */

        .register-banner {
            position: relative;
            overflow: hidden;
            padding: 48px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(circle at 90% 10%, rgba(255,255,255,.7), transparent 28%),
                radial-gradient(circle at 10% 90%, rgba(255,255,255,.55), transparent 35%),
                linear-gradient(150deg, #DCD2FF 0%, #C5D9FF 48%, #D6F3F5 100%);
            color: #55517E;
        }

        .banner-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .banner-decoration.circle-one {
            width: 280px;
            height: 280px;
            top: -130px;
            right: -120px;
            background: rgba(255,255,255,.25);
        }

        .banner-decoration.circle-two {
            width: 200px;
            height: 200px;
            bottom: -100px;
            left: -80px;
            background: rgba(255,255,255,.35);
        }

        .banner-decoration.circle-three {
            width: 120px;
            height: 120px;
            bottom: 20%;
            right: -55px;
            background: rgba(186, 167, 246, .18);
        }

        .banner-content,
        .brand,
        .banner-footer {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 65px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 26px;
            font-weight: 800;
            background: linear-gradient(135deg, #A495F2, #83C9F2);
            box-shadow: 0 8px 20px rgba(133, 129, 208, .22);
        }

        .brand-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #5A538B;
        }

        .brand-tagline {
            font-size: 10px;
            color: #7B78A2;
            margin-top: 3px;
        }

        .banner-content h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 37px;
            line-height: 1.23;
            font-weight: 700;
            margin-bottom: 20px;
            color: #55517E;
        }

        .banner-content h1 span {
            background: linear-gradient(90deg, #8A75D8, #5CA6D9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .banner-content p {
            font-size: 14px;
            line-height: 1.85;
            color: #716E97;
            max-width: 330px;
        }

        .banner-illustration {
            position: relative;
            height: 180px;
            margin: 35px 0 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .illustration-orbit {
            width: 180px;
            height: 180px;
            border: 1px dashed rgba(130, 117, 197, .45);
            border-radius: 50%;
            position: absolute;
            animation: orbitSpin 25s linear infinite;
        }

        .illustration-orbit::before {
            content: "";
            position: absolute;
            width: 17px;
            height: 17px;
            background: #A7DFF1;
            border-radius: 50%;
            top: 10px;
            left: 25px;
            box-shadow: 0 0 20px rgba(134, 198, 237, .5);
        }

        .illustration-orbit::after {
            content: "";
            position: absolute;
            width: 12px;
            height: 12px;
            background: #E9BFE9;
            border-radius: 50%;
            bottom: 20px;
            right: 12px;
        }

        .illustration-planet {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(145deg, #F8D8F0, #C9C3FF 50%, #A8D9F7);
            box-shadow: inset -15px -18px 28px rgba(130, 113, 192, .16),
                        0 15px 40px rgba(144, 133, 208, .22);
            position: relative;
            animation: planetFloat 6s ease-in-out infinite;
        }

        .illustration-planet::before {
            content: "";
            position: absolute;
            width: 145px;
            height: 35px;
            border: 6px solid rgba(179, 158, 227, .6);
            border-radius: 50%;
            top: 32px;
            left: -23px;
            transform: rotate(-25deg);
        }

        .illustration-sparkle {
            position: absolute;
            font-size: 25px;
            color: #A393DB;
            animation: starFloat 4s infinite;
        }

        .sparkle-a { top: 10px; left: 20%; }
        .sparkle-b { right: 15%; bottom: 20px; animation-delay: -2s; }
        .sparkle-c { top: 35%; right: 10%; font-size: 16px; }

        @keyframes orbitSpin {
            to { transform: rotate(360deg); }
        }

        .banner-footer {
            margin-top: 35px;
            font-size: 11px;
            color: #8581A8;
        }

        /* RIGHT FORM */

        .register-form-panel {
            padding: 48px 48px 38px;
            background: rgba(255, 255, 255, .84);
        }

        .form-header {
            margin-bottom: 30px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            color: #7867C1;
            background: linear-gradient(100deg, #F0E9FF, #E4F4FF);
            border: 1px solid #E9E0FF;
            margin-bottom: 16px;
        }

        .badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #9D8BEB;
            box-shadow: 0 0 8px rgba(157, 139, 235, .5);
        }

        .form-header h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 30px;
            font-weight: 700;
            color: #5B5487;
            margin-bottom: 10px;
        }

        .form-header p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.8;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #6B5DA8;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 700;
            padding-bottom: 14px;
            margin: 30px 0 22px;
            border-bottom: 1px solid #EAE5F8;
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        .section-number {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #E8DFFF, #D6EDFF);
            color: #7768B8;
            font-size: 12px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 17px;
        }

        .form-group {
            margin-bottom: 20px;
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #68618F;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            min-height: 49px;
            border: 1.5px solid #E6E1F4;
            background: #FBFAFF;
            border-radius: 13px;
            padding: 13px 15px;
            font-family: inherit;
            font-size: 13px;
            color: #55517A;
            outline: none;
            transition: border-color .25s, box-shadow .25s, background .25s, transform .25s;
        }

        textarea.form-control {
            min-height: 105px;
            resize: vertical;
            line-height: 1.7;
        }

        .form-control:hover {
            border-color: #D4C9F3;
            background: #FFFFFF;
        }

        .form-control:focus {
            border-color: #A99AE9;
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(172, 157, 237, .15),
                        0 5px 15px rgba(151, 132, 211, .06);
            transform: translateY(-1px);
        }

        .form-control::placeholder {
            color: #B5B0C9;
            font-size: 12px;
        }

        select.form-control {
            cursor: pointer;
        }

        .help-text {
            font-size: 11px;
            color: #9690B1;
            margin-top: 7px;
            line-height: 1.6;
        }

        .error-message {
            color: var(--danger);
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .alert-error {
            background: linear-gradient(135deg, #FFF2F7, #FFF8FB);
            border: 1px solid #F6CFE0;
            color: #B84070;
            padding: 16px 18px;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 22px;
            animation: cardEnter .35s ease both;
        }

        .alert-error ul {
            margin: 8px 0 0 18px;
            line-height: 1.7;
        }

        .register-info {
            background: linear-gradient(115deg, #F4EEFF, #EDF8FF);
            border: 1px solid #E6DFFC;
            padding: 16px 18px;
            border-radius: 15px;
            margin-bottom: 24px;
            font-size: 12px;
            line-height: 1.8;
            color: #77719C;
        }

        .register-info strong {
            color: #6659A0;
        }

        .info-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 8px;
            background: #DDD4FF;
            color: #7969BB;
            margin-right: 6px;
            font-size: 12px;
        }

        /* PASSWORD */

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: #F0EBFF;
            color: #796AB5;
            padding: 7px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
        }

        .toggle-password:hover {
            background: #E4DBFF;
            color: #6654AE;
        }

        /* BUTTON */

        .btn-register {
            position: relative;
            width: 100%;
            min-height: 56px;
            background: linear-gradient(110deg, #9C89E8, #85BDF0 60%, #92D8DE);
            color: white;
            border: none;
            border-radius: 15px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            overflow: hidden;
            margin-top: 10px;
            box-shadow: 0 10px 25px rgba(151, 137, 219, .22);
            transition: transform .25s, box-shadow .25s, filter .25s;
        }

        .btn-register::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
            transform: skewX(-20deg);
            transition: left .6s;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(151, 137, 219, .3);
            filter: saturate(1.1);
        }

        .btn-register:hover::before {
            left: 150%;
        }

        .btn-register:active {
            transform: translateY(-1px) scale(.99);
        }

        .login-link {
            text-align: center;
            font-size: 12px;
            color: #9290AC;
            margin-top: 24px;
        }

        .login-link a {
            color: #8170C7;
            font-weight: 800;
            text-decoration: none;
            transition: color .2s;
        }

        .login-link a:hover {
            color: #5B9ED0;
        }

        .form-bottom {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #F0ECF8;
            font-size: 10px;
            color: #AAA5BF;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            body {
                padding: 25px 16px;
            }

            .register-wrapper {
                max-width: 680px;
                grid-template-columns: 1fr;
            }

            .register-banner {
                padding: 32px;
            }

            .brand-logo {
                margin-bottom: 30px;
            }

            .banner-content h1 {
                font-size: 31px;
            }

            .banner-illustration {
                height: 140px;
                margin: 15px 0;
            }

            .illustration-orbit {
                width: 140px;
                height: 140px;
            }

            .illustration-planet {
                width: 80px;
                height: 80px;
            }

            .illustration-planet::before {
                width: 120px;
                top: 25px;
                left: -20px;
            }

            .banner-footer {
                margin-top: 25px;
            }

            .register-form-panel {
                padding: 35px 32px;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 12px;
            }

            .register-wrapper {
                border-radius: 23px;
            }

            .register-banner {
                padding: 25px 23px;
            }

            .brand-logo {
                margin-bottom: 24px;
            }

            .logo-icon {
                width: 43px;
                height: 43px;
                border-radius: 14px;
            }

            .brand-name {
                font-size: 23px;
            }

            .brand-tagline {
                font-size: 9px;
            }

            .banner-content h1 {
                font-size: 27px;
            }

            .banner-content p {
                font-size: 12px;
            }

            .banner-illustration {
                height: 120px;
            }

            .register-form-panel {
                padding: 28px 20px;
            }

            .form-header h2 {
                font-size: 25px;
            }

            .form-header p {
                font-size: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .section-title {
                font-size: 14px;
            }

            .planet-one {
                width: 55px;
                height: 55px;
                right: 8%;
                top: 6%;
            }

            .planet-one::after {
                width: 80px;
                height: 20px;
                top: 17px;
                left: -12px;
            }

            .planet-two {
                width: 30px;
                height: 30px;
            }

            .planet-three {
                width: 20px;
                height: 20px;
            }

            .floating-star {
                font-size: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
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
</head>

<body>

<!-- BACKGROUND GALAXY -->
<div class="space-background">
    <div class="nebula one"></div>
    <div class="nebula two"></div>
    <div class="nebula three"></div>
    <div class="stars"></div>

    <div class="floating-star star-1">✦</div>
    <div class="floating-star star-2">✧</div>
    <div class="floating-star star-3">✦</div>
    <div class="floating-star star-4">✧</div>
    <div class="floating-star star-5">✦</div>

    <div class="planet planet-one"></div>
    <div class="planet planet-two"></div>
    <div class="planet planet-three"></div>
</div>

<div class="register-wrapper">

    <!-- BANNER KIRI -->
    <div class="register-banner">

        <div class="banner-decoration circle-one"></div>
        <div class="banner-decoration circle-two"></div>
        <div class="banner-decoration circle-three"></div>

        <div class="brand">
            <div class="brand-logo">
                <div class="logo-icon">S</div>
                <div>
                    <div class="brand-name">SIPEKA</div>
                    <div class="brand-tagline">
                        Sistem Informasi Pengelolaan Sampah
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-content">
            <h1>
                Bersama Menjaga<br>
                Lingkungan <span>Lebih Baik.</span>
            </h1>

            <p>
                Bergabung menjadi petugas SIPEKA dan ikut berkontribusi
                dalam pengelolaan sampah yang lebih terorganisir,
                efisien, dan berkelanjutan.
            </p>

            <div class="banner-illustration">
                <div class="illustration-orbit"></div>
                <div class="illustration-planet"></div>
                <div class="illustration-sparkle sparkle-a">✦</div>
                <div class="illustration-sparkle sparkle-b">✧</div>
                <div class="illustration-sparkle sparkle-c">✦</div>
            </div>
        </div>

        <div class="banner-footer">
            © {{ date('Y') }} SIPEKA. Sistem Pengelolaan Sampah.
        </div>
    </div>

    <!-- FORM REGISTER -->
    <div class="register-form-panel">

        <div class="form-header">
            <div class="badge">
                <span class="badge-dot"></span>
                REGISTRASI PETUGAS
            </div>

            <h2>Formulir Pendaftaran</h2>

            <p>
                Silakan lengkapi data diri dan informasi pekerjaan
                untuk membuat akun petugas SIPEKA.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Pendaftaran gagal!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="register-info">
            <span class="info-icon">✦</span>
            Data yang kamu masukkan akan digunakan untuk keperluan
            administrasi dan pengelolaan akun Petugas SIPEKA.
            NIK bersifat opsional.
        </div>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- DATA PRIBADI -->
            <div class="section-title">
                <span class="section-number">01</span>
                Data Pribadi
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="name">Nama Lengkap *</label>
                    <input type="text" id="name" name="name"
                        class="form-control"
                        placeholder="Masukkan nama lengkap sesuai identitas"
                        value="{{ old('name') }}" required>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nik">NIK</label>
                    <input type="text" id="nik" name="nik"
                        class="form-control" maxlength="16"
                        inputmode="numeric"
                        placeholder="16 digit NIK"
                        value="{{ old('nik') }}">
                    <div class="help-text">Opsional, isi jika diperlukan.</div>
                    @error('nik')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor HP / WhatsApp *</label>
                    <input type="tel" id="phone" name="phone"
                        class="form-control"
                        placeholder="Contoh: 081234567890"
                        value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="birth_place">Tempat Lahir *</label>
                    <input type="text" id="birth_place" name="birth_place"
                        class="form-control"
                        placeholder="Kota tempat lahir"
                        value="{{ old('birth_place') }}" required>
                    @error('birth_place')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="birth_date">Tanggal Lahir *</label>
                    <input type="date" id="birth_date" name="birth_date"
                        class="form-control"
                        value="{{ old('birth_date') }}"
                        max="{{ date('Y-m-d', strtotime('-1 day')) }}"
                        required>
                    @error('birth_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="age">Umur</label>
                    <input type="text" id="age" class="form-control"
                        placeholder="Otomatis dari tanggal lahir" readonly>
                </div>

                <div class="form-group">
                    <label for="gender">Jenis Kelamin *</label>
                    <select id="gender" name="gender" class="form-control" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                    @error('gender')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="address">Alamat Lengkap *</label>
                    <textarea id="address" name="address" class="form-control"
                        placeholder="Nama jalan, RT/RW, kelurahan/desa, kecamatan, kota/kabupaten"
                        required>{{ old('address') }}</textarea>
                    @error('address')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- PENDIDIKAN -->
            <div class="section-title">
                <span class="section-number">02</span>
                Riwayat Pendidikan
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="education">Pendidikan Terakhir *</label>
                    <select id="education" name="education" class="form-control" required>
                        <option value="">Pilih pendidikan</option>
                        @foreach (['SMP','SMA/SMK','D1','D2','D3','D4/S1','S2','S3'] as $level)
                            <option value="{{ $level }}" {{ old('education') == $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                    @error('education')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="graduation_year">Tahun Lulus *</label>
                    <input type="number" id="graduation_year" name="graduation_year"
                        class="form-control" min="1950" max="{{ date('Y') }}"
                        placeholder="Contoh: 2024"
                        value="{{ old('graduation_year') }}" required>
                    @error('graduation_year')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="school_name">Nama Sekolah / Kampus *</label>
                    <input type="text" id="school_name" name="school_name"
                        class="form-control"
                        placeholder="Nama institusi pendidikan"
                        value="{{ old('school_name') }}" required>
                    @error('school_name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="major">Jurusan *</label>
                    <input type="text" id="major" name="major"
                        class="form-control"
                        placeholder="Contoh: Teknik Lingkungan"
                        value="{{ old('major') }}" required>
                    @error('major')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- PENGALAMAN DAN PEKERJAAN -->
            <div class="section-title">
                <span class="section-number">03</span>
                Pengalaman dan Posisi Pekerjaan
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="position">Posisi yang Dilamar *</label>
                    <select id="position" name="position" class="form-control" required>
                        <option value="">Pilih posisi pekerjaan</option>

                        @php
                            $positions = [
                                'Petugas Sampah',
                            ];
                        @endphp

                        @foreach ($positions as $position)
                            <option value="{{ $position }}" {{ old('position') == $position ? 'selected' : '' }}>
                                {{ $position }}
                            </option>
                        @endforeach
                    </select>
                    @error('position')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="experience">Pengalaman Kerja</label>
                    <textarea id="experience" name="experience" class="form-control"
                        placeholder="Ceritakan pengalaman kerja atau organisasi yang pernah diikuti. Jika belum ada, tulis Belum memiliki pengalaman.">{{ old('experience') }}</textarea>
                    <div class="help-text">
                        Boleh dikosongkan jika belum memiliki pengalaman.
                    </div>
                    @error('experience')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="skills">Keahlian dan Kemampuan *</label>
                    <textarea id="skills" name="skills" class="form-control"
                        placeholder="Contoh: kerja sama tim, komunikasi, pengoperasian komputer, pengelolaan sampah"
                        required>{{ old('skills') }}</textarea>
                    @error('skills')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="motivation">Alasan Ingin Bergabung dengan SIPEKA *</label>
                    <textarea id="motivation" name="motivation" class="form-control"
                        placeholder="Ceritakan alasan dan motivasi kamu ingin bergabung menjadi petugas SIPEKA"
                        required>{{ old('motivation') }}</textarea>
                    @error('motivation')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="available_date">Tanggal Siap Mulai Bekerja *</label>
                    <input type="date" id="available_date" name="available_date"
                        class="form-control"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('available_date') }}" required>
                    @error('available_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- AKUN -->
            <div class="section-title">
                <span class="section-number">04</span>
                Informasi Akun
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="email">Email Aktif *</label>
                    <input type="email" id="email" name="email"
                        class="form-control"
                        placeholder="contoh@email.com"
                        value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter" required>
                        <button type="button" class="toggle-password"
                            onclick="togglePassword('password', this)">Lihat</button>
                    </div>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password *</label>
                    <div class="password-wrapper">
                        <input type="password" id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password" required>
                        <button type="button" class="toggle-password"
                            onclick="togglePassword('password_confirmation', this)">Lihat</button>
                    </div>
                </div>

            </div>

            <div class="register-info">
                <span class="info-icon">✦</span>
                Dengan mendaftar, kamu menyatakan bahwa informasi yang
                diberikan sudah benar dan dapat dipertanggungjawabkan.
            </div>

            <button type="submit" class="btn-register">
                Daftar Sebagai Petugas &nbsp; →
            </button>

        </form>

        <div class="login-link">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>

        <div class="form-bottom">
            SIPEKA · Sistem Informasi Pengelolaan Sampah
        </div>

    </div>
</div>

<script>
    // Tampilkan atau sembunyikan password
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Sembunyi';
        } else {
            input.type = 'password';
            button.textContent = 'Lihat';
        }
    }

    // Hitung umur otomatis berdasarkan tanggal lahir
    const birthDateInput = document.getElementById('birth_date');
    const ageInput = document.getElementById('age');

    function calculateAge() {
        if (!birthDateInput.value) {
            ageInput.value = '';
            return;
        }

        const birth = new Date(birthDateInput.value + 'T00:00:00');
        const today = new Date();

        let age = today.getFullYear() - birth.getFullYear();

        const birthdayNotYet =
            today.getMonth() < birth.getMonth() ||
            (today.getMonth() === birth.getMonth() &&
             today.getDate() < birth.getDate());

        if (birthdayNotYet) {
            age--;
        }

        ageInput.value = age >= 0 ? age + ' tahun' : '';
    }

    birthDateInput.addEventListener('change', calculateAge);
    calculateAge();
</script>

</body>
</html>
