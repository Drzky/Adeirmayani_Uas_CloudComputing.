
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SIPEKA Galaxy</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple: #A58AFF;
            --lavender: #D9C9FF;
            --pink: #FFB7DD;
            --blue: #A4DFFF;
            --cyan: #B3F2E8;
            --text: #665581;
            --muted: #A99BBE;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;

            font-family: 'DM Sans', sans-serif;
            color: var(--text);

            background:
                radial-gradient(ellipse at 10% 15%, #E5D9FF 0%, transparent 35%),
                radial-gradient(ellipse at 90% 10%, #FFE0F2 0%, transparent 35%),
                radial-gradient(ellipse at 85% 90%, #D8F4FF 0%, transparent 35%),
                radial-gradient(ellipse at 5% 90%, #DFFBF5 0%, transparent 30%),
                linear-gradient(135deg, #FBF9FF, #F8F4FF 45%, #F1FAFF);

            overflow-x: hidden;
            position: relative;
        }

        /* ==========================
           GALAXY BACKGROUND
        ========================== */

        .galaxy-background {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .nebula {
            position: absolute;
            width: 550px;
            height: 550px;
            border-radius: 50%;
            filter: blur(85px);
            opacity: .42;
            animation: nebulaFloat 14s ease-in-out infinite alternate;
        }

        .nebula-one {
            top: -180px;
            left: -180px;
            background: #C9B3FF;
        }

        .nebula-two {
            right: -200px;
            top: 15%;
            background: #FFBDE4;
            animation-delay: -5s;
        }

        .nebula-three {
            bottom: -230px;
            left: 30%;
            background: #A8E5FF;
            animation-delay: -8s;
        }

        .galaxy-stars {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(2px 2px at 10% 20%, #B39AFF 50%, transparent),
                radial-gradient(3px 3px at 70% 30%, #FFB1DC 50%, transparent),
                radial-gradient(2px 2px at 35% 75%, #91D8FF 50%, transparent),
                radial-gradient(3px 3px at 90% 85%, #B1E9DD 50%, transparent),
                radial-gradient(2px 2px at 50% 50%, #C6AFFF 50%, transparent),
                radial-gradient(2px 2px at 20% 90%, #FFAEDC 50%, transparent);

            background-size: 230px 230px;
            opacity: .65;
            animation: starsDrift 35s linear infinite;
        }

        .sparkle {
            position: absolute;
            color: #B69AFF;
            font-size: 25px;
            animation: sparkleTwinkle 3s ease-in-out infinite;
        }

        .sparkle-one {
            top: 12%;
            left: 12%;
        }

        .sparkle-two {
            top: 20%;
            right: 13%;
            color: #F5A8D7;
            animation-delay: .8s;
        }

        .sparkle-three {
            bottom: 15%;
            left: 17%;
            color: #8BD6FF;
            animation-delay: 1.4s;
        }

        .sparkle-four {
            bottom: 12%;
            right: 15%;
            color: #B3EADF;
            animation-delay: 2s;
        }

        @keyframes nebulaFloat {
            from {
                transform: translate3d(-25px, -20px, 0) scale(1);
            }
            to {
                transform: translate3d(50px, 35px, 0) scale(1.15);
            }
        }

        @keyframes starsDrift {
            to {
                background-position: 230px 230px;
            }
        }

        @keyframes sparkleTwinkle {
            0%, 100% {
                opacity: .45;
                transform: scale(.75) rotate(0deg);
            }
            50% {
                opacity: 1;
                transform: scale(1.25) rotate(25deg);
            }
        }

        /* ==========================
           LOGIN MAIN CARD
        ========================== */

        .login-container {
            position: relative;
            z-index: 2;

            width: 100%;
            max-width: 1080px;
            min-height: 660px;

            display: grid;
            grid-template-columns: 1fr 1fr;

            border-radius: 35px;
            overflow: hidden;

            background: #FFFFFFD9;
            border: 2px solid #FFFFFF;

            box-shadow:
                0 35px 100px #9F8ACB2B,
                0 10px 35px #C9B5E522,
                inset 0 1px 0 #FFFFFF;

            backdrop-filter: blur(25px);

            animation: cardEntrance 1s cubic-bezier(.2,.8,.2,1) both;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(35px) scale(.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ==========================
           LEFT GALAXY VISUAL
        ========================== */

        .login-visual {
            position: relative;
            overflow: hidden;

            padding: 48px 45px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            color: #FFFFFF;

            background:
                radial-gradient(circle at 80% 15%, #FFFFFF88, transparent 22%),
                radial-gradient(circle at 15% 80%, #FFFFFF44, transparent 30%),
                linear-gradient(
                    145deg,
                    #B8A3FF,
                    #D4A9F0 35%,
                    #F2B5DF 65%,
                    #A5DFFF
                );
        }

        .visual-glow {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;

            background: #FFFFFF44;
            filter: blur(80px);

            right: -200px;
            bottom: -150px;
        }

        .visual-brand {
            position: relative;
            z-index: 5;

            font-family: 'Space Grotesk', sans-serif;
            font-size: 29px;
            font-weight: 700;
            letter-spacing: 2px;

            color: #FFFFFF;
            text-shadow: 0 4px 15px #9D7DCB44;
        }

        .visual-brand span {
            color: #FFF3B9;
        }

        .visual-brand small {
            display: block;
            margin-top: 5px;

            font-family: 'DM Sans', sans-serif;
            font-size: 9px;
            letter-spacing: 3px;
            font-weight: 800;

            color: #FFFFFFC9;
        }

        .visual-content {
            position: relative;
            z-index: 5;
            max-width: 390px;
        }

        .visual-content .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 9px 14px;
            margin-bottom: 22px;

            border: 1px solid #FFFFFF88;
            border-radius: 100px;

            background: #FFFFFF33;
            backdrop-filter: blur(10px);

            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #FFFFFF;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #FFF4B9;
            box-shadow: 0 0 12px #FFFFFF;
            animation: sparkleTwinkle 2s infinite;
        }

        .visual-content h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 42px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -1.5px;

            margin-bottom: 20px;

            text-shadow: 0 5px 25px #8B75BD33;
        }

        .visual-content h1 span {
            color: #FFF2B9;
        }

        .visual-content p {
            max-width: 350px;

            font-size: 13px;
            line-height: 1.9;

            color: #FFFFFFE8;
        }

        .visual-footer {
            position: relative;
            z-index: 5;

            font-size: 10px;
            letter-spacing: .5px;
            color: #FFFFFFD9;
        }

        /* ==========================
           3D PLANET
        ========================== */

        .planet-scene {
            position: absolute;
            z-index: 1;

            width: 250px;
            height: 250px;

            right: -35px;
            top: 28%;

            display: flex;
            align-items: center;
            justify-content: center;

            perspective: 800px;

            animation: planetFloat 7s ease-in-out infinite;
        }

        .planet {
            position: relative;

            width: 115px;
            height: 115px;
            border-radius: 50%;

            background:
                radial-gradient(circle at 30% 25%, #FFFFFF, transparent 22%),
                radial-gradient(circle at 70% 80%, #C8B3FF, transparent 30%),
                linear-gradient(135deg, #F8D5F0, #BBA8FF 55%, #8DDCFF);

            box-shadow:
                inset -15px -20px 30px #8A70C644,
                inset 10px 10px 25px #FFFFFFCC,
                0 0 35px #FFFFFFAA,
                0 20px 50px #8E77C655;

            animation: planetRotate 15s linear infinite;
        }

        .planet::before {
            content: "";
            position: absolute;
            inset: 20px 10px;

            border-radius: 50%;
            border: 2px solid #FFFFFF66;

            transform: rotate(-30deg);
        }

        .planet-ring {
            position: absolute;

            width: 220px;
            height: 75px;

            border-radius: 50%;
            border: 7px solid #FFFFFF99;

            transform: rotate(-25deg);

            box-shadow:
                0 0 20px #FFFFFF66,
                inset 0 0 10px #FFFFFF66;
        }

        .planet-ring-two {
            width: 185px;
            height: 55px;

            border-width: 3px;
            border-color: #FFE5F899;

            transform: rotate(40deg);
        }

        .planet-satellite {
            position: absolute;

            width: 25px;
            height: 25px;
            border-radius: 50%;

            top: 25px;
            right: 20px;

            background: linear-gradient(135deg, #FFF4B9, #FFB6DE);

            box-shadow: 0 0 20px #FFFFFF99;
        }

        .planet-star {
            position: absolute;
            color: #FFFFFF;
            font-size: 20px;
        }

        .planet-star-one {
            left: 15px;
            top: 45px;
        }

        .planet-star-two {
            right: 10px;
            bottom: 35px;
        }

        @keyframes planetFloat {
            0%, 100% {
                transform: translateY(0) rotate(-4deg);
            }
            50% {
                transform: translateY(-18px) rotate(5deg);
            }
        }

        @keyframes planetRotate {
            to {
                transform: rotate(360deg);
            }
        }

        /* ==========================
           RIGHT LOGIN FORM
        ========================== */

        .login-form-area {
            position: relative;
            z-index: 3;

            padding: 55px 52px;

            display: flex;
            flex-direction: column;
            justify-content: center;

            background:
                radial-gradient(circle at 100% 0%, #FCE7F599, transparent 35%),
                radial-gradient(circle at 0% 100%, #E7F7FF99, transparent 35%),
                #FFFFFFE8;
        }

        .form-heading {
            margin-bottom: 32px;
        }

        .form-heading .small-label {
            display: inline-block;

            padding: 8px 13px;
            margin-bottom: 17px;

            border-radius: 100px;
            border: 1px solid #E8D9FF;

            background: linear-gradient(110deg, #F1E8FF, #FFF0F8, #E8F8FF);

            color: #9877D8;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        .form-heading h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -1px;

            margin-bottom: 10px;

            background: linear-gradient(100deg, #8067C4, #C58DDC, #E89BC9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .form-heading p {
            font-size: 12px;
            color: #A69AB8;
            line-height: 1.8;
        }

        /* FORM GROUP */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #786590;

            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            height: 52px;

            padding: 0 16px;

            border: 1px solid #E9DFF5;
            border-radius: 15px;

            outline: none;

            font-family: inherit;
            font-size: 12px;
            color: #665581;

            background: #FFFFFFD9;

            box-shadow:
                0 5px 15px #BBA5E511,
                inset 0 1px 0 #FFFFFF;

            transition: all .3s ease;
        }

        .form-group input::placeholder {
            color: #B8ACC9;
        }

        .form-group input:hover {
            border-color: #D2BFFF;
            background: #FFFFFF;
            transform: translateY(-1px);
        }

        .form-group input:focus {
            border-color: #B69AFF;

            background: #FFFFFF;

            box-shadow:
                0 0 0 4px #D9C9FF55,
                0 10px 25px #BBA5E522;

            transform: translateY(-2px);
        }

        .password-wrapper input {
            padding-right: 100px;
        }

        .show-password {
            position: absolute;

            right: 14px;
            top: 50%;

            transform: translateY(-50%);

            padding: 7px 10px;

            border: 1px solid #E8D9FF;
            border-radius: 9px;

            background: linear-gradient(110deg, #F1E8FF, #FFF0F8);

            color: #9677D2;
            font-size: 9px;
            font-weight: 900;

            cursor: pointer;

            transition: .25s;
        }

        .show-password:hover {
            background: linear-gradient(110deg, #DCCBFF, #FFCBE8);
            transform: translateY(-50%) scale(1.05);
        }

        /* REMEMBER ME */

        .remember-row {
            display: flex;
            align-items: center;
            gap: 9px;

            margin: 5px 0 25px;

            font-size: 11px;
            color: #998BAF;

            cursor: pointer;
        }

        .remember-row input {
            width: 16px;
            height: 16px;

            accent-color: #A58AFF;
            cursor: pointer;
        }

        /* LOGIN BUTTON */

        .login-button {
            position: relative;
            overflow: hidden;

            width: 100%;
            height: 55px;

            border: 2px solid #FFFFFF;
            border-radius: 16px;

            color: #FFFFFF;

            font-family: inherit;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .7px;

            cursor: pointer;

            background: linear-gradient(
                110deg,
                #A58AFF,
                #C99AE9,
                #F3A8D5,
                #8FD7FF,
                #A58AFF
            );

            background-size: 250% 100%;

            box-shadow:
                0 10px 25px #BBA5E544,
                inset 0 1px 4px #FFFFFF88;

            animation: buttonGradient 7s linear infinite;

            transition: all .3s ease;
        }

        .login-button::before {
            content: "";

            position: absolute;
            top: -50%;
            left: -70%;

            width: 35%;
            height: 200%;

            background: #FFFFFF88;
            filter: blur(10px);

            transform: skewX(-25deg);

            animation: buttonShine 4s ease-in-out infinite;
        }

        .login-button span {
            position: relative;
            z-index: 2;
        }

        .login-button:hover {
            transform: translateY(-4px) scale(1.015);

            box-shadow:
                0 16px 35px #BBA5E566,
                0 0 30px #E4C6FF55;
        }

        .login-button:active {
            transform: scale(.97);
        }

        @keyframes buttonGradient {
            to {
                background-position: 250% 0;
            }
        }

        @keyframes buttonShine {
            0% {
                left: -70%;
            }
            100% {
                left: 150%;
            }
        }

        /* ==========================
           ALERTS
        ========================== */

        .success-message {
            padding: 13px 15px;
            border-radius: 13px;

            background: linear-gradient(110deg, #E3FBF2, #E9F8FF);
            border: 1px solid #C7F1E5;

            color: #559A88;
            font-size: 11px;
            line-height: 1.7;

            margin-bottom: 18px;

            animation: alertEntrance .4s ease both;
        }

        .error-message {
            padding: 13px 15px;
            border-radius: 13px;

            background: linear-gradient(110deg, #FFF0F7, #FFF1F2);
            border: 1px solid #FFD8E8;

            color: #C76C98;
            font-size: 11px;
            line-height: 1.7;

            margin-bottom: 18px;

            animation: alertEntrance .4s ease both;
        }

        .validation-error {
            color: #D46C9B;
            font-size: 10px;
            font-weight: 700;

            margin-top: 7px;
        }

        @keyframes alertEntrance {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==========================
           REGISTER LINK
        ========================== */

        .register-divider {
            display: flex;
            align-items: center;
            gap: 13px;

            margin: 26px 0 18px;

            color: #B4A6C7;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .register-divider::before,
        .register-divider::after {
            content: "";
            flex: 1;
            height: 1px;

            background: linear-gradient(
                90deg,
                transparent,
                #E3D7F5
            );
        }

        .register-divider::after {
            background: linear-gradient(
                90deg,
                #E3D7F5,
                transparent
            );
        }

        .register-link {
            text-align: center;

            font-size: 12px;
            color: #A69AB8;
            line-height: 1.9;
        }

        .register-link a {
            display: inline-block;

            margin-top: 5px;

            color: #9677D2;
            font-weight: 900;
            text-decoration: none;

            transition: .3s ease;
        }

        .register-link a:hover {
            color: #E58BC5;
            transform: translateX(5px);
        }

        .form-bottom {
            margin-top: 28px;

            text-align: center;

            color: #B3A8C3;
            font-size: 9px;
            line-height: 1.9;
        }

        .form-bottom span {
            color: #B79CFF;
        }

        /* ==========================
           RESPONSIVE
        ========================== */

        @media(max-width: 850px) {
            .login-container {
                max-width: 550px;
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .login-visual {
                min-height: 310px;
                padding: 35px;
            }

            .visual-content {
                max-width: 350px;
                margin-top: 45px;
            }

            .visual-content h1 {
                font-size: 34px;
            }

            .planet-scene {
                width: 190px;
                height: 190px;

                right: -25px;
                top: 25%;
                opacity: .75;

                transform: scale(.8);
            }

            .visual-footer {
                margin-top: 35px;
            }

            .login-form-area {
                padding: 40px 40px;
            }
        }

        @media(max-width: 520px) {
            body {
                padding: 14px;
            }

            .login-container {
                border-radius: 25px;
            }

            .login-visual {
                min-height: 260px;
                padding: 25px;
            }

            .visual-brand {
                font-size: 24px;
            }

            .visual-content {
                margin-top: 35px;
                max-width: 290px;
            }

            .visual-content h1 {
                font-size: 28px;
                letter-spacing: -1px;
            }

            .visual-content p {
                font-size: 11px;
                max-width: 270px;
            }

            .visual-content .eyebrow {
                font-size: 8px;
                letter-spacing: 1px;
            }

            .planet-scene {
                right: -75px;
                top: 20%;
                transform: scale(.65);
                opacity: .55;
            }

            .login-form-area {
                padding: 30px 24px;
            }

            .form-heading h2 {
                font-size: 28px;
            }

            .form-heading p {
                font-size: 11px;
            }

            .form-group input {
                height: 50px;
            }

            .login-button {
                height: 52px;
            }

            .sparkle-one {
                left: 5%;
            }

            .sparkle-two {
                right: 5%;
            }
        }

        /* ==========================
           ACCESSIBILITY
        ========================== */

        @media(prefers-reduced-motion: reduce) {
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

    {{-- GALAXY BACKGROUND --}}
    <div class="galaxy-background">
        <div class="nebula nebula-one"></div>
        <div class="nebula nebula-two"></div>
        <div class="nebula nebula-three"></div>
        <div class="galaxy-stars"></div>

        <div class="sparkle sparkle-one">✦</div>
        <div class="sparkle sparkle-two">✧</div>
        <div class="sparkle sparkle-three">✦</div>
        <div class="sparkle sparkle-four">✧</div>
    </div>

    {{-- LOGIN CARD --}}
    <div class="login-container">

        {{-- LEFT VISUAL --}}
        <section class="login-visual">

            <div class="visual-glow"></div>

            <div class="visual-brand">
                SIPEKA<span>.</span>
                <small>SMART ECO MANAGEMENT SYSTEM</small>
            </div>

            {{-- PLANET 3D --}}
            <div class="planet-scene">
                <div class="planet-ring"></div>
                <div class="planet-ring planet-ring-two"></div>

                <div class="planet"></div>

                <div class="planet-satellite"></div>

                <div class="planet-star planet-star-one">✦</div>
                <div class="planet-star planet-star-two">✧</div>
            </div>

            <div class="visual-content">

                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    SISTEM INFORMASI PENGELOLAAN SAMPAH
                </div>

                <h1>
                    Membangun Masa Depan
                    <span>yang Lebih Bersih.</span>
                </h1>

            </div>

            <div class="visual-footer">
                
            </div>

        </section>


        {{-- RIGHT LOGIN FORM --}}
        <section class="login-form-area">

            <div class="form-heading">

                <div class="small-label">
                     SELAMAT DATANG KEMBALI 
                </div>

                <h2>Halo! </h2>


            </div>


            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="success-message">
                    ✨ {{ session('success') }}
                </div>
            @endif


            {{-- ERROR MESSAGE --}}
            @if ($errors->any())
                <div class="error-message">
                    🌷 {{ $errors->first() }}
                </div>
            @endif


            <form method="POST" action="{{ route('login.process', [], false) }}">

                @csrf

                {{-- EMAIL --}}
                <div class="form-group">

                    <label for="email">
                        ✦ Alamat Email
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email Anda"
                            autocomplete="username"
                            required
                            autofocus
                        >

                    </div>

                    @error('email')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- PASSWORD --}}
                <div class="form-group">

                    <label for="password">
                        ✦ Kata Sandi
                    </label>

                    <div class="input-wrapper password-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi Anda"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                        >
                            LIHAT
                        </button>

                    </div>

                    @error('password')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- REMEMBER ME --}}
                <label class="remember-row">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Ingat saya

                </label>


                {{-- LOGIN BUTTON --}}
                <button type="submit" class="login-button">
                    <span>MASUK KE SISTEM </span>
                </button>

            </form>


            {{-- REGISTER LINK --}}
            <div class="register-divider">
                BELUM MEMILIKI AKUN?
            </div>

            <div class="register-link">

                Ingin bergabung sebagai petugas SIPEKA?

                <br>

                <a href="{{ route('register') }}">
                     Daftar Petugas 
                </a>

            </div>


            {{-- FOOTER --}}
            <div class="form-bottom">
                <span>✦</span>
                Khusus pengguna yang memiliki akses resmi.
                <br>
                Sistem Informasi Pengelolaan Sampah SIPEKA
                <br>
                Made with love for a greener planet ♡
            </div>

        </section>

    </div>


    {{-- PASSWORD TOGGLE --}}
    <script>
        function togglePassword() {

            const password = document.getElementById('password');
            const button = document.querySelector('.show-password');

            if (password.type === 'password') {

                password.type = 'text';
                button.textContent = 'SEMBUNYIKAN';

            } else {

                password.type = 'password';
                button.textContent = 'LIHAT';

            }

        }
    </script>

</body>
</html>
