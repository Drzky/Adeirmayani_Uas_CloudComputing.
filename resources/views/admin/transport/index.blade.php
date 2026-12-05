
@extends('layouts.app')

@section('title', 'Data Pengangkutan')
@section('page-title', 'Data Pengangkutan')

@section('content')

<style>
/* =========================================================
   SIPEKA - CUTE GALAXY DREAMLAND
   Pastel Galaxy | Premium Glass | Lightweight Animation
========================================================= */

.transport-page {
    --blue: #8bcaff;
    --pink: #f5bde0;
    --lilac: #c5b4ff;
    --purple: #8b78d9;
    --mint: #a8e8d0;
    --peach: #ffd8c4;
    --text: #554d79;
    --muted: #9992b3;

    position: relative;
    display: grid;
    gap: 23px;
    color: var(--text);
    isolation: isolate;
}

.transport-page * {
    box-sizing: border-box;
}

/* =========================================================
   GALAXY BANNER
========================================================= */

.transport-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 220px;
    padding: 32px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    border-radius: 25px;

    background:
        radial-gradient(ellipse at 80% 0%, rgba(255,255,255,.9), transparent 28%),
        radial-gradient(ellipse at 90% 100%, rgba(255,189,231,.85), transparent 38%),
        radial-gradient(ellipse at 15% 100%, rgba(177,220,255,.9), transparent 40%),
        linear-gradient(120deg, #c3e8ff 0%, #d9d0ff 48%, #f8d9f0 100%);

    border: 1px solid rgba(255,255,255,.9);
    box-shadow: 0 12px 35px rgba(174,157,219,.14);
}

.transport-hero::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 320px;
    height: 320px;
    right: -90px;
    top: -130px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.6);
    box-shadow:
        0 0 0 25px rgba(255,255,255,.08),
        0 0 0 50px rgba(255,255,255,.06);
}

.transport-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 250px;
    height: 250px;
    right: 180px;
    bottom: -180px;
    border-radius: 50%;
    background: rgba(255,255,255,.25);
    filter: blur(2px);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 600px;
}

.hero-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    margin-bottom: 16px;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 30px;
    background: rgba(255,255,255,.48);
    color: #8175ad;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.4px;
    backdrop-filter: blur(8px);
}

.hero-label span {
    color: #ac8bf2;
    font-size: 15px;
}

.hero-title {
    margin: 0;
    color: #514875;
    font-size: clamp(26px, 3vw, 36px);
    font-weight: 900;
    line-height: 1.2;
    letter-spacing: -1px;
}

.hero-description {
    max-width: 440px;
    margin: 12px 0 0;
    color: #797294;
    font-size: 12px;
    line-height: 1.8;
}

.hero-decor {
    position: absolute;
    pointer-events: none;
    z-index: 1;
}

.hero-orbit {
    width: 200px;
    height: 78px;
    right: 105px;
    top: 70px;
    border: 2px solid rgba(255,255,255,.68);
    border-radius: 50%;
    transform: rotate(-30deg);
}

.hero-orbit::before {
    content: "";
    position: absolute;
    inset: 13px -12px;
    border: 1px solid rgba(255,255,255,.48);
    border-radius: 50%;
}

