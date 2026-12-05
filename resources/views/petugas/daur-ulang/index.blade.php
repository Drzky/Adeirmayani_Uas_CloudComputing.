
@extends('layouts.app')

@section('title', 'Daur Ulang')

@section('content')
<style>
/* =========================================================
   SIPEKA • CUTE GALAXY FANTASY 3D
   Light pastel galaxy | Aurora | Floating planets | Sparkles
========================================================= */

.recycle-page {
    --lavender: #BBA2FF;
    --purple: #9270F8;
    --deep-purple: #7152D6;
    --baby-blue: #B8E8FF;
    --cyan: #83E8F5;
    --pink: #FFC3E8;
    --mint: #BDF7DE;
    --cream: #FFF9FF;
    --ink: #4C416C;
    --muted: #9289AD;

    position: relative;
    isolation: isolate;
    padding: 15px 5px 40px;
    color: var(--ink);
    overflow: hidden;
    border-radius: 28px;
    background:
        radial-gradient(ellipse at 5% 5%, rgba(255,190,235,.45), transparent 28%),
        radial-gradient(ellipse at 95% 12%, rgba(164,215,255,.48), transparent 30%),
        radial-gradient(ellipse at 50% 65%, rgba(208,185,255,.32), transparent 38%),
        radial-gradient(ellipse at 10% 100%, rgba(174,255,225,.35), transparent 30%),
        linear-gradient(145deg,#FFF9FF,#F6F2FF 48%,#F0FAFF);
}

.recycle-page *,
.recycle-page *::before,
.recycle-page *::after {
    box-sizing: border-box;
}

.recycle-page a {
    text-decoration: none;
}

/* BACKGROUND GALAXY DECOR */

.recycle-universe {
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    overflow: hidden;
}

.recycle-star {
    position: absolute;
    color: #BBA2FF;
    animation: recycleTwinkle 3s ease-in-out infinite;
    opacity: .65;
}

.recycle-star:nth-child(1) {
    top: 5%;
    left: 5%;
    font-size: 22px;
}

.recycle-star:nth-child(2) {
    top: 25%;
    right: 4%;
    font-size: 30px;
    animation-delay: 1s;
}

.recycle-star:nth-child(3) {
    top: 52%;
    left: 2%;
    font-size: 18px;
    animation-delay: .5s;
}

.recycle-star:nth-child(4) {
    bottom: 10%;
    right: 8%;
    font-size: 25px;
    animation-delay: 1.5s;
}

.recycle-star:nth-child(5) {
    bottom: 35%;
    left: 7%;
    font-size: 13px;
    animation-delay: 2s;
}

/* HERO */

.recycle-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    padding: 35px 38px;
    margin-bottom: 30px;
    border-radius: 32px;
    color: white;
    background:
        radial-gradient(circle at 85% 15%,rgba(255,255,255,.48),transparent 18%),
        linear-gradient(120deg,#B59AFF 0%,#9C8BFF 28%,#8ACFFF 62%,#FFB8E5 100%);
    background-size: 200% 200%;
    box-shadow:
        0 12px 0 rgba(160,135,224,.13),
        0 25px 50px rgba(143,118,210,.2),
        inset 0 2px 0 rgba(255,255,255,.7);
    animation: recycleAurora 12s ease infinite,
               recycleHeroFloat 6s ease-in-out infinite;
}

.recycle-hero::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    right: -60px;
    top: -170px;
    border-radius: 50%;
    border: 35px solid rgba(255,255,255,.24);
    box-shadow:
        0 0 0 18px rgba(255,255,255,.09),
        0 0 0 45px rgba(255,255,255,.05);
    animation: recycleOrbit 28s linear infinite;
}

.recycle-hero::after {
    content: "✦  ✧  ⋆  ✨";
    position: absolute;
    right: 8%;
    bottom: 10%;
    color: rgba(255,255,255,.8);
    font-size: 24px;
    letter-spacing: 12px;
    animation: recycleSparkle 4s ease-in-out infinite;
}

