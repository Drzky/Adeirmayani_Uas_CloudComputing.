
@extends('layouts.app')

@section('title', 'Detail Pemilahan')
@section('page-title', 'Detail Pemilahan')

@section('content')
<style>
/* ==========================================
   SIPEKA - CUTE GALAXY DREAMLAND
   DETAIL PEMILAHAN | PASTEL GALAXY UI
========================================== */

.sort-detail-page {
    --blue: #b9e0ff;
    --pink: #ffd2eb;
    --lilac: #ded0ff;
    --purple: #ac96f5;
    --text: #5d527c;
    --muted: #9890ae;

    max-width: 1000px;
    margin: 0 auto;
    padding: 8px 0 35px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}

/* ==========================================
   GALAXY BANNER
========================================== */

.sort-detail-banner {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 255px;
    display: flex;
    align-items: center;
    padding: 38px 42px;
    margin-bottom: 28px;
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,.9);
    background:
        radial-gradient(ellipse at 80% 15%, rgba(255,255,255,.95), transparent 28%),
        radial-gradient(ellipse at 12% 100%, rgba(255,190,229,.72), transparent 40%),
        radial-gradient(ellipse at 95% 95%, rgba(177,211,255,.85), transparent 43%),
        linear-gradient(120deg, #d7efff 0%, #e5ddff 45%, #ffe1f2 100%);
    box-shadow:
        0 15px 38px rgba(180,164,225,.14),
        inset 0 0 35px rgba(255,255,255,.35);
}

.sort-detail-banner::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 360px;
    height: 360px;
    right: 3%;
    top: -190px;
    border-radius: 50%;
    background: rgba(255,255,255,.3);
    box-shadow:
        0 0 0 35px rgba(255,255,255,.13),
        0 0 0 70px rgba(255,255,255,.08);
    animation: galaxyGlow 8s ease-in-out infinite;
}

.sort-detail-banner::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 280px;
    height: 280px;
    bottom: -190px;
    left: 45%;
    border-radius: 50%;
    background: rgba(255,190,229,.4);
    filter: blur(12px);
}

.sort-detail-banner-content {
    position: relative;
    z-index: 3;
    max-width: 570px;
}

.sort-detail-banner-tag {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 8px 15px;
    margin-bottom: 18px;
    border-radius: 30px;
    background: rgba(255,255,255,.5);
    border: 1px solid rgba(255,255,255,.85);
    color: #8e7bb9;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    backdrop-filter: blur(8px);
}

.sort-detail-banner-tag span {
    color: #bc91ed;
    font-size: 15px;
    animation: galaxyTwinkle 2.8s ease-in-out infinite;
}

.sort-detail-banner h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(28px, 4vw, 40px);
    line-height: 1.12;
    letter-spacing: -1.5px;
    font-weight: 800;
    margin: 0 0 15px;
    color: #625580;
}

