@extends('layouts.app')
@section('title', 'Detail Calon Petugas')
@section('page-title', 'Detail Pendaftaran Petugas')

@section('content')

<style>
/* =========================================================
   SIPEKA — CUTE GALAXY DREAMLAND
   CSS ONLY | LIGHTWEIGHT | RESPONSIVE
========================================================= */

.applicant-detail {
    --blue: #77C9FF;
    --blue-deep: #43A9F3;
    --pink: #FFBDE1;
    --pink-deep: #F28DCB;
    --purple: #C5B3FF;
    --purple-deep: #9275F6;
    --mint: #A8F0E0;
    --text: #554B79;
    --muted: #9991B6;
    --white: #FFFFFF;

    position: relative;
    isolation: isolate;
    display: grid;
    gap: 24px;
    padding: 10px 5px 35px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}

/* BACKGROUND DREAMLAND */
.applicant-detail::before {
    content: "";
    position: absolute;
    inset: -25px -15px;
    z-index: -3;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 8% 8%, rgba(255, 190, 230, .34), transparent 34%),
        radial-gradient(ellipse at 90% 12%, rgba(152, 211, 255, .40), transparent 34%),
        radial-gradient(ellipse at 75% 65%, rgba(203, 181, 255, .24), transparent 38%),
        radial-gradient(ellipse at 12% 90%, rgba(180, 244, 235, .28), transparent 35%);
    border-radius: 40px;
}

/* STAR DUST */
.galaxy-stars,
.galaxy-stars::before,
.galaxy-stars::after {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: -2;
    content: "";
}