.recycle-hero-content {
    position: relative;
    z-index: 3;
    max-width: 650px;
}

.recycle-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    margin-bottom: 16px;
    border-radius: 30px;
    background: rgba(255,255,255,.24);
    border: 1px solid rgba(255,255,255,.45);
    backdrop-filter: blur(10px);
    color: white;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.4);
}

.recycle-eyebrow span {
    animation: recycleTwinkle 2s infinite;
}

.recycle-hero h1 {
    color: white;
    font-size: clamp(27px,3.5vw,40px);
    font-weight: 950;
    letter-spacing: -1.3px;
    margin: 0 0 12px;
    text-shadow: 0 5px 18px rgba(103,75,170,.2);
}

.recycle-hero p {
    color: rgba(255,255,255,.94);
    font-size: 14px;
    line-height: 1.9;
    margin: 0;
    max-width: 530px;
}

.recycle-hero-art {
    position: relative;
    z-index: 2;
    flex-shrink: 0;
    width: 155px;
    height: 155px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255,255,255,.22);
    border: 1px solid rgba(255,255,255,.6);
    box-shadow:
        0 0 0 12px rgba(255,255,255,.08),
        0 0 0 26px rgba(255,255,255,.05),
        inset 0 2px 10px rgba(255,255,255,.35);
    backdrop-filter: blur(10px);
    animation: recyclePlanetFloat 5s ease-in-out infinite;
}

.recycle-planet {
    font-size: 76px;
    filter: drop-shadow(0 10px 15px rgba(98,70,160,.22));
    animation: recyclePlanetSpin 12s ease-in-out infinite;
}

.recycle-orbit-ring {
    position: absolute;
    width: 205px;
    height: 75px;
    border: 3px solid rgba(255,255,255,.8);
    border-radius: 50%;
    transform: rotate(-25deg);
    box-shadow: 0 0 14px rgba(255,255,255,.3);
}

.recycle-orbit-ring::after {
    content: "✦";
    position: absolute;
    right: 8px;
    top: 3px;
    font-size: 20px;
    color: white;
}

.recycle-hero-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 21px;
    margin-top: 22px;
    border-radius: 16px;
    color: #7658D5;
    font-weight: 900;
    font-size: 13px;
    background: linear-gradient(135deg,#FFFFFF,#F5EDFF);
    border: 1px solid rgba(255,255,255,.9);
    box-shadow:
        0 6px 0 rgba(99,74,168,.12),
        0 12px 25px rgba(100,75,170,.16),
        inset 0 2px 0 white;
    transition: all .35s cubic-bezier(.2,.8,.2,1);
}

.recycle-hero-btn:hover {
    color: #6244C5;
    transform: translateY(-5px) scale(1.04);
    box-shadow: 0 10px 0 rgba(99,74,168,.1),0 18px 30px rgba(100,75,170,.2);
}

/* SECTION LABEL */

.recycle-section-label {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 18px 5px;
    color: #8273AC;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.recycle-section-label span {
    color: #B29AFF;
    font-size: 19px;
}

/* STAT CARDS */

