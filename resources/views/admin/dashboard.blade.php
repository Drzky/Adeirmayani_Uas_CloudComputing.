@extends('layouts.app')

@section('title', 'Dasbor Admin')
@section('page-title', 'Pusat Kendali Administrator')

@section('content')

@php
    $totalPengguna = \App\Models\User::whereIn('role', ['admin', 'petugas'])->count();

    $totalPetugas = \App\Models\User::where('role', 'petugas')
        ->where('application_status', 'approved')
        ->count();

    $pendingApplicants = \App\Models\User::where('role', 'petugas')
        ->where('application_status', 'pending')
        ->count();

    $totalRecords = \App\Models\WasteRecord::count();

    $totalWeight = \App\Models\WasteRecord::where('unit', 'kg')
        ->sum('weight');

    $waiting = \App\Models\WasteRecord::where('status', 'menunggu')->count();
    $processing = \App\Models\WasteRecord::where('status', 'diproses')->count();
    $done = \App\Models\WasteRecord::where('status', 'selesai')->count();

    $totalTransport = \App\Models\WasteTransport::count();

    $transportScheduled = \App\Models\WasteTransport::where('status', 'dijadwalkan')->count();
    $transportMoving = \App\Models\WasteTransport::where('status', 'dalam_perjalanan')->count();
    $transportDone = \App\Models\WasteTransport::where('status', 'selesai')->count();

    $transportWeight = \App\Models\WasteTransport::sum('weight');

    $recent = \App\Models\WasteRecord::with('recorder')
        ->latest()
        ->take(5)
        ->get();

    $wasteTotal = max($totalRecords, 1);
    $transportTotal = max($totalTransport, 1);

    $waitingPercent = ($waiting / $wasteTotal) * 100;
    $processingPercent = ($processing / $wasteTotal) * 100;
    $donePercent = ($done / $wasteTotal) * 100;

    $scheduledPercent = ($transportScheduled / $transportTotal) * 100;
    $movingPercent = ($transportMoving / $transportTotal) * 100;
    $transportDonePercent = ($transportDone / $transportTotal) * 100;
@endphp

<style>
/* =========================================================
   SIPEKA ADMIN — CUTE GALAXY DREAMLAND
   Pastel cosmic, floating planets, orbit, sparkle, glass UI
   ========================================================= */

.admin-command {
    display: grid;
    gap: 25px;
    position: relative;
    isolation: isolate;
    padding: 10px;
    border-radius: 30px;
    overflow: hidden;
    color: #51466F;
    font-family: 'DM Sans', sans-serif;

    background:
        radial-gradient(ellipse at 8% 4%, rgba(255,201,232,.65), transparent 28%),
        radial-gradient(ellipse at 90% 12%, rgba(174,229,255,.7), transparent 30%),
        radial-gradient(ellipse at 75% 80%, rgba(216,200,255,.55), transparent 30%),
        radial-gradient(ellipse at 20% 70%, rgba(255,224,203,.4), transparent 25%),
        linear-gradient(145deg,#FFF9FF,#F4F7FF 45%,#FFF7FB);
}

.admin-command * {
    box-sizing: border-box;
}

.admin-command::before {
    content: "✦     ✧       ·      ✦      ·       ✧      ✦";
    position: absolute;
    top: 15px;
    left: 3%;
    right: 3%;
    font-size: 18px;
    letter-spacing: 18px;
    color: #BBA9E9;
    opacity: .6;
    white-space: nowrap;
    pointer-events: none;
    animation: galaxyTwinkle 4s ease-in-out infinite alternate;
    z-index: -1;
}

.admin-command::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    top: 380px;
    right: -100px;
    border-radius: 50%;
    border: 1px dashed rgba(177,153,237,.45);
    box-shadow:
        0 0 0 22px rgba(221,207,255,.12),
        0 0 0 48px rgba(255,205,231,.10);
    animation: orbitSpin 25s linear infinite;
    pointer-events: none;
    z-index: -1;
}