.hero-planet {
    width: 92px;
    height: 92px;
    right: 150px;
    top: 58px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 25%, #fff 0%, #f8e8ff 15%, transparent 42%),
        linear-gradient(140deg, #c9b4ff 0%, #f3c6eb 58%, #a7d9ff 100%);
    box-shadow:
        inset -10px -10px 22px rgba(142,119,200,.15),
        0 0 30px rgba(255,255,255,.65);
    animation: galaxyFloat 6s ease-in-out infinite;
}

.hero-planet-ring {
    width: 130px;
    height: 35px;
    right: 132px;
    top: 87px;
    border: 4px solid rgba(255,255,255,.7);
    border-radius: 50%;
    transform: rotate(-25deg);
}

.hero-star {
    color: white;
    font-size: 23px;
    text-shadow: 0 0 12px rgba(255,255,255,.9);
    animation: galaxyTwinkle 3s ease-in-out infinite;
}

.hero-star-1 {
    top: 30px;
    right: 280px;
}

.hero-star-2 {
    top: 45px;
    right: 45px;
    font-size: 18px;
    animation-delay: .8s;
}

.hero-star-3 {
    bottom: 35px;
    right: 300px;
    font-size: 15px;
    animation-delay: 1.4s;
}

.hero-star-4 {
    bottom: 25px;
    right: 65px;
    font-size: 24px;
    animation-delay: .5s;
}

.hero-star-5 {
    top: 130px;
    right: 40px;
    font-size: 13px;
    animation-delay: 1.8s;
}

.hero-add {
    position: relative;
    z-index: 3;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 20px;
    border-radius: 15px;
    background: rgba(255,255,255,.78);
    color: #7968b7;
    border: 1px solid rgba(255,255,255,.95);
    box-shadow: 0 8px 22px rgba(153,133,206,.14);
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
}

.hero-add:hover {
    transform: translateY(-3px);
    background: white;
    color: #7968b7;
    box-shadow: 0 12px 26px rgba(153,133,206,.2);
}

.hero-add-icon {
    width: 25px;
    height: 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: linear-gradient(135deg, #cdbbff, #b8e3ff);
    color: white;
    font-size: 17px;
}

/* =========================================================
   STATISTICS
========================================================= */

.transport-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}

.transport-stat {
    position: relative;
    overflow: hidden;
    padding: 22px;
    min-height: 125px;
    border-radius: 20px;
    background: rgba(255,255,255,.82);
    border: 1px solid rgba(255,255,255,.95);
    box-shadow: 0 8px 24px rgba(161,151,198,.09);
    transition: transform .25s ease, box-shadow .25s ease;
}

.transport-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px rgba(161,151,198,.15);
}