.recycle-stats {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.recycle-stat {
    position: relative;
    overflow: hidden;
    min-height: 160px;
    padding: 25px;
    border-radius: 27px;
    border: 1px solid rgba(255,255,255,.95);
    background: linear-gradient(145deg,#FFFFFF,#F0E8FF);
    box-shadow:
        0 8px 0 rgba(143,125,205,.1),
        0 18px 35px rgba(107,89,166,.11),
        inset 0 2px 0 rgba(255,255,255,.95);
    transform-style: preserve-3d;
    transition: transform .4s,box-shadow .4s;
    animation: recycleCardEntrance .8s both;
}

.recycle-stat:nth-child(2) {
    background: linear-gradient(145deg,#FFFFFF,#E5F8FF 65%,#C9EEFF);
    animation-delay: .12s;
}

.recycle-stat:nth-child(3) {
    background: linear-gradient(145deg,#FFFFFF,#FDEBFA 65%,#FFD5ED);
    animation-delay: .24s;
}

.recycle-stat::before {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    top: -75px;
    right: -60px;
    border-radius: 50%;
    background: radial-gradient(circle,rgba(255,255,255,.95),transparent 70%);
}

.recycle-stat::after {
    content: "✧";
    position: absolute;
    right: 20px;
    bottom: 10px;
    font-size: 35px;
    color: rgba(168,145,231,.22);
    animation: recycleTwinkle 4s infinite;
}

.recycle-stat:hover {
    transform: translateY(-10px) rotateX(5deg) rotateY(-4deg) scale(1.035);
    box-shadow:
        0 13px 0 rgba(143,125,205,.12),
        0 30px 50px rgba(107,89,166,.19),
        0 0 30px rgba(174,155,255,.2);
}

.recycle-stat-top {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.recycle-stat-label {
    color: #8E83AC;
    font-size: 12px;
    font-weight: 800;
}

.recycle-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    border-radius: 15px;
    background: rgba(255,255,255,.75);
    border: 1px solid white;
    box-shadow: 0 5px 12px rgba(124,105,190,.1);
    font-size: 22px;
}

.recycle-stat h2 {
    position: relative;
    z-index: 2;
    margin: 18px 0 0;
    font-size: clamp(22px,2.4vw,31px);
    font-weight: 950;
    color: #57467E;
    letter-spacing: -.8px;
    text-shadow: 0 2px 0 rgba(255,255,255,.75);
    overflow-wrap: anywhere;
}

.recycle-stat-footer {
    position: relative;
    z-index: 2;
    color: #A59ABF;
    font-size: 11px;
    font-weight: 700;
    margin-top: 7px;
}

/* TABLE PANEL */

.recycle-panel {
    position: relative;
    overflow: hidden;
    padding: 28px;
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,.95);
    background:
        radial-gradient(circle at 100% 0%,rgba(195,226,255,.25),transparent 25%),
        linear-gradient(145deg,#FFFFFF,#F8F4FF 60%,#F0FAFF);
    box-shadow:
        0 9px 0 rgba(143,125,205,.1),
        0 22px 45px rgba(107,89,166,.12),
        inset 0 2px 0 white;
    animation: recyclePanelEntrance .8s both;
}

.recycle-panel::before {
    content: "✧";
    position: absolute;
    top: 10px;
    right: 25px;
    font-size: 55px;
    color: rgba(179,155,240,.13);
    animation: recycleTwinkle 5s infinite;
}

.recycle-panel-header {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 23px;
    flex-wrap: wrap;
}

.recycle-panel-title {
    display: flex;
    align-items: center;
    gap: 13px;
}

.recycle-panel-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    background: linear-gradient(135deg,#E8DBFF,#D5F4FF);
    box-shadow: 0 5px 12px rgba(143,125,205,.12);
    font-size: 24px;
}

.recycle-panel h3 {
    color: #57467E;
    font-size: 20px;
    font-weight: 950;
    margin: 0 0 5px;
    letter-spacing: -.5px;
}

.recycle-panel-subtitle {
    color: #A097B9;
    font-size: 11px;
    font-weight: 700;
    margin: 0;
}

.recycle-total-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 14px;
    border-radius: 30px;
    color: #8068C5;
    background: linear-gradient(135deg,#F1E9FF,#E5F7FF);
    border: 1px solid white;
    box-shadow: 0 4px 12px rgba(143,125,205,.1);
    font-size: 11px;
    font-weight: 900;
}

/* TABLE */

.recycle-table-wrap {
    position: relative;
    z-index: 1;
    width: 100%;
    overflow-x: auto;
    border-radius: 20px;
    border: 1px solid #EEE8FA;
    box-shadow: 0 6px 18px rgba(110,90,160,.05);
}

.recycle-table {
    width: 100%;
    min-width: 760px;
    border-collapse: separate;
    border-spacing: 0;
}

.recycle-table th {
    padding: 17px 15px;
    color: white;
    background: linear-gradient(105deg,#B19AFF,#A18AFF 35%,#91D9F5 75%,#F4BDE4);
    text-align: left;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .8px;
    font-weight: 950;
    white-space: nowrap;
}

.recycle-table td {
    padding: 17px 15px;
    color: #76698F;
    font-size: 12px;
    font-weight: 600;
    background: rgba(255,255,255,.85);
    border-bottom: 1px solid #F0EAF9;
    transition: background .3s;
}

.recycle-table tbody tr {
    transition: transform .25s;
}

.recycle-table tbody tr:hover td {
    background: linear-gradient(100deg,#F5EDFF,#EAF8FF,#FFF0FA);
}

.recycle-table tbody tr:last-child td {
    border-bottom: none;
}

.recycle-code {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #8B6EE0;
    font-weight: 950;
}

.recycle-code::before {
    content: "✦";
    color: #C4A9FF;
    font-size: 12px;
}

.recycle-material {
    color: #5E4D83;
    font-weight: 900;
}

.recycle-weight {
    color: #7665AD;
    font-weight: 900;
    white-space: nowrap;
}

.recycle-output {
    color: #6B5A95;
    font-weight: 800;
}

.recycle-output small {
    display: inline-block;
    margin-top: 5px;
    color: #A39ABC;
    font-size: 10px;
    font-weight: 700;
}

/* STATUS */

.recycle-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 950;
    white-space: nowrap;
    border: 1px solid rgba(255,255,255,.9);
    box-shadow: 0 4px 8px rgba(90,75,130,.06);
}

.recycle-badge::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 7px currentColor;
}

.recycle-menunggu {
    color: #B17A28;
    background: linear-gradient(135deg,#FFF5D8,#FFE7B3);
}

.recycle-diproses {
    color: #7956C8;
    background: linear-gradient(135deg,#EEE5FF,#D9CCFF);
}

.recycle-selesai {
    color: #238A72;
    background: linear-gradient(135deg,#DFFBF0,#BDF3DD);
}

/* DETAIL BUTTON */

.recycle-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 15px;
    border-radius: 13px;
    color: white;
    font-size: 11px;
    font-weight: 950;
    background: linear-gradient(135deg,#A18AFF,#86CFF3,#EFAFE0);
    box-shadow:
        0 5px 0 rgba(143,125,205,.12),
        0 9px 17px rgba(143,125,205,.15);
    transition: all .3s;
    white-space: nowrap;
}

.recycle-detail:hover {
    color: white;
    transform: translateY(-4px) scale(1.04);
    box-shadow: 0 8px 0 rgba(143,125,205,.1),0 15px 24px rgba(143,125,205,.2);
}

.recycle-detail span {
    transition: transform .3s;
}

.recycle-detail:hover span {
    transform: translateX(3px);
}

/* EMPTY STATE */

.recycle-empty {
    padding: 55px 20px !important;
    text-align: center;
    background: linear-gradient(135deg,#FBF7FF,#F0FAFF) !important;
}

.recycle-empty-art {
    font-size: 48px;
    margin-bottom: 12px;
    animation: recyclePlanetFloat 4s ease-in-out infinite;
}

.recycle-empty strong {
    display: block;
    color: #8A75BC;
    font-size: 15px;
    font-weight: 950;
    margin-bottom: 7px;
}

.recycle-empty span {
    color: #A69BBD;
    font-size: 11px;
    font-weight: 600;
}

/* FOOTER DECOR */

.recycle-footer-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    margin-top: 23px;
    color: #A69BBD;
    font-size: 11px;
    font-weight: 700;
    text-align: center;
}

.recycle-footer-note span {
    color: #B9A1F7;
    animation: recycleTwinkle 3s infinite;
}

/* ANIMATIONS */

@keyframes recycleAurora {
    0%,100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

@keyframes recycleHeroFloat {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
}

@keyframes recycleOrbit {
    to { transform: rotate(360deg); }
}

@keyframes recycleSparkle {
    0%,100% { opacity: .45; transform: translateY(0) scale(.95); }
    50% { opacity: 1; transform: translateY(-7px) scale(1.1); }
}

@keyframes recycleTwinkle {
    0%,100% { opacity: .45; transform: scale(.9) rotate(0); }
    50% { opacity: 1; transform: scale(1.15) rotate(12deg); }
}

@keyframes recyclePlanetFloat {
    0%,100% { transform: translateY(0) rotate(-3deg); }
    50% { transform: translateY(-9px) rotate(4deg); }
}

@keyframes recyclePlanetSpin {
    0%,100% { transform: rotate(-8deg) scale(1); }
    50% { transform: rotate(8deg) scale(1.07); }
}

@keyframes recycleCardEntrance {
    from { opacity: 0; transform: translateY(30px) scale(.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes recyclePanelEntrance {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}

/* RESPONSIVE */

@media(max-width:900px) {
    .recycle-hero {
        padding: 30px;
    }

    .recycle-hero-art {
        width: 125px;
        height: 125px;
    }

    .recycle-planet {
        font-size: 60px;
    }

    .recycle-stats {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .recycle-stat:last-child {
        grid-column: 1 / -1;
    }
}

@media(max-width:600px) {
    .recycle-page {
        padding: 8px 0 25px;
        border-radius: 20px;
    }

    .recycle-hero {
        flex-direction: column;
        align-items: flex-start;
        padding: 25px 23px;
        border-radius: 25px;
        gap: 30px;
    }

    .recycle-hero h1 {
        font-size: 27px;
    }

    .recycle-hero p {
        font-size: 12px;
    }

    .recycle-hero-art {
        align-self: center;
        width: 115px;
        height: 115px;
        margin: 5px 0 10px;
    }

    .recycle-planet {
        font-size: 56px;
    }

    .recycle-orbit-ring {
        width: 160px;
        height: 60px;
    }

    .recycle-hero-btn {
        width: 100%;
    }

    .recycle-stats {
        gap: 12px;
    }

    .recycle-stat {
        padding: 18px;
        min-height: 145px;
        border-radius: 21px;
    }

    .recycle-stat-label {
        font-size: 10px;
    }

    .recycle-stat-icon {
        width: 35px;
        height: 35px;
        font-size: 18px;
        border-radius: 12px;
    }

    .recycle-stat h2 {
        font-size: 21px;
        margin-top: 15px;
    }

    .recycle-stat-footer {
        font-size: 9px;
    }

    .recycle-panel {
        padding: 18px 14px;
        border-radius: 23px;
    }

    .recycle-panel h3 {
        font-size: 16px;
    }

    .recycle-panel-icon {
        width: 40px;
        height: 40px;
        font-size: 20px;
    }

    .recycle-panel-subtitle {
        font-size: 10px;
    }

    .recycle-total-pill {
        font-size: 10px;
    }

    .recycle-table th,
    .recycle-table td {
        padding: 14px 12px;
    }

    .recycle-section-label {
        font-size: 10px;
    }
}

@media(prefers-reduced-motion:reduce) {
    .recycle-page *,
    .recycle-page *::before,
    .recycle-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="recycle-page">

    {{-- GALAXY BACKGROUND --}}
    <div class="recycle-universe" aria-hidden="true">
        <span class="recycle-star">✦</span>
        <span class="recycle-star">✧</span>
        <span class="recycle-star">⋆</span>
        <span class="recycle-star">✨</span>
        <span class="recycle-star">✦</span>
    </div>

    {{-- HERO --}}
    <div class="recycle-hero">

        <div class="recycle-hero-content">

            <div class="recycle-eyebrow">
                
                SIPEKA - ECO 
            </div>

            <h1>Daur Ulang ♻️</h1>

            <p>
                Setiap sampah punya kesempatan untuk menjadi sesuatu yang baru.
                Catat aktivitas daur ulang dan ubah langkah kecil menjadi
                perubahan besar untuk bumi kita.
            </p>

            <a href="{{ route('petugas.daur-ulang.create') }}"
               class="recycle-hero-btn">
                
                Tambah Aktivitas Daur Ulang
                
            </a>

        </div>

        <div class="recycle-hero-art" aria-hidden="true">
            <div class="recycle-orbit-ring"></div>
            <div class="recycle-planet">🌎</div>
        </div>

    </div>

    {{-- STATISTICS --}}
    <div class="recycle-section-label">
        <span>✧</span>
        Ringkasan Aktivitas Galaxy
    </div>

    <div class="recycle-stats">

        <div class="recycle-stat">

            <div class="recycle-stat-top">
                <span class="recycle-stat-label">Total Aktivitas</span>
                <div class="recycle-stat-icon">♻️</div>
            </div>

            <h2>{{ $recyclings->count() }}</h2>

            <div class="recycle-stat-footer">
                ✨ Aktivitas daur ulang tercatat
            </div>

        </div>

        <div class="recycle-stat">

            <div class="recycle-stat-top">
                <span class="recycle-stat-label">Total Berat Masuk</span>
                <div class="recycle-stat-icon">📦</div>
            </div>

            <h2>{{ number_format((float) $recyclings->sum('input_weight'), 2, ',', '.') }} kg</h2>

            <div class="recycle-stat-footer">
                 Material yang berhasil dikumpulkan
            </div>

        </div>

        <div class="recycle-stat">

            <div class="recycle-stat-top">
                <span class="recycle-stat-label">Total Hasil Daur Ulang</span>
                <div class="recycle-stat-icon">🌱</div>
            </div>

            <h2>{{ number_format((float) $recyclings->sum('output_weight'), 2, ',', '.') }} kg</h2>

            <div class="recycle-stat-footer">
                Hasil pengolahan menjadi material baru
            </div>

        </div>

    </div>

    {{-- HISTORY PANEL --}}
    <div class="recycle-panel">

        <div class="recycle-panel-header">

            <div class="recycle-panel-title">

                <div class="recycle-panel-icon">
                    🌌
                </div>

                <div>
                    <h3>Riwayat Daur Ulang Saya</h3>
                    <p class="recycle-panel-subtitle">
                        Jelajahi aktivitas daur ulang yang sudah tercatat ✨
                    </p>
                </div>

            </div>

            <div class="recycle-total-pill">
                ✦ {{ $recyclings->count() }} Aktivitas
            </div>

        </div>

        <div class="recycle-table-wrap">

            <table class="recycle-table">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Material</th>
                        <th>Berat Masuk</th>
                        <th>Hasil</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recyclings as $recycling)

                        <tr>

                            <td>
                                <span class="recycle-code">
                                    {{ $recycling->recycling_code }}
                                </span>
                            </td>

                            <td>
                                {{ $recycling->recycling_date?->format('d/m/Y') }}
                            </td>

                            <td>
                                <span class="recycle-material">
                                    {{ $recycling->material_name }}
                                </span>
                            </td>

                            <td>
                                <span class="recycle-weight">
                                    {{ number_format((float) $recycling->input_weight, 2, ',', '.') }} kg
                                </span>
                            </td>

                            <td>
                                <span class="recycle-output">
                                    {{ $recycling->output_name }}
                                </span>

                                <br>

                                <small>
                                    {{ number_format((float) $recycling->output_weight, 2, ',', '.') }} kg
                                </small>
                            </td>

                            <td>
                                <span class="recycle-badge recycle-{{ $recycling->status }}">
                                    {{ ucfirst($recycling->status) }}
                                </span>
                            </td>

                            <td>
                                <a class="recycle-detail"
                                   href="{{ route('petugas.daur-ulang.show', $recycling) }}">
                                    Lihat
                                    <span>➜</span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="recycle-empty">

                                <div class="recycle-empty-art">
                                    
                                </div>

                                <strong>Belum ada aktivitas !</strong>

                                <span>
                                    Aktivitas daur ulang yang kamu catat akan muncul di sini.
                                </span>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    

</div>
@endsection
