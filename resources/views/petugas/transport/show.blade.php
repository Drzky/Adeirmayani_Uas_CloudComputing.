@extends('layouts.app')

@section('title', 'Detail Pengangkutan')
@section('page-title', 'Detail Pengangkutan')

@section('content')

@php
    $status = $wasteTransport->status;

    $isScheduled = $status === 'dijadwalkan';
    $isTraveling = $status === 'dalam_perjalanan';
    $isFinished = $status === 'selesai';

    $trackingActive = $wasteTransport->tracking_started_at
        && !$wasteTransport->tracking_stopped_at;
@endphp

<style>
/* ========================================
   SIPEKA GALAXY LIGHT 3D
======================================== */

.transport-detail {
    position: relative;
    isolation: isolate;
    perspective: 1200px;
    display: grid;
    gap: 22px;
    padding: 12px;
    color: #211B38;
    overflow: hidden;
    background:
        radial-gradient(circle at 5% 5%, rgba(167,139,250,.15), transparent 35%),
        radial-gradient(circle at 95% 80%, rgba(56,189,248,.12), transparent 35%);
    border-radius: 24px;
}

/* Planet dekorasi */
.transport-detail::before {
    content: "";
    position: absolute;
    top: 80px;
    right: 25px;
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: radial-gradient(
        circle at 30% 30%,
        #D9C8FF,
        #8B5CF6 45%,
        #4338CA 75%,
        #21145C
    );
    box-shadow:
        0 0 30px rgba(139,92,246,.4),
        inset -15px -15px 30px rgba(20,10,60,.5);
    animation: galaxyFloat 7s ease-in-out infinite;
    z-index: -1;
    pointer-events: none;
}

/* Orb biru */
.transport-detail::after {
    content: "";
    position: absolute;
    bottom: 100px;
    left: 20px;
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: radial-gradient(
        circle at 30% 30%,
        #BAF4FF,
        #38BDF8 45%,
        #2563EB 80%
    );
    box-shadow:
        0 0 35px rgba(56,189,248,.35),
        inset -10px -10px 20px rgba(15,50,120,.4);
    animation: galaxyFloat 9s ease-in-out infinite reverse;
    z-index: -1;
    pointer-events: none;
}

/* Tombol kembali */
.transport-back {
    width: fit-content;
    color: #7657F6;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    padding: 10px 15px;
    background: rgba(255,255,255,.8);
    border: 1px solid rgba(196,181,253,.4);
    border-radius: 12px;
    transition: .3s ease;
}

.transport-back:hover {
    transform: translateX(-4px);
    color: #4F35C7;
    box-shadow: 0 8px 20px rgba(124,92,246,.1);
}

/* Header utama */
.transport-hero {
    position: relative;
    overflow: hidden;
    color: white;
    padding: 30px;
    border-radius: 22px;
    border: 1px solid rgba(196,181,253,.3);
    background:
        radial-gradient(circle at 90% 10%, rgba(96,165,250,.4), transparent 35%),
        linear-gradient(135deg, #17132D, #40316D 55%, #7657F6);
    box-shadow:
        0 20px 45px rgba(66,45,130,.25),
        inset 0 1px 0 rgba(255,255,255,.15);
    transform-style: preserve-3d;
}

.transport-hero::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    right: -70px;
    bottom: -120px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.18);
    box-shadow:
        0 0 0 20px rgba(255,255,255,.04),
        0 0 0 40px rgba(255,255,255,.03),
        0 0 0 60px rgba(255,255,255,.02);
    pointer-events: none;
}

.transport-hero small {
    color: #C7B9FF;
    font-size: 10px;
    letter-spacing: 1.5px;
    font-weight: 800;
}

.transport-hero h2 {
    font-size: 26px;
    margin: 12px 0;
    font-weight: 900;
    letter-spacing: -.5px;
}

.transport-hero p {
    color: #E2DCF8;
    font-size: 12px;
    margin: 0;
    line-height: 1.7;
}

.transport-hero-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}

.transport-code {
    font-size: 11px;
    font-weight: 800;
    padding: 7px 12px;
    border-radius: 20px;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.15);
}

.transport-badge {
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 900;
    background: #EAE5FF;
    color: #6242D9;
}

