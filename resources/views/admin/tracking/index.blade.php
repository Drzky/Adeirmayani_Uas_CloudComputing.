
@extends('layouts.app')

@section('title', 'Monitoring GPS')
@section('page-title', 'Monitoring GPS Petugas')

@push('styles')
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    .tracking-page {
        margin: -28px -30px;
        height: calc(100vh - 82px);
        min-height: 500px;
        display: flex;
        flex-direction: column;
        background: #F5F3FC;
    }

    .tracking-header {
        padding: 16px 24px;
        background: white;
        border-bottom: 1px solid #EBE7F5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .tracking-title {
        font-size: 16px;
        font-weight: 800;
        color: #19152F;
    }

    .tracking-subtitle {
        font-size: 11px;
        color: #9993AD;
        margin-top: 4px;
    }

    .tracking-status {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 700;
        color: #168B57;
        background: #E5F8EF;
        padding: 9px 13px;
        border-radius: 30px;
    }

    .tracking-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #16A36A;
    }

    #gpsMap {
        flex: 1;
        width: 100%;
        min-height: 350px;
        z-index: 1;
    }

    .tracking-footer {
        padding: 11px 24px;
        background: white;
        border-top: 1px solid #EBE7F5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        color: #827B9D;
    }

    .leaflet-popup-content-wrapper {
        border-radius: 12px;
    }

    @media(max-width: 650px) {
        .tracking-page {
            margin: -18px -12px;
            height: calc(100vh - 70px);
        }

        .tracking-header {
            padding: 13px;
        }

        .tracking-footer {
            padding: 10px 13px;
        }
    }
</style>
@endpush


@section('content')

<div class="tracking-page">

    <div class="tracking-header">

        <div>
            <div class="tracking-title">
                Peta Lokasi Petugas
            </div>

            <div class="tracking-subtitle">
                Pemantauan lokasi pengangkutan sampah secara langsung
            </div>
        </div>

        <div class="tracking-status">
            <span class="tracking-dot"></span>
            LIVE TRACKING
        </div>

    </div>

    <div id="gpsMap"></div>

    <div class="tracking-footer">

        <span>
            <span style="color:#16A36A;">●</span>
            Petugas aktif
        </span>

        <span id="lastUpdated">
            Menunggu data lokasi...
        </span>

    </div>

</div>

@endsection


@push('scripts')

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

    let gpsMap;
    let markers = {};

    const locationUrl = @json(route('admin.tracking.locations'));

    // MEMBUAT PETA
    document.addEventListener('DOMContentLoaded', function () {

        gpsMap = L.map('gpsMap').setView(
            [-2.5489, 118.0149],
            5
        );

        // PETA OPENSTREETMAP
        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }
        ).addTo(gpsMap);

        // AMBIL LOKASI PETUGAS
        loadOfficerLocations();

        // UPDATE SETIAP 10 DETIK
        setInterval(loadOfficerLocations, 10000);

        setTimeout(function () {
            gpsMap.invalidateSize();
        }, 300);

    });


    // MENGAMBIL DATA LOKASI DARI LARAVEL
    async function loadOfficerLocations() {

        try {

            const response = await fetch(locationUrl, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data lokasi.');
            }

            const result = await response.json();

            const locations = result.locations || [];

            const activeIds = [];

            locations.forEach(function (location) {

                const id = String(location.transport_id);

                const latitude = Number(location.latitude);
                const longitude = Number(location.longitude);

                if (
                    !Number.isFinite(latitude) ||
                    !Number.isFinite(longitude)
                ) {
                    return;
                }

                activeIds.push(id);

                const position = [latitude, longitude];

                if (markers[id]) {

                    // PERBARUI MARKER
                    markers[id].setLatLng(position);

                    markers[id].currentLocation = location;

                } else {

                    // MARKER PETUGAS
                    const marker = L.marker(position).addTo(gpsMap);

                    marker.currentLocation = location;

                    marker.bindPopup('');

                    marker.on('click', function () {

                        const data = marker.currentLocation;

                        marker.setPopupContent(`
                            <div style="min-width:210px">
                                <h3 style="font-size:15px;font-weight:bold">
                                    ${escapeHtml(data.officer_name || 'Petugas')}
                                </h3>

                                <p>
                                    <b>Kode:</b>
                                    ${escapeHtml(data.transport_code || '-')}
                                </p>

                                <p>
                                    <b>Asal:</b>
                                    ${escapeHtml(data.origin || '-')}
                                </p>

                                <p>
                                    <b>Tujuan:</b>
                                    ${escapeHtml(data.destination || '-')}
                                </p>

                                <p>
                                    <b>Akurasi GPS:</b>
                                    ${escapeHtml(data.accuracy ?? '-')} meter
                                </p>

                                <p>
                                    <b>Waktu:</b>
                                    ${escapeHtml(data.recorded_at || '-')}
                                </p>
                            </div>
                        `);

                    });

                    markers[id] = marker;

                }

            });

            // HAPUS MARKER YANG SUDAH TIDAK AKTIF
            Object.keys(markers).forEach(function (id) {

                if (!activeIds.includes(id)) {

                    gpsMap.removeLayer(markers[id]);

                    delete markers[id];

                }

            });

            document.getElementById('lastUpdated').textContent =
                'Pembaruan: ' +
                new Date().toLocaleTimeString('id-ID');

        } catch (error) {

            console.error(error);

            document.getElementById('lastUpdated').textContent =
                'Gagal memperbarui lokasi';

        }

    }


    // MENCEGAH HTML INJECTION
    function escapeHtml(value) {

        return String(value).replace(/[&<>"']/g, function (char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];

        });

    }

</script>

@endpush