.sort-detail-banner h1 span {
    background: linear-gradient(90deg, #8099e8, #b58ae0, #e19bc5);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.sort-detail-banner p {
    max-width: 430px;
    color: #84799f;
    font-size: 12px;
    line-height: 1.9;
    margin: 0;
}

/* ==========================================
   PLANET DECORATION
========================================== */

.sort-detail-galaxy {
    position: absolute;
    width: 280px;
    height: 250px;
    right: 25px;
    top: 5px;
    pointer-events: none;
}

.sort-detail-planet {
    position: absolute;
    width: 125px;
    height: 125px;
    right: 75px;
    top: 55px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 28% 22%, #fff 0%, #e9f7ff 12%, transparent 27%),
        linear-gradient(140deg, #b5e0ff 0%, #d3c4ff 50%, #ffd3ed 100%);
    box-shadow:
        inset -13px -14px 22px rgba(149,128,208,.13),
        0 0 30px rgba(255,255,255,.8),
        0 0 55px rgba(194,177,255,.3);
    animation: planetDrift 7s ease-in-out infinite;
}

.sort-detail-planet::before {
    content: "";
    position: absolute;
    width: 155px;
    height: 43px;
    left: -15px;
    top: 42px;
    border: 8px solid rgba(255,255,255,.75);
    border-left-color: rgba(204,183,255,.75);
    border-right-color: rgba(255,196,226,.8);
    border-radius: 50%;
    transform: rotate(-25deg);
    box-shadow: 0 0 15px rgba(255,255,255,.5);
}

.sort-detail-planet::after {
    content: "";
    position: absolute;
    width: 19px;
    height: 19px;
    top: 23px;
    right: 17px;
    border-radius: 50%;
    background: rgba(255,255,255,.65);
    box-shadow:
        -35px 45px 0 -6px rgba(255,255,255,.55),
        20px 65px 0 -8px rgba(255,255,255,.5);
}

.sort-detail-orbit {
    position: absolute;
    width: 225px;
    height: 225px;
    top: 5px;
    right: 25px;
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 50%;
    transform: rotate(30deg) scaleY(.55);
}

.sort-detail-orbit::before {
    content: "";
    position: absolute;
    width: 10px;
    height: 10px;
    left: 35px;
    top: 28px;
    border-radius: 50%;
    background: white;
    box-shadow: 0 0 14px white, 0 0 25px #c9b5ff;
}

.sort-detail-orbit::after {
    content: "";
    position: absolute;
    width: 7px;
    height: 7px;
    right: 25px;
    bottom: 40px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 0 12px #fff;
}

.sort-detail-star {
    position: absolute;
    color: #fff;
    text-shadow: 0 0 10px #fff, 0 0 20px #c4a9ff;
    animation: galaxyTwinkle 3s ease-in-out infinite;
}

.sort-detail-star.star-a {
    top: 22px;
    left: 25px;
    font-size: 22px;
}

.sort-detail-star.star-b {
    bottom: 30px;
    left: 25px;
    font-size: 16px;
    animation-delay: .8s;
}

.sort-detail-star.star-c {
    top: 30px;
    right: 15px;
    font-size: 14px;
    animation-delay: 1.3s;
}

.sort-detail-star.star-d {
    bottom: 15px;
    right: 45px;
    font-size: 24px;
    animation-delay: 1.8s;
}

/* ==========================================
   DETAIL MAIN CARD
========================================== */

.sort-detail-card {
    position: relative;
    overflow: hidden;
    padding: 30px;
    border-radius: 26px;
    border: 1px solid #eee7f8;
    background: rgba(255,255,255,.96);
    box-shadow:
        0 13px 38px rgba(174,159,222,.10),
        0 3px 10px rgba(190,178,226,.05);
}

.sort-detail-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #b8e2ff, #d4c2ff, #ffcde8, #b8e2ff);
    background-size: 200% 100%;
    animation: galaxyGradient 8s linear infinite;
}

/* ==========================================
   CARD HEADER
========================================== */

.sort-detail-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    padding-bottom: 23px;
    border-bottom: 1px solid #f0ebf8;
}

.sort-detail-heading {
    display: flex;
    align-items: center;
    gap: 15px;
}

.sort-detail-heading-icon {
    flex-shrink: 0;
    width: 52px;
    height: 52px;
    display: grid;
    place-items: center;
    border-radius: 17px;
    background: linear-gradient(135deg, #d9efff, #e2d5ff 55%, #ffdeef);
    color: #8879bb;
    font-size: 24px;
    box-shadow: 0 6px 16px rgba(190,173,231,.17);
}

.sort-detail-top h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.5px;
    margin: 0 0 7px;
    color: #625580;
}

.sort-detail-top p {
    font-size: 11px;
    color: #9991ae;
    line-height: 1.7;
    margin: 0;
}

/* ==========================================
   STATUS BADGE
========================================== */

.sort-detail-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    border: 1px solid rgba(255,255,255,.8);
    box-shadow: 0 4px 12px rgba(180,160,220,.08);
}

.sort-detail-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 7px currentColor;
}

.sort-status-menunggu {
    background: #fff1d9;
    color: #c58d3d;
}

.sort-status-diproses {
    background: #e4f3ff;
    color: #609ad2;
}

.sort-status-selesai {
    background: #e6f8ef;
    color: #65a88a;
}

/* ==========================================
   INFORMATION GRID
========================================== */

.sort-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 17px;
    margin-top: 25px;
}

.sort-detail-item {
    position: relative;
    min-width: 0;
    padding: 17px 18px;
    border: 1px solid #eee8f8;
    border-radius: 16px;
    background: linear-gradient(135deg, #fff, #fcfaff);
    transition:
        border-color .22s ease,
        box-shadow .22s ease,
        transform .22s ease;
}

.sort-detail-item:hover {
    border-color: #ded2f6;
    box-shadow: 0 7px 18px rgba(185,168,225,.10);
    transform: translateY(-2px);
}

.sort-detail-item small {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #9993ad;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 9px;
}

.sort-detail-item small::before {
    content: "";
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: linear-gradient(135deg, #a9d8ff, #d4b9ff);
}

.sort-detail-item strong {
    display: block;
    font-size: 12px;
    line-height: 1.8;
    font-weight: 700;
    color: #61567e;
    overflow-wrap: anywhere;
}

.sort-detail-item.full {
    grid-column: 1 / -1;
    background:
        radial-gradient(ellipse at 100% 0%, rgba(224,211,255,.2), transparent 45%),
        linear-gradient(135deg, #fff, #fcfaff);
}

/* ==========================================
   ACTION BUTTONS
========================================== */

.sort-detail-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 28px;
    padding-top: 23px;
    border-top: 1px solid #f0ebf8;
}

.sort-detail-actions form {
    margin: 0;
}

.sort-detail-actions a,
.sort-detail-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 21px;
    border: 0;
    border-radius: 13px;
    text-decoration: none;
    font: 700 11px 'DM Sans', sans-serif;
    cursor: pointer;
    transition:
        transform .2s ease,
        box-shadow .2s ease,
        background .2s ease;
}

.sort-secondary {
    color: #81769d;
    background: #f5f1fb;
    border: 1px solid #ebe4f7 !important;
}

.sort-secondary:hover {
    background: #eee7fa;
    transform: translateY(-2px);
}

.sort-primary {
    color: #fff;
    background: linear-gradient(110deg, #91cfff, #b29cf6 55%, #e5a4d0);
    box-shadow: 0 7px 18px rgba(180,157,233,.25);
}

.sort-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 24px rgba(180,157,233,.35);
}

.sort-danger {
    color: #ca7194;
    background: linear-gradient(110deg, #fff0f5, #ffe3ed);
    border: 1px solid #f8d8e7 !important;
}

.sort-danger:hover {
    transform: translateY(-2px);
    background: #ffe1ed;
    box-shadow: 0 7px 16px rgba(226,157,190,.15);
}

.sort-detail-actions a:active,
.sort-detail-actions button:active {
    transform: translateY(0);
}

/* ==========================================
   LIGHTWEIGHT ANIMATIONS
========================================== */

@keyframes planetDrift {
    0%, 100% {
        transform: translateY(0) rotate(-3deg);
    }
    50% {
        transform: translateY(-10px) rotate(3deg);
    }
}

@keyframes galaxyTwinkle {
    0%, 100% {
        opacity: .55;
        transform: scale(.9);
    }
    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}

@keyframes galaxyGlow {
    0%, 100% {
        transform: scale(1);
        opacity: .65;
    }
    50% {
        transform: scale(1.05);
        opacity: .9;
    }
}

@keyframes galaxyGradient {
    0% {
        background-position: 0% 50%;
    }
    100% {
        background-position: 200% 50%;
    }
}

/* ==========================================
   RESPONSIVE
========================================== */

@media (max-width: 760px) {
    .sort-detail-banner {
        min-height: 225px;
        padding: 30px;
        border-radius: 24px;
    }

    .sort-detail-galaxy {
        right: -45px;
        opacity: .65;
        transform: scale(.82);
    }

    .sort-detail-banner-content {
        max-width: 80%;
    }

    .sort-detail-card {
        padding: 25px;
        border-radius: 23px;
    }
}

@media (max-width: 550px) {
    .sort-detail-page {
        padding: 5px 0 25px;
    }

    .sort-detail-banner {
        min-height: 195px;
        padding: 24px 21px;
        margin-bottom: 20px;
    }

    .sort-detail-banner-content {
        max-width: 100%;
    }

    .sort-detail-banner h1 {
        font-size: 28px;
    }

    .sort-detail-banner p {
        max-width: 260px;
        font-size: 11px;
    }

    .sort-detail-galaxy {
        right: -115px;
        top: 15px;
        opacity: .35;
        transform: scale(.68);
    }

    .sort-detail-card {
        padding: 20px 17px;
    }

    .sort-detail-top {
        align-items: flex-start;
    }

    .sort-detail-heading {
        gap: 12px;
    }

    .sort-detail-top h2 {
        font-size: 18px;
    }

    .sort-detail-grid {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .sort-detail-item.full {
        grid-column: auto;
    }

    .sort-detail-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .sort-detail-actions a,
    .sort-detail-actions button {
        width: 100%;
        box-sizing: border-box;
    }

    .sort-detail-actions form {
        width: 100%;
    }
}

/* Respect reduced motion preference */

@media (prefers-reduced-motion: reduce) {
    .sort-detail-page *,
    .sort-detail-page *::before,
    .sort-detail-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="sort-detail-page">

    {{-- CUTE GALAXY DREAMLAND BANNER --}}
    <section class="sort-detail-banner">
        <div class="sort-detail-banner-content">

            <div class="sort-detail-banner-tag">
                <span>✦</span>
                SIPEKA GALAXY
                <span>✧</span>
            </div>

            <h1>Detail Aktivitas<br><span>Pemilahan Sampah</span></h1>

            <p>
                Lihat informasi lengkap aktivitas pemilahan sampah.
                Setiap data tersimpan menjadi bagian dari perjalanan
                menuju lingkungan yang lebih bersih.
            </p>

        </div>

        <div class="sort-detail-galaxy" aria-hidden="true">
            <div class="sort-detail-orbit"></div>
            <div class="sort-detail-planet"></div>
            <span class="sort-detail-star star-a">✦</span>
            <span class="sort-detail-star star-b">✧</span>
            <span class="sort-detail-star star-c">✦</span>
            <span class="sort-detail-star star-d">✧</span>
        </div>
    </section>

    {{-- DETAIL CARD --}}
    <section class="sort-detail-card">

        <div class="sort-detail-top">

            <div class="sort-detail-heading">
                <div class="sort-detail-heading-icon">✧</div>

                <div>
                    <h2>Informasi Pemilahan</h2>
                    <p>Kode aktivitas: {{ $wasteSorting->sorting_code }}</p>
                </div>
            </div>

            <span class="sort-detail-badge
                @if($wasteSorting->status == 'menunggu')
                    sort-status-menunggu
                @elseif($wasteSorting->status == 'diproses')
                    sort-status-diproses
                @elseif($wasteSorting->status == 'selesai')
                    sort-status-selesai
                @endif
            ">
                {{ ucfirst($wasteSorting->status) }}
            </span>

        </div>

        {{-- INFORMATION GRID --}}
        <div class="sort-detail-grid">

            <div class="sort-detail-item">
                <small>Kode Pemilahan</small>
                <strong>{{ $wasteSorting->sorting_code }}</strong>
            </div>

            <div class="sort-detail-item">
                <small>Tanggal Pemilahan</small>
                <strong>{{ $wasteSorting->sorting_date?->format('d F Y') }}</strong>
            </div>

            <div class="sort-detail-item">
                <small>Data Sampah Asal</small>
                <strong>{{ $wasteSorting->wasteRecord?->waste_name ?? '-' }}</strong>
            </div>

            <div class="sort-detail-item">
                <small>Kode Sampah Asal</small>
                <strong>{{ $wasteSorting->wasteRecord?->waste_code ?? '-' }}</strong>
            </div>

            <div class="sort-detail-item">
                <small>Jenis Sampah</small>
                <strong>{{ ucfirst($wasteSorting->waste_type) }}</strong>
            </div>

            <div class="sort-detail-item">
                <small>Berat Dipilah</small>
                <strong>{{ number_format((float)$wasteSorting->weight,2,',','.') }} kg</strong>
            </div>

            <div class="sort-detail-item">
                <small>Petugas Penanggung Jawab</small>
                <strong>{{ $wasteSorting->officer?->name ?? 'Belum ditentukan' }}</strong>
            </div>

            <div class="sort-detail-item">
                <small>Status Pemilahan</small>
                <strong>{{ ucfirst($wasteSorting->status) }}</strong>
            </div>

            <div class="sort-detail-item full">
                <small>Keterangan Aktivitas</small>
                <strong>{{ $wasteSorting->description ?: 'Tidak ada keterangan.' }}</strong>
            </div>

        </div>

        {{-- ACTION BUTTONS --}}
        <div class="sort-detail-actions">

            <a href="{{ route('admin.pemilahan.index') }}" class="sort-secondary">
                Kembali
            </a>

            <a href="{{ route('admin.pemilahan.edit',$wasteSorting->id) }}" class="sort-primary">
                <span>✦</span> Edit Data
            </a>

            <form method="POST"
                  action="{{ route('admin.pemilahan.destroy',$wasteSorting->id) }}"
                  onsubmit="return confirm('Hapus data pemilahan ini?')">

                @csrf
                @method('DELETE')

                <button class="sort-danger" type="submit">
                    Hapus Data
                </button>

            </form>

        </div>

    </section>

</div>
@endsection
