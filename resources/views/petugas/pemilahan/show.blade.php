
@extends('layouts.app')

@section('title', 'Detail Pemilahan')

@section('content')

<style>
/* =====================================================
   SIPEKA GALAXY LIGHT 3D
   Lavender • Purple • Baby Blue • Cyan • White
===================================================== */

.detail-galaxy {
    --purple: #7957E8;
    --purple-light: #A78BFA;
    --blue: #65AEF5;
    --cyan: #67D8F5;
    --pink: #E9B9F9;
    --text: #33265F;
    --muted: #8985A3;

    max-width: 1200px;
    margin: auto;
    color: var(--text);
    position: relative;
    animation: pageEnter .7s ease both;
}

@keyframes pageEnter {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* BACKGROUND */

.detail-galaxy::before {
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    top: 5%;
    left: 5%;
    background: radial-gradient(circle, rgba(177,151,255,.20), transparent 70%);
    pointer-events: none;
    z-index: -1;
    animation: auraMove 12s ease-in-out infinite alternate;
}

.detail-galaxy::after {
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    right: 5%;
    bottom: 0;
    background: radial-gradient(circle, rgba(103,216,245,.17), transparent 70%);
    pointer-events: none;
    z-index: -1;
    animation: auraMove 15s ease-in-out infinite alternate-reverse;
}

@keyframes auraMove {
    from { transform: translate(0, 0) scale(1); }
    to { transform: translate(50px, -35px) scale(1.2); }
}

/* HEADER */

.galaxy-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.galaxy-heading h1 {
    margin: 0 0 8px;
    font-size: clamp(25px, 3vw, 34px);
    font-weight: 900;
    letter-spacing: -1px;
    background: linear-gradient(90deg, #7350DE, #9C76F3, #62A8F5);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.galaxy-heading p {
    margin: 0;
    color: #817B9A;
    font-size: 13px;
    line-height: 1.7;
}

.galaxy-back {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 12px 19px;
    border-radius: 13px;
    color: #7957E8;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    background: rgba(255,255,255,.78);
    border: 1px solid rgba(167,139,250,.25);
    box-shadow: 0 5px 20px rgba(116,80,220,.07);
    backdrop-filter: blur(12px);
    transition: .3s ease;
}

.galaxy-back:hover {
    transform: translateY(-4px);
    color: #fff;
    background: linear-gradient(110deg, #7957E8, #65AEF5);
    box-shadow: 0 10px 25px rgba(121,87,232,.25);
}

/* HERO */

.galaxy-hero {
    position: relative;
    overflow: hidden;
    min-height: 330px;
    border-radius: 28px;
    padding: 40px;
    margin-bottom: 30px;

    background:
        radial-gradient(circle at 90% 15%, rgba(255,255,255,.35), transparent 28%),
        linear-gradient(115deg, #8170ED 0%, #7799F4 48%, #72C9E8 100%);

    border: 1px solid rgba(255,255,255,.75);

    box-shadow:
        0 20px 45px rgba(116,117,225,.19),
        inset 0 1px 0 rgba(255,255,255,.8);

    transform-style: preserve-3d;
}

/* Animated aurora */

.galaxy-hero::before {
    content: "";
    position: absolute;
    inset: -50%;
    background:
        radial-gradient(ellipse at 25% 45%, rgba(238,213,255,.42), transparent 35%),
        radial-gradient(ellipse at 65% 50%, rgba(105,229,255,.35), transparent 35%),
        radial-gradient(ellipse at 85% 20%, rgba(255,255,255,.35), transparent 25%);
    animation: auroraMove 13s ease-in-out infinite alternate;
    pointer-events: none;
}

@keyframes auroraMove {
    0% { transform: translate(-5%, -4%) rotate(0); }
    100% { transform: translate(5%, 5%) rotate(8deg); }
}

/* Star field */

.galaxy-stars {
    position: absolute;
    inset: 0;
    pointer-events: none;
    opacity: .7;

    background-image:
        radial-gradient(2px 2px at 12% 20%, white 99%, transparent),
        radial-gradient(3px 3px at 35% 70%, #FFFFFF 99%, transparent),
        radial-gradient(2px 2px at 55% 30%, #E9DDFF 99%, transparent),
        radial-gradient(3px 3px at 75% 60%, white 99%, transparent),
        radial-gradient(2px 2px at 90% 25%, #E5F8FF 99%, transparent),
        radial-gradient(2px 2px at 20% 85%, white 99%, transparent);

    background-size: 240px 200px;
    animation: starTravel 30s linear infinite;
}

@keyframes starTravel {
    from { background-position: 0 0; }
    to { background-position: 240px 200px; }
}

.galaxy-hero-content {
    position: relative;
    z-index: 3;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 35px;
    min-height: 250px;
    transform-style: preserve-3d;
}

.galaxy-hero-text {
    max-width: 700px;
    transform: translateZ(30px);
}

.galaxy-tag {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 9px 15px;
    margin-bottom: 20px;
    border-radius: 30px;

    color: white;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 2px;

    background: rgba(255,255,255,.19);
    border: 1px solid rgba(255,255,255,.35);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.25);
    backdrop-filter: blur(12px);
}

.galaxy-tag-dot {
    width: 8px;
    height: 8px;
    background: #73F8D1;
    border-radius: 50%;
    box-shadow: 0 0 12px #73F8D1;
    animation: pulseDot 1.8s infinite;
}

@keyframes pulseDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: .45; transform: scale(.7); }
}

.galaxy-hero h2 {
    color: white;
    font-size: clamp(29px, 4vw, 45px);
    line-height: 1.2;
    font-weight: 950;
    letter-spacing: -1.4px;
    margin: 0 0 18px;
    text-shadow: 0 4px 15px rgba(79,72,180,.12);
}

.galaxy-hero p {
    max-width: 650px;
    color: rgba(255,255,255,.92);
    font-size: 14px;
    line-height: 1.9;
    margin: 0;
}

.galaxy-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 25px;
    padding: 13px 18px;
    border-radius: 30px;

    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.38);
    backdrop-filter: blur(15px);

    color: white;
    font-size: 11px;
    font-weight: 850;

    box-shadow: inset 0 1px 0 rgba(255,255,255,.2);
    transition: .35s ease;
}

.galaxy-hero-badge:hover {
    transform: translateY(-4px) translateZ(20px);
    background: rgba(255,255,255,.3);
}

.galaxy-hero-badge span {
    width: 8px;
    height: 8px;
    background: #76FFD8;
    border-radius: 50%;
    box-shadow: 0 0 12px #76FFD8;
}

/* 3D PLANET */

.galaxy-visual {
    position: relative;
    width: 250px;
    height: 250px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    perspective: 700px;
}

.galaxy-planet {
    position: relative;
    width: 125px;
    height: 125px;
    border-radius: 50%;

    background:
        radial-gradient(circle at 30% 25%, #FFFFFF 0%, #F0E9FF 20%, #C9B7F9 45%, #93B5F8 75%, #72CBE7 100%);

    box-shadow:
        inset -15px -15px 25px rgba(91,96,190,.25),
        inset 10px 10px 25px rgba(255,255,255,.85),
        0 0 35px rgba(255,255,255,.45),
        0 0 70px rgba(177,155,255,.5);

    display: flex;
    align-items: center;
    justify-content: center;

    transform-style: preserve-3d;
    animation: planetFloat 4s ease-in-out infinite;
}

.galaxy-planet span {
    position: relative;
    z-index: 5;
    font-size: 47px;
    filter: drop-shadow(0 5px 10px rgba(70,80,170,.2));
    animation: recycleFloat 3s ease-in-out infinite;
}

@keyframes planetFloat {
    0%, 100% { transform: translateY(0) rotate(-5deg); }
    50% { transform: translateY(-13px) rotate(5deg); }
}

@keyframes recycleFloat {
    0%, 100% { transform: translateZ(15px) scale(1); }
    50% { transform: translateZ(30px) scale(1.12); }
}

/* Planet orbit */

.galaxy-ring {
    position: absolute;
    width: 225px;
    height: 80px;
    border: 3px solid rgba(255,255,255,.75);
    border-radius: 50%;
    transform: rotate(-28deg);
    box-shadow: 0 0 12px rgba(255,255,255,.2);
    animation: ringSpin 8s linear infinite;
}

.galaxy-ring.ring-two {
    width: 210px;
    height: 90px;
    border-color: rgba(230,215,255,.85);
    transform: rotate(48deg);
    animation: ringSpinTwo 10s linear infinite;
}

.galaxy-ring.ring-three {
    width: 175px;
    height: 65px;
    border-color: rgba(119,239,255,.75);
    transform: rotate(-65deg);
    animation: ringSpin 12s linear infinite reverse;
}

@keyframes ringSpin {
    0% { transform: rotate(-28deg); }
    100% { transform: rotate(332deg); }
}

@keyframes ringSpinTwo {
    0% { transform: rotate(48deg); }
    100% { transform: rotate(408deg); }
}

.galaxy-spark {
    position: absolute;
    color: white;
    font-size: 25px;
    text-shadow: 0 0 15px white;
    animation: sparkFloat 3s ease-in-out infinite;
}

.galaxy-spark.one {
    right: 12px;
    top: 20px;
}

.galaxy-spark.two {
    left: 10px;
    bottom: 25px;
    font-size: 18px;
    animation-delay: -1.5s;
}

@keyframes sparkFloat {
    0%, 100% { transform: translateY(0) scale(.8); opacity: .65; }
    50% { transform: translateY(-12px) scale(1.2); opacity: 1; }
}

/* SECTION */

.galaxy-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.galaxy-section-heading h3 {
    margin: 0 0 6px;
    font-size: 21px;
    font-weight: 900;
    color: #44316F;
}

.galaxy-section-heading p {
    margin: 0;
    font-size: 12px;
    color: #8C86A5;
}

.galaxy-current {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border-radius: 30px;
    background: linear-gradient(120deg, #F0E9FF, #E6F7FF);
    border: 1px solid rgba(167,139,250,.2);
    color: #7957E8;
    font-size: 10px;
    font-weight: 900;
    box-shadow: 0 5px 15px rgba(121,87,232,.06);
}

.galaxy-current span {
    font-size: 14px;
    animation: sparkFloat 3s infinite;
}

/* CARDS */

.galaxy-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
    perspective: 1200px;
}

.galaxy-card {
    position: relative;
    overflow: hidden;
    padding: 25px;
    margin-bottom: 22px;
    border-radius: 23px;

    background: linear-gradient(145deg, rgba(255,255,255,.97), rgba(248,246,255,.95));
    border: 1px solid rgba(167,139,250,.2);

    box-shadow:
        0 12px 35px rgba(116,87,200,.08),
        inset 0 1px 0 white;

    transform-style: preserve-3d;
    animation: cardFloat 6s ease-in-out infinite;
    transition: .4s cubic-bezier(.2,.8,.2,1);
}

.galaxy-card:nth-child(2) {
    animation-delay: -3s;
}

@keyframes cardFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.galaxy-card:hover {
    transform: translateY(-9px) rotateX(2deg) rotateY(-1deg);
    border-color: rgba(121,87,232,.4);
    box-shadow:
        0 25px 50px rgba(116,87,200,.15),
        0 0 30px rgba(103,174,245,.12),
        inset 0 1px 0 white;
}

.galaxy-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #9272F5, #69B6F8, #7CE0F1, #D7B3FC);
    background-size: 200% 100%;
    animation: gradientFlow 5s linear infinite;
}

@keyframes gradientFlow {
    from { background-position: 0 0; }
    to { background-position: 200% 0; }
}

.galaxy-card::after {
    content: "";
    position: absolute;
    width: 170px;
    height: 170px;
    right: -90px;
    top: -90px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(167,139,250,.16), transparent 70%);
    pointer-events: none;
    transition: .4s ease;
}

.galaxy-card:hover::after {
    transform: scale(1.8);
}

.galaxy-card-header {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 24px;
    transform: translateZ(20px);
}

.galaxy-card-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;

    background: linear-gradient(135deg, #9275F1, #6C89F0);
    box-shadow: 0 8px 20px rgba(121,87,232,.22);

    transform: translateZ(20px);
    transition: .4s ease;
}

.galaxy-card:hover .galaxy-card-icon {
    transform: translateZ(35px) rotate(-8deg) scale(1.1);
    box-shadow: 0 12px 25px rgba(121,87,232,.3);
}

.galaxy-card-icon.blue {
    background: linear-gradient(135deg, #7DD3FC, #5B9EF4);
    box-shadow: 0 8px 20px rgba(103,174,245,.25);
}

.galaxy-card-icon.pink {
    background: linear-gradient(135deg, #D8B4FE, #A78BFA);
}

.galaxy-card-header h4 {
    margin: 0 0 5px;
    color: #46346F;
    font-size: 15px;
    font-weight: 900;
}

.galaxy-card-header p {
    margin: 0;
    color: #9690AC;
    font-size: 11px;
}

.galaxy-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    position: relative;
    z-index: 2;
    transform-style: preserve-3d;
}

.galaxy-info {
    padding: 15px;
    min-width: 0;
    border-radius: 14px;
    background: linear-gradient(135deg, #FFFFFF, #F5F2FF);
    border: 1px solid rgba(167,139,250,.12);
    transition: .35s ease;
    transform: translateZ(10px);
}

.galaxy-info:hover {
    transform: translateZ(20px) translateY(-3px);
    border-color: rgba(121,87,232,.3);
    background: white;
    box-shadow: 0 8px 20px rgba(121,87,232,.09);
}

.galaxy-info-label {
    display: block;
    margin-bottom: 8px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
    color: #9891AE;
    text-transform: uppercase;
}

.galaxy-info-value {
    display: block;
    font-size: 13px;
    font-weight: 850;
    color: #3D3165;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.galaxy-info-value.weight {
    font-size: 18px;
    background: linear-gradient(90deg, #7957E8, #48A9DF);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.galaxy-info-value.code {
    color: #499BE5;
}

.galaxy-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 30px;
    color: #7957E8;
    font-size: 11px;
    font-weight: 900;
    background: linear-gradient(120deg, #EEE7FF, #E4F7FF);
    border: 1px solid #E0D7FC;
}

.galaxy-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #9B75F3;
    box-shadow: 0 0 8px #9B75F3;
    animation: pulseDot 2s infinite;
}

/* NOTE */

.galaxy-note-card {
    position: relative;
    overflow: hidden;
    padding: 25px;
    border-radius: 23px;
    margin-bottom: 25px;

    background:
        radial-gradient(circle at 100% 0%, rgba(169,148,255,.15), transparent 35%),
        linear-gradient(135deg, #FFFFFF, #F7F5FF 55%, #F1FAFF);

    border: 1px solid rgba(167,139,250,.22);
    box-shadow: 0 12px 35px rgba(116,87,200,.07);
    transition: .4s ease;
}

.galaxy-note-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(116,87,200,.12);
}

.galaxy-note-content {
    position: relative;
    padding: 20px;
    border-radius: 15px;

    color: #645A83;
    font-size: 13px;
    line-height: 1.9;
    overflow-wrap: anywhere;

    background: rgba(255,255,255,.8);
    border: 1px solid rgba(167,139,250,.16);
    box-shadow: inset 0 1px 0 white;
}

.galaxy-note-content::after {
    content: "✦";
    position: absolute;
    right: 17px;
    top: 10px;
    color: #A78BFA;
    font-size: 20px;
    animation: sparkFloat 3s infinite;
}

/* FOOTER */

.galaxy-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding: 17px 20px;
    border-radius: 15px;
    background: linear-gradient(110deg, rgba(167,139,250,.09), rgba(103,216,245,.1));
    border: 1px solid rgba(167,139,250,.15);
    color: #9189AC;
    font-size: 10px;
}

.galaxy-footer span {
    display: flex;
    align-items: center;
    gap: 8px;
}

.galaxy-footer-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #6CE6C0;
    box-shadow: 0 0 10px #6CE6C0;
    animation: pulseDot 2s infinite;
}

/* RESPONSIVE */

@media(max-width:850px) {
    .galaxy-hero {
        padding: 30px;
    }

    .galaxy-visual {
        width: 200px;
        height: 200px;
    }

    .galaxy-planet {
        width: 100px;
        height: 100px;
    }

    .galaxy-ring {
        width: 180px;
        height: 65px;
    }

    .galaxy-ring.ring-two {
        width: 170px;
        height: 70px;
    }

    .galaxy-ring.ring-three {
        width: 145px;
        height: 55px;
    }
}

@media(max-width:650px) {
    .galaxy-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .galaxy-hero-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .galaxy-visual {
        align-self: center;
        margin-top: 10px;
    }

    .galaxy-hero {
        padding: 25px;
        border-radius: 22px;
    }

    .galaxy-hero h2 {
        font-size: 30px;
    }

    .galaxy-card {
        padding: 22px;
    }
}

@media(max-width:420px) {
    .galaxy-heading {
        align-items: flex-start;
    }

    .galaxy-heading h1 {
        font-size: 26px;
    }

    .galaxy-info-grid {
        grid-template-columns: 1fr;
    }

    .galaxy-info {
        padding: 14px 16px;
    }

    .galaxy-hero p {
        font-size: 12px;
    }

    .galaxy-hero-badge {
        font-size: 9px;
    }

    .galaxy-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Accessibility */

@media(prefers-reduced-motion: reduce) {
    .detail-galaxy *,
    .detail-galaxy *::before,
    .detail-galaxy *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>

<div class="detail-galaxy">

    {{-- PAGE HEADING --}}
    <div class="galaxy-heading">
        <div>
            <h1>Detail Pemilahan </h1>
            <p>Informasi lengkap aktivitas pemilahan sampah dalam sistem SIPEKA.</p>
        </div>

        <a href="{{ route('petugas.pemilahan.index') }}" class="galaxy-back">
             Kembali ke Pemilahan
        </a>
    </div>

    {{-- GALAXY HERO --}}
    <section class="galaxy-hero">

        <div class="galaxy-stars"></div>

        <div class="galaxy-hero-content">

            <div class="galaxy-hero-text">

                <div class="galaxy-tag">
                    <span class="galaxy-tag-dot"></span>
                    SIPEKA - WASTE SORTING SYSTEM
                </div>

                <h2>Detail Pemilahan,<br>Selamatkan Bumi! </h2>

                <p>
                    Setiap sampah yang dipilah adalah langkah kecil menuju lingkungan
                    yang lebih sehat. Pantau informasi aktivitas pemilahanmu dalam
                    satu ruang kerja yang lebih nyaman dan futuristik.
                </p>

                <div class="galaxy-hero-badge">
                    <span></span>
                    PETUGAS SIPEKA - DETAIL AKTIVITAS
                </div>

            </div>

            <div class="galaxy-visual">

                <div class="galaxy-ring"></div>
                <div class="galaxy-ring ring-two"></div>
                <div class="galaxy-ring ring-three"></div>

                <div class="galaxy-planet">
                    <span>♻️</span>
                </div>

                <div class="galaxy-spark one">✦</div>
                <div class="galaxy-spark two">✧</div>

            </div>

        </div>

    </section>

    {{-- SECTION TITLE --}}
    <div class="galaxy-section-heading">
        <div>
            <h3>Informasi Aktivitas </h3>
            <p>Rincian pemilahan dan data sampah sumber.</p>
        </div>

        <div class="galaxy-current">
            <span></span>
            DATA AKTUAL
        </div>
    </div>

    {{-- DETAIL CARDS --}}
    <div class="galaxy-grid">

        {{-- INFORMASI PEMILAHAN --}}
        <section class="galaxy-card">

            <div class="galaxy-card-header">
                <div class="galaxy-card-icon">♻️</div>

                <div>
                    <h4>Informasi Pemilahan</h4>
                    <p>Data utama aktivitas pemilahan</p>
                </div>
            </div>

            <div class="galaxy-info-grid">

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Kode Pemilahan</span>
                    <strong class="galaxy-info-value">
                        {{ $wasteSorting->sorting_code }}
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Tanggal Pemilahan</span>
                    <strong class="galaxy-info-value">
                        {{ $wasteSorting->sorting_date?->format('d/m/Y') ?? '-' }}
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Jenis Sampah</span>
                    <strong class="galaxy-info-value">
                        {{ ucfirst($wasteSorting->waste_type ?? '-') }}
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Berat Hasil Pemilahan</span>
                    <strong class="galaxy-info-value weight">
                        {{ number_format((float) $wasteSorting->weight, 2, ',', '.') }} kg
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Status Aktivitas</span>
                    <strong class="galaxy-info-value">
                        <span class="galaxy-status">
                            {{ ucfirst($wasteSorting->status ?? '-') }}
                        </span>
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Petugas</span>
                    <strong class="galaxy-info-value">
                        {{ $wasteSorting->officer->name ?? '-' }}
                    </strong>
                </div>

            </div>

        </section>

        {{-- DATA SAMPAH SUMBER --}}
        <section class="galaxy-card">

            <div class="galaxy-card-header">
                <div class="galaxy-card-icon blue">📦</div>

                <div>
                    <h4>Data Sampah Sumber</h4>
                    <p>Informasi material sebelum pemilahan</p>
                </div>
            </div>

            <div class="galaxy-info-grid">

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Kode Sampah</span>
                    <strong class="galaxy-info-value code">
                        {{ $wasteSorting->wasteRecord->waste_code ?? '-' }}
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Nama Sampah</span>
                    <strong class="galaxy-info-value">
                        {{ $wasteSorting->wasteRecord->waste_name ?? '-' }}
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Berat Data Sumber</span>
                    <strong class="galaxy-info-value weight">
                        {{ number_format((float) ($wasteSorting->wasteRecord->weight ?? 0), 2, ',', '.') }} kg
                    </strong>
                </div>

                <div class="galaxy-info">
                    <span class="galaxy-info-label">Asal Sampah</span>
                    <strong class="galaxy-info-value">
                        {{ $wasteSorting->wasteRecord->source ?? '-' }}
                    </strong>
                </div>

            </div>

        </section>

    </div>

    {{-- KETERANGAN --}}
    <section class="galaxy-note-card">

        <div class="galaxy-card-header">
            <div class="galaxy-card-icon pink">✧ </div>

            <div>
                <h4>Keterangan Aktivitas</h4>
                <p>Catatan tambahan proses pemilahan sampah</p>
            </div>
        </div>

        <div class="galaxy-note-content">
            {{ $wasteSorting->description ?: 'Tidak ada keterangan tambahan.' }}
        </div>

    </section>

    {{-- FOOTER --}}
    <div class="galaxy-footer">
        <span>
            <i class="galaxy-footer-dot"></i>
            SIPEKA - Sistem Pengelolaan Sampah
        </span>

        <span>
            Galaxy Light 3D Interface
        </span>
    </div>

</div>

@endsection
