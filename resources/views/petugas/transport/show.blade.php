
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
.transport-detail {
    display: grid;
    gap: 20px;
    color: #211B38;
}

.transport-back {
    color: #7657F6;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.transport-hero {
    background: linear-gradient(120deg, #19152F, #40316D, #7657F6);
    color: white;
    padding: 25px;
    border-radius: 18px;
}

.transport-hero small {
    color: #C7B9FF;
    font-size: 10px;
    letter-spacing: 1.5px;
    font-weight: 700;
}

.transport-hero h2 {
    font-size: 23px;
    margin: 10px 0;
    font-weight: 800;
}

.transport-hero p {
    color: #E2DCF8;
    font-size: 12px;
    margin: 0;
}

.transport-hero-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.transport-code {
    font-size: 11px;
    font-weight: 700;
}

.transport-badge {
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    background: #EAE5FF;
    color: #6242D9;
}

.transport-badge.selesai {
    background: #DDF8F0;
    color: #16866D;
}

.transport-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 280px;
    gap: 17px;
    align-items: start;
}

.transport-main,
.transport-side {
    display: grid;
    gap: 16px;
}

.transport-card {
    background: white;
    border: 1px solid #EBE7F5;
    border-radius: 15px;
    padding: 20px;
}

.transport-card h3 {
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 17px;
}

.transport-route {
    display: grid;
    grid-template-columns: 1fr 55px 1fr;
    align-items: center;
    gap: 10px;
    background: #F8F6FF;
    padding: 20px;
    border-radius: 12px;
}

.transport-route small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    font-weight: 700;
    margin-bottom: 9px;
}

.transport-route strong {
    font-size: 13px;
    overflow-wrap: anywhere;
}

.transport-route-arrow {
    text-align: center;
    font-size: 22px;
    color: #7657F6;
}

.transport-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 11px;
}

.transport-info {
    padding: 13px;
    border: 1px solid #F0EDF5;
    background: #FAF9FC;
    border-radius: 10px;
}

.transport-info small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    margin-bottom: 7px;
}

.transport-info strong {
    font-size: 11px;
    overflow-wrap: anywhere;
}

.transport-note {
    background: #FAF9FC;
    border-radius: 10px;
    padding: 13px;
    color: #77718E;
    font-size: 11px;
    line-height: 1.8;
}

.transport-step {
    display: flex;
    gap: 12px;
    padding-bottom: 22px;
    position: relative;
}

.transport-step:last-child {
    padding-bottom: 0;
}

.transport-step:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 13px;
    top: 29px;
    bottom: 0;
    border-left: 2px solid #EAE6F4;
}

.transport-step.done:not(:last-child)::after {
    border-color: #36DCC0;
}

.transport-step-icon {
    width: 28px;
    height: 28px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: #F0EBFF;
    color: #7657F6;
    font-size: 11px;
    font-weight: 800;
    position: relative;
    z-index: 1;
}

.transport-step.done .transport-step-icon {
    background: #DDF8F0;
    color: #16866D;
}

.transport-step strong {
    display: block;
    font-size: 11px;
    margin-top: 4px;
}

.transport-step small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    margin-top: 5px;
}

.transport-action {
    background: #F5F3FC;
    border: 1px solid #E8E2FA;
    padding: 17px;
    border-radius: 15px;
}

.transport-action h3 {
    font-size: 13px;
    margin: 0 0 9px;
    font-weight: 800;
}

.transport-action p {
    color: #77718E;
    font-size: 10px;
    line-height: 1.7;
    margin: 0 0 13px;
}

.transport-button {
    width: 100%;
    border: none;
    border-radius: 9px;
    padding: 12px;
    background: #7657F6;
    color: white;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.transport-button:hover {
    background: #6242D9;
}

.transport-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.transport-button.stop {
    background: #D64B65;
}

.transport-button.stop:hover {
    background: #BD3853;
}

.transport-button + .transport-button {
    margin-top: 9px;
}

.transport-alert {
    border-radius: 9px;
    padding: 11px;
    font-size: 10px;
    line-height: 1.6;
    margin-bottom: 12px;
    background: #EAE5FF;
    color: #6242D9;
}

.transport-alert.success {
    background: #DDF8F0;
    color: #16866D;
}

.transport-alert.error {
    background: #FFE9ED;
    color: #D64B65;
}

.transport-finished {
    background: #DDF8F0;
    color: #16866D;
    padding: 13px;
    border-radius: 10px;
    font-size: 10px;
    line-height: 1.7;
    font-weight: 700;
}

.transport-flash {
    padding: 12px 15px;
    border-radius: 10px;
    background: #DDF8F0;
    color: #16866D;
    font-size: 11px;
}

@media(max-width: 850px) {
    .transport-layout {
        grid-template-columns: 1fr;
    }

    .transport-side {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 520px) {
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

    .transport-hero h2 {
        font-size: 19px;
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

            {{-- INFORMASI PERJALANAN --}}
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

                    // Mengaktifkan tracking pada server.
                    // Jika tracking sudah aktif, server perlu mengizinkan
                    // permintaan ini agar perangkat dapat melanjutkan tracking.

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