.transport-stat::after {
    content: "";
    position: absolute;
    width: 90px;
    height: 90px;
    right: -30px;
    bottom: -35px;
    border-radius: 50%;
    background: var(--stat-soft, #e6ddff);
    opacity: .6;
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.transport-stat small {
    color: #928baa;
    font-size: 11px;
    font-weight: 700;
}

.stat-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: 18px;
    background: var(--stat-soft, #e6ddff);
    color: var(--stat-color, #8b78d9);
}

.transport-stat h3 {
    position: relative;
    z-index: 2;
    margin: 12px 0 0;
    color: #5c537e;
    font-size: 27px;
    font-weight: 900;
    letter-spacing: -.6px;
}

.transport-stat .unit {
    color: #a29bb9;
    font-size: 12px;
    font-weight: 600;
}

.stat-purple {
    --stat-soft: #eae3ff;
    --stat-color: #8b78d9;
}

.stat-blue {
    --stat-soft: #e0f2ff;
    --stat-color: #65a9df;
}

.stat-pink {
    --stat-soft: #ffe5f5;
    --stat-color: #d98bbd;
}

.stat-mint {
    --stat-soft: #def8ed;
    --stat-color: #61b997;
}

/* =========================================================
   TABLE PANEL
========================================================= */

.transport-panel {
    overflow: hidden;
    padding: 25px;
    border-radius: 23px;
    background: rgba(255,255,255,.85);
    border: 1px solid rgba(255,255,255,.95);
    box-shadow: 0 10px 30px rgba(161,151,198,.1);
}

.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.panel-heading h3 {
    margin: 0 0 7px;
    color: #5b527c;
    font-size: 17px;
    font-weight: 900;
}

.panel-heading p {
    margin: 0;
    color: #a09ab7;
    font-size: 11px;
    line-height: 1.6;
}

.data-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 14px;
    border-radius: 30px;
    background: linear-gradient(120deg, #e8e0ff, #e0f2ff);
    color: #8272ba;
    font-size: 10px;
    font-weight: 900;
    border: 1px solid #f0eaff;
}

/* =========================================================
   FILTER
========================================================= */

.transport-filter {
    display: grid;
    grid-template-columns: minmax(180px, 2fr) 1fr 1fr auto;
    gap: 10px;
    margin-bottom: 22px;
}

.transport-filter input,
.transport-filter select {
    width: 100%;
    height: 43px;
    border: 1px solid #e8e2f5;
    border-radius: 12px;
    padding: 0 13px;
    background: #fcfbff;
    color: #625b80;
    font-family: inherit;
    font-size: 11px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.transport-filter input::placeholder {
    color: #aaa4be;
}

.transport-filter input:focus,
.transport-filter select:focus {
    outline: none;
    border-color: #b8a6f3;
    box-shadow: 0 0 0 3px rgba(194,178,255,.17);
    background: white;
}

.filter-actions {
    display: flex;
    gap: 7px;
}

.btn-filter,
.btn-reset {
    height: 43px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 0 16px;
    border: none;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    text-decoration: none;
    transition: transform .2s ease, box-shadow .2s ease;
}

.btn-filter {
    background: linear-gradient(135deg, #b6a6f5, #9acff5);
    color: white;
    box-shadow: 0 5px 12px rgba(171,158,229,.15);
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(171,158,229,.23);
    color: white;
}

.btn-reset {
    background: #f0ecfb;
    color: #81759f;
    border: 1px solid #e7e0f6;
}

.btn-reset:hover {
    background: #e7e0f7;
    color: #71648f;
}

/* =========================================================
   TABLE
========================================================= */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #eee9f8;
    border-radius: 16px;
    scrollbar-width: thin;
    scrollbar-color: #d4c8f3 #f9f7ff;
}

.transport-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 900px;
}

.transport-table th {
    background: linear-gradient(100deg, #f2edff, #edf7ff 55%, #fff1fa);
    color: #81789e;
    font-size: 10px;
    font-weight: 900;
    text-align: left;
    padding: 15px 13px;
    white-space: nowrap;
    border-bottom: 1px solid #eae5f5;
}

.transport-table td {
    padding: 15px 13px;
    border-bottom: 1px solid #f1edf8;
    font-size: 11px;
    color: #706987;
    vertical-align: middle;
}

.transport-table tbody tr {
    transition: background .2s ease;
}

.transport-table tbody tr:hover {
    background: #faf8ff;
}

.transport-table tbody tr:last-child td {
    border-bottom: none;
}

.transport-code {
    color: #8876ca;
    font-weight: 900;
    display: block;
    margin-bottom: 5px;
}

.transport-date {
    font-size: 10px;
    color: #aaa3bf;
}

.route-info strong {
    display: block;
    color: #625a7e;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 5px;
}

.route-info small {
    color: #aaa3bd;
    font-size: 10px;
}

/* TYPE BADGES */

.type-badge {
    display: inline-block;
    padding: 7px 10px;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.type-organik {
    background: #def8ed;
    color: #50a98a;
}

.type-anorganik {
    background: #eee7ff;
    color: #8a72d1;
}

.type-residu {
    background: #ffe6f0;
    color: #cf789b;
}

/* STATUS BADGES */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-dijadwalkan {
    background: #fff2d9;
    color: #b18b4e;
}

.status-dalam_perjalanan {
    background: #e9e4ff;
    color: #8371ce;
}

.status-selesai {
    background: #def8ed;
    color: #50a98a;
}

/* =========================================================
   ACTION BUTTONS
========================================================= */

.action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
}

.action-buttons form {
    margin: 0;
}

.action-buttons a,
.action-buttons button {
    border: 1px solid transparent;
    border-radius: 9px;
    padding: 8px 10px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: transform .2s ease, box-shadow .2s ease;
}

.action-buttons a:hover,
.action-buttons button:hover {
    transform: translateY(-2px);
}

.btn-detail {
    background: #eee8ff;
    color: #8872d2;
    border-color: #e8e0ff !important;
}

.btn-detail:hover {
    color: #8872d2;
    box-shadow: 0 4px 10px rgba(154,132,219,.12);
}

.btn-edit {
    background: #e5f4ff;
    color: #609bc6;
    border-color: #d9edff !important;
}

.btn-edit:hover {
    color: #609bc6;
    box-shadow: 0 4px 10px rgba(114,178,218,.12);
}

.btn-delete {
    background: #ffe9f0;
    color: #cf789b;
    border-color: #ffe0eb !important;
}

.btn-delete:hover {
    color: #cf789b;
    box-shadow: 0 4px 10px rgba(218,139,169,.12);
}

/* =========================================================
   EMPTY STATE
========================================================= */

.empty-state {
    text-align: center;
    padding: 55px 20px;
    color: #aaa3bd;
    font-size: 12px;
}

.empty-state-symbol {
    width: 55px;
    height: 55px;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    background: linear-gradient(135deg, #eee5ff, #e2f4ff);
    color: #a08bda;
    font-size: 24px;
}

.empty-state strong {
    display: block;
    color: #696184;
    font-size: 15px;
    margin-bottom: 7px;
}

/* =========================================================
   PAGINATION
========================================================= */

.transport-pagination {
    margin-top: 22px;
}

.transport-pagination nav {
    display: flex;
    justify-content: center;
}

.transport-pagination nav > div:first-child {
    display: none;
}

.transport-pagination nav > div:last-child {
    width: 100%;
}

.transport-pagination nav span,
.transport-pagination nav a {
    border-color: #e8e1f5 !important;
    color: #8a80a8 !important;
    background: #fff !important;
}

.transport-pagination nav span[aria-current="page"] span {
    background: linear-gradient(135deg, #c8b8ff, #b6e1ff) !important;
    color: white !important;
    border-color: transparent !important;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 1100px) {
    .transport-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .transport-filter {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width: 700px) {
    .transport-hero {
        min-height: 250px;
        padding: 25px 22px;
        align-items: flex-start;
        flex-direction: column;
        justify-content: center;
        gap: 20px;
    }

    .hero-title {
        font-size: 27px;
    }

    .hero-description {
        max-width: 300px;
    }

    .hero-planet {
        width: 62px;
        height: 62px;
        right: 35px;
        top: 30px;
    }

    .hero-planet-ring {
        width: 88px;
        height: 25px;
        right: 22px;
        top: 48px;
    }

    .hero-orbit {
        right: 0;
        top: 30px;
        width: 130px;
    }

    .hero-star-1 {
        right: 150px;
    }

    .hero-star-3 {
        right: 150px;
    }

    .hero-add {
        padding: 12px 16px;
    }

    .transport-panel {
        padding: 18px;
    }
}

@media(max-width: 550px) {
    .transport-page {
        gap: 16px;
    }

    .transport-hero {
        border-radius: 20px;
        padding: 22px 18px;
    }

    .hero-title {
        font-size: 24px;
    }

    .hero-description {
        font-size: 11px;
    }

    .transport-stats {
        gap: 10px;
    }

    .transport-stat {
        padding: 15px;
        min-height: 115px;
        border-radius: 16px;
    }

    .transport-stat small {
        font-size: 10px;
    }

    .transport-stat h3 {
        font-size: 23px;
    }

    .stat-icon {
        width: 30px;
        height: 30px;
        font-size: 15px;
        border-radius: 10px;
    }

    .transport-filter {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        width: 100%;
    }

    .filter-actions > * {
        flex: 1;
    }

    .panel-heading {
        align-items: flex-start;
    }

    .transport-panel {
        padding: 14px;
        border-radius: 18px;
    }
}

/* Reduce animations for accessibility */

@media(prefers-reduced-motion: reduce) {
    .transport-page *,
    .transport-page *::before,
    .transport-page *::after {
        animation: none !important;
        transition: none !important;
    }
}

@keyframes galaxyFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-7px);
    }
}

@keyframes galaxyTwinkle {
    0%, 100% {
        opacity: .65;
        transform: scale(1);
    }
    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}
</style>


<div class="transport-page">

    {{-- GALAXY HERO BANNER --}}
    <section class="transport-hero">

        <div class="hero-decor hero-orbit"></div>
        <div class="hero-decor hero-planet"></div>
        <div class="hero-decor hero-planet-ring"></div>

        <span class="hero-decor hero-star hero-star-1">✦</span>
        <span class="hero-decor hero-star hero-star-2">✧</span>
        <span class="hero-decor hero-star hero-star-3">✦</span>
        <span class="hero-decor hero-star hero-star-4">✧</span>
        <span class="hero-decor hero-star hero-star-5">✦</span>

        <div class="hero-content">

            <div class="hero-label">
                <span>✦</span>
                SIPEKA GALAXY MANAGEMENT
            </div>

            <h2 class="hero-title">
                Data Pengangkutan
            </h2>

            <p class="hero-description">
                Kelola perjalanan pengangkutan sampah, pantau jadwal,
                dan pastikan setiap proses berjalan dengan teratur.
            </p>

        </div>

        <a href="{{ route('admin.transport.create') }}" class="hero-add">
            <span class="hero-add-icon">+</span>
            Tambah Pengangkutan
        </a>

    </section>


    {{-- STATISTIK --}}
    <section class="transport-stats">

        <div class="transport-stat stat-purple">
            <div class="stat-top">
                <small>Total Pengangkutan</small>
                <span class="stat-icon">✦</span>
            </div>

            <h3>{{ number_format($totalTransports) }}</h3>
        </div>

        <div class="transport-stat stat-blue">
            <div class="stat-top">
                <small>Total Berat Diangkut</small>
                <span class="stat-icon">✧</span>
            </div>

            <h3>
                {{ number_format((float) $totalWeight, 2, ',', '.') }}
                <span class="unit">kg</span>
            </h3>
        </div>

        <div class="transport-stat stat-pink">
            <div class="stat-top">
                <small>Menunggu Jadwal</small>
                <span class="stat-icon">✦</span>
            </div>

            <h3>{{ number_format($waitingTransports) }}</h3>
        </div>

        <div class="transport-stat stat-mint">
            <div class="stat-top">
                <small>Pengangkutan Selesai</small>
                <span class="stat-icon">✧</span>
            </div>

            <h3>{{ number_format($completedTransports) }}</h3>
        </div>

    </section>


    {{-- DAFTAR DATA --}}
    <section class="transport-panel">

        <div class="panel-heading">

            <div>
                <h3>Daftar Pengangkutan</h3>
                <p>
                    Informasi jadwal, rute, kendaraan, dan status pengangkutan.
                </p>
            </div>

            <span class="data-count">
                ✦ {{ $transports->total() }} Data
            </span>

        </div>


        {{-- FILTER --}}
        <form action="{{ route('admin.transport.index') }}" method="GET">

            <div class="transport-filter">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, asal, tujuan, sopir, kendaraan..."
                >

                <select name="type">
                    <option value="">Semua Jenis Sampah</option>
                    <option value="organik" {{ request('type') == 'organik' ? 'selected' : '' }}>
                        Organik
                    </option>
                    <option value="anorganik" {{ request('type') == 'anorganik' ? 'selected' : '' }}>
                        Anorganik
                    </option>
                    <option value="residu" {{ request('type') == 'residu' ? 'selected' : '' }}>
                        Residu
                    </option>
                </select>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="dijadwalkan" {{ request('status') == 'dijadwalkan' ? 'selected' : '' }}>
                        Dijadwalkan
                    </option>
                    <option value="dalam_perjalanan" {{ request('status') == 'dalam_perjalanan' ? 'selected' : '' }}>
                        Dalam Perjalanan
                    </option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        Cari
                    </button>

                    <a href="{{ route('admin.transport.index') }}" class="btn-reset">
                        Reset
                    </a>
                </div>

            </div>

        </form>


        {{-- TABEL --}}
        <div class="table-wrapper">

            <table class="transport-table">

                <thead>
                    <tr>
                        <th>KODE / TANGGAL</th>
                        <th>RUTE PENGANGKUTAN</th>
                        <th>JENIS SAMPAH</th>
                        <th>BERAT</th>
                        <th>KENDARAAN / SOPIR</th>
                        <th>PETUGAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transports as $transport)

                        <tr>

                            <td>
                                <span class="transport-code">
                                    {{ $transport->transport_code }}
                                </span>

                                <span class="transport-date">
                                    {{ $transport->transport_date->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <div class="route-info">
                                    <strong>{{ $transport->origin }}</strong>
                                    <small>Tujuan: {{ $transport->destination }}</small>
                                </div>
                            </td>

                            <td>
                                <span class="type-badge type-{{ $transport->waste_type }}">
                                    {{ ucfirst($transport->waste_type) }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ number_format((float) $transport->weight, 2, ',', '.') }}
                                </strong>
                                kg
                            </td>

                            <td>
                                <div class="route-info">
                                    <strong>{{ $transport->vehicle_number }}</strong>
                                    <small>{{ $transport->driver_name }}</small>
                                </div>
                            </td>

                            <td>
                                {{ $transport->officer?->name ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $transport->status }}">
                                    {{ ucwords(str_replace('_', ' ', $transport->status)) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.transport.show', $transport->id) }}"
                                        class="btn-detail"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.transport.edit', $transport->id) }}"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.transport.destroy', $transport->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pengangkutan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="empty-state">
                                    <div class="empty-state-symbol">✧</div>

                                    <strong>Belum Ada Data Pengangkutan</strong>

                                    Data pengangkutan belum tersedia.
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="transport-pagination">
            {{ $transports->withQueryString()->links() }}
        </div>

    </section>

</div>

@endsection