/* HERO GALAXY */
.command-welcome {
    background:
        radial-gradient(circle at 78% 25%,rgba(255,255,255,.95) 0 2px,transparent 3px),
        radial-gradient(circle at 65% 72%,rgba(255,255,255,.85) 0 2px,transparent 3px),
        radial-gradient(circle at 91% 38%,rgba(255,255,255,.9) 0 1.5px,transparent 3px),
        radial-gradient(circle at 55% 18%,rgba(255,255,255,.7) 0 1px,transparent 3px),
        linear-gradient(120deg,#BDEBFF 0%,#CFC7FF 40%,#FFCDEB 75%,#FFE1CB 100%);

    border: 1px solid rgba(255,255,255,.9);
    border-radius: 28px;
    padding: 35px;
    color: #51466F;
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    min-height: 230px;

    box-shadow:
        0 16px 45px rgba(172,155,226,.2),
        inset 0 1px 0 rgba(255,255,255,.9);

    animation: welcomeFloat 6s ease-in-out infinite;
}

.command-welcome::before {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    right: 110px;
    top: -75px;
    border: 2px solid rgba(255,255,255,.65);
    border-radius: 50%;
    box-shadow:
        0 0 0 15px rgba(255,255,255,.1),
        0 0 0 30px rgba(255,255,255,.08);
    animation: orbitSpin 22s linear infinite;
}

.command-welcome::after {
    content: "🪐";
    position: absolute;
    right: 25px;
    bottom: -20px;
    font-size: 125px;
    opacity: .9;
    filter: drop-shadow(0 12px 18px rgba(141,122,206,.25));
    animation: planetBob 5s ease-in-out infinite;
}

.welcome-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.welcome-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #7464A7;
    background: rgba(255,255,255,.48);
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 30px;
    padding: 9px 14px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    box-shadow: 0 5px 16px rgba(161,140,213,.12);
}

.welcome-content h1 {
    font: 700 32px 'Space Grotesk', sans-serif;
    margin: 16px 0 10px;
    color: #51466F;
    text-shadow: 0 2px 0 rgba(255,255,255,.65);
}

.welcome-content p {
    font-size: 12px;
    line-height: 1.8;
    color: #665B86;
    margin: 0;
}

.welcome-date {
    margin-top: 18px;
    font-size: 10px;
    color: #665B86;
}

.welcome-side {
    position: relative;
    z-index: 2;
    min-width: 165px;
    padding: 20px;
    border: 1px solid rgba(255,255,255,.78);
    background: rgba(255,255,255,.48);
    backdrop-filter: blur(18px);
    border-radius: 22px;
    color: #51466F;
    box-shadow:
        0 12px 30px rgba(154,136,206,.15),
        inset 0 1px 0 white;
    animation: planetBob 4.5s ease-in-out infinite;
}

.welcome-side small {
    display: block;
    color: #7E72A0;
    font-size: 9px;
    margin-bottom: 7px;
}

.welcome-side strong {
    display: block;
    font: 700 25px 'Space Grotesk';
    color: #51466F;
}

.welcome-side span {
    display: block;
    color: #7E72A0;
    font-size: 9px;
    margin-top: 5px;
}

/* HEADINGS */
.command-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 12px;
    margin-bottom: 14px;
}

.command-heading h2 {
    font: 700 17px 'Space Grotesk', sans-serif;
    margin: 0;
    color: #51466F;
}

.command-heading p {
    font-size: 10px;
    color: #9589B0;
    margin: 5px 0 0;
}

.heading-tag {
    font-size: 9px;
    font-weight: 700;
    color: #7A64B5;
    background: linear-gradient(100deg,#E7DEFF,#FFE1F1);
    border: 1px solid #F2E9FF;
    padding: 8px 12px;
    border-radius: 20px;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(185,163,229,.14);
}

/* KPI CARDS */
.command-kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.command-kpi {
    background: rgba(255,255,255,.82);
    border: 1px solid rgba(224,213,250,.85);
    border-radius: 22px;
    padding: 21px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(12px);
    box-shadow: 0 9px 26px rgba(173,157,218,.11),inset 0 1px 0 white;
    transition: transform .28s ease,box-shadow .28s ease,border-color .28s ease;
}

.command-kpi::after {
    content: "✧";
    position: absolute;
    right: 12px;
    bottom: 8px;
    font-size: 30px;
    color: #D9C9F6;
    opacity: .6;
}

.command-kpi:hover {
    transform: translateY(-7px) scale(1.015);
    border-color: #D4C2FF;
    box-shadow: 0 17px 36px rgba(173,157,218,.22),0 0 0 4px rgba(255,255,255,.55);
}

.kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.kpi-icon {
    width: 43px;
    height: 43px;
    border-radius: 15px;
    display: grid;
    place-items: center;
    font-size: 20px;
}

.kpi-purple { background: linear-gradient(135deg,#E8DFFF,#F7E8FF); color:#8B6DD2; }
.kpi-mint { background: linear-gradient(135deg,#D9FFF1,#E8FFF9); color:#4AAE9A; }
.kpi-blue { background: linear-gradient(135deg,#DDF3FF,#EAF7FF); color:#5C9DCE; }
.kpi-orange { background: linear-gradient(135deg,#FFE8D7,#FFF4E8); color:#C98B68; }

.kpi-caption {
    font-size: 9px;
    color: #9B8DB8;
    font-weight: 700;
    letter-spacing: .5px;
}

.command-kpi small {
    display: block;
    color: #9589B0;
    font-size: 10px;
    margin-top: 17px;
}

.command-kpi strong {
    display: block;
    font: 700 27px 'Space Grotesk';
    margin-top: 4px;
    color: #51466F;
}

.command-kpi .kpi-foot {
    font-size: 9px;
    color: #A09AAF;
    margin-top: 5px;
}

/* MONITORING PANELS */
.command-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(260px, .85fr);
    gap: 16px;
    align-items: stretch;
}

.command-panel {
    background: rgba(255,255,255,.82);
    border: 1px solid rgba(224,213,250,.85);
    border-radius: 23px;
    padding: 22px;
    backdrop-filter: blur(12px);
    box-shadow: 0 9px 26px rgba(173,157,218,.11),inset 0 1px 0 white;
    transition: transform .28s ease,box-shadow .28s ease;
}

.command-panel:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 35px rgba(173,157,218,.18);
}

.panel-title {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 20px;
}

.panel-title h3 {
    font: 700 14px 'Space Grotesk';
    margin: 0;
    color: #51466F;
}

.panel-title p {
    font-size: 10px;
    color: #9589B0;
    margin: 5px 0 0;
}

.status-block {
    margin-bottom: 22px;
}

.status-block:last-child {
    margin-bottom: 0;
}

.status-block-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.status-block-header strong {
    font-size: 11px;
    color: #5C507A;
}

.status-block-header span {
    font-size: 10px;
    color: #9589B0;
}

.status-track {
    display: flex;
    width: 100%;
    height: 11px;
    overflow: hidden;
    border-radius: 20px;
    background: #F1EEF6;
    gap: 2px;
    box-shadow: inset 0 1px 3px rgba(120,100,160,.08);
}

.status-segment {
    height: 100%;
    min-width: 0;
    transition: width .6s ease;
}

.segment-orange { background: linear-gradient(90deg,#FFD4A6,#FFC18B); }
.segment-blue { background: linear-gradient(90deg,#B9E4FF,#94CFFF); }
.segment-green { background: linear-gradient(90deg,#B9F3DD,#91E4C7); }
.segment-violet { background: linear-gradient(90deg,#D4C5FF,#BCA7FF); }

.status-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 13px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #82769E;
    font-size: 9px;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.side-summary {
    display: grid;
    gap: 12px;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    background: linear-gradient(120deg,#FBF8FF,#FFF8FC);
    border: 1px solid #F1E8FA;
    border-radius: 15px;
}

.summary-icon {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    font-size: 17px;
    flex-shrink: 0;
    background: linear-gradient(135deg,#E5DEFF,#FFE2F2);
    color: #886EC7;
}

.summary-item strong {
    display: block;
    font: 700 18px 'Space Grotesk';
    color: #51466F;
}

.summary-item small {
    display: block;
    font-size: 9px;
    color: #9589B0;
    margin-top: 3px;
}

/* MODULE CARDS */
.command-modules {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.command-module {
    display: flex;
    flex-direction: column;
    background: rgba(255,255,255,.82);
    border: 1px solid rgba(224,213,250,.85);
    border-radius: 22px;
    padding: 20px;
    text-decoration: none;
    color: #51466F;
    min-height: 165px;
    backdrop-filter: blur(12px);
    box-shadow: 0 9px 26px rgba(173,157,218,.11),inset 0 1px 0 white;
    transition: transform .28s ease,box-shadow .28s ease,border-color .28s ease;
}

.command-module:hover {
    transform: translateY(-7px) scale(1.015);
    border-color: #D4C2FF;
    box-shadow: 0 17px 36px rgba(173,157,218,.22),0 0 0 4px rgba(255,255,255,.55);
}

.module-icon {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: linear-gradient(135deg,#E5DEFF,#FFE2F2);
    color: #886EC7;
    font-size: 20px;
    margin-bottom: 14px;
    transition: transform .25s ease;
}

.command-module:hover .module-icon {
    transform: rotate(-8deg) scale(1.1);
}

.command-module:nth-child(2) .module-icon { background:linear-gradient(135deg,#DDF3FF,#E5E4FF);color:#6A9BD1; }
.command-module:nth-child(3) .module-icon { background:linear-gradient(135deg,#D9FFF1,#E5F8FF);color:#56A99B; }
.command-module:nth-child(4) .module-icon { background:linear-gradient(135deg,#FFE0F1,#FFF0DF);color:#C77FA7; }
.command-module:nth-child(5) .module-icon { background:linear-gradient(135deg,#FFE9D8,#FFF4E8);color:#C58C66; }
.command-module:nth-child(6) .module-icon { background:linear-gradient(135deg,#E2DFFF,#DFF4FF);color:#8170C5; }

.command-module strong {
    font-size: 12px;
    margin-bottom: 7px;
    color: #5C507A;
}

.command-module p {
    color: #978BB0;
    font-size: 10px;
    line-height: 1.7;
    margin: 0;
}

.module-arrow {
    margin-top: auto;
    padding-top: 13px;
    font-size: 10px;
    color: #8A70C9;
    font-weight: 700;
}

/* RECENT ACTIVITY TABLE */
.command-activity {
    background: rgba(255,255,255,.86);
    border: 1px solid rgba(224,213,250,.85);
    border-radius: 23px;
    overflow: hidden;
    box-shadow: 0 9px 26px rgba(173,157,218,.11);
    backdrop-filter: blur(12px);
}

.activity-top {
    padding: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #F0EDF5;
}

.activity-top h3 {
    font: 700 15px 'Space Grotesk';
    margin: 0;
    color: #51466F;
}

.activity-top p {
    color: #9589B0;
    font-size: 10px;
    margin: 5px 0 0;
}

.activity-link {
    text-decoration: none;
    color: #8A70C9;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
    transition: transform .2s ease;
}

.activity-link:hover {
    transform: translateX(4px);
}

.activity-table-wrap {
    overflow-x: auto;
}

.command-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.command-table th {
    background: linear-gradient(90deg,#F6F0FF,#FFF2F9);
    color: #9587B0;
    font-size: 9px;
    text-align: left;
    padding: 15px 17px;
    font-weight: 700;
}

.command-table td {
    border-bottom: 1px solid #F1EEF6;
    padding: 15px 17px;
    color: #6B6088;
    font-size: 10px;
}

.command-table tbody tr {
    transition: background .2s ease;
}

.command-table tbody tr:hover {
    background: #FFF8FD;
}

.command-table tr:last-child td {
    border-bottom: none;
}

.table-code {
    color: #8A70C9;
    font-weight: 700;
}

.table-status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
}

.status-menunggu { background: #FFF0DA; color: #BE8A43; }
.status-diproses { background: #E4F3FF; color: #5A91C5; }
.status-selesai { background: #DFF9EF; color: #4B9F89; }

.table-empty {
    padding: 30px !important;
    text-align: center;
    color: #9993AD !important;
}

/* ANIMATIONS */
@keyframes galaxyTwinkle {
    from { opacity: .35; transform: translateY(0); }
    to { opacity: .8; transform: translateY(5px); }
}

@keyframes orbitSpin {
    to { transform: rotate(360deg); }
}

@keyframes welcomeFloat {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
}

@keyframes planetBob {
    0%,100% { transform: translateY(0) rotate(-2deg); }
    50% { transform: translateY(-9px) rotate(3deg); }
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .command-kpis {
        grid-template-columns: repeat(2, 1fr);
    }

    .command-modules {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 800px) {
    .command-main-grid {
        grid-template-columns: 1fr;
    }

    .command-welcome {
        flex-direction: column;
        align-items: flex-start;
    }

    .welcome-side {
        min-width: 0;
        width: 100%;
    }
}

@media(max-width: 550px) {
    .admin-command {
        padding: 3px;
        gap: 20px;
    }

    .command-welcome {
        padding: 24px;
    }

    .command-welcome::after {
        font-size: 82px;
        right: 8px;
    }

    .welcome-label {
        font-size: 9px;
        letter-spacing: 1px;
    }

    .welcome-content h1 {
        font-size: 23px;
    }

    .command-kpis {
        gap: 9px;
    }

    .command-kpi {
        padding: 14px;
    }

    .command-kpi strong {
        font-size: 22px;
    }

    .command-modules {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .command-module {
        padding: 14px;
        min-height: 155px;
    }

    .command-heading {
        align-items: flex-start;
    }

    .activity-top {
        padding: 16px;
    }
}

/* REDUCE MOTION FOR ACCESSIBILITY */
@media (prefers-reduced-motion: reduce) {
    .admin-command::before,
    .admin-command::after,
    .command-welcome,
    .welcome-side,
    .command-welcome::before,
    .command-welcome::after {
        animation: none !important;
    }

    .command-kpi,
    .command-panel,
    .command-module {
        transition: none !important;
    }
}
</style>

<div class="admin-command">

    {{-- WELCOME --}}
    <section class="command-welcome">
        <div class="welcome-content">
            <div class="welcome-label">
                <span></span> SIPEKA ADMIN 
            </div>

            <h1>Selamat datang, {{ auth()->user()->name }}!</h1>

            <p>
                Kelola dan pantau seluruh aktivitas operasional pengelolaan sampah
                PT Sirkula Hijau Nusantara melalui satu pusat kendali.
            </p>

            <div class="welcome-date">
                ◷ {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="welcome-side">
            <small>TOTAL AKUN TERDAFTAR</small>
            <strong>{{ number_format($totalPengguna) }}</strong>
            <span>Administrator dan petugas</span>
        </div>
    </section>

    {{-- KPI --}}
    <section>
        <div class="command-heading">
            <div>
                <h2>Ringkasan Operasional</h2>
                <p>Gambaran umum aktivitas pengelolaan sampah.</p>
            </div>
            <span class="heading-tag">DATA SISTEM </span>
        </div>

        <div class="command-kpis">

            <div class="command-kpi">
                <div class="kpi-top">
                    <div class="kpi-icon kpi-purple">♻</div>
                    <span class="kpi-caption">DATA SAMPAH</span>
                </div>
                <small>Total Data Sampah</small>
                <strong>{{ number_format($totalRecords) }}</strong>
                <div class="kpi-foot">Seluruh pencatatan sampah</div>
            </div>

            <div class="command-kpi">
                <div class="kpi-top">
                    <div class="kpi-icon kpi-mint">⚖</div>
                    <span class="kpi-caption">AKUMULASI</span>
                </div>
                <small>Total Berat Sampah</small>
                <strong>{{ number_format($totalWeight, 2, ',', '.') }}</strong>
                <div class="kpi-foot">Kilogram tercatat</div>
            </div>

            <div class="command-kpi">
                <div class="kpi-top">
                    <div class="kpi-icon kpi-blue">▰</div>
                    <span class="kpi-caption">TRANSPORTASI</span>
                </div>
                <small>Total Pengangkutan</small>
                <strong>{{ number_format($totalTransport) }}</strong>
                <div class="kpi-foot">Seluruh aktivitas pengangkutan</div>
            </div>

            <div class="command-kpi">
                <div class="kpi-top">
                    <div class="kpi-icon kpi-orange">♙</div>
                    <span class="kpi-caption">SUMBER DAYA</span>
                </div>
                <small>Petugas Terdaftar</small>
                <strong>{{ number_format($totalPetugas) }}</strong>
                <div class="kpi-foot">{{ $totalPengguna }} akun pengguna dalam sistem</div>
            </div>

        </div>
    </section>

    
                {{-- STATUS SAMPAH --}}
                <div class="status-block">
                    <div class="status-block-header">
                        <strong>Penanganan Sampah</strong>
                        <span>{{ number_format($totalRecords) }} data</span>
                    </div>

                    <div class="status-track">
                        @if($totalRecords > 0)
                            <div class="status-segment segment-orange" style="width: {{ $waitingPercent }}%"></div>
                            <div class="status-segment segment-blue" style="width: {{ $processingPercent }}%"></div>
                            <div class="status-segment segment-green" style="width: {{ $donePercent }}%"></div>
                        @endif
                    </div>

                    <div class="status-legend">
                        <div class="legend-item">
                            <span class="legend-dot segment-orange"></span>
                            Menunggu: <strong>{{ $waiting }}</strong>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot segment-blue"></span>
                            Diproses: <strong>{{ $processing }}</strong>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot segment-green"></span>
                            Selesai: <strong>{{ $done }}</strong>
                        </div>
                    </div>
                </div>

                <div style="height:1px;background:#F0EDF5;margin:20px 0;"></div>

                {{-- STATUS PENGANGKUTAN --}}
                <div class="status-block">
                    <div class="status-block-header">
                        <strong>Aktivitas Pengangkutan</strong>
                        <span>{{ number_format($totalTransport) }} perjalanan</span>
                    </div>

                    <div class="status-track">
                        @if($totalTransport > 0)
                            <div class="status-segment segment-orange" style="width: {{ $scheduledPercent }}%"></div>
                            <div class="status-segment segment-violet" style="width: {{ $movingPercent }}%"></div>
                            <div class="status-segment segment-green" style="width: {{ $transportDonePercent }}%"></div>
                        @endif
                    </div>

                    <div class="status-legend">
                        <div class="legend-item">
                            <span class="legend-dot segment-orange"></span>
                            Dijadwalkan: <strong>{{ $transportScheduled }}</strong>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot segment-violet"></span>
                            Perjalanan: <strong>{{ $transportMoving }}</strong>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot segment-green"></span>
                            Selesai: <strong>{{ $transportDone }}</strong>
                        </div>
                    </div>
                </div>
            </div>

           

                   

                <div style="margin-top:17px;padding:15px;background:linear-gradient(120deg,#F4F0FF,#FFF0F8);border:1px solid #EDE3FF;border-radius:15px;">
                    <strong style="font-size:11px;color:#886EC7;">✦ Pesan Administrator</strong>
                    <p style="font-size:10px;line-height:1.8;color:#82769E;margin:7px 0 0;">
                        Gunakan pusat kendali ini untuk memantau pencatatan,
                        pengangkutan, serta perkembangan operasional SIPEKA.
                        Setiap langkah kecil membantu bumi menjadi lebih baik 🌎
                    </p>
                </div>
            </div>

        </div>
    </section>

    
          
                

    {{-- AKTIVITAS TERBARU --}}
    <section class="command-activity">

        <div class="activity-top">
            <div>
                <h3>Aktivitas Data Sampah Terbaru</h3>
                <p>Lima pencatatan terakhir yang masuk ke dalam sistem.</p>
            </div>

            <a href="{{ route('admin.waste.index') }}" class="activity-link">
                Lihat Semua 
            </a>
        </div>

        <div class="activity-table-wrap">
            <table class="command-table">
                <thead>
                    <tr>
                        <th>KODE DATA</th>
                        <th>NAMA SAMPAH</th>
                        <th>JENIS</th>
                        <th>BERAT</th>
                        <th>STATUS</th>
                        <th>PENCATAT</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recent as $item)
                        <tr>
                            <td class="table-code">{{ $item->waste_code }}</td>
                            <td>{{ $item->waste_name }}</td>
                            <td>{{ ucfirst($item->waste_type) }}</td>
                            <td>
                                {{ number_format((float) $item->weight, 2, ',', '.') }}
                                {{ $item->unit }}
                            </td>
                            <td>
                                <span class="table-status status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>{{ $item->recorder?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">
                                Belum ada aktivitas pencatatan sampah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</div>

@endsection