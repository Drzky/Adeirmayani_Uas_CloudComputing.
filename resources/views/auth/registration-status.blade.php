
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progres Pendaftaran | SIPEKA</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #75B9FF;
            --blue-dark: #438AD9;
            --blue-soft: #E4F4FF;
            --purple: #BBA5FF;
            --pink: #F6B8DE;
            --peach: #FFD9C2;
            --mint: #B8F0D8;
            --text: #475B83;
            --text-soft: #8496B4;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            padding: 50px 20px;
            color: var(--text);
            overflow-x: hidden;
            background:
                radial-gradient(circle at 12% 12%, #FFE6F5 0, transparent 26%),
                radial-gradient(circle at 88% 10%, #D8E9FF 0, transparent 30%),
                radial-gradient(circle at 90% 90%, #E9DFFF 0, transparent 25%),
                radial-gradient(circle at 8% 85%, #D7F7F3 0, transparent 25%),
                linear-gradient(135deg, #F5F1FF, #EAF7FF, #FFF4FA);
        }

        /* ===== BACKGROUND GALAXY ===== */

        .space-background {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .star {
            position: absolute;
            color: white;
            text-shadow: 0 0 12px #A9CFFF;
            animation: twinkle 3s ease-in-out infinite;
        }

        .star:nth-child(1) {
            top: 8%;
            left: 12%;
            font-size: 24px;
        }

        .star:nth-child(2) {
            top: 19%;
            right: 13%;
            font-size: 16px;
            animation-delay: 1s;
        }

        .star:nth-child(3) {
            top: 75%;
            left: 8%;
            font-size: 30px;
            animation-delay: 2s;
        }

        .star:nth-child(4) {
            bottom: 10%;
            right: 16%;
            font-size: 20px;
            animation-delay: .5s;
        }

        .star:nth-child(5) {
            top: 46%;
            right: 5%;
            font-size: 17px;
            animation-delay: 1.5s;
        }

        .star:nth-child(6) {
            top: 60%;
            left: 15%;
            font-size: 13px;
            animation-delay: 2.5s;
        }

        .star:nth-child(7) {
            top: 30%;
            left: 4%;
            font-size: 15px;
            animation-delay: .8s;
        }

        .star:nth-child(8) {
            bottom: 24%;
            right: 8%;
            font-size: 28px;
            animation-delay: 1.8s;
        }

        .planet {
            position: absolute;
            border-radius: 50%;
            opacity: .8;
            filter: blur(.2px);
            animation: floatPlanet 7s ease-in-out infinite;
        }

        .planet-one {
            width: 90px;
            height: 90px;
            top: 9%;
            right: 5%;
            background: linear-gradient(135deg, #FFD6EC, #C9B8FF);
            box-shadow: 0 0 35px #E9CFFF;
        }

        .planet-one::after {
            content: "";
            position: absolute;
            width: 125px;
            height: 24px;
            border: 6px solid #B8A6F4;
            border-radius: 50%;
            top: 32px;
            left: -20px;
            transform: rotate(-25deg);
            opacity: .7;
        }

        .planet-two {
            width: 55px;
            height: 55px;
            bottom: 10%;
            left: 5%;
            background: linear-gradient(135deg, #AEE9FF, #B6C5FF);
            box-shadow: 0 0 30px #B5DFFF;
            animation-delay: 2s;
        }

        .planet-three {
            width: 35px;
            height: 35px;
            top: 48%;
            right: 7%;
            background: linear-gradient(135deg, #FFE3AF, #FFBFD8);
            animation-delay: 1s;
        }

        .shooting-star {
            position: absolute;
            top: 20%;
            left: -100px;
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #FFFFFF);
            transform: rotate(-30deg);
            animation: shooting 9s linear infinite;
            animation-delay: 3s;
            opacity: .8;
        }

        @keyframes twinkle {
            0%, 100% {
                opacity: .45;
                transform: scale(.8);
            }
            50% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        @keyframes floatPlanet {
            0%, 100% {
                transform: translateY(0) rotate(0);
            }
            50% {
                transform: translateY(-18px) rotate(8deg);
            }
        }

        @keyframes shooting {
            0% {
                transform: translateX(0) translateY(0) rotate(-30deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            35% {
                transform: translateX(120vw) translateY(40vh) rotate(-30deg);
                opacity: 0;
            }
            100% {
                transform: translateX(120vw) translateY(40vh) rotate(-30deg);
                opacity: 0;
            }
        }

        /* ===== MAIN CARD ===== */

        .container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 790px;
            margin: auto;
            background: rgba(255, 255, 255, .83);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 2px solid rgba(255, 255, 255, .95);
            border-radius: 35px;
            padding: 40px;
            box-shadow:
                0 25px 80px rgba(126, 151, 220, .20),
                0 0 0 8px rgba(255, 255, 255, .20);
            animation: cardEntrance .9s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(35px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .top-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .logo {
            font-family: 'Quicksand', sans-serif;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 1px;
            color: #5278BD;
        }

        .logo span {
            color: #B69AFF;
        }

        .logo small {
            display: block;
            font-family: 'Nunito', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #9CAFD0;
            margin-top: 2px;
        }

        .space-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 15px;
            background: linear-gradient(135deg, #E8DEFF, #E0F3FF);
            border: 1px solid #FFFFFF;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            color: #7D79BA;
            box-shadow: 0 5px 18px rgba(177, 165, 231, .15);
        }

        /* ===== HERO ===== */

        .heading {
            position: relative;
            text-align: center;
            padding: 15px 15px 35px;
        }

        .hero-decoration {
            position: relative;
            width: 125px;
            height: 125px;
            margin: 0 auto 23px;
        }

        .hero-orbit {
            position: absolute;
            width: 125px;
            height: 125px;
            border: 2px dashed #D7C9FF;
            border-radius: 50%;
            animation: orbitSpin 20s linear infinite;
        }

        @keyframes orbitSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .hero-orbit::before {
            content: "✦";
            position: absolute;
            top: 4px;
            right: 15px;
            color: #F5A9D5;
            font-size: 17px;
        }

        .hero-orbit::after {
            content: "✧";
            position: absolute;
            bottom: 6px;
            left: 12px;
            color: #8ECFFF;
            font-size: 21px;
        }

        .hero-icon {
            position: absolute;
            inset: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 35px;
            background: linear-gradient(135deg, #D8C9FF, #B8E7FF, #FFD9EE);
            box-shadow: 0 12px 30px rgba(174, 164, 237, .3);
            font-size: 48px;
            animation: iconBounce 4s ease-in-out infinite;
        }

        @keyframes iconBounce {
            0%, 100% {
                transform: translateY(0) rotate(-5deg);
            }
            50% {
                transform: translateY(-8px) rotate(5deg);
            }
        }

        .heading h1 {
            font-family: 'Quicksand', sans-serif;
            font-size: clamp(25px, 4vw, 35px);
            font-weight: 900;
            color: #5475B7;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .heading h1 .highlight {
            background: linear-gradient(90deg, #9C85E8, #6AB6E8, #E5A1CE);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .heading p {
            max-width: 490px;
            margin: auto;
            font-size: 14px;
            line-height: 1.9;
            color: #8798B5;
        }

        .hero-caption {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 17px;
            border-radius: 30px;
            background: #F4EEFF;
            color: #9886CC;
            font-size: 11px;
            font-weight: 800;
        }

        /* ===== PROFILE ===== */

        .profile {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 24px;
            margin-bottom: 32px;
            border-radius: 24px;
            background: linear-gradient(120deg, #E8E0FF, #E4F5FF, #FFF0F8);
            border: 1px solid #FFFFFF;
            box-shadow: 0 10px 25px rgba(151, 168, 219, .12);
        }

        .profile::after {
            content: "✦";
            position: absolute;
            right: 20px;
            top: 12px;
            font-size: 25px;
            color: rgba(255, 255, 255, .9);
            animation: twinkle 3s infinite;
        }

        .profile-avatar {
            flex-shrink: 0;
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 22px;
            background: linear-gradient(135deg, #FFFFFF, #D9E8FF);
            box-shadow: 0 8px 20px rgba(139, 160, 218, .18);
            font-size: 30px;
        }

        .profile-info {
            flex: 1;
            min-width: 0;
        }

        .profile-label {
            font-size: 11px;
            font-weight: 800;
            color: #9B91C9;
            margin-bottom: 5px;
        }

        .profile-name {
            font-family: 'Quicksand', sans-serif;
            font-size: 19px;
            font-weight: 900;
            color: #5875B1;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .profile-position {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .7);
            color: #7B92B9;
            font-size: 12px;
            font-weight: 800;
        }

        /* ===== PROGRESS SECTION ===== */

        .progress-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .progress-heading h2 {
            font-family: 'Quicksand', sans-serif;
            font-size: 20px;
            font-weight: 900;
            color: #627DB7;
        }

        .progress-heading p {
            font-size: 11px;
            color: #9CAAC4;
            margin-top: 5px;
        }

        .progress-pill {
            flex-shrink: 0;
            padding: 9px 13px;
            border-radius: 50px;
            background: linear-gradient(135deg, #DCD0FF, #CDEBFF);
            color: #7E7BC2;
            font-size: 11px;
            font-weight: 900;
        }

        .timeline {
            position: relative;
            padding: 0 0 0 52px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 19px;
            top: 22px;
            bottom: 30px;
            width: 4px;
            border-radius: 10px;
            background: linear-gradient(to bottom, #B8F0D8, #C8B9FF, #E4EAF8);
        }

        .step {
            position: relative;
            margin-bottom: 25px;
            padding: 21px 23px;
            border: 1px solid #E8EDFA;
            border-radius: 20px;
            background: rgba(255, 255, 255, .75);
            box-shadow: 0 7px 20px rgba(141, 159, 204, .07);
            transition: transform .3s ease, box-shadow .3s ease;
            animation: stepReveal .7s ease both;
        }

        .step:nth-child(2) {
            animation-delay: .15s;
        }

        .step:nth-child(3) {
            animation-delay: .3s;
        }

        @keyframes stepReveal {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .step:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(141, 159, 204, .15);
        }

        .step-icon {
            position: absolute;
            left: -52px;
            top: 18px;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: linear-gradient(135deg, #DCE8F8, #EFF3FC);
            border: 4px solid #FFFFFF;
            box-shadow: 0 5px 15px rgba(142, 160, 207, .16);
            color: #91A5C7;
            font-size: 15px;
            font-weight: 900;
            z-index: 1;
        }

        .step.done .step-icon {
            background: linear-gradient(135deg, #B8F0D8, #D6FFF0);
            color: #3C9F83;
        }

        .step.active .step-icon {
            background: linear-gradient(135deg, #D9C8FF, #BFE7FF);
            color: #7B70C1;
            animation: activePulse 2s ease-in-out infinite;
        }

        @keyframes activePulse {
            0%, 100% {
                box-shadow: 0 5px 15px rgba(142, 160, 207, .16);
            }
            50% {
                box-shadow: 0 0 0 7px rgba(191, 218, 255, .3);
            }
        }

        .step h3 {
            font-family: 'Quicksand', sans-serif;
            font-size: 15px;
            font-weight: 900;
            color: #637DB5;
            margin-bottom: 7px;
        }

        .step p {
            font-size: 12px;
            line-height: 1.8;
            color: #8B9BB7;
        }

        .step-tag {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 11px;
            border-radius: 30px;
            background: #F1ECFF;
            color: #9B87D5;
            font-size: 10px;
            font-weight: 900;
        }

        .step.done .step-tag {
            background: #E3F9F0;
            color: #5AAB91;
        }

        .step.active .step-tag {
            background: #E4F3FF;
            color: #679FD3;
        }

        /* ===== STATUS BOX ===== */

        .status-box {
            position: relative;
            overflow: hidden;
            margin-top: 28px;
            padding: 23px;
            border-radius: 22px;
            background: linear-gradient(120deg, #FFF0D9, #FFF5E9, #FCE9F8);
            border: 1px solid #FFFFFF;
            color: #B28C68;
            font-size: 13px;
            line-height: 1.9;
            box-shadow: 0 10px 25px rgba(227, 186, 170, .12);
        }

        .status-box strong {
            display: block;
            font-size: 15px;
            font-weight: 900;
            margin-bottom: 7px;
        }

        .status-box.approved {
            background: linear-gradient(120deg, #DDF9EC, #E9FFF5, #E3F4FF);
            color: #4D9D83;
        }

        .status-box.rejected {
            background: linear-gradient(120deg, #FFE2EC, #FFF0F3, #F5E8FF);
            color: #C0789D;
        }

        .status-decoration {
            position: absolute;
            right: 20px;
            top: 14px;
            font-size: 30px;
            opacity: .35;
        }

        /* ===== BUTTONS ===== */

        .btn {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-top: 24px;
            padding: 17px 20px;
            border: 2px solid rgba(255, 255, 255, .7);
            border-radius: 17px;
            background: linear-gradient(100deg, #9D8AEF, #7AB9F4, #F0A9D6);
            background-size: 200% 200%;
            color: white;
            font-family: 'Nunito', sans-serif;
            font-size: 14px;
            font-weight: 900;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(154, 155, 225, .25);
            transition: transform .3s ease, box-shadow .3s ease;
            animation: buttonGradient 5s ease infinite;
        }

        @keyframes buttonGradient {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .btn::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .4), transparent);
            transform: skewX(-20deg);
            transition: left .6s ease;
        }

        .btn:hover::after {
            left: 150%;
        }

        .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(154, 155, 225, .35);
        }

        .logout-form {
            margin-top: 18px;
            text-align: center;
        }

        .logout-form button {
            padding: 10px 15px;
            border: none;
            background: transparent;
            color: #9CAAC2;
            cursor: pointer;
            font-family: 'Nunito', sans-serif;
            font-size: 12px;
            font-weight: 800;
            transition: color .3s ease;
        }

        .logout-form button:hover {
            color: #B19AE5;
        }

        /* ===== FOOTER ===== */

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px dashed #E2E6F5;
            color: #A2AFC7;
            font-size: 11px;
            line-height: 1.8;
        }

        .footer span {
            color: #B6A0E9;
            font-weight: 900;
        }

        .footer-star {
            display: inline-block;
            margin: 0 5px;
            color: #C8B6FF;
            animation: twinkle 3s infinite;
        }

        /* ===== RESPONSIVE ===== */

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .container {
                padding: 25px 20px;
                border-radius: 27px;
            }

            .top-label {
                margin-bottom: 25px;
            }

            .logo {
                font-size: 24px;
            }

            .space-badge {
                padding: 8px 10px;
                font-size: 9px;
            }

            .hero-decoration {
                width: 105px;
                height: 105px;
            }

            .hero-orbit {
                width: 105px;
                height: 105px;
            }

            .hero-icon {
                inset: 15px;
                border-radius: 30px;
                font-size: 40px;
            }

            .heading {
                padding: 10px 5px 28px;
            }

            .heading p {
                font-size: 12px;
            }

            .profile {
                padding: 17px;
                gap: 12px;
            }

            .profile-avatar {
                width: 52px;
                height: 52px;
                border-radius: 17px;
                font-size: 25px;
            }

            .profile-name {
                font-size: 16px;
            }

            .progress-heading h2 {
                font-size: 17px;
            }

            .progress-pill {
                font-size: 9px;
                padding: 8px 10px;
            }

            .timeline {
                padding-left: 42px;
            }

            .timeline::before {
                left: 15px;
            }

            .step-icon {
                left: -42px;
                width: 35px;
                height: 35px;
                border-radius: 12px;
            }

            .step {
                padding: 17px;
                border-radius: 17px;
            }

            .step h3 {
                font-size: 13px;
            }

            .step p {
                font-size: 11px;
            }

            .status-box {
                padding: 18px;
                font-size: 11px;
            }

            .planet-one {
                width: 55px;
                height: 55px;
            }

            .planet-one::after {
                width: 75px;
                height: 16px;
                top: 20px;
                left: -10px;
                border-width: 4px;
            }
        }

        /* Reduce animation for accessibility */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="space-background" aria-hidden="true">
    <span class="star">✦</span>
    <span class="star">✧</span>
    <span class="star">✦</span>
    <span class="star">✧</span>
    <span class="star">✦</span>
    <span class="star">✧</span>
    <span class="star">✦</span>
    <span class="star">✧</span>

    <div class="planet planet-one"></div>
    <div class="planet planet-two"></div>
    <div class="planet planet-three"></div>
    <div class="shooting-star"></div>
</div>

@php
    $status = $user->application_status;

    $approved = $status === 'approved';
    $rejected = $status === 'rejected';
    $pending = $status === 'pending';
@endphp

<div class="container">

    <div class="top-label">
        <div class="logo">
            SIPEKA<span>✦</span>
            <small>SISTEM INFORMASI PENGELOLAAN SAMPAH</small>
        </div>

        <div class="space-badge">
            <span>✧</span> PETUGAS GALAXY <span>✧</span>
        </div>
    </div>

    <div class="heading">

        <div class="hero-decoration">
            <div class="hero-orbit"></div>

            <div class="hero-icon">
                @if ($approved)
                    🎉
                @elseif ($rejected)
                    💌
                @else
                    🪐
                @endif
            </div>
        </div>

        @if ($approved)
            <h1>
                Pendaftaran <span class="highlight">Disetujui!</span>
            </h1>

            <p>
                Yeay! Kamu berhasil melewati proses verifikasi.
                Sekarang kamu sudah bisa menjelajahi sistem SIPEKA
                dan memulai perjalanan sebagai Petugas.
            </p>

            <div class="hero-caption">
                ✨ Welcome aboard, Space Ranger! ✨
            </div>

        @elseif ($rejected)
            <h1>
                Pendaftaran <span class="highlight">Belum Disetujui</span>
            </h1>

            <p>
                Terima kasih sudah mendaftar di SIPEKA.
                Saat ini pendaftaran kamu belum dapat disetujui
                oleh Admin. Jangan khawatir, kamu bisa menghubungi
                Admin untuk mendapatkan informasi lebih lanjut.
            </p>

            <div class="hero-caption">
                💌 Keep your stars shining!
            </div>

        @else
            <h1>
                Your Journey <span class="highlight">Starts Here!</span>
            </h1>

            <p>
                Hai, calon Space Ranger! 🚀
                Pendaftaran kamu sudah masuk ke sistem SIPEKA.
                Yuk, pantau perjalananmu sampai berhasil bergabung
                menjadi Petugas.
            </p>

            <div class="hero-caption">
                ✨ One small step for you, one big step for SIPEKA! ✨
            </div>
        @endif

    </div>

    <div class="profile">

        <div class="profile-avatar">
            👩‍🚀
        </div>

        <div class="profile-info">

            <div class="profile-label">
                ✦ CALON SPACE RANGER
            </div>

            <div class="profile-name">
                {{ $user->name }}
            </div>

            <div class="profile-position">
                🛰️ {{ $user->position }}
            </div>

        </div>

    </div>

    <div class="progress-heading">

        <div>
            <h2>🚀 Mission Progress</h2>
            <p>Perjalanan pendaftaran Petugas SIPEKA</p>
        </div>

        <div class="progress-pill">
            ✦ 3 STAGES ✦
        </div>

    </div>

    <div class="timeline">

        <div class="step done">

            <div class="step-icon">✓</div>

            <h3>🌟 Pendaftaran Berhasil</h3>

            <p>
                Formulir pendaftaran kamu berhasil dikirim
                dan sudah tercatat di sistem SIPEKA.
            </p>

            <span class="step-tag">
                ✨ MISSION COMPLETED
            </span>

        </div>

        <div class="step {{ $pending ? 'active' : ($approved || $rejected ? 'done' : '') }}">

            <div class="step-icon">
                {{ $pending ? '2' : '✓' }}
            </div>

            <h3>🪐 Verifikasi Admin</h3>

            <p>
                @if ($pending)
                    Data pendaftaran kamu sedang menunggu pemeriksaan
                    Admin SIPEKA. Mohon bersabar ya!
                @elseif ($approved)
                    Admin telah menyelesaikan pemeriksaan
                    dan verifikasi data pendaftaran kamu.
                @else
                    Proses pemeriksaan data pendaftaran
                    telah selesai dilakukan oleh Admin.
                @endif
            </p>

            <span class="step-tag">
                @if ($pending)
                    🌙 UNDER REVIEW
                @else
                    ✨ MISSION COMPLETED
                @endif
            </span>

        </div>

        <div class="step {{ $approved ? 'done' : '' }}">

            <div class="step-icon">
                {{ $approved ? '✓' : '3' }}
            </div>

            <h3>💫 Hasil Verifikasi</h3>

            <p>
                @if ($approved)
                    Selamat! Pendaftaran kamu telah disetujui.
                    Akses Petugas SIPEKA sekarang sudah tersedia.
                @elseif ($rejected)
                    Pendaftaran kamu belum disetujui.
                    Silakan hubungi Admin untuk informasi
                    lebih lanjut mengenai hasil verifikasi.
                @else
                    Tahap akhir sedang menunggu keputusan
                    dari Admin SIPEKA. Semoga hasilnya terbaik!
                @endif
            </p>

            <span class="step-tag">
                @if ($approved)
                    🎉 MISSION SUCCESS
                @elseif ($rejected)
                    💌 MISSION CLOSED
                @else
                    ⭐ WAITING FOR DESTINATION
                @endif
            </span>

        </div>

    </div>

    @if ($pending)

        <div class="status-box">

            <div class="status-decoration">🌙</div>

            <strong>
                ⏳ Status: Menunggu Verifikasi
            </strong>

            Saat ini data kamu sedang menunggu pemeriksaan Admin.
            Kamu dapat kembali ke halaman ini untuk melihat
            perkembangan pendaftaran.

            <br>

            <span style="font-weight: 800;">
                ✦ Sit tight, your mission is being prepared!
            </span>

        </div>

    @elseif ($approved)

        <div class="status-box approved">

            <div class="status-decoration">🎉</div>

            <strong>
                ✨ Status: Disetujui!
            </strong>

            Selamat bergabung menjadi Petugas SIPEKA!
            Saatnya memulai misi baru dan menjelajahi
            dashboard Petugas.

            <br>

            <span style="font-weight: 800;">
                🚀 Your next adventure begins now!
            </span>

        </div>

        <a href="{{ route('petugas.dashboard') }}" class="btn">
            🚀 Masuk ke Dashboard Petugas <span>→</span>
        </a>

    @else

        <div class="status-box rejected">

            <div class="status-decoration">💌</div>

            <strong>
                💫 Status: Belum Disetujui
            </strong>

            Silakan hubungi Admin SIPEKA untuk memperoleh
            informasi lebih lanjut mengenai hasil verifikasi
            pendaftaran kamu.

            <br>

            <span style="font-weight: 800;">
                ✦ Keep looking at the stars!
            </span>

        </div>

    @endif

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf

        <button type="submit">
            ↩ Keluar dari Akun
        </button>
    </form>

    <div class="footer">
        <span class="footer-star">✦</span>
        SIPEKA · Sistem Informasi Pengelolaan Sampah
        <span class="footer-star">✦</span>
        <br>
        <span>Made with love for a cleaner universe ♡</span>
    </div>

</div>

</body>
</html>
