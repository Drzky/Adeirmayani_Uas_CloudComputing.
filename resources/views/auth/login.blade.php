
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SIPEKA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #F5F3FC;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #292342;
        }

        .login-container {
            width: 100%;
            max-width: 1030px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(48,34,91,.12);
        }

        .login-visual {
            position: relative;
            padding: 55px 45px;
            color: white;
            background:
                radial-gradient(circle at 85% 15%, rgba(54,220,192,.35), transparent 30%),
                radial-gradient(circle at 10% 90%, rgba(255,120,183,.20), transparent 35%),
                linear-gradient(145deg, #211A42, #7657F6 65%, #36BFAE);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .visual-orbit {
            position: absolute;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 50%;
            right: -160px;
            top: 160px;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.035),
                0 0 0 75px rgba(255,255,255,.025);
        }

        .visual-brand {
            position: relative;
            z-index: 1;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .visual-brand span {
            color: #69F0D2;
        }

        .visual-content {
            position: relative;
            z-index: 1;
            max-width: 390px;
        }

        .visual-content .eyebrow {
            color: #D8CCFF;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 17px;
        }

        .visual-content h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 37px;
            line-height: 1.2;
            margin-bottom: 17px;
        }

        .visual-content p {
            font-size: 13px;
            line-height: 1.9;
            color: #E6E0FF;
        }

        .visual-footer {
            position: relative;
            z-index: 1;
            color: #D4CFF1;
            font-size: 10px;
            letter-spacing: .5px;
        }

        .login-form-area {
            padding: 60px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-label {
            color: #7657F6;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 29px;
            margin-bottom: 9px;
        }

        .form-heading p {
            font-size: 12px;
            color: #9993AA;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid #E8E3F2;
            border-radius: 11px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #292342;
            background: #FBFAFE;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #9278F8;
            box-shadow: 0 0 0 4px rgba(118,87,246,.09);
            background: white;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 95px;
        }

        .show-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #7657F6;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 3px 0 25px;
            font-size: 11px;
            color: #77718A;
        }

        .remember-row input {
            accent-color: #7657F6;
        }

        .login-button {
            width: 100%;
            height: 51px;
            border: none;
            border-radius: 11px;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .4px;
            cursor: pointer;
            background: linear-gradient(110deg, #7657F6, #9C61E8 55%, #36BFAE);
            box-shadow: 0 8px 20px rgba(118,87,246,.23);
            transition: .25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(118,87,246,.32);
        }

        .error-message {
            padding: 11px 13px;
            border-radius: 9px;
            background: #FFF0F2;
            color: #C64E69;
            font-size: 11px;
            margin-bottom: 17px;
        }

        .validation-error {
            color: #D45D76;
            font-size: 10px;
            margin-top: 6px;
        }

        /* REGISTER LINK */

        .register-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0 17px;
            color: #C0BACA;
            font-size: 10px;
            font-weight: 600;
        }

        .register-divider::before,
        .register-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #E8E3F2;
        }

        .register-link {
            text-align: center;
            font-size: 12px;
            color: #9993AA;
            line-height: 1.8;
        }

        .register-link a {
            color: #7657F6;
            font-weight: 800;
            text-decoration: none;
            transition: .2s;
        }

        .register-link a:hover {
            color: #36BFAE;
            text-decoration: underline;
        }

        .form-bottom {
            margin-top: 27px;
            text-align: center;
            color: #A29BAF;
            font-size: 10px;
            line-height: 1.8;
        }

        @media(max-width: 760px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 470px;
            }

            .login-visual {
                min-height: 240px;
                padding: 30px;
            }

            .visual-content {
                margin-top: 35px;
            }

            .visual-content h1 {
                font-size: 26px;
            }

            .visual-footer {
                margin-top: 30px;
            }

            .login-form-area {
                padding: 35px 28px;
            }
        }

        @media(max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-form-area {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- LEFT VISUAL -->
    <section class="login-visual">

        <div class="visual-orbit"></div>

        <div class="visual-brand">
            SIPEKA<span>.</span>
        </div>

        <div class="visual-content">

            <div class="eyebrow">
                SISTEM INFORMASI PENGELOLAAN SAMPAH
            </div>

            <h1>
                Membangun Masa Depan yang Lebih Bersih.
            </h1>

            <p>
                Platform pengelolaan sampah terpadu
                untuk mendukung kegiatan operasional
                yang lebih efisien, terukur, dan berkelanjutan.
            </p>

        </div>

        <div class="visual-footer">
            PT Sirkula Hijau Nusantara · SIPEKA v1.0
        </div>

    </section>


    <!-- LOGIN FORM -->
    <section class="login-form-area">

        <div class="form-heading">

            <div class="small-label">
                SELAMAT DATANG KEMBALI
            </div>

            <h2>Masuk ke SIPEKA</h2>

            <p>
                Silakan masuk menggunakan akun resmi SIPEKA Anda.
            </p>

        </div>


        @if (session('success'))
            <div style="padding:12px 14px;border-radius:9px;background:#E8F8EF;color:#247A4B;font-size:12px;margin-bottom:17px;">
                {{ session('success') }}
            </div>
        @endif


        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif


        <form method="POST" action="{{ route('login.process') }}">

            @csrf

            <!-- EMAIL -->
            <div class="form-group">

                <label for="email">
                    Alamat Email
                </label>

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

                @error('email')
                    <div class="validation-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- PASSWORD -->
            <div class="form-group">

                <label for="password">
                    Kata Sandi
                </label>

                <div class="password-wrapper">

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


            <!-- REMEMBER ME -->
            <label class="remember-row">

                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                >

                Ingat saya

            </label>


            <!-- LOGIN BUTTON -->
            <button type="submit" class="login-button">
                MASUK KE SISTEM
            </button>

        </form>


        <!-- REGISTER PETUGAS -->
        <div class="register-divider">
            BELUM MEMILIKI AKUN?
        </div>

        <div class="register-link">
            Ingin bergabung sebagai petugas SIPEKA?<br>

            <a href="{{ route('register') }}">
                Daftar Petugas →
            </a>
        </div>


        <!-- FOOTER -->
        <div class="form-bottom">
            Khusus pengguna yang memiliki akses resmi.<br>
            Sistem Informasi Pengelolaan Sampah SIPEKA
        </div>

    </section>

</div>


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