.transport-badge.selesai {
    background: #DDF8F0;
    color: #16866D;
}

/* Layout */
.transport-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 290px;
    gap: 20px;
    align-items: start;
}

.transport-main,
.transport-side {
    display: grid;
    gap: 18px;
}

/* Kartu glass 3D */
.transport-card {
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,.84);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(196,181,253,.45);
    border-radius: 20px;
    padding: 22px;
    box-shadow:
        0 10px 25px rgba(80,60,140,.08),
        0 2px 5px rgba(80,60,140,.04),
        inset 0 1px 0 rgba(255,255,255,.9);
    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}

.transport-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 60%;
    height: 100%;
    background: linear-gradient(
        110deg,
        transparent,
        rgba(255,255,255,.55),
        transparent
    );
    transform: skewX(-20deg);
    transition: left .7s ease;
    pointer-events: none;
}

.transport-card:hover::before {
    left: 140%;
}

.transport-card:hover {
    transform: translateY(-6px) rotateX(1deg);
    border-color: rgba(139,92,246,.4);
    box-shadow:
        0 20px 40px rgba(91,65,180,.14),
        0 8px 15px rgba(56,189,248,.08);
}

.transport-card h3 {
    font-size: 14px;
    font-weight: 900;
    margin: 0 0 18px;
    color: #30264F;
}

/* Rute */
.transport-route {
    display: grid;
    grid-template-columns: minmax(0,1fr) 55px minmax(0,1fr);
    align-items: center;
    gap: 10px;
    background: linear-gradient(
        135deg,
        rgba(237,233,254,.9),
        rgba(224,242,254,.8)
    );
    border: 1px solid rgba(196,181,253,.35);
    padding: 20px;
    border-radius: 15px;
    box-shadow: inset 0 1px 0 white;
}

.transport-route small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    font-weight: 800;
    margin-bottom: 9px;
}

.transport-route strong {
    font-size: 13px;
    overflow-wrap: anywhere;
    color: #30264F;
}

.transport-route-arrow {
    text-align: center;
    font-size: 22px;
    color: #7657F6;
    filter: drop-shadow(0 0 8px rgba(139,92,246,.35));
    animation: routePulse 2s ease-in-out infinite;
}

/* Informasi */
.transport-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.transport-info {
    padding: 15px;
    border: 1px solid rgba(196,181,253,.25);
    background: linear-gradient(
        145deg,
        rgba(255,255,255,.95),
        rgba(245,243,255,.85)
    );
    border-radius: 13px;
    transition: .3s ease;
}

.transport-info:hover {
    transform: translateY(-3px);
    background: white;
    box-shadow: 0 8px 20px rgba(124,92,246,.1);
}

.transport-info small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    font-weight: 700;
    margin-bottom: 8px;
}

.transport-info strong {
    font-size: 11px;
    color: #30264F;
    overflow-wrap: anywhere;
}

/* Catatan */
.transport-note {
    background: linear-gradient(135deg, #FAF9FC, #F1EEFF);
    border: 1px solid #EBE7F5;
    border-radius: 13px;
    padding: 15px;
    color: #77718E;
    font-size: 11px;
    line-height: 1.8;
}

/* Timeline */
.transport-step {
    display: flex;
    gap: 13px;
    padding-bottom: 24px;
    position: relative;
}

.transport-step:last-child {
    padding-bottom: 0;
}

.transport-step:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 14px;
    top: 31px;
    bottom: 0;
    border-left: 2px dashed #EAE6F4;
}

.transport-step.done:not(:last-child)::after {
    border-color: #36DCC0;
}

.transport-step-icon {
    width: 30px;
    height: 30px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: linear-gradient(135deg, #F0EBFF, #DCEBFF);
    color: #7657F6;
    font-size: 11px;
    font-weight: 900;
    position: relative;
    z-index: 1;
    box-shadow: 0 4px 10px rgba(124,92,246,.1);
}

.transport-step.done .transport-step-icon {
    background: linear-gradient(135deg, #DDF8F0, #B8F3E3);
    color: #16866D;
    box-shadow: 0 4px 10px rgba(22,134,109,.12);
}

.transport-step strong {
    display: block;
    font-size: 11px;
    margin-top: 5px;
    color: #30264F;
}

.transport-step small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    margin-top: 6px;
    line-height: 1.6;
}

/* Panel aksi */
.transport-action {
    position: relative;
    background: linear-gradient(
        145deg,
        rgba(245,243,255,.95),
        rgba(224,242,254,.85)
    );
    border: 1px solid rgba(196,181,253,.4);
    padding: 19px;
    border-radius: 18px;
    box-shadow:
        0 12px 25px rgba(91,65,180,.08),
        inset 0 1px 0 white;
    backdrop-filter: blur(12px);
    transition: transform .3s ease;
}

.transport-action:hover {
    transform: translateY(-3px);
}

.transport-action h3 {
    font-size: 13px;
    margin: 0 0 12px;
    font-weight: 900;
    color: #30264F;
}

.transport-action p {
    color: #77718E;
    font-size: 10px;
    line-height: 1.8;
    margin: 0 0 14px;
}

/* Tombol 3D */
.transport-button {
    position: relative;
    overflow: hidden;
    width: 100%;
    border: none;
    border-radius: 11px;
    padding: 13px;
    background: linear-gradient(135deg, #8B5CF6, #6366F1, #3B82F6);
    color: white;
    font-size: 10px;
    font-weight: 900;
    cursor: pointer;
    box-shadow:
        0 5px 0 #4934A8,
        0 10px 20px rgba(99,102,241,.22);
    transition: transform .2s ease, box-shadow .2s ease;
}

.transport-button:hover {
    transform: translateY(-2px);
    box-shadow:
        0 7px 0 #4934A8,
        0 15px 25px rgba(99,102,241,.28);
}

.transport-button:active {
    transform: translateY(4px);
    box-shadow:
        0 1px 0 #4934A8,
        0 4px 10px rgba(99,102,241,.2);
}

.transport-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.transport-button.stop {
    background: linear-gradient(135deg, #EF476F, #D64B65);
    box-shadow:
        0 5px 0 #A52E49,
        0 10px 20px rgba(214,75,101,.2);
}

.transport-button.stop:hover {
    background: linear-gradient(135deg, #D64B65, #BD3853);
}

.transport-button + .transport-button {
    margin-top: 10px;
}

/* Alert */
.transport-alert {
    border-radius: 11px;
    padding: 12px;
    font-size: 10px;
    line-height: 1.7;
    margin-bottom: 13px;
    background: linear-gradient(135deg, #EAE5FF, #E0ECFF);
    color: #6242D9;
    border: 1px solid rgba(196,181,253,.3);
}

.transport-alert.success {
    background: linear-gradient(135deg, #DDF8F0, #C9F5E9);
    color: #16866D;
}

.transport-alert.error {
    background: linear-gradient(135deg, #FFE9ED, #FFF1F3);
    color: #D64B65;
}

.transport-finished {
    background: linear-gradient(135deg, #DDF8F0, #C9F5E9);
    color: #16866D;
    padding: 14px;
    border-radius: 12px;
    font-size: 10px;
    line-height: 1.7;
    font-weight: 800;
    border: 1px solid rgba(22,134,109,.12);
}

.transport-flash {
    padding: 13px 16px;
    border-radius: 12px;
    background: linear-gradient(135deg, #DDF8F0, #C9F5E9);
    color: #16866D;
    font-size: 11px;
    border: 1px solid rgba(22,134,109,.12);
}

/* Animasi */
@keyframes galaxyFloat {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(-18px) rotate(8deg);
    }
}

@keyframes routePulse {
    0%, 100% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.12);
        opacity: .7;
    }
}

/* Tablet */
@media(max-width: 850px) {
    .transport-layout {
        grid-template-columns: 1fr;
    }

    .transport-side {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* Mobile */
@media(max-width: 520px) {
    .transport-detail {
        padding: 5px;
        gap: 15px;
    }

    .transport-detail::before {
        width: 60px;
        height: 60px;
        right: 10px;
    }

    .transport-detail::after {
        width: 40px;
        height: 40px;
    }

    .transport-hero {
        padding: 22px;
    }

    .transport-hero h2 {
        font-size: 20px;
    }

    .transport-card {
        padding: 16px;
    }

    .transport-side {
        grid-template-columns: 1fr;
    }

    .transport-route {
        grid-template-columns: minmax(0,1fr) 30px minmax(0,1fr);
        gap: 5px;
        padding: 13px;
    }

    .transport-route strong {
        font-size: 10px;
    }

    .transport-info-grid {
        grid-template-columns: 1fr;
    }

    .transport-card:hover,
    .transport-action:hover,
    .transport-info:hover {
        transform: none;
    }
}

/* Reduce motion */
@media(prefers-reduced-motion: reduce) {
    .transport-detail::before,
    .transport-detail::after,
    .transport-route-arrow {
        animation: none;
    }

    .transport-card,
    .transport-button,
    .transport-action,
    .transport-info {
        transition: none;
    }
}
</style>

<div class="transport-detail">

    <a href="{{ route('petugas.transport.index') }}"
       class="transport-back">
        ← Kembali ke Daftar Pengangkutan
    </a>

    @if(session('success'))
        <div class="transport-flash">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="transport-alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- HEADER --}}
    <section class="transport-hero">

        <small>SIPEKA • DETAIL PENGANGKUTAN</small>

        <h2>Informasi Perjalanan</h2>

        <p>
            Kelola tugas pengangkutan dan pantau perjalanan secara langsung.
        </p>

        <div class="transport-hero-meta">

            <span class="transport-code">
                {{ $wasteTransport->transport_code }}
            </span>

            <span class="transport-badge {{ $isFinished ? 'selesai' : '' }}">
                {{ ucwords(str_replace('_', ' ', $status)) }}
            </span>

        </div>

    </section>

    <div class="transport-layout">

        <main class="transport-main">

            {{-- RUTE --}}
            <section class="transport-card">

                <h3>📍 Rute Pengangkutan</h3>

                <div class="transport-route">

                    <div>
                        <small>LOKASI ASAL</small>
                        <strong>{{ $wasteTransport->origin }}</strong>
                    </div>

                    <div class="transport-route-arrow">➜</div>

                    <div>
                        <small>LOKASI TUJUAN</small>
                        <strong>{{ $wasteTransport->destination }}</strong>
                    </div>

                </div>

            </section>

            {{-- INFORMASI OPERASIONAL --}}
            <section class="transport-card">

                <h3>Informasi Operasional</h3>

                <div class="transport-info-grid">

                    <div class="transport-info">
                        <small>Tanggal Pengangkutan</small>
                        <strong>
                            {{ $wasteTransport->transport_date
                                ? $wasteTransport->transport_date->format('d/m/Y')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="transport-info">
                        <small>Jenis Sampah</small>
                        <strong>{{ $wasteTransport->waste_type ?: '-' }}</strong>
                    </div>

                    <div class="transport-info">
                        <small>Berat Sampah</small>
                        <strong>
                            {{ number_format((float) $wasteTransport->weight, 2, ',', '.') }} kg
                        </strong>
                    </div>

                    <div class="transport-info">
                        <small>Status</small>
                        <strong>{{ ucwords(str_replace('_', ' ', $status)) }}</strong>
                    </div>

                    <div class="transport-info">
                        <small>Nomor Kendaraan</small>
                        <strong>{{ $wasteTransport->vehicle_number ?: '-' }}</strong>
                    </div>

                    <div class="transport-info">
                        <small>Nama Pengemudi</small>
                        <strong>{{ $wasteTransport->driver_name ?: '-' }}</strong>
                    </div>

                    <div class="transport-info">
                        <small>Petugas Penanggung Jawab</small>
                        <strong>{{ $wasteTransport->officer?->name ?? '-' }}</strong>
                    </div>

                </div>

            </section>

            {{-- CATATAN --}}
            <section class="transport-card">

                <h3>Catatan Pengangkutan</h3>

                <div class="transport-note">
                    {{ $wasteTransport->description ?: 'Tidak ada catatan tambahan.' }}
                </div>

            </section>

        </main>

        <aside class="transport-side">

            {{-- PROGRES --}}
            <section class="transport-card">

                <h3>Progres Perjalanan</h3>

                <div class="transport-step done">
                    <div class="transport-step-icon">1</div>
                    <div>
                        <strong>Jadwal Dibuat</strong>
                        <small>Penugasan telah diberikan</small>
                    </div>
                </div>

                <div class="transport-step {{ $isTraveling || $isFinished ? 'done' : '' }}">
                    <div class="transport-step-icon">2</div>
                    <div>
                        <strong>Dalam Perjalanan</strong>
                        <small>Pengangkutan sedang berlangsung</small>
                    </div>
                </div>

                <div class="transport-step {{ $isFinished ? 'done' : '' }}">
                    <div class="transport-step-icon">3</div>
                    <div>
                        <strong>Pengangkutan Selesai</strong>
                        <small>Tugas telah diselesaikan</small>
                    </div>
                </div>

            </section>

            {{-- GPS LIVE TRACKING --}}
            <section class="transport-action">

                <h3>📍 GPS Live Tracking</h3>

                @if($isTraveling)

                    <p>
                        Aktifkan GPS agar Admin dapat memantau lokasi
                        perjalanan pengangkutan kamu.
                    </p>

                    <div id="gpsTrackingStatus" class="transport-alert">
                        @if($trackingActive)
                            Tracking tercatat aktif. Tekan tombol untuk mengaktifkan kembali pengiriman lokasi pada perangkat ini.
                        @else
                            GPS belum diaktifkan. Tekan tombol di bawah untuk memulai.
                        @endif
                    </div>

                    <button
                        type="button"
                        id="startGpsButton"
                        class="transport-button"
                    >
                        📍 Mulai / Lanjutkan Tracking GPS
                    </button>

                    <button
                        type="button"
                        id="stopGpsButton"
                        class="transport-button stop"
                        style="display: none;"
                    >
                        Hentikan Tracking GPS
                    </button>

                    <p style="margin-top:12px;">
                        Lokasi perangkat dibagikan hanya saat tracking aktif.
                    </p>

                @elseif($isScheduled)

                    <p>
                        Mulai perjalanan terlebih dahulu untuk mengaktifkan GPS.
                    </p>

                    <div class="transport-alert">
                        GPS belum tersedia karena status masih Dijadwalkan.
                    </div>

                @else

                    <div class="transport-finished">
                        ✓ Pengangkutan selesai. GPS Tracking sudah tidak aktif.
                    </div>

                @endif

            </section>

            {{-- TINDAKAN PETUGAS --}}
            <section class="transport-action">

                <h3>Tindakan Petugas</h3>

                @if($isScheduled)

                    <p>
                        Pastikan kendaraan dan perlengkapan sudah siap
                        sebelum memulai perjalanan.
                    </p>

                    <form
                        action="{{ route('petugas.transport.status', $wasteTransport->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin memulai perjalanan?')"
                    >
                        @csrf
                        @method('PATCH')

                        <input
                            type="hidden"
                            name="status"
                            value="dalam_perjalanan"
                        >

                        <button type="submit" class="transport-button">
                            Mulai Perjalanan →
                        </button>
                    </form>

                @elseif($isTraveling)

                    <p>
                        Perjalanan sedang berlangsung. Selesaikan tugas
                        setelah pengangkutan benar-benar selesai.
                    </p>

                    <form
                        action="{{ route('petugas.transport.status', $wasteTransport->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menyelesaikan pengangkutan?')"
                    >
                        @csrf
                        @method('PATCH')

                        <input
                            type="hidden"
                            name="status"
                            value="selesai"
                        >

                        <button type="submit" class="transport-button">
                            Selesaikan Pengangkutan ✓
                        </button>
                    </form>

                @else

                    <div class="transport-finished">
                        ✓ Tugas pengangkutan telah selesai dilaksanakan.
                    </div>

                @endif

            </section>

        </aside>

    </div>

</div>

{{-- JAVASCRIPT GPS --}}
@if($isTraveling)

<script>
document.addEventListener('DOMContentLoaded', function () {

    const startButton = document.getElementById('startGpsButton');
    const stopButton = document.getElementById('stopGpsButton');
    const statusBox = document.getElementById('gpsTrackingStatus');

    if (!startButton || !stopButton || !statusBox) {
        return;
    }

    const csrfToken = @json(csrf_token());

    const startUrl = @json(route(
        'petugas.tracking.start',
        $wasteTransport->id
    ));

    const locationUrl = @json(route(
        'petugas.tracking.location',
        $wasteTransport->id
    ));

    const stopUrl = @json(route(
        'petugas.tracking.stop',
        $wasteTransport->id
    ));

    let watchId = null;
    let trackingActive = false;
    let sendingLocation = false;

    function showStatus(message, type = 'normal') {

        statusBox.textContent = message;
        statusBox.className = 'transport-alert';

        if (type === 'success') {
            statusBox.classList.add('success');
        }

        if (type === 'error') {
            statusBox.classList.add('error');
        }
    }

    async function sendRequest(url, data = {}) {

        const response = await fetch(url, {
            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify(data)
        });

        let result = {};

        try {
            result = await response.json();
        } catch (error) {
            throw new Error('Server mengirim respons yang tidak valid.');
        }

        if (!response.ok) {
            throw new Error(
                result.message || 'Permintaan gagal. Periksa akses akun dan route.'
            );
        }

        return result;
    }

    async function sendLocation(position) {

        if (!trackingActive || sendingLocation) {
            return;
        }

        sendingLocation = true;

        try {

            await sendRequest(locationUrl, {
                latitude: position.coords.latitude,
                longitude: position.coords.longitude,
                accuracy: position.coords.accuracy
            });

            showStatus(
                'GPS aktif. Lokasi berhasil diperbarui.',
                'success'
            );

        } catch (error) {

            showStatus(
                'Gagal mengirim lokasi: ' + error.message,
                'error'
            );

        } finally {

            sendingLocation = false;

        }
    }

    function startWatching(position) {

        trackingActive = true;

        startButton.style.display = 'none';
        stopButton.style.display = 'block';
        stopButton.disabled = false;

        showStatus(
            'GPS aktif. Lokasi sedang dikirim ke Admin.',
            'success'
        );

        sendLocation(position);

        watchId = navigator.geolocation.watchPosition(

            function (newPosition) {
                sendLocation(newPosition);
            },

            function (error) {

                showStatus(
                    'GPS bermasalah: ' + error.message,
                    'error'
                );

            },

            {
                enableHighAccuracy: true,
                maximumAge: 5000,
                timeout: 20000
            }
        );
    }

    // MULAI ATAU LANJUTKAN TRACKING
    startButton.addEventListener('click', function () {

        if (!navigator.geolocation) {

            showStatus(
                'Browser tidak mendukung GPS.',
                'error'
            );

            return;
        }

        if (!window.isSecureContext) {

            showStatus(
                'GPS membutuhkan HTTPS atau localhost.',
                'error'
            );

            return;
        }

        startButton.disabled = true;

        showStatus('Meminta izin lokasi GPS...');

        navigator.geolocation.getCurrentPosition(

            async function (position) {

                try {

                    await sendRequest(startUrl);

                    startWatching(position);

                } catch (error) {

                    startButton.disabled = false;

                    showStatus(
                        error.message,
                        'error'
                    );

                }
            },

            function (error) {

                startButton.disabled = false;

                let message = 'Tidak dapat mengambil lokasi GPS.';

                if (error.code === 1) {
                    message = 'Izin lokasi ditolak. Izinkan akses lokasi melalui pengaturan browser.';
                } else if (error.code === 2) {
                    message = 'Lokasi tidak tersedia. Periksa GPS perangkat.';
                } else if (error.code === 3) {
                    message = 'Waktu pengambilan lokasi habis. Coba kembali.';
                }

                showStatus(message, 'error');

            },

            {
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            }
        );

    });

    // HENTIKAN TRACKING
    stopButton.addEventListener('click', async function () {

        if (!confirm('Yakin ingin menghentikan GPS Tracking?')) {
            return;
        }

        stopButton.disabled = true;

        try {

            await sendRequest(stopUrl);

            trackingActive = false;

            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }

            stopButton.style.display = 'none';
            startButton.style.display = 'block';
            startButton.disabled = false;

            showStatus(
                'GPS Tracking berhasil dihentikan.',
                'success'
            );

        } catch (error) {

            showStatus(
                error.message,
                'error'
            );

            stopButton.disabled = false;

        }

    });

});
</script>

@endif

@endsection