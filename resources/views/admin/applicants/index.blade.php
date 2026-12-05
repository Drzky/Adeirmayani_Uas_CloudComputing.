@extends('layouts.app')

@section('title', 'Verifikasi Petugas')
@section('page-title', 'Verifikasi Pendaftaran Petugas')

@section('content')

<style>
/* =========================================================
   SIPEKA CUTE GALAXY DREAMLAND
   LIGHTWEIGHT CSS ANIMATION — NO HEAVY 3D LIBRARY
========================================================= */

.applicant-page {
    --galaxy-ink: #55466F;
    --galaxy-muted: #9888B2;
    --galaxy-purple: #9D85E8;
    --galaxy-blue: #86CFFF;
    --galaxy-pink: #F7AEDD;
    --galaxy-peach: #FFD2B4;
    --galaxy-mint: #A8EBD5;

    position: relative;
    isolation: isolate;
    display: grid;
    gap: 25px;
    padding: 10px;
    color: var(--galaxy-ink);
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;

    background:
        radial-gradient(ellipse at 0% 5%, rgba(255,201,232,.30), transparent 30%),
        radial-gradient(ellipse at 100% 10%, rgba(174,229,255,.35), transparent 32%),
        radial-gradient(ellipse at 80% 70%, rgba(216,200,255,.25), transparent 30%),
        linear-gradient(145deg,#FFF9FF,#F6F8FF 50%,#FFF8FC);

    border-radius: 28px;
}

.applicant-page * {
    box-sizing: border-box;
}

/* AMBIENT STAR FIELD */

.galaxy-stars {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
    z-index: -1;
}

.galaxy-stars::before {
    content: "✦     ·      ✧        ·      ✦       ✧      ·";
    position: absolute;
    top: 15px;
    left: 3%;
    width: 100%;
    font-size: 17px;
    letter-spacing: 20px;
    color: #BBA8EA;
    opacity: .45;
    white-space: nowrap;
    animation: starPulse 5s ease-in-out infinite alternate;
}

.galaxy-stars::after {
    content: "✧     ✦        ·      ✧      ·       ✦";
    position: absolute;
    bottom: 35px;
    left: 5%;
    width: 100%;
    font-size: 15px;
    letter-spacing: 25px;
    color: #E7A8D3;
    opacity: .35;
    animation: starPulse 6s ease-in-out infinite alternate-reverse;
}

/* FLOATING DECORATIVE PLANETS */

.galaxy-planet {
    position: absolute;
    pointer-events: none;
    z-index: -1;
    border-radius: 50%;
    will-change: transform;
}

.planet-one {
    width: 72px;
    height: 72px;
    right: 5%;
    top: 90px;
    background:
        radial-gradient(circle at 30% 25%,#FFFFFF 0%,#E7DFFF 12%,transparent 30%),
        linear-gradient(145deg,#E3D7FF,#B9CFFF 60%,#F5C8E8);
    box-shadow:
        inset -9px -10px 18px rgba(143,116,201,.15),
        0 10px 25px rgba(183,158,227,.20);
    animation: planetFloat 7s ease-in-out infinite;
}

.planet-one::after {
    content: "";
    position: absolute;
    width: 110px;
    height: 28px;
    left: -19px;
    top: 23px;
    border: 5px solid rgba(255,205,232,.8);
    border-radius: 50%;
    transform: rotate(-24deg);
    box-shadow: 0 0 10px rgba(255,255,255,.6);
}

.planet-two {
    width: 32px;
    height: 32px;
    right: 20%;
    top: 220px;
    background: linear-gradient(145deg,#FFE7C9,#F7B9D9);
    box-shadow: 0 7px 18px rgba(225,166,198,.2);
    animation: planetFloat 5s ease-in-out infinite reverse;
}

.planet-three {
    width: 18px;
    height: 18px;
    left: 2%;
    top: 360px;
    background: linear-gradient(145deg,#BCEEFF,#D6C6FF);
    box-shadow: 0 0 18px rgba(179,211,255,.55);
    animation: planetFloat 6s ease-in-out infinite;
}

/* HERO */

.applicant-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;

    padding: 32px;
    min-height: 220px;

    border-radius: 28px;
    border: 1px solid rgba(255,255,255,.95);

    background:
        radial-gradient(circle at 75% 22%,rgba(255,255,255,.8) 0 2px,transparent 3px),
        radial-gradient(circle at 65% 65%,rgba(255,255,255,.8) 0 2px,transparent 3px),
        radial-gradient(circle at 92% 38%,rgba(255,255,255,.8) 0 1px,transparent 3px),
        linear-gradient(115deg,#C4EEFF 0%,#D4CBFF 40%,#FFD0EB 75%,#FFE2CC 100%);

    box-shadow:
        0 15px 38px rgba(183,160,223,.18),
        inset 0 1px 0 rgba(255,255,255,.95);

    animation: heroBreathe 7s ease-in-out infinite;
}

.applicant-hero::before {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    right: 65px;
    top: -115px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.7);
    box-shadow:
        0 0 0 18px rgba(255,255,255,.12),
        0 0 0 38px rgba(255,255,255,.09);
    animation: orbitRotate 32s linear infinite;
}

.applicant-hero::after {
    content: "🪐";
    position: absolute;
    right: 25px;
    bottom: -28px;
    font-size: 120px;
    opacity: .85;
    filter: drop-shadow(0 12px 20px rgba(153,129,206,.22));
    animation: planetFloat 6s ease-in-out infinite;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.hero-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;

    border-radius: 30px;
    border: 1px solid rgba(255,255,255,.75);
    background: rgba(255,255,255,.45);

    color: #7865A8;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.3px;

    box-shadow: 0 5px 15px rgba(163,142,215,.12);
}

.hero-chip span {
    animation: starPulse 2s ease-in-out infinite alternate;
}

.hero-content h1 {
    font: 700 30px 'Space Grotesk', sans-serif;
    color: #58476F;
    margin: 17px 0 10px;
    text-shadow: 0 2px 0 rgba(255,255,255,.5);
}

.hero-content p {
    max-width: 520px;
    font-size: 11px;
    line-height: 1.8;
    color: #76668F;
    margin: 0;
}

.hero-footnote {
    margin-top: 17px;
    font-size: 10px;
    color: #77658F;
}

.hero-orbit-card {
    position: relative;
    z-index: 2;
    min-width: 155px;
    padding: 20px;

    border-radius: 22px;
    border: 1px solid rgba(255,255,255,.8);
    background: rgba(255,255,255,.45);
    backdrop-filter: blur(12px);

    box-shadow:
        0 12px 28px rgba(160,140,206,.15),
        inset 0 1px 0 white;

    animation: planetFloat 5s ease-in-out infinite;
}

.hero-orbit-card small {
    display: block;
    color: #8373A2;
    font-size: 9px;
    margin-bottom: 8px;
}

.hero-orbit-card strong {
    display: block;
    color: #58476F;
    font: 700 30px 'Space Grotesk',sans-serif;
}

.hero-orbit-card span {
    display: block;
    color: #8373A2;
    font-size: 9px;
    margin-top: 6px;
}

/* PAGE HEADING */

.applicant-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
}

.applicant-heading h2 {
    font: 700 20px 'Space Grotesk', sans-serif;
    margin: 0 0 7px;
    color: #58476F;
}

.applicant-heading p {
    color: #9B8BB4;
    font-size: 11px;
    margin: 0;
    line-height: 1.7;
}

.heading-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(100deg,#E8DFFF,#FFE0F2);
    border: 1px solid #F3E7FF;
    color: #8268BB;
    padding: 10px 15px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .7px;
    box-shadow: 0 5px 14px rgba(183,159,222,.15);
}

/* STATISTICS */

.applicant-stats {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 16px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;

    padding: 21px;
    border-radius: 23px;
    border: 1px solid rgba(225,215,247,.9);

    background: rgba(255,255,255,.82);
    backdrop-filter: blur(12px);

    box-shadow:
        0 9px 25px rgba(174,156,218,.11),
        inset 0 1px 0 white;

    transition: transform .25s ease,box-shadow .25s ease;
}

.stat-card::after {
    content: "✧";
    position: absolute;
    right: 15px;
    bottom: 5px;
    font-size: 30px;
    color: #D8C7F5;
    opacity: .55;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 32px rgba(174,156,218,.19);
}

.stat-icon {
    width: 49px;
    height: 49px;
    border-radius: 17px;
    display: grid;
    place-items: center;
    font-size: 22px;
    flex-shrink: 0;
}

.stat-icon.purple {
    background: linear-gradient(135deg,#E6DCFF,#F6E3FF);
    color: #9278D1;
}

.stat-icon.orange {
    background: linear-gradient(135deg,#FFE8CF,#FFF2E3);
    color: #C99660;
}

.stat-info small {
    display: block;
    color: #9A8BB3;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 6px;
}

.stat-info strong {
    display: block;
    font: 700 25px 'Space Grotesk', sans-serif;
    color: #58476F;
}

/* ALERTS */

.alert-success,
.alert-error {
    position: relative;
    padding: 15px 18px;
    border-radius: 15px;
    font-size: 11px;
    box-shadow: 0 7px 18px rgba(160,140,190,.08);
    animation: alertAppear .35s ease both;
}

.alert-success {
    background: linear-gradient(100deg,#E0FFF3,#F0FFF9);
    color: #388F7B;
    border: 1px solid #C7F2E2;
}

.alert-error {
    background: linear-gradient(100deg,#FFF0F4,#FFF8FA);
    color: #C65E7B;
    border: 1px solid #F8D6E2;
}

/* TABLE CARD */

.applicant-table-card {
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,.88);
    border: 1px solid rgba(225,215,247,.9);
    border-radius: 24px;

    box-shadow:
        0 12px 30px rgba(174,156,218,.12),
        inset 0 1px 0 white;

    backdrop-filter: blur(12px);
}

.table-card-header {
    padding: 23px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;

    border-bottom: 1px solid #F0EAF7;
    background: linear-gradient(100deg,rgba(248,243,255,.85),rgba(255,244,250,.85));
}

.table-card-header h3 {
    font: 700 15px 'Space Grotesk',sans-serif;
    margin: 0 0 6px;
    color: #58476F;
}

.table-card-header p {
    font-size: 10px;
    color: #9B8BB4;
    margin: 0;
}

.table-total {
    background: linear-gradient(100deg,#E6DCFF,#FFE1F2);
    color: #8268BB;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 30px;
    padding: 9px 13px;
    font-size: 9px;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(183,159,222,.12);
}

/* TABLE */

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.applicant-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 850px;
}

.applicant-table thead th {
    background: linear-gradient(90deg,#F7F2FF,#FFF3FA);
    color: #9788B0;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .65px;
    text-align: left;
    padding: 16px 17px;
    white-space: nowrap;
    border-bottom: 1px solid #EEE8F5;
}

.applicant-table tbody td {
    padding: 16px 17px;
    font-size: 11px;
    color: #746687;
    border-bottom: 1px solid #F2EDF7;
    vertical-align: middle;
}

.applicant-table tbody tr {
    transition: background .18s ease;
}

.applicant-table tbody tr:hover {
    background: linear-gradient(90deg,#FCF9FF,#FFF8FC);
}

.applicant-table tbody tr:last-child td {
    border-bottom: none;
}

.row-number {
    color: #B0A2C3;
    font-size: 10px;
    font-weight: 800;
}

/* PROFILE */

.applicant-profile {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 175px;
}

.applicant-avatar {
    width: 39px;
    height: 39px;
    border-radius: 14px;

    background: linear-gradient(135deg,#DCD2FF,#FFD8EE);
    color: #8069BA;

    display: grid;
    place-items: center;

    font-size: 13px;
    font-weight: 800;
    flex-shrink: 0;

    box-shadow: 0 5px 12px rgba(183,159,222,.13);
}

.applicant-name {
    color: #58476F;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 4px;
}

.applicant-email {
    color: #A99BB9;
    font-size: 9px;
}

/* POSITION */

.position-label {
    display: inline-block;
    background: linear-gradient(100deg,#F1EBFF,#FDF0FA);
    border: 1px solid #F0E6FA;
    color: #8873B0;
    border-radius: 9px;
    padding: 7px 10px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

/* STATUS */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 11px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status-badge.pending {
    background: #FFF3DF;
    color: #C18C3F;
}

.status-badge.approved {
    background: #E2F9EF;
    color: #399A7F;
}

.status-badge.rejected {
    background: #FFF0F3;
    color: #C55D7A;
}

.date-label {
    color: #8E819F;
    font-size: 10px;
    white-space: nowrap;
}

/* BUTTON */

.action-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    padding: 10px 14px;
    border-radius: 11px;

    background: linear-gradient(100deg,#E8DEFF,#FFE0F2);
    border: 1px solid rgba(255,255,255,.8);

    color: #8268BB;
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;

    box-shadow: 0 5px 12px rgba(183,159,222,.13);

    transition: transform .2s ease,box-shadow .2s ease;
}

.action-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 18px rgba(183,159,222,.2);
    color: #7255B4;
}

.action-button span {
    transition: transform .2s ease;
}

.action-button:hover span {
    transform: translateX(3px);
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 55px 20px !important;
}

.empty-icon {
    width: 65px;
    height: 65px;
    border-radius: 21px;

    display: grid;
    place-items: center;

    background: linear-gradient(135deg,#E5DCFF,#FFE1F2);
    color: #8870C6;

    font-size: 27px;
    margin: 0 auto 15px;

    box-shadow: 0 9px 20px rgba(183,159,222,.15);

    animation: planetFloat 4s ease-in-out infinite;
}

.empty-state strong {
    display: block;
    color: #58476F;
    font-size: 12px;
    margin-bottom: 7px;
}

.empty-state span {
    color: #A99BB9;
    font-size: 10px;
}

/* PAGINATION */

.pagination-wrapper {
    padding: 18px 22px;
    border-top: 1px solid #F0EAF7;
    background: linear-gradient(100deg,#FCF9FF,#FFF9FC);
}

.pagination-wrapper nav {
    display: flex;
    justify-content: flex-end;
}

.pagination-wrapper nav > div:first-child {
    display: none;
}

.pagination-wrapper nav > div:last-child > span,
.pagination-wrapper nav > div:last-child > a {
    font-size: 11px;
}

.pagination-wrapper svg {
    width: 15px;
    height: 15px;
}

/* ANIMATION */

@keyframes starPulse {
    0% { opacity: .25; transform: translateY(0); }
    100% { opacity: .65; transform: translateY(-3px); }
}

@keyframes planetFloat {
    0%,100% { transform: translateY(0) rotate(-2deg); }
    50% { transform: translateY(-8px) rotate(3deg); }
}

@keyframes orbitRotate {
    to { transform: rotate(360deg); }
}

@keyframes heroBreathe {
    0%,100% { box-shadow: 0 15px 38px rgba(183,160,223,.18); }
    50% { box-shadow: 0 18px 43px rgba(183,160,223,.25); }
}

@keyframes alertAppear {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

/* RESPONSIVE */

@media(max-width: 900px) {
    .applicant-hero {
        flex-direction: column;
        align-items: flex-start;
    }

    .hero-orbit-card {
        min-width: 0;
        width: 100%;
    }
}

@media(max-width: 700px) {
    .applicant-heading h2 {
        font-size: 19px;
    }

    .applicant-stats {
        grid-template-columns: 1fr;
    }

    .stat-card {
        padding: 16px;
    }

    .table-card-header {
        padding: 17px;
    }

    .pagination-wrapper {
        padding: 15px;
    }

    .applicant-hero {
        padding: 24px;
    }

    .hero-content h1 {
        font-size: 24px;
    }

    .applicant-hero::after {
        font-size: 80px;
        right: 5px;
    }

    .planet-one {
        width: 45px;
        height: 45px;
    }

    .planet-one::after {
        width: 70px;
        height: 18px;
        left: -12px;
        top: 14px;
        border-width: 3px;
    }
}

/* REDUCE MOTION */

@media(prefers-reduced-motion: reduce) {
    .galaxy-stars::before,
    .galaxy-stars::after,
    .planet-one,
    .planet-two,
    .planet-three,
    .applicant-hero,
    .applicant-hero::before,
    .applicant-hero::after,
    .hero-orbit-card,
    .hero-chip span,
    .empty-icon {
        animation: none !important;
    }

    .stat-card,
    .action-button,
    .action-button span,
    .applicant-table tbody tr {
        transition: none !important;
    }
}
</style>


<div class="applicant-page">

    {{-- GALAXY DECORATION --}}
    <div class="galaxy-stars"></div>
    <div class="galaxy-planet planet-one"></div>
    <div class="galaxy-planet planet-two"></div>
    <div class="galaxy-planet planet-three"></div>


    {{-- HERO BANNER --}}
    <section class="applicant-hero">

        <div class="hero-content">

            <div class="hero-chip">
                <span>✦</span>
                SIPEKA ADMIN GALAXY CENTER
            </div>

            <h1>Verifikasi Petugas </h1>

            <p>
                Selamat datang di pusat verifikasi SIPEKA.
                Periksa data calon petugas, tinjau pendaftaran,
                dan kelola akses pengguna untuk mendukung operasional
                pengelolaan sampah yang lebih baik.
            </p>

            <div class="hero-footnote">
                🪐 Semua data pendaftaran terpantau dalam satu tempat.
            </div>

        </div>

        <div class="hero-orbit-card">
            <small>✦ TOTAL PENDAFTAR</small>
            <strong>{{ $applicants->total() }}</strong>
            <span>Calon petugas SIPEKA</span>
        </div>

    </section>


    {{-- PAGE HEADER --}}
    <div class="applicant-heading">

        <div>
            <h2>Ringkasan Pendaftaran</h2>

            <p>
                Kelola pendaftaran, periksa data calon petugas,
                dan atur akses pengguna SIPEKA.
            </p>
        </div>

        <div class="heading-label">
            ✧ ADMINISTRATOR ✧
        </div>

    </div>


    {{-- STATISTIK --}}
    <div class="applicant-stats">

        <div class="stat-card">

            <div class="stat-icon purple">
                ♙
            </div>

            <div class="stat-info">
                <small>Total Pendaftar</small>
                <strong>{{ $applicants->total() }}</strong>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon orange">
                ◷
            </div>

            <div class="stat-info">
                <small>Menunggu Verifikasi</small>
                <strong>{{ $pendingCount }}</strong>
            </div>

        </div>

    </div>


    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert-success">
            &nbsp; {{ session('success') }}
        </div>
    @endif


    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="alert-error">
            ⚠ &nbsp; {{ session('error') }}
        </div>
    @endif


    {{-- TABLE --}}
    <div class="applicant-table-card">

        <div class="table-card-header">

            <div>
                <h3> Daftar Calon Petugas</h3>

                <p>
                    Informasi pendaftaran seluruh calon Petugas SIPEKA.
                </p>
            </div>

            <div class="table-total">
                ✦ {{ $applicants->total() }} DATA PENDAFTAR
            </div>

        </div>


        <div class="table-responsive">

            <table class="applicant-table">

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>INFORMASI PENDAFTAR</th>
                        <th>POSISI</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($applicants as $index => $applicant)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                <span class="row-number">
                                    {{ $applicants->firstItem() + $index }}
                                </span>
                            </td>


                            {{-- IDENTITAS --}}
                            <td>

                                <div class="applicant-profile">

                                    <div class="applicant-avatar">
                                        {{ strtoupper(substr($applicant->name, 0, 1)) }}
                                    </div>

                                    <div>

                                        <div class="applicant-name">
                                            {{ $applicant->name }}
                                        </div>

                                        <div class="applicant-email">
                                            {{ $applicant->email }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- POSISI --}}
                            <td>
                                <span class="position-label">
                                    {{ $applicant->position ?: 'Belum ditentukan' }}
                                </span>
                            </td>


                            {{-- TANGGAL --}}
                            <td>
                                <span class="date-label">
                                    {{ $applicant->created_at->format('d M Y') }}
                                </span>
                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span class="status-badge {{ $applicant->application_status }}">

                                    <span class="status-dot"></span>

                                    @if($applicant->application_status === 'pending')
                                        Menunggu
                                    @elseif($applicant->application_status === 'approved')
                                        Disetujui
                                    @else
                                        Ditolak
                                    @endif

                                </span>

                            </td>


                            {{-- AKSI --}}
                            <td>

                                <a
                                    href="{{ route('admin.applicants.show', $applicant->id) }}"
                                    class="action-button"
                                >
                                    Lihat Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="empty-state">

                                <div class="empty-icon">
                                    ♙
                                </div>

                                <strong>Belum Ada Pendaftaran</strong>

                                <span>
                                    Data calon Petugas yang mendaftar akan muncul di sini.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($applicants->hasPages())

            <div class="pagination-wrapper">
                {{ $applicants->links() }}
            </div>

        @endif

    </div>

</div>

@endsection