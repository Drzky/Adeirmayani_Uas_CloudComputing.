@extends('layouts.app')

@section('title', 'Dasbor Admin')
@section('page-title', 'Pusat Kendali Administrator')

@section('content')

@php
    // DATA PENGGUNA
    $totalPengguna = \App\Models\User::whereIn('role', ['admin', 'petugas'])->count();
    $totalPetugas = \App\Models\User::where('role', 'petugas')
        ->where('application_status', 'approved')
        ->count();

    // PENDAFTARAN PETUGAS YANG MENUNGGU VERIFIKASI
    $pendingApplicants = \App\Models\User::where('role', 'petugas')
        ->where('application_status', 'pending')
        ->count();

    // DATA SAMPAH
    $totalRecords = \App\Models\WasteRecord::count();

    $totalWeight = \App\Models\WasteRecord::where('unit', 'kg')
        ->sum('weight');

    $waiting = \App\Models\WasteRecord::where('status', 'menunggu')->count();
    $processing = \App\Models\WasteRecord::where('status', 'diproses')->count();
    $done = \App\Models\WasteRecord::where('status', 'selesai')->count();

    // DATA PENGANGKUTAN
    $totalTransport = \App\Models\WasteTransport::count();

    $transportScheduled = \App\Models\WasteTransport::where('status', 'dijadwalkan')->count();
    $transportMoving = \App\Models\WasteTransport::where('status', 'dalam_perjalanan')->count();
    $transportDone = \App\Models\WasteTransport::where('status', 'selesai')->count();

    $transportWeight = \App\Models\WasteTransport::sum('weight');

    // AKTIVITAS TERBARU
    $recent = \App\Models\WasteRecord::with('recorder')
        ->latest()
        ->take(5)
        ->get();

    // PERSENTASE STATUS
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
.admin-command {
    display: grid;
    gap: 22px;
    color: #19152F;
    font-family: 'DM Sans', sans-serif;
}

.admin-command * {
    box-sizing: border-box;
}

/* WELCOME SECTION */
.command-welcome {
    background: linear-gradient(115deg, #19152F 0%, #302557 58%, #7657F6 100%);
    border-radius: 22px;
    padding: 30px;
    color: white;
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    min-height: 180px;
}

.command-welcome::before {
    content: "";
    position: absolute;
    width: 270px;
    height: 270px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    right: 70px;
    top: -140px;
}

.command-welcome::after {
    content: "♻";
    position: absolute;
    right: 35px;
    bottom: -48px;
    font-size: 155px;
    color: rgba(255,255,255,.07);
}

.welcome-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.welcome-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #B9A5FF;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
    text-transform: uppercase;
}

.welcome-content h1 {
    font: 700 27px 'Space Grotesk', sans-serif;
    margin: 13px 0 8px;
}

.welcome-content p {
    font-size: 12px;
    line-height: 1.8;
    color: #E6E0FA;
    margin: 0;
}

.welcome-date {
    margin-top: 18px;
    font-size: 10px;
    color: #D2C8F8;
}

.welcome-side {
    position: relative;
    z-index: 2;
    min-width: 155px;
    padding: 16px;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(255,255,255,.10);
    backdrop-filter: blur(10px);
    border-radius: 15px;
}

.welcome-side small {
    display: block;
    color: #D2C8F8;
    font-size: 9px;
    margin-bottom: 7px;
}

.welcome-side strong {
    display: block;
    font: 700 23px 'Space Grotesk';
}

.welcome-side span {
    display: block;
    color: #D2C8F8;
    font-size: 9px;
    margin-top: 4px;
}

/* SECTION HEADER */
.command-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 12px;
    margin-bottom: 13px;
}

.command-heading h2 {
    font: 700 16px 'Space Grotesk', sans-serif;
    margin: 0;
    color: #19152F;
}

.command-heading p {
    font-size: 10px;
    color: #9993AD;
    margin: 5px 0 0;
}

.heading-tag {
    font-size: 9px;
    font-weight: 700;
    color: #7657F6;
    background: #F0EBFF;
    padding: 7px 11px;
    border-radius: 20px;
    white-space: nowrap;
}

/* KPI */
.command-kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
}

.command-kpi {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 16px;
    padding: 19px;
    position: relative;
    overflow: hidden;
    transition: .2s;
}

.command-kpi:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 24px rgba(35,25,70,.07);
}

.kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.kpi-icon {
    width: 39px;
    height: 39px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 18px;
}

.kpi-purple { background: #F0EBFF; color: #7657F6; }
.kpi-mint { background: #E0F8F1; color: #239D80; }
.kpi-blue { background: #E8F2FF; color: #477DCE; }
.kpi-orange { background: #FFF2DE; color: #C18A32; }

.kpi-caption {
    font-size: 9px;
    color: #A09AAF;
    font-weight: 700;
    letter-spacing: .5px;
}

.command-kpi small {
    display: block;
    color: #858198;
    font-size: 10px;
    margin-top: 17px;
}

.command-kpi strong {
    display: block;
    font: 700 27px 'Space Grotesk';
    margin-top: 4px;
    color: #19152F;
}

.command-kpi .kpi-foot {
    font-size: 9px;
    color: #A09AAF;
    margin-top: 5px;
}

/* MAIN GRID */
.command-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(260px, .85fr);
    gap: 15px;
    align-items: stretch;
}

.command-panel {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 17px;
    padding: 20px;
}

.panel-title {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 19px;
}

.panel-title h3 {
    font: 700 14px 'Space Grotesk';
    margin: 0;
}

.panel-title p {
    font-size: 10px;
    color: #9993AD;
    margin: 5px 0 0;
}

/* OPERATION STATUS */
.status-block {
    margin-bottom: 21px;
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
    color: #37304E;
}

.status-block-header span {
    font-size: 10px;
    color: #8F899F;
}

.status-track {
    display: flex;
    width: 100%;
    height: 9px;
    overflow: hidden;
    border-radius: 20px;
    background: #F1EEF6;
    gap: 2px;
}

.status-segment {
    height: 100%;
    min-width: 0;
    transition: .3s;
}

.segment-orange { background: #E5A43E; }
.segment-blue { background: #648CE0; }
.segment-green { background: #35B994; }
.segment-violet { background: #7657F6; }

.status-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 12px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #777187;
    font-size: 9px;
}

.legend-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
}

/* SIDE SUMMARY */
.side-summary {
    display: grid;
    gap: 12px;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #FAF9FD;
    border-radius: 12px;
}

.summary-icon {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    font-size: 16px;
    flex-shrink: 0;
}

.summary-item strong {
    display: block;
    font: 700 17px 'Space Grotesk';
}

.summary-item small {
    display: block;
    font-size: 9px;
    color: #9691A6;
    margin-top: 3px;
}

/* MODULE ACCESS */
.command-modules {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}

.command-module {
    display: flex;
    flex-direction: column;
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 15px;
    padding: 17px;
    text-decoration: none;
    color: #19152F;
    transition: .2s;
    min-height: 145px;
}

.command-module:hover {
    transform: translateY(-3px);
    border-color: #B9A5FF;
    box-shadow: 0 8px 20px rgba(48,34,91,.07);
}

.module-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: #F0EBFF;
    color: #7657F6;
    font-size: 18px;
    margin-bottom: 13px;
}

.command-module strong {
    font-size: 11px;
    margin-bottom: 6px;
}

.command-module p {
    color: #9993AD;
    font-size: 9px;
    line-height: 1.6;
    margin: 0;
}

.module-arrow {
    margin-top: auto;
    padding-top: 12px;
    font-size: 9px;
    color: #7657F6;
    font-weight: 700;
}

/* ACTIVITY TABLE */
.command-activity {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 17px;
    overflow: hidden;
}

.activity-top {
    padding: 19px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #F0EDF5;
}

.activity-top h3 {
    font: 700 14px 'Space Grotesk';
    margin: 0;
}

.activity-top p {
    color: #9993AD;
    font-size: 10px;
    margin: 5px 0 0;
}

.activity-link {
    text-decoration: none;
    color: #7657F6;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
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
    background: #FAF9FD;
    color: #9993AD;
    font-size: 9px;
    text-align: left;
    padding: 13px 17px;
    font-weight: 700;
}

.command-table td {
    border-bottom: 1px solid #F1EEF6;
    padding: 14px 17px;
    color: #57516B;
    font-size: 10px;
}

.command-table tr:last-child td {
    border-bottom: none;
}

.table-code {
    color: #7657F6;
    font-weight: 700;
}

.table-status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
}

.status-menunggu { background: #FFF2DE; color: #B77D20; }
.status-diproses { background: #E8F2FF; color: #477DCE; }
.status-selesai { background: #E0F8F1; color: #239D80; }

.table-empty {
    padding: 30px !important;
    text-align: center;
    color: #9993AD !important;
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
}

@media(max-width: 550px) {
    .command-welcome {
        padding: 23px;
    }

    .welcome-side {
        display: none;
    }

    .welcome-content h1 {
        font-size: 22px;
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

    .command-heading {
        align-items: flex-start;
    }
}
</style>

<div class="admin-command">

    {{-- WELCOME --}}
    <section class="command-welcome">
        <div class="welcome-content">
            <div class="welcome-label">
                <span>✦</span> SIPEKA ADMIN COMMAND CENTER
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
            <span class="heading-tag">DATA SISTEM</span>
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

    {{-- MONITORING --}}
    <section>
        <div class="command-heading">
            <div>
                <h2>Monitoring Aktivitas</h2>
                <p>Pantau perkembangan proses penanganan dan pengangkutan.</p>
            </div>
        </div>

        <div class="command-main-grid">

            <div class="command-panel">
                <div class="panel-title">
                    <div>
                        <h3>Status Operasional</h3>
                        <p>Distribusi status berdasarkan data yang tercatat.</p>
                    </div>
                </div>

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

            {{-- RINGKASAN SAMPING --}}
            <div class="command-panel">
                <div class="panel-title">
                    <div>
                        <h3>Informasi Sistem</h3>
                        <p>Ringkasan sumber daya dan aktivitas.</p>
                    </div>
                </div>

                <div class="side-summary">

                    <div class="summary-item">
                        <div class="summary-icon kpi-purple">♙</div>
                        <div>
                            <strong>{{ number_format($totalPengguna) }}</strong>
                            <small>Total akun pengguna</small>
                        </div>
                    </div>

                    <div class="summary-item">
                        <div class="summary-icon kpi-blue">♟</div>
                        <div>
                            <strong>{{ number_format($totalPetugas) }}</strong>
                            <small>Petugas operasional</small>
                        </div>
                    </div>

                    <div class="summary-item">
                        <div class="summary-icon kpi-mint">♻</div>
                        <div>
                            <strong>{{ number_format($transportWeight, 2, ',', '.') }} kg</strong>
                            <small>Total berat pengangkutan tercatat</small>
                        </div>
                    </div>

                </div>

                <div style="margin-top:17px;padding:13px;background:#F4F0FF;border-radius:12px;">
                    <strong style="font-size:10px;color:#7657F6;">✦ Informasi Administrator</strong>
                    <p style="font-size:9px;line-height:1.7;color:#777187;margin:7px 0 0;">
                        Gunakan pusat kendali ini untuk memantau pencatatan,
                        pengangkutan, serta perkembangan operasional SIPEKA.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- AKSES MODUL PENGELOLAAN --}}
    <section>
        <div class="command-heading">
            <div>
                <h2>Akses Modul Pengelolaan</h2>
                <p>Pilih modul untuk mengelola aktivitas operasional SIPEKA.</p>
            </div>
        </div>

        <div class="command-modules">

            <a href="{{ route('admin.waste.index') }}" class="command-module">
                <div class="module-icon">♻</div>
                <strong>Data Sampah</strong>
                <p>Kelola pencatatan, jenis, berat, dan status sampah.</p>
                <span class="module-arrow">Buka Modul →</span>
            </a>

            <a href="{{ route('admin.transport.index') }}" class="command-module">
                <div class="module-icon">▰</div>
                <strong>Pengangkutan</strong>
                <p>Atur jadwal, kendaraan, sopir, dan petugas.</p>
                <span class="module-arrow">Buka Modul →</span>
            </a>

            <a href="{{ route('admin.pemilahan.index') }}" class="command-module">
                <div class="module-icon">⟳</div>
                <strong>Pemilahan Sampah</strong>
                <p>Kelola dan pantau aktivitas pemilahan sampah.</p>
                <span class="module-arrow">Buka Modul →</span>
            </a>

            <a href="{{ route('admin.daur-ulang.index') }}" class="command-module">
                <div class="module-icon">♻</div>
                <strong>Daur Ulang</strong>
                <p>Kelola dan pantau hasil pengolahan sampah.</p>
                <span class="module-arrow">Buka Modul →</span>
            </a>

            <a href="{{ route('admin.laporan') }}" class="command-module">
                <div class="module-icon">▤</div>
                <strong>Laporan Operasional</strong>
                <p>Lihat rekapitulasi dan hasil kegiatan operasional.</p>
                <span class="module-arrow">Buka Modul →</span>
            </a>

            {{-- VERIFIKASI CALON PETUGAS --}}
            <a href="{{ route('admin.applicants.index') }}" class="command-module">
                <div class="module-icon" style="position:relative;">
                    ♙

                    @if($pendingApplicants > 0)
                        <span style="
                            position:absolute;
                            top:-7px;
                            right:-7px;
                            min-width:19px;
                            height:19px;
                            padding:0 5px;
                            background:#E45D70;
                            color:white;
                            border-radius:20px;
                            display:grid;
                            place-items:center;
                            font-size:9px;
                            font-weight:800;
                        ">
                            {{ $pendingApplicants > 99 ? '99+' : $pendingApplicants }}
                        </span>
                    @endif
                </div>

                <strong>Verifikasi Petugas</strong>

                <p>
                    Periksa data calon Petugas dan kelola persetujuan pendaftaran.
                </p>

                <span class="module-arrow">
                    {{ $pendingApplicants }} Pendaftaran Menunggu →
                </span>
            </a>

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
                Lihat Semua →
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