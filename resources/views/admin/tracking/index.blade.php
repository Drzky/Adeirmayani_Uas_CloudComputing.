
@extends('layouts.app')

@section('title', 'Monitoring GPS')
@section('page-title', 'Monitoring GPS Petugas')

@push('styles')
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
/* =========================================================
   SIPEKA - CUTE GALAXY DREAMLAND GPS MONITORING
   Pastel Galaxy | Baby Blue | Pink | Lilac | White
   Lightweight CSS Animation | Responsive
========================================================= */

.tracking-page {
    --galaxy-blue: #8ecaff;
    --galaxy-pink: #f6bce0;
    --galaxy-lilac: #c8b9ff;
    --galaxy-peach: #ffd8c5;
    --galaxy-white: #ffffff;
    --galaxy-text: #514b78;
    --galaxy-muted: #9893b3;

    position: relative;
    isolation: isolate;
    margin: -28px -30px;
    height: calc(100vh - 82px);
    min-height: 500px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background:
        radial-gradient(ellipse at 0% 0%, rgba(213, 195, 255, .34), transparent 35%),
        radial-gradient(ellipse at 100% 0%, rgba(255, 204, 234, .35), transparent 35%),
        linear-gradient(145deg, #f9f7ff 0%, #eef7ff 48%, #fff3fb 100%);
    border-radius: 24px;
}

/* =========================================================
   GALAXY BANNER
========================================================= */

.tracking-header {
    position: relative;
    isolation: isolate;
    flex-shrink: 0;
    overflow: hidden;
    padding: 26px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;

    background:
        radial-gradient(circle at 85% 15%, rgba(255,255,255,.8), transparent 20%),
        radial-gradient(circle at 70% 100%, rgba(255,198,235,.8), transparent 36%),
        radial-gradient(circle at 15% 0%, rgba(255,255,255,.85), transparent 25%),
        linear-gradient(115deg, #c5e8ff 0%, #d9d0ff 48%, #f8d7f0 100%);

    border-bottom: 1px solid rgba(255,255,255,.8);
}

/* Background galaxy decorations */

.galaxy-decoration {
    position: absolute;
    z-index: -1;
    pointer-events: none;
}

.galaxy-orbit {
    width: 190px;
    height: 70px;
    right: 160px;
    top: 15px;
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 50%;
    transform: rotate(-28deg);
}

.galaxy-orbit::after {
    content: "";
    position: absolute;
    inset: 12px -10px;
    border: 1px solid rgba(255,255,255,.4);
    border-radius: 50%;
}

.galaxy-planet {
    width: 65px;
    height: 65px;
    right: 95px;
    top: 23px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 25%, #fff 0%, #f6e7ff 12%, transparent 35%),
        linear-gradient(135deg, #c5aaff, #f5c5e9 65%, #b4dcff);
    box-shadow:
        inset -8px -8px 18px rgba(140,119,201,.15),
        0 0 25px rgba(255,255,255,.6);
    animation: planetFloat 6s ease-in-out infinite;
}

.galaxy-planet-ring {
    position: absolute;
    width: 95px;
    height: 25px;
    top: 43px;
    right: 80px;
    border: 3px solid rgba(255,255,255,.65);
    border-radius: 50%;
    transform: rotate(-25deg);
}

.galaxy-star {
    position: absolute;
    color: rgba(255,255,255,.95);
    text-shadow: 0 0 10px rgba(255,255,255,.8);
    animation: starTwinkle 3s ease-in-out infinite;
}

.star-one {
    top: 20px;
    right: 280px;
    font-size: 23px;
}

.star-two {
    top: 68px;
    right: 35px;
    font-size: 17px;
    animation-delay: .8s;
}

.star-three {
    bottom: 20px;
    right: 220px;
    font-size: 14px;
    animation-delay: 1.3s;
}

.star-four {
    top: 18px;
    right: 30px;
    font-size: 25px;
    animation-delay: .5s;
}

.star-five {
    bottom: 15px;
    right: 65px;
    font-size: 20px;
    animation-delay: 1.7s;
}

.tracking-header-content {
    position: relative;
    z-index: 2;
    max-width: 620px;
}

.tracking-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    margin-bottom: 12px;
    border-radius: 30px;
    background: rgba(255,255,255,.52);
    border: 1px solid rgba(255,255,255,.7);
    backdrop-filter: blur(8px);
    color: #7770a3;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.tracking-eyebrow-star {
    color: #b49af6;
    font-size: 15px;
}

.tracking-title {
    margin: 0;
    color: #504875;
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 900;
    letter-spacing: -.7px;
    line-height: 1.25;
}

.tracking-subtitle {
    margin-top: 9px;
    color: #77719a;
    font-size: 12px;
    line-height: 1.7;
    max-width: 440px;
}

/* LIVE STATUS */

.tracking-status {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    padding: 12px 18px;
    border-radius: 30px;

    color: #5b8d91;
    background: rgba(255,255,255,.75);
    border: 1px solid rgba(255,255,255,.9);
    box-shadow: 0 6px 22px rgba(142,164,211,.12);
    backdrop-filter: blur(10px);

    font-size: 11px;
    font-weight: 900;
    letter-spacing: 1px;
}

.tracking-dot {
    position: relative;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #66d6a7;
    box-shadow: 0 0 0 4px rgba(102,214,167,.15);
}

.tracking-dot::after {
    content: "";
    position: absolute;
    inset: -4px;
    border: 1px solid rgba(102,214,167,.6);
    border-radius: 50%;
    animation: livePulse 2s ease-out infinite;
}

/* =========================================================
   MAP AREA
========================================================= */

.tracking-map-wrapper {
    position: relative;
    flex: 1;
    min-height: 0;
    margin: 15px;
    overflow: hidden;
    border-radius: 20px;
    border: 1px solid rgba(205,199,239,.7);
    background: #e9f4ff;
    box-shadow:
        0 8px 25px rgba(141,151,194,.1),
        inset 0 0 0 4px rgba(255,255,255,.45);
}

#gpsMap {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
    background: #e9f4ff;
}

/* Floating map label */

.map-floating-label {
    position: absolute;
    z-index: 500;
    top: 16px;
    left: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 15px;
    border-radius: 15px;
    background: rgba(255,255,255,.88);
    border: 1px solid rgba(255,255,255,.95);
    box-shadow: 0 5px 20px rgba(117,135,184,.12);
    backdrop-filter: blur(8px);
    pointer-events: none;
}

.map-label-icon {
    width: 33px;
    height: 33px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    color: #8173c2;
    background: linear-gradient(135deg, #e7dcff, #d7edff);
    font-size: 19px;
}

.map-label-title {
    color: #625b85;
    font-size: 11px;
    font-weight: 900;
}

.map-label-subtitle {
    margin-top: 3px;
    color: #aaa3c1;
    font-size: 9px;
}

/* =========================================================
   FOOTER
========================================================= */

.tracking-footer {
    position: relative;
    flex-shrink: 0;
    padding: 14px 24px;
    background: rgba(255,255,255,.68);
    border-top: 1px solid rgba(214,208,239,.65);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    font-size: 11px;
    color: #8983a7;
}

.tracking-footer-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.tracking-footer-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.tracking-footer-icon {
    width: 24px;
    height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #e7f9ef;
    color: #59b98c;
    font-size: 12px;
}

.tracking-footer-text {
    color: #7b759b;
    font-weight: 700;
}

.tracking-updated {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 20px;
    background: rgba(236,230,255,.65);
    color: #8c80bb;
    font-size: 10px;
    font-weight: 700;
}

/* =========================================================
   LEAFLET CUSTOMIZATION
========================================================= */

.tracking-page .leaflet-container {
    font-family: inherit;
}

.tracking-page .leaflet-control-zoom {
    border: none !important;
    box-shadow: 0 4px 15px rgba(117,135,184,.15) !important;
    overflow: hidden;
    border-radius: 12px !important;
}

.tracking-page .leaflet-control-zoom a {
    color: #7b72a6 !important;
    background: rgba(255,255,255,.94) !important;
    border: none !important;
}

.tracking-page .leaflet-control-zoom a:hover {
    background: #e9e2ff !important;
}

.tracking-page .leaflet-control-attribution {
    background: rgba(255,255,255,.8) !important;
    color: #817b9d !important;
    font-size: 9px !important;
}

.tracking-page .leaflet-popup-content-wrapper {
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 8px 25px rgba(119,115,164,.15);
}

.tracking-page .leaflet-popup-content {
    margin: 15px 17px;
    color: #79728f;
    font-size: 12px;
    line-height: 1.7;
}

.tracking-page .leaflet-popup-tip {
    background: #fff;
}

.tracking-page .leaflet-popup-close-button {
    color: #a69acb !important;
    font-size: 19px !important;
    padding: 7px 8px 0 0 !important;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes livePulse {
    0% {
        transform: scale(.8);
        opacity: .8;
    }
    100% {
        transform: scale(1.8);
        opacity: 0;
    }
}

@keyframes starTwinkle {
    0%, 100% {
        opacity: .7;
        transform: scale(1);
    }
    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}

@keyframes planetFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 768px) {
    .tracking-page {
        margin: -18px -12px;
        height: calc(100vh - 70px);
        min-height: 450px;
        border-radius: 18px;
    }

    .tracking-header {
        padding: 22px 18px;
    }

    .tracking-title {
        font-size: 23px;
    }

    .tracking-subtitle {
        font-size: 11px;
        max-width: 320px;
    }

    .tracking-status {
        padding: 10px 12px;
        font-size: 9px;
    }

    .galaxy-planet {
        width: 45px;
        height: 45px;
        right: 30px;
        top: 20px;
    }

    .galaxy-planet-ring {
        width: 65px;
        height: 20px;
        top: 32px;
        right: 20px;
    }

    .galaxy-orbit {
        right: 15px;
        width: 120px;
    }

    .star-one {
        right: 160px;
    }

    .star-three {
        right: 130px;
    }

    .tracking-map-wrapper {
        margin: 10px;
        border-radius: 15px;
    }

    .tracking-footer {
        padding: 12px 15px;
    }

    .map-floating-label {
        top: 10px;
        left: 10px;
        padding: 9px 11px;
    }
}

@media(max-width: 520px) {
    .tracking-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
        padding: 20px 17px;
    }

    .tracking-title {
        font-size: 22px;
    }

    .tracking-subtitle {
        max-width: 270px;
    }

    .tracking-status {
        align-self: flex-start;
    }

    .tracking-footer {
        align-items: flex-start;
        flex-direction: column;
        gap: 9px;
    }

    .tracking-footer-left {
        gap: 10px;
    }

    .tracking-updated {
        font-size: 9px;
    }

    .galaxy-planet {
        right: 18px;
        top: 17px;
    }

    .galaxy-planet-ring {
        right: 8px;
        top: 29px;
    }

    .star-four {
        right: 12px;
    }

    .star-two {
        right: 80px;
    }
}

/* Disable movement for users who prefer reduced animation */

@media(prefers-reduced-motion: reduce) {
    .tracking-page *,
    .tracking-page *::before,
    .tracking-page *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
@endpush


@section('content')

<div class="tracking-page">

    {{-- GALAXY BANNER --}}
    <div class="tracking-header">

        {{-- Dekorasi galaxy --}}
        <div class="galaxy-decoration galaxy-orbit"></div>
        <div class="galaxy-decoration galaxy-planet"></div>
        <div class="galaxy-decoration galaxy-planet-ring"></div>

        <span class="galaxy-decoration galaxy-star star-one">✦</span>
        <span class="galaxy-decoration galaxy-star star-two">✧</span>
        <span class="galaxy-decoration galaxy-star star-three">✦</span>
        <span class="galaxy-decoration galaxy-star star-four">✧</span>
        <span class="galaxy-decoration galaxy-star star-five">✦</span>

        <div class="tracking-header-content">

            <div class="tracking-eyebrow">
                <span class="tracking-eyebrow-star">✦</span>
                SIPEKA GALAXY MONITORING
            </div>

            <h2 class="tracking-title">
                Monitoring GPS Petugas
            </h2>

            <div class="tracking-subtitle">
                Pantau perjalanan dan lokasi petugas pengangkutan sampah
                secara langsung dalam satu peta interaktif.
            </div>

        </div>

        <div class="tracking-status">
            <span class="tracking-dot"></span>
            LIVE TRACKING
        </div>

    </div>


    {{-- MAP AREA --}}
    <div class="tracking-map-wrapper">

        <div class="map-floating-label">
            <div class="map-label-icon">✦</div>

            <div>
                <div class="map-label-title">
                    Peta Lokasi Petugas
                </div>

                <div class="map-label-subtitle">
                    GPS Monitoring System
                </div>
            </div>
        </div>

        <div id="gpsMap"></div>

    </div>


    {{-- FOOTER --}}
    <div class="tracking-footer">

        <div class="tracking-footer-left">

            <div class="tracking-footer-item">
                <span class="tracking-footer-icon">✦</span>

                <span class="tracking-footer-text">
                    Petugas aktif
                </span>
            </div>

            <div class="tracking-footer-item">
                <span class="tracking-footer-text">
                    Data lokasi diperbarui otomatis
                </span>
            </div>

        </div>

        <div class="tracking-updated">
            <span>✧</span>
            <span id="lastUpdated">
                Menunggu data lokasi...
            </span>
        </div>

    </div>

</div>

@endsection


@push('scripts')

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    let gpsMap;
    let markers = {};
    let locationInterval;

    const locationUrl = @json(route('admin.tracking.locations'));

    // =====================================================
    // MEMBUAT PETA
    // =====================================================

    document.addEventListener('DOMContentLoaded', function () {

        gpsMap = L.map('gpsMap', {
            zoomControl: false
        }).setView(
            [-2.5489, 118.0149],
            5
        );

        // Posisi tombol zoom
        L.control.zoom({
            position: 'bottomright'
        }).addTo(gpsMap);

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
        locationInterval = setInterval(function () {
            loadOfficerLocations();
        }, 10000);

        // Memastikan ukuran peta sesuai container
        setTimeout(function () {
            gpsMap.invalidateSize();
        }, 300);

    });


    // =====================================================
    // MENGAMBIL DATA LOKASI DARI LARAVEL
    // =====================================================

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

                // Validasi koordinat GPS
                if (
                    !Number.isFinite(latitude) ||
                    !Number.isFinite(longitude) ||
                    latitude < -90 ||
                    latitude > 90 ||
                    longitude < -180 ||
                    longitude > 180
                ) {
                    return;
                }

                activeIds.push(id);

                const position = [latitude, longitude];

                if (markers[id]) {

                    // PERBARUI MARKER YANG SUDAH ADA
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
                            <div style="
                                min-width:210px;
                                font-family:Arial,sans-serif;
                                color:#79728f;
                            ">

                                <div style="
                                    font-size:10px;
                                    font-weight:800;
                                    color:#9b8bca;
                                    letter-spacing:1px;
                                    margin-bottom:7px;
                                ">
                                    ✦ SIPEKA GPS
                                </div>

                                <h3 style="
                                    font-size:15px;
                                    font-weight:800;
                                    color:#514875;
                                    margin:0 0 10px;
                                ">
                                    ${escapeHtml(data.officer_name || 'Petugas')}
                                </h3>

                                <div style="
                                    background:#f7f3ff;
                                    padding:10px;
                                    border-radius:10px;
                                    line-height:1.9;
                                ">

                                    <p style="margin:0">
                                        <b>Kode:</b>
                                        ${escapeHtml(data.transport_code || '-')}
                                    </p>

                                    <p style="margin:0">
                                        <b>Asal:</b>
                                        ${escapeHtml(data.origin || '-')}
                                    </p>

                                    <p style="margin:0">
                                        <b>Tujuan:</b>
                                        ${escapeHtml(data.destination || '-')}
                                    </p>

                                    <p style="margin:0">
                                        <b>Akurasi GPS:</b>
                                        ${escapeHtml(data.accuracy ?? '-')} meter
                                    </p>

                                    <p style="margin:0">
                                        <b>Waktu:</b>
                                        ${escapeHtml(data.recorded_at || '-')}
                                    </p>

                                </div>

                            </div>
                        `);

                    });

                    markers[id] = marker;

                }

            });


            // =================================================
            // HAPUS MARKER YANG SUDAH TIDAK AKTIF
            // =================================================

            Object.keys(markers).forEach(function (id) {

                if (!activeIds.includes(id)) {

                    gpsMap.removeLayer(markers[id]);

                    delete markers[id];

                }

            });


            // =================================================
            // UPDATE WAKTU PEMBARUAN
            // =================================================

            document.getElementById('lastUpdated').textContent =
                'Pembaruan: ' +
                new Date().toLocaleTimeString('id-ID');

        } catch (error) {

            console.error(error);

            document.getElementById('lastUpdated').textContent =
                'Gagal memperbarui lokasi';

        }

    }


    // =====================================================
    // MENCEGAH HTML INJECTION
    // =====================================================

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
