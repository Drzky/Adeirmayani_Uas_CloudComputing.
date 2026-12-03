
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progres Pendaftaran | SIPEKA</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #F0F7FF, #FFFFFF, #E6F3FF);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #263B56;
        }

        .container {
            width: 100%;
            max-width: 700px;
            background: white;
            border: 1px solid #DCE9F7;
            border-radius: 24px;
            padding: 42px;
            box-shadow: 0 18px 55px rgba(18, 59, 112, .10);
        }

        .logo {
            color: #123B70;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .logo span {
            color: #65AEF5;
        }

        .heading {
            text-align: center;
            margin-bottom: 32px;
        }

        .icon {
            width: 75px;
            height: 75px;
            background: #FFF4DB;
            color: #D99416;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin: 0 auto 20px;
        }

        .heading h1 {
            font-size: 25px;
            color: #123B70;
            margin-bottom: 10px;
        }

        .heading p {
            font-size: 13px;
            line-height: 1.8;
            color: #7A8DA5;
        }

        .profile {
            background: #F5F9FF;
            border: 1px solid #E2EDF9;
            padding: 18px;
            border-radius: 14px;
            margin-bottom: 30px;
        }

        .profile-label {
            font-size: 11px;
            color: #7A8DA5;
            margin-bottom: 5px;
        }

        .profile-name {
            font-size: 17px;
            color: #123B70;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .profile-position {
            font-size: 13px;
            color: #526F91;
        }

        .progress-title {
            font-size: 15px;
            font-weight: 800;
            color: #123B70;
            margin-bottom: 22px;
        }

        .timeline {
            position: relative;
            padding-left: 43px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 14px;
            top: 13px;
            bottom: 35px;
            width: 2px;
            background: #DCE9F7;
        }

        .step {
            position: relative;
            margin-bottom: 30px;
        }

        .step:last-child {
            margin-bottom: 5px;
        }

        .step-icon {
            position: absolute;
            left: -43px;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #E8F0FA;
            color: #91A5BC;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            z-index: 1;
        }

        .step.done .step-icon {
            background: #DDF7EA;
            color: #15965A;
        }

        .step.active .step-icon {
            background: #FFF0CE;
            color: #D99416;
        }

        .step h3 {
            font-size: 14px;
            color: #123B70;
            margin-bottom: 5px;
        }

        .step p {
            font-size: 12px;
            line-height: 1.7;
            color: #7A8DA5;
        }

        .status-box {
            margin-top: 28px;
            padding: 17px;
            border-radius: 13px;
            background: #FFF8E8;
            border: 1px solid #F4E2B9;
            color: #916316;
            font-size: 12px;
            line-height: 1.8;
        }

        .status-box.approved {
            background: #EAF9F0;
            border-color: #C6EBD5;
            color: #187746;
        }

        .status-box.rejected {
            background: #FFF0F0;
            border-color: #FFD6D6;
            color: #B42332;
        }

        .btn {
            display: block;
            width: 100%;
            margin-top: 24px;
            padding: 15px;
            text-align: center;
            border: none;
            border-radius: 12px;
            background: #123B70;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1B5B9B;
        }

        .logout-form {
            margin-top: 15px;
            text-align: center;
        }

        .logout-form button {
            border: none;
            background: transparent;
            color: #7A8DA5;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            color: #9AAABD;
            font-size: 10px;
            margin-top: 28px;
        }

        @media (max-width: 550px) {
            .container {
                padding: 27px 21px;
            }

            .heading h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

@php
    $status = $user->application_status;

    $approved = $status === 'approved';
    $rejected = $status === 'rejected';
    $pending = $status === 'pending';
@endphp

<div class="container">

    <div class="logo">SIPEKA<span>.</span></div>

    <div class="heading">
        <div class="icon">
            @if ($approved)
                ✓
            @elseif ($rejected)
                !
            @else
                ◷
            @endif
        </div>

        @if ($approved)
            <h1>Pendaftaran Disetujui!</h1>
            <p>
                Selamat! Pendaftaran kamu telah disetujui.
                Sekarang kamu sudah dapat mengakses sistem SIPEKA.
            </p>
        @elseif ($rejected)
            <h1>Pendaftaran Belum Disetujui</h1>
            <p>
                Mohon maaf, pendaftaran kamu belum dapat disetujui
                oleh Admin SIPEKA.
            </p>
        @else
            <h1>Pendaftaran Sedang Diverifikasi</h1>
            <p>
                Terima kasih telah mendaftar sebagai Petugas SIPEKA.
                Silakan pantau perkembangan proses pendaftaran kamu
                melalui halaman ini.
            </p>
        @endif
    </div>

    <div class="profile">
        <div class="profile-label">Nama Calon Petugas</div>
        <div class="profile-name">{{ $user->name }}</div>

        <div class="profile-label">Posisi yang Dilamar</div>
        <div class="profile-position">{{ $user->position }}</div>
    </div>

    <div class="progress-title">Progres Pendaftaran</div>

    <div class="timeline">

        <div class="step done">
            <div class="step-icon">✓</div>
            <h3>Pendaftaran Berhasil</h3>
            <p>Formulir pendaftaran berhasil dikirim ke sistem SIPEKA.</p>
        </div>

        <div class="step {{ $pending ? 'active' : ($approved || $rejected ? 'done' : '') }}">
            <div class="step-icon">
                {{ $pending ? '2' : '✓' }}
            </div>
            <h3>Verifikasi Admin</h3>
            <p>
                @if ($pending)
                    Data pendaftaran kamu sedang menunggu pemeriksaan Admin.
                @elseif ($approved)
                    Admin telah menyelesaikan pemeriksaan data kamu.
                @else
                    Proses pemeriksaan telah selesai.
                @endif
            </p>
        </div>

        <div class="step {{ $approved ? 'done' : '' }}">
            <div class="step-icon">{{ $approved ? '✓' : '3' }}</div>
            <h3>Hasil Verifikasi</h3>
            <p>
                @if ($approved)
                    Pendaftaran kamu disetujui. Akses Petugas telah diberikan.
                @elseif ($rejected)
                    Pendaftaran kamu belum disetujui.
                @else
                    Menunggu keputusan dari Admin SIPEKA.
                @endif
            </p>
        </div>

    </div>

    @if ($pending)
        <div class="status-box">
            <strong>⏳ Status: Menunggu Verifikasi</strong><br>
            Saat ini data kamu sedang menunggu pemeriksaan Admin.
            Kamu dapat kembali ke halaman ini untuk melihat perkembangan
            pendaftaran.
        </div>
    @elseif ($approved)
        <div class="status-box approved">
            <strong>✓ Status: Disetujui</strong><br>
            Selamat bergabung menjadi Petugas SIPEKA!
        </div>

        <a href="{{ route('petugas.dashboard') }}" class="btn">
            Masuk ke Dashboard Petugas →
        </a>
    @else
        <div class="status-box rejected">
            <strong>! Status: Belum Disetujui</strong><br>
            Silakan hubungi Admin SIPEKA untuk memperoleh informasi
            lebih lanjut mengenai hasil pendaftaran.
        </div>
    @endif

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit">Keluar dari Akun</button>
    </form>

    <div class="footer">
        SIPEKA · Sistem Informasi Pengelolaan Sampah
    </div>

</div>

</body>
</html>