.galaxy-stars {
    background-image:
        radial-gradient(circle, #FFFFFF 1.5px, transparent 2px),
        radial-gradient(circle, #C6B4FF 1.5px, transparent 2px),
        radial-gradient(circle, #FFBDE1 1.5px, transparent 2px),
        radial-gradient(circle, #9EDCFF 1.5px, transparent 2px);
    background-size: 95px 110px, 130px 150px, 175px 130px, 210px 190px;
    background-position: 5px 10px, 45px 30px, 85px 75px, 110px 20px;
    opacity: .55;
    animation: star-drift 35s linear infinite;
}

.galaxy-stars::before {
    background-image:
        radial-gradient(circle, rgba(255,255,255,.95) 2px, transparent 3px),
        radial-gradient(circle, rgba(255,193,231,.9) 2px, transparent 3px),
        radial-gradient(circle, rgba(180,213,255,.9) 2px, transparent 3px);
    background-size: 230px 240px, 310px 270px, 350px 320px;
    background-position: 70px 90px, 150px 60px, 210px 130px;
    opacity: .6;
    animation: twinkle 5s ease-in-out infinite alternate;
}

.galaxy-stars::after {
    background:
        radial-gradient(circle at 10% 20%, rgba(255,255,255,.95) 0 2px, transparent 3px),
        radial-gradient(circle at 75% 10%, rgba(255,255,255,.8) 0 2px, transparent 3px),
        radial-gradient(circle at 90% 60%, rgba(255,255,255,.9) 0 2px, transparent 3px),
        radial-gradient(circle at 25% 85%, rgba(255,255,255,.9) 0 2px, transparent 3px);
    animation: twinkle 4s ease-in-out infinite alternate-reverse;
}

/* FLOATING PLANETS */
.galaxy-planet {
    position: absolute;
    pointer-events: none;
    z-index: -1;
    border-radius: 50%;
    filter: drop-shadow(0 12px 20px rgba(148, 125, 224, .20));
    animation: planet-float 9s ease-in-out infinite;
}

/* PINK SATURN */
.planet-saturn {
    width: 115px;
    height: 115px;
    top: 100px;
    right: 20px;
    background:
        radial-gradient(circle at 30% 25%, #FFF8FF 0%, #FFD7F0 20%, #FFB8E3 48%, #ECA3D9 75%, #DDA4ED 100%);
    box-shadow:
        inset -14px -15px 25px rgba(177, 103, 194, .15),
        inset 8px 8px 20px rgba(255,255,255,.8),
        0 0 35px rgba(255, 184, 231, .28);
}

.planet-saturn::before {
    content: "";
    position: absolute;
    width: 165px;
    height: 38px;
    top: 39px;
    left: -25px;
    border-radius: 50%;
    border: 8px solid rgba(225, 167, 237, .8);
    transform: rotate(-22deg);
    box-shadow: inset 0 0 8px rgba(255,255,255,.8);
}

.planet-saturn::after {
    content: "";
    position: absolute;
    width: 165px;
    height: 38px;
    top: 39px;
    left: -25px;
    border-radius: 50%;
    border: 4px solid rgba(255, 238, 255, .85);
    transform: rotate(-22deg);
}

/* BABY BLUE PLANET */
.planet-blue {
    width: 70px;
    height: 70px;
    top: 420px;
    left: 15px;
    background:
        radial-gradient(circle at 28% 22%, #FFFFFF 0%, #BFEAFF 22%, #8DD5FF 55%, #79B7FF 100%);
    box-shadow:
        inset -10px -12px 20px rgba(93, 133, 218, .18),
        inset 7px 8px 16px rgba(255,255,255,.8),
        0 0 30px rgba(136, 209, 255, .3);
    animation-delay: -3s;
}

/* LILAC MOON */
.planet-moon {
    width: 45px;
    height: 45px;
    top: 760px;
    right: 25px;
    background:
        radial-gradient(circle at 30% 25%, #FFFFFF 0%, #E6DCFF 35%, #BDAAFF 100%);
    box-shadow:
        inset -8px -7px 14px rgba(143, 114, 221, .2),
        0 0 25px rgba(201, 180, 255, .4);
    animation-delay: -5s;
}

/* =========================================================
   HERO HEADER
========================================================= */

.detail-header {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;

    padding: 34px 35px;
    border-radius: 28px;
    border: 1px solid rgba(255,255,255,.9);

    background:
        linear-gradient(125deg,
            rgba(255,255,255,.96),
            rgba(240,248,255,.91) 45%,
            rgba(255,238,249,.92));

    box-shadow:
        0 15px 40px rgba(157, 146, 215, .12),
        inset 0 1px 0 #FFFFFF;

    backdrop-filter: blur(12px);
    animation: fade-up .7s ease both;
}

.detail-header::before {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    top: -145px;
    right: 100px;
    border-radius: 50%;
    background: rgba(188, 220, 255, .35);
    filter: blur(2px);
}

.detail-header::after {
    content: "✦  ✧  ✦";
    position: absolute;
    right: 35px;
    bottom: 20px;
    color: #D2B7FF;
    font-size: 20px;
    letter-spacing: 10px;
    animation: twinkle 3s ease-in-out infinite alternate;
}

.detail-header-content {
    position: relative;
    z-index: 1;
}

.detail-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    margin-bottom: 15px;
    border-radius: 30px;
    background: linear-gradient(100deg, #EAF7FF, #FFF0FA);
    color: #8A83BD;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.detail-kicker .kicker-star {
    color: #F5A4D5;
    animation: star-spin 5s linear infinite;
}

.detail-header h2 {
    font: 800 27px 'Space Grotesk', sans-serif;
    line-height: 1.3;
    margin: 0 0 10px;
    color: #62558C;
    letter-spacing: -.7px;
}

.detail-header p {
    color: #A09AB9;
    font-size: 12px;
    line-height: 1.8;
    margin: 0;
}

.detail-header-planet {
    position: relative;
    z-index: 1;
    width: 85px;
    height: 85px;
    flex-shrink: 0;
    margin-right: 35px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 25%, #FFFFFF 0%, #E2D6FF 24%, #B9A5FF 58%, #A5A1FF 100%);
    box-shadow:
        inset -10px -12px 20px rgba(132, 110, 211, .16),
        inset 7px 7px 17px rgba(255,255,255,.8),
        0 0 35px rgba(185, 165, 255, .4);
    animation: planet-float 6s ease-in-out infinite;
}

.detail-header-planet::before {
    content: "";
    position: absolute;
    width: 120px;
    height: 28px;
    left: -18px;
    top: 28px;
    border: 5px solid #D7C5FF;
    border-radius: 50%;
    transform: rotate(-25deg);
}

.detail-header-planet::after {
    content: "✦";
    position: absolute;
    top: -15px;
    right: -18px;
    color: #FFB9E6;
    font-size: 23px;
    animation: twinkle 2s ease-in-out infinite alternate;
}

.detail-back {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 13px 19px;
    border-radius: 15px;
    background: linear-gradient(115deg, #E8F6FF, #F5EFFF);
    color: #8174C4;
    border: 1px solid #FFFFFF;
    box-shadow: 0 6px 18px rgba(164, 166, 225, .12);
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    transition: transform .25s ease, box-shadow .25s ease;
}

.detail-back:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(164, 166, 225, .22);
}

/* =========================================================
   GLASS CARDS
========================================================= */

.detail-card {
    position: relative;
    overflow: hidden;
    padding: 28px;
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,.95);

    background:
        linear-gradient(140deg,
            rgba(255,255,255,.96),
            rgba(248,249,255,.91));

    box-shadow:
        0 12px 32px rgba(157, 146, 215, .10),
        inset 0 1px 0 rgba(255,255,255,1);

    backdrop-filter: blur(10px);
    animation: fade-up .7s ease both;
    transition: transform .3s ease, box-shadow .3s ease;
}

.detail-card:hover {
    transform: translateY(-3px);
    box-shadow:
        0 18px 40px rgba(157, 146, 215, .15),
        inset 0 1px 0 #FFFFFF;
}

.detail-card:nth-child(2) {
    animation-delay: .08s;
}

.detail-card:nth-child(3) {
    animation-delay: .14s;
}

.detail-card:nth-child(4) {
    animation-delay: .2s;
}

.detail-card:nth-child(5) {
    animation-delay: .26s;
}

.detail-card:nth-child(6) {
    animation-delay: .32s;
}

.detail-card::before {
    content: "";
    position: absolute;
    width: 120px;
    height: 120px;
    top: -70px;
    right: -55px;
    border-radius: 50%;
    background: rgba(214, 202, 255, .15);
    pointer-events: none;
}

.detail-section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 22px;
}

.detail-section-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 15px;
    background: linear-gradient(135deg, #E2F5FF, #F1E9FF);
    box-shadow: inset 0 1px 0 #FFFFFF;
    color: #8C83D4;
    font-size: 19px;
}

.detail-section-title {
    font: 800 16px 'Space Grotesk', sans-serif;
    color: #685A93;
    margin: 0;
}

.detail-section-subtitle {
    color: #AAA2C1;
    font-size: 10px;
    margin: 5px 0 0;
}

/* =========================================================
   DETAIL GRID
========================================================= */

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.detail-item {
    position: relative;
    padding: 17px 18px;
    min-width: 0;
    border-radius: 17px;
    border: 1px solid rgba(255,255,255,.95);

    background:
        linear-gradient(135deg,
            rgba(242,249,255,.95),
            rgba(249,244,255,.85));

    box-shadow: inset 0 1px 0 #FFFFFF;
    transition: transform .25s ease, background .25s ease;
}

.detail-item:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #EAF7FF, #F8EEFF);
}

.detail-item.full {
    grid-column: 1 / -1;
}

.detail-item small {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #9B93B7;
    font-size: 9px;
    font-weight: 800;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: .7px;
}

.detail-item small::before {
    content: "✧";
    color: #D5A8F6;
    font-size: 13px;
}

.detail-item strong,
.detail-item p {
    display: block;
    color: #5D537F;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.8;
    margin: 0;
    overflow-wrap: anywhere;
    white-space: pre-line;
}

.detail-item p {
    font-weight: 500;
}

/* =========================================================
   APPLICATION STATUS
========================================================= */

.detail-status {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 17px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
}

.detail-status::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 10px currentColor;
}

.detail-status.pending {
    background: linear-gradient(110deg, #FFF3D8, #FFE6F3);
    color: #CA8B50;
}

.detail-status.approved {
    background: linear-gradient(110deg, #DDFBF0, #E5F4FF);
    color: #39A58B;
}

.detail-status.rejected {
    background: linear-gradient(110deg, #FFE8F0, #FFF0F0);
    color: #D46C91;
}

/* =========================================================
   NOTE BOXES
========================================================= */

.detail-note,
.delete-note {
    position: relative;
    padding: 17px 20px;
    border-radius: 17px;
    font-size: 11px;
    line-height: 1.8;
    margin-top: 20px;
    border: 1px solid rgba(255,255,255,.9);
}

.detail-note {
    background: linear-gradient(115deg, #EDF8FF, #F6EEFF);
    color: #8879B6;
}

.detail-note::before {
    content: "✦";
    margin-right: 9px;
    color: #B6A0F9;
}

.delete-note {
    background: linear-gradient(115deg, #FFF0F6, #FFF7E9);
    color: #B67D98;
}

.delete-note strong {
    display: inline-block;
    color: #BD7DA4;
    font-size: 12px;
    margin-bottom: 5px;
}

.delete-note::before {
    content: "♡";
    float: right;
    color: #F2A4C8;
    font-size: 25px;
}

/* =========================================================
   ACTION BUTTONS
========================================================= */

.detail-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 24px;
}

.detail-actions form {
    margin: 0;
}

.btn-approve,
.btn-reject,
.btn-delete {
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.75);
    border-radius: 15px;
    padding: 14px 21px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: transform .25s ease, box-shadow .25s ease;
}

.btn-approve:hover,
.btn-reject:hover,
.btn-delete:hover {
    transform: translateY(-4px);
}

.btn-approve {
    background: linear-gradient(120deg, #92E7CE, #8DD9F7);
    color: #397E83;
    box-shadow: 0 8px 20px rgba(120, 217, 202, .22);
}

.btn-approve:hover {
    box-shadow: 0 12px 27px rgba(120, 217, 202, .35);
}

.btn-reject {
    background: linear-gradient(120deg, #FFE3F2, #FFF0F0);
    color: #C76D9D;
    box-shadow: 0 8px 20px rgba(240, 165, 203, .16);
}

.btn-reject:hover {
    box-shadow: 0 12px 27px rgba(240, 165, 203, .28);
}

.btn-delete {
    background: linear-gradient(120deg, #F6A9C8, #ED8EAA);
    color: #FFFFFF;
    box-shadow: 0 8px 20px rgba(233, 133, 170, .22);
}

.btn-delete:hover {
    box-shadow: 0 12px 27px rgba(233, 133, 170, .35);
}

/* BUTTON SHINE */
.btn-approve::after,
.btn-reject::after,
.btn-delete::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -100%;
    width: 45%;
    height: 200%;
    background: rgba(255,255,255,.35);
    transform: rotate(25deg);
    transition: left .5s ease;
}

.btn-approve:hover::after,
.btn-reject:hover::after,
.btn-delete:hover::after {
    left: 140%;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes fade-up {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes planet-float {
    0%, 100% {
        transform: translateY(0) rotate(-5deg);
    }
    50% {
        transform: translateY(-15px) rotate(5deg);
    }
}

@keyframes twinkle {
    0% {
        opacity: .35;
    }
    100% {
        opacity: .95;
    }
}

@keyframes star-drift {
    0% {
        background-position: 5px 10px, 45px 30px, 85px 75px, 110px 20px;
    }
    100% {
        background-position: 5px 150px, 45px 200px, 85px 225px, 110px 250px;
    }
}

@keyframes star-spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {
    .detail-header {
        padding: 28px;
    }

    .detail-header h2 {
        font-size: 23px;
    }

    .detail-header-planet {
        width: 65px;
        height: 65px;
        margin-right: 20px;
    }

    .detail-header-planet::before {
        width: 95px;
        height: 23px;
        top: 20px;
        left: -15px;
    }

    .detail-card {
        padding: 23px;
    }

    .planet-saturn {
        width: 85px;
        height: 85px;
    }

    .planet-saturn::before,
    .planet-saturn::after {
        width: 125px;
        height: 28px;
        top: 28px;
        left: -20px;
    }
}

@media (max-width: 600px) {
    .applicant-detail {
        gap: 17px;
        padding: 5px 0 25px;
    }

    .detail-header {
        padding: 24px 20px;
        border-radius: 22px;
    }

    .detail-header h2 {
        font-size: 21px;
    }

    .detail-header p {
        font-size: 11px;
    }

    .detail-header-planet {
        display: none;
    }

    .detail-header::after {
        right: 15px;
        bottom: 12px;
        font-size: 14px;
    }

    .detail-back {
        width: 100%;
        justify-content: center;
    }

    .detail-card {
        padding: 20px 16px;
        border-radius: 21px;
    }

    .detail-section-title {
        font-size: 14px;
    }

    .detail-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .detail-item.full {
        grid-column: auto;
    }

    .detail-item {
        padding: 15px;
    }

    .detail-actions {
        flex-direction: column;
        gap: 11px;
    }

    .detail-actions form,
    .detail-actions button {
        width: 100%;
    }

    .detail-actions button {
        padding: 14px 15px;
    }

    .planet-saturn {
        top: 80px;
        right: -30px;
        opacity: .65;
    }

    .planet-blue {
        left: -20px;
        opacity: .6;
    }

    .planet-moon {
        right: -10px;
        opacity: .6;
    }
}

/* ACCESSIBILITY + PERFORMANCE */
@media (prefers-reduced-motion: reduce) {
    .applicant-detail *,
    .applicant-detail *::before,
    .applicant-detail *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="applicant-detail">

    {{-- GALAXY DECOR --}}
    <div class="galaxy-stars"></div>
    <div class="galaxy-planet planet-saturn"></div>
    <div class="galaxy-planet planet-blue"></div>
    <div class="galaxy-planet planet-moon"></div>

    {{-- HERO HEADER --}}
    <div class="detail-header">

        <div class="detail-header-content">

            <div class="detail-kicker">
                <span class="kicker-star">✦</span>
                SIPEKA · Admin Galaxy
            </div>

            <h2>Profil Calon Petugas</h2>

            <p>
                Periksa informasi dan kelengkapan data pendaftaran.<br>
                Setiap detail membantu proses verifikasi menjadi lebih tepat.
            </p>

        </div>

        <div class="detail-header-planet"></div>

        <a href="{{ route('admin.applicants.index') }}" class="detail-back">
            <span>←</span>
            Kembali ke Daftar
        </a>

    </div>

    {{-- STATUS PENDAFTARAN --}}
    <div class="detail-card">

        <div class="detail-section-heading">
            <div class="detail-section-icon">✧</div>
            <div>
                <h3 class="detail-section-title">Status Pendaftaran</h3>
                <p class="detail-section-subtitle">Status terbaru calon Petugas</p>
            </div>
        </div>

        <span class="detail-status {{ $applicant->application_status }}">
            @if($applicant->application_status === 'pending')
                Menunggu Verifikasi
            @elseif($applicant->application_status === 'approved')
                Disetujui
            @else
                Ditolak
            @endif
        </span>

        <div class="detail-note">
            Pastikan seluruh informasi calon Petugas telah diperiksa
            sebelum memberikan keputusan.
        </div>

    </div>

    {{-- DATA PRIBADI --}}
    <div class="detail-card">

        <div class="detail-section-heading">
            <div class="detail-section-icon">♡</div>
            <div>
                <h3 class="detail-section-title">Informasi Pribadi</h3>
                <p class="detail-section-subtitle">Identitas dan informasi dasar calon Petugas</p>
            </div>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Nama Lengkap</small>
                <strong>{{ $applicant->name ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>NIK</small>
                <strong>{{ $applicant->nik ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Email</small>
                <strong>{{ $applicant->email ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Nomor Telepon</small>
                <strong>{{ $applicant->phone ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tempat Lahir</small>
                <strong>{{ $applicant->birth_place ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Lahir</small>
                <strong>
                    {{ $applicant->birth_date ? \Carbon\Carbon::parse($applicant->birth_date)->format('d F Y') : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Jenis Kelamin</small>
                <strong>{{ $applicant->gender ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Usia</small>
                <strong>
                    {{ $applicant->birth_date ? \Carbon\Carbon::parse($applicant->birth_date)->age . ' tahun' : '-' }}
                </strong>
            </div>

            <div class="detail-item full">
                <small>Alamat Lengkap</small>
                <p>{{ $applicant->address ?: '-' }}</p>
            </div>

        </div>

    </div>

    {{-- PENDIDIKAN --}}
    <div class="detail-card">

        <div class="detail-section-heading">
            <div class="detail-section-icon">☁</div>
            <div>
                <h3 class="detail-section-title">Riwayat Pendidikan</h3>
                <p class="detail-section-subtitle">Latar belakang pendidikan calon Petugas</p>
            </div>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Pendidikan Terakhir</small>
                <strong>{{ $applicant->education ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Nama Sekolah / Institusi</small>
                <strong>{{ $applicant->school_name ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Jurusan</small>
                <strong>{{ $applicant->major ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tahun Lulus</small>
                <strong>{{ $applicant->graduation_year ?: '-' }}</strong>
            </div>

        </div>

    </div>

    {{-- PENGALAMAN DAN KEMAMPUAN --}}
    <div class="detail-card">

        <div class="detail-section-heading">
            <div class="detail-section-icon">✦</div>
            <div>
                <h3 class="detail-section-title">Pengalaman dan Kompetensi</h3>
                <p class="detail-section-subtitle">Pengalaman kerja dan keterampilan yang dimiliki</p>
            </div>
        </div>

        <div class="detail-grid">

            <div class="detail-item full">
                <small>Pengalaman Kerja / Organisasi</small>
                <p>{{ $applicant->experience ?: 'Tidak ada pengalaman yang dicantumkan.' }}</p>
            </div>

            <div class="detail-item full">
                <small>Keahlian dan Keterampilan</small>
                <p>{{ $applicant->skills ?: '-' }}</p>
            </div>

        </div>

    </div>

    {{-- POSISI DAN MOTIVASI --}}
    <div class="detail-card">

        <div class="detail-section-heading">
            <div class="detail-section-icon"></div>
            <div>
                <h3 class="detail-section-title">Informasi Lamaran</h3>
                <p class="detail-section-subtitle">Posisi, kesiapan, dan motivasi calon Petugas</p>
            </div>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Posisi yang Dilamar</small>
                <strong>{{ $applicant->position ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Kesiapan Bekerja</small>
                <strong>
                    {{ $applicant->available_date ? \Carbon\Carbon::parse($applicant->available_date)->format('d F Y') : '-' }}
                </strong>
            </div>

            <div class="detail-item full">
                <small>Motivasi Bergabung</small>
                <p>{{ $applicant->motivation ?: '-' }}</p>
            </div>

            <div class="detail-item">
                <small>Tanggal Pendaftaran</small>
                <strong>{{ $applicant->created_at->format('d F Y, H:i') }}</strong>
            </div>

        </div>

        {{-- AKSI VERIFIKASI --}}
        @if($applicant->application_status === 'pending')

            <div class="detail-actions">

                <form method="POST"
                      action="{{ route('admin.applicants.reject', $applicant->id) }}"
                      onsubmit="return confirm('Yakin ingin menolak pendaftaran ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn-reject">
                        ✕ Tolak Pendaftaran
                    </button>

                </form>

                <form method="POST"
                      action="{{ route('admin.applicants.approve', $applicant->id) }}"
                      onsubmit="return confirm('Yakin ingin menyetujui pendaftaran ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn-approve">
                        ✓ Setujui Pendaftaran
                    </button>

                </form>

            </div>

        @endif

        {{-- AKSI HAPUS AKUN --}}
        <div class="delete-note">
            <strong>Pengelolaan Akun Petugas</strong><br>
            Gunakan fitur ini apabila Petugas sudah tidak bekerja atau
            tidak lagi memiliki akses ke sistem SIPEKA.
            Riwayat aktivitasnya tetap dipertahankan.
        </div>

        <div class="detail-actions">

            <form method="POST"
                  action="{{ route('admin.applicants.destroy', $applicant->id) }}"
                  onsubmit="return confirm('PERINGATAN! Yakin ingin menghapus akun {{ addslashes($applicant->name) }}? Akun ini tidak dapat login lagi setelah dihapus.')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn-delete">
                    🗑 Hapus Akun Petugas
                </button>

            </form>

        </div>

    </div>

</div>

@endsection