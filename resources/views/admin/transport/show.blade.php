
@extends('layouts.app')

@section('title', 'Detail Pengangkutan')
@section('page-title', 'Detail Pengangkutan')

@section('content')

@php
    $statusLabels = [
        'dijadwalkan' => 'Dijadwalkan',
        'dalam_perjalanan' => 'Dalam Perjalanan',
        'selesai' => 'Selesai',
    ];

    $statusColors = [
        'dijadwalkan' => 'waiting',
        'dalam_perjalanan' => 'moving',
        'selesai' => 'done',
    ];

    $status = $wasteTransport->status;
@endphp

<style>
/* =========================================
   SIPEKA - CUTE GALAXY DREAMLAND
   TRANSPORT DETAIL PAGE
========================================= */

.transport-detail {
    --blue: #A8D9FF;
    --pink: #FFC4E1;
    --lilac: #D1C2FF;
    --purple: #9582E8;
    --peach: #FFE0CD;
    --ink: #514A76;
    --muted: #9690AC;
    --border: #ECE6F8;

    max-width: 1100px;
    margin: 0 auto;
    padding: 12px 0 35px;
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    position: relative;
    isolation: isolate;
}

.transport-detail::before,
.transport-detail::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
    filter: blur(45px);
    opacity: .4;
}

.transport-detail::before {
    width: 230px;
    height: 230px;
    background: #D8CCFF;
    right: -60px;
    top: 100px;
}

.transport-detail::after {
    width: 190px;
    height: 190px;
    background: #FFD5E9;
    left: -70px;
    bottom: 100px;
}

.transport-detail * {
    box-sizing: border-box;
}

/* =========================================
   TOP HEADING
========================================= */

.transport-detail .detail-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 24px;
    animation: galaxyEnter .55s ease both;
}

.transport-detail .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 30px;
    background: linear-gradient(120deg, #E4F2FF, #F0E7FF, #FFE8F4);
    color: #8977CA;
    font-size: 10px;
    letter-spacing: 1.4px;
    font-weight: 800;
    border: 1px solid white;
}

.transport-detail .eyebrow span {
    animation: sparkle 2s ease-in-out infinite;
}

.transport-detail .detail-heading h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(24px, 3vw, 31px);
    line-height: 1.2;
    margin: 13px 0 9px;
    color: #514A76;
    font-weight: 800;
    letter-spacing: -.6px;
}

.transport-detail .detail-heading p {
    color: #9690AC;
    font-size: 12px;
    line-height: 1.8;
    margin: 0;
}

.transport-detail .back-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 17px;
    border: 1px solid #E7E0F5;
    border-radius: 14px;
    text-decoration: none;
    color: #81799E;
    font-size: 11px;
    font-weight: 800;
    background: rgba(255,255,255,.85);
    box-shadow: 0 5px 15px rgba(140,125,200,.07);
    transition: .22s ease;
    white-space: nowrap;
}

.transport-detail .back-link:hover {
    background: #F2ECFF;
    border-color: #D7C8FA;
    transform: translateY(-2px);
}

/* =========================================
   SUCCESS ALERT
========================================= */

.transport-detail .notice {
    padding: 14px 18px;
    border-radius: 15px;
    margin-bottom: 20px;
    font-size: 12px;
    font-weight: 700;
    animation: galaxyEnter .4s ease both;
}

.transport-detail .success {
    background: linear-gradient(120deg, #E5FFF6, #F0FFF9);
    color: #319B82;
    border: 1px solid #C8F0E2;
    box-shadow: 0 6px 18px rgba(82,190,157,.08);
}

/* =========================================
   DREAMY TRIP BANNER
========================================= */

.transport-detail .trip-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    padding: 34px 35px;
    border-radius: 27px;
    margin-bottom: 23px;
    background:
        radial-gradient(ellipse at 85% 10%, rgba(255,255,255,.9), transparent 27%),
        radial-gradient(ellipse at 70% 100%, rgba(255,190,225,.65), transparent 38%),
        radial-gradient(ellipse at 10% 0%, rgba(255,255,255,.5), transparent 30%),
        linear-gradient(120deg, #B7DFFF 0%, #D3C7FF 48%, #F8CDE8 100%);
    border: 1px solid rgba(255,255,255,.9);
    box-shadow:
        0 13px 35px rgba(153,139,221,.16),
        inset 0 1px 0 rgba(255,255,255,.9);
    animation: galaxyEnter .65s ease both;
}

.transport-detail .trip-hero::before {
    content: "";
    position: absolute;
    width: 275px;
    height: 275px;
    right: -30px;
    top: -145px;
    border-radius: 50%;
    background: rgba(255,255,255,.23);
    border: 1px solid rgba(255,255,255,.7);
    box-shadow:
        0 0 0 22px rgba(255,255,255,.08),
        0 0 0 46px rgba(255,255,255,.06);
}

.transport-detail .trip-hero::after {
    content: "";
    position: absolute;
    width: 155px;
    height: 155px;
    right: 95px;
    bottom: -100px;
    border-radius: 50%;
    background: linear-gradient(140deg, #A8D8FF, #D2B9FF 55%, #FFCBE5);
    border: 1px solid rgba(255,255,255,.7);
    box-shadow:
        inset -12px -12px 24px rgba(137,112,206,.15),
        0 0 25px rgba(255,255,255,.6);
}

.transport-detail .hero-sparkle {
    position: absolute;
    z-index: 1;
    color: white;
    text-shadow: 0 0 12px rgba(255,255,255,.95);
    pointer-events: none;
    animation: sparkle 3s ease-in-out infinite;
}

.transport-detail .hero-star-one {
    right: 185px;
    top: 25px;
    font-size: 24px;
}

.transport-detail .hero-star-two {
    right: 30px;
    bottom: 50px;
    font-size: 18px;
    animation-delay: .7s;
}

.transport-detail .hero-star-three {
    right: 45px;
    top: 100px;
    font-size: 13px;
    animation-delay: 1.3s;
}

.transport-detail .hero-star-four {
    right: 270px;
    bottom: 25px;
    font-size: 12px;
    animation-delay: .5s;
}

.transport-detail .trip-content {
    position: relative;
    z-index: 2;
    min-width: 0;
}

.transport-detail .trip-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border: 1px solid rgba(255,255,255,.75);
    border-radius: 30px;
    background: rgba(255,255,255,.45);
    color: #7869B2;
    font-size: 10px;
    letter-spacing: 1.5px;
    font-weight: 800;
    backdrop-filter: blur(8px);
}

.transport-detail .trip-label span {
    color: #A18BF9;
}

.transport-detail .trip-hero h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(24px, 4vw, 34px);
    margin: 15px 0 10px;
    color: #4D456F;
    letter-spacing: -.6px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.transport-detail .trip-hero p {
    font-size: 12px;
    color: #716891;
    margin: 0;
    line-height: 1.8;
}

.transport-detail .status-wrap {
    position: relative;
    z-index: 2;
}

.transport-detail .status-caption {
    margin-bottom: 8px;
    text-align: right;
    color: #8277A7;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.transport-detail .status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 17px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    border: 1px solid rgba(255,255,255,.7);
    box-shadow: 0 5px 16px rgba(135,122,190,.08);
}

.transport-detail .status-indicator {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.transport-detail .waiting {
    background: linear-gradient(135deg, #FFF4D9, #FFE8C9);
    color: #AC7C36;
}

.transport-detail .moving {
    background: linear-gradient(135deg, #E0F2FF, #D8E8FF);
    color: #4A83C0;
}

.transport-detail .done {
    background: linear-gradient(135deg, #DFFFF3, #D1F6E8);
    color: #299A7B;
}

/* =========================================
   ROUTE CARD
========================================= */

.transport-detail .route-card,
.transport-detail .info-card {
    background: rgba(255,255,255,.9);
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 23px;
    padding: 27px;
    margin-bottom: 21px;
    box-shadow:
        0 10px 30px rgba(111,97,165,.07),
        0 0 0 1px rgba(222,216,247,.3);
    backdrop-filter: blur(10px);
    animation: galaxyEnter .7s ease both;
}

.transport-detail .route-heading {
    display: flex;
    align-items: center;
    gap: 11px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 800;
    color: #5B537D;
    margin: 0 0 26px;
}

.transport-detail .route-heading .heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border-radius: 13px;
    background: linear-gradient(135deg, #D9EBFF, #E9DDFF);
    color: #8776D3;
    font-size: 19px;
}

.transport-detail .route-point {
    display: flex;
    align-items: center;
    gap: 16px;
}

.transport-detail .route-point small {
    display: block;
    font-size: 10px;
    letter-spacing: 1.4px;
    color: #A09AB5;
    font-weight: 800;
}

.transport-detail .route-point h3 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    line-height: 1.6;
    margin: 6px 0 0;
    color: #5A527D;
    overflow-wrap: anywhere;
}

.transport-detail .point-dot {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    flex-shrink: 0;
}

.transport-detail .origin {
    background: #A99AF5;
    box-shadow:
        0 0 0 5px #E9E1FF,
        0 0 18px rgba(169,154,245,.45);
}

.transport-detail .destination {
    background: #7EDBC5;
    box-shadow:
        0 0 0 5px #DDF8EE,
        0 0 18px rgba(126,219,197,.4);
}

.transport-detail .route-line {
    position: relative;
    width: 1px;
    height: 42px;
    margin: 9px 0 9px 8px;
    border-left: 2px dashed #D9CFF1;
}

.transport-detail .route-line::after {
    content: "✦";
    position: absolute;
    top: 12px;
    left: -7px;
    color: #B5A5EC;
    font-size: 12px;
    background: white;
}

/* =========================================
   INFORMATION CARDS
========================================= */

.transport-detail .detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 21px;
}

.transport-detail .info-card {
    margin-bottom: 0;
    transition:
        transform .22s ease,
        box-shadow .22s ease;
}

.transport-detail .info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(111,97,165,.11);
}

.transport-detail .info-card h3 {
    display: flex;
    align-items: center;
    gap: 11px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px;
    margin: 0 0 19px;
    color: #5B537D;
    font-weight: 800;
}

.transport-detail .info-card .card-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    border-radius: 12px;
    background: linear-gradient(135deg, #E0F1FF, #E9E0FF);
    color: #8979D4;
    font-size: 18px;
}

.transport-detail .info-card .card-icon.pink {
    background: linear-gradient(135deg, #FFE4F0, #E8E0FF);
    color: #C183BD;
}

.transport-detail .info-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding: 14px 0;
    border-bottom: 1px solid #F0ECF8;
    font-size: 12px;
}

.transport-detail .info-row:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}

.transport-detail .info-row span {
    color: #9891AE;
    line-height: 1.7;
}

.transport-detail .info-row strong {
    text-align: right;
    color: #5A527D;
    font-weight: 800;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.transport-detail .notes-card {
    grid-column: 1 / -1;
    background:
        radial-gradient(ellipse at 100% 0%, rgba(235,220,255,.35), transparent 35%),
        rgba(255,255,255,.92);
}

.transport-detail .notes-card p {
    font-size: 12px;
    line-height: 1.9;
    color: #817A9A;
    margin: 0;
    overflow-wrap: anywhere;
}

.transport-detail .empty-notes {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 14px;
    border-radius: 12px;
    background: #F8F5FF;
    color: #A09AB5;
    font-size: 11px;
}

/* =========================================
   ACTION BUTTONS
========================================= */

.transport-detail .detail-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 13px;
    margin-top: 23px;
}

.transport-detail .edit-button,
.transport-detail .delete-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 46px;
    padding: 12px 20px;
    border: 1px solid transparent;
    border-radius: 14px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        background .22s ease;
}

.transport-detail .edit-button {
    color: white;
    background: linear-gradient(115deg, #91CFFF, #A99AF5 52%, #E5A9D4);
    border-color: rgba(255,255,255,.6);
    box-shadow: 0 7px 18px rgba(157,143,220,.2);
}

.transport-detail .edit-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(157,143,220,.3);
}

.transport-detail .delete-button {
    background: linear-gradient(135deg, #FFF0F5, #FFE6EB);
    border-color: #F7D5E2;
    color: #C85F83;
}

.transport-detail .delete-button:hover {
    transform: translateY(-3px);
    background: #FFE2EB;
    box-shadow: 0 8px 18px rgba(224,135,170,.13);
}

.transport-detail .delete-button:active,
.transport-detail .edit-button:active {
    transform: translateY(0);
}

/* =========================================
   ANIMATIONS
========================================= */

@keyframes galaxyEnter {
    from {
        opacity: 0;
        transform: translateY(12px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes sparkle {
    0%, 100% {
        opacity: .65;
        transform: scale(.9);
    }

    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 760px) {
    .transport-detail .detail-heading {
        align-items: flex-start;
    }

    .transport-detail .trip-hero {
        padding: 28px 25px;
    }

    .transport-detail .trip-hero::before {
        right: -140px;
    }

    .transport-detail .trip-hero::after {
        right: -5px;
        opacity: .75;
    }

    .transport-detail .hero-star-one {
        right: 90px;
    }

    .transport-detail .hero-star-four {
        right: 150px;
    }

    .transport-detail .route-card,
    .transport-detail .info-card {
        padding: 22px;
    }
}

@media (max-width: 600px) {
    .transport-detail .detail-heading {
        flex-direction: column;
        align-items: stretch;
    }

    .transport-detail .back-link {
        align-self: flex-start;
    }

    .transport-detail .trip-hero {
        flex-direction: column;
        align-items: flex-start;
        gap: 22px;
        padding: 25px 21px;
        border-radius: 23px;
    }

    .transport-detail .trip-hero h2 {
        font-size: 27px;
    }

    .transport-detail .status-caption {
        text-align: left;
    }

    .transport-detail .detail-grid {
        grid-template-columns: 1fr;
    }

    .transport-detail .notes-card {
        grid-column: auto;
    }

    .transport-detail .detail-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .transport-detail .edit-button,
    .transport-detail .delete-button {
        width: 100%;
    }

    .transport-detail .route-card,
    .transport-detail .info-card {
        padding: 20px;
        border-radius: 20px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .transport-detail *,
    .transport-detail *::before,
    .transport-detail *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="transport-detail">

    {{-- PAGE HEADING --}}
    <div class="detail-heading">
        <div>
            <span class="eyebrow">
                <span>✦</span>
                SIPEKA / DETAIL OPERASIONAL
            </span>

            <h1>Detail Pengangkutan</h1>

            <p>
                Informasi lengkap perjalanan, muatan, armada,
                dan penugasan pengangkutan sampah.
            </p>
        </div>

        <a href="{{ route('admin.transport.index') }}" class="back-link">
            <span>←</span>
            Kembali ke Daftar
        </a>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="notice success">
            ✦ {{ session('success') }}
        </div>
    @endif

    {{-- GALAXY TRIP BANNER --}}
    <section class="trip-hero">

        <span class="hero-sparkle hero-star-one">✦</span>
        <span class="hero-sparkle hero-star-two">✧</span>
        <span class="hero-sparkle hero-star-three">✦</span>
        <span class="hero-sparkle hero-star-four">✧</span>

        <div class="trip-content">

            <span class="trip-label">
                <span>✦</span>
                KODE PENGANGKUTAN
            </span>

            <h2>{{ $wasteTransport->transport_code }}</h2>

            <p>
                Tanggal Pengangkutan :
                {{ $wasteTransport->transport_date?->format('d F Y') ?? '-' }}
            </p>

        </div>

        <div class="status-wrap">
            <div class="status-caption">STATUS PERJALANAN</div>

            <span class="status-pill {{ $statusColors[$status] ?? 'waiting' }}">
                <span class="status-indicator"></span>
                {{ $statusLabels[$status] ?? ucfirst($status) }}
            </span>
        </div>

    </section>

    {{-- ROUTE CARD --}}
    <section class="route-card">

        <h3 class="route-heading">
            <span class="heading-icon">✧</span>
            Rute Perjalanan Pengangkutan
        </h3>

        <div class="route-point">
            <span class="point-dot origin"></span>

            <div>
                <small>LOKASI ASAL</small>
                <h3>{{ $wasteTransport->origin }}</h3>
            </div>
        </div>

        <div class="route-line"></div>

        <div class="route-point">
            <span class="point-dot destination"></span>

            <div>
                <small>LOKASI TUJUAN</small>
                <h3>{{ $wasteTransport->destination }}</h3>
            </div>
        </div>

    </section>

    {{-- DETAIL GRID --}}
    <div class="detail-grid">

        {{-- WASTE INFORMATION --}}
        <section class="info-card">

            <h3>
                <span class="card-icon">✦</span>
                Informasi Muatan
            </h3>

            <div class="info-row">
                <span>Jenis Sampah</span>
                <strong>{{ ucfirst($wasteTransport->waste_type) }}</strong>
            </div>

            <div class="info-row">
                <span>Total Berat</span>
                <strong>
                    {{ number_format($wasteTransport->weight, 2, ',', '.') }} kg
                </strong>
            </div>

            <div class="info-row">
                <span>Tanggal Pengangkutan</span>
                <strong>
                    {{ $wasteTransport->transport_date?->format('d/m/Y') ?? '-' }}
                </strong>
            </div>

        </section>

        {{-- VEHICLE INFORMATION --}}
        <section class="info-card">

            <h3>
                <span class="card-icon pink">✧</span>
                Informasi Armada & Petugas
            </h3>

            <div class="info-row">
                <span>Nomor Kendaraan</span>
                <strong>{{ $wasteTransport->vehicle_number }}</strong>
            </div>

            <div class="info-row">
                <span>Nama Pengemudi</span>
                <strong>{{ $wasteTransport->driver_name }}</strong>
            </div>

            <div class="info-row">
                <span>Petugas Penanggung Jawab</span>
                <strong>
                    {{ $wasteTransport->officer?->name ?? 'Belum ditentukan' }}
                </strong>
            </div>

        </section>

        {{-- TRANSPORT NOTES --}}
        <section class="info-card notes-card">

            <h3>
                <span class="card-icon">✧</span>
                Catatan Pengangkutan
            </h3>

            @if($wasteTransport->description)
                <p>{{ $wasteTransport->description }}</p>
            @else
                <div class="empty-notes">
                    ✧ Tidak ada catatan tambahan untuk pengangkutan ini.
                </div>
            @endif

        </section>

    </div>

    {{-- ACTION BUTTONS --}}
    <div class="detail-actions">

        <a
            href="{{ route('admin.transport.edit', $wasteTransport->id) }}"
            class="edit-button"
        >
            <span>✧</span>
            Edit Jadwal Pengangkutan
            <span>→</span>
        </a>

        <form
            action="{{ route('admin.transport.destroy', $wasteTransport->id) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus jadwal pengangkutan ini? Data yang dihapus tidak dapat dikembalikan.')"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="delete-button">
                Hapus Pengangkutan
            </button>
        </form>

    </div>

</div>

@endsection
