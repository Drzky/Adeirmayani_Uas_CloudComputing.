
@extends('layouts.app')

@section('title', 'Detail Catatan Sampah')
@section('page-title', 'Detail Catatan Sampah')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Space+Grotesk:wght@500;600;700&display=swap');

.petugas-detail {
    --purple: #9675FF;
    --purple-dark: #7755E9;
    --pink: #FF9ED2;
    --blue: #83CFFF;
    --cyan: #80F0E7;
    --lavender: #E9DFFF;
    --ink: #51436D;
    --muted: #9C91B5;

    max-width: 1150px;
    margin: 0 auto;
    padding: 10px 5px 35px;
    color: var(--ink);
    font-family: 'Nunito', sans-serif;
    position: relative;
    isolation: isolate;
}

/* ===== GALAXY BACKGROUND ===== */

.petugas-detail::before {
    content: '';
    position: fixed;
    width: 520px;
    height: 520px;
    top: 5%;
    right: -180px;
    background: radial-gradient(circle,
        rgba(192,164,255,.22),
        rgba(255,177,222,.13) 45%,
        transparent 70%);
    border-radius: 50%;
    z-index: -2;
    pointer-events: none;
    animation: pdNebula 12s ease-in-out infinite alternate;
}

.petugas-detail::after {
    content: '';
    position: fixed;
    width: 480px;
    height: 480px;
    bottom: -160px;
    left: -180px;
    background: radial-gradient(circle,
        rgba(131,207,255,.2),
        rgba(128,240,231,.12) 45%,
        transparent 70%);
    border-radius: 50%;
    z-index: -2;
    pointer-events: none;
    animation: pdNebula 15s ease-in-out infinite alternate-reverse;
}

@keyframes pdNebula {
    from { transform: translate(0,0) scale(1); }
    to { transform: translate(35px,-25px) scale(1.15); }
}

@keyframes pdFloat {
    0%,100% { transform: translateY(0) rotate(-3deg); }
    50% { transform: translateY(-15px) rotate(4deg); }
}

@keyframes pdTwinkle {
    0%,100% { opacity: .3; transform: scale(.7); }
    50% { opacity: 1; transform: scale(1.3); }
}

@keyframes pdOrbit {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes pdShimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

@keyframes pdEntrance {
    from { opacity: 0; transform: translateY(25px) scale(.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes pdGlow {
    0%,100% { box-shadow: 0 0 15px rgba(151,117,255,.12); }
    50% { box-shadow: 0 0 30px rgba(151,117,255,.3); }
}

/* ===== DECOR GALAXY ===== */

.pd-galaxy-decor {
    position: absolute;
    top: 130px;
    right: 15px;
    width: 125px;
    height: 125px;
    pointer-events: none;
    z-index: -1;
    animation: pdFloat 7s ease-in-out infinite;
}

.pd-planet {
    width: 70px;
    height: 70px;
    position: absolute;
    top: 28px;
    left: 25px;
    border-radius: 50%;
    background: linear-gradient(135deg,#FFC5E7,#D5B9FF 55%,#9CD9FF);
    box-shadow:
        inset -12px -12px 20px rgba(121,92,201,.16),
        0 10px 30px rgba(174,139,255,.25);
}

.pd-planet::before {
    content: '';
    position: absolute;
    width: 100px;
    height: 25px;
    left: -15px;
    top: 22px;
    border: 5px solid rgba(151,117,255,.55);
    border-left-color: rgba(255,158,210,.65);
    border-right-color: rgba(131,207,255,.65);
    border-radius: 50%;
    transform: rotate(-25deg);
}

.pd-planet::after {
    content: '✦';
    position: absolute;
    top: -18px;
    right: -15px;
    color: #FFB1D8;
    font-size: 20px;
    animation: pdTwinkle 2s infinite;
}

.pd-star {
    position: absolute;
    color: #C0A5FF;
    animation: pdTwinkle 2.5s ease-in-out infinite;
}

.pd-star:nth-child(2) { top: 0; left: 10px; font-size: 18px; }
.pd-star:nth-child(3) { bottom: 0; right: 0; font-size: 22px; animation-delay: .8s; }
.pd-star:nth-child(4) { top: 15px; right: 0; font-size: 12px; animation-delay: 1.3s; }

/* ===== TOP HEADER ===== */

.pd-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 28px;
    animation: pdEntrance .7s ease both;
}

.pd-heading {
    position: relative;
    z-index: 1;
}

.pd-heading small {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #9675E9;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.7px;
    text-transform: uppercase;
    background: linear-gradient(135deg,#F3E9FF,#E4F5FF);
    border: 1px solid #E8DCFF;
    border-radius: 30px;
    padding: 8px 13px;
}

.pd-heading small::before {
    content: '✦';
    color: #FF9ED2;
}

.pd-heading h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(25px,4vw,35px);
    font-weight: 700;
    margin: 13px 0 8px;
    letter-spacing: -1.2px;
    background: linear-gradient(110deg,#7955DF,#B06EEB,#55B7ED);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.pd-heading p {
    color: #A39AB8;
    font-size: 12px;
    margin: 0;
}

.pd-back {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 12px 18px;
    border: 1px solid #E7DDFB;
    border-radius: 15px;
    color: #8569D0;
    text-decoration: none;
    font-size: 11px;
    font-weight: 900;
    background: rgba(255,255,255,.85);
    box-shadow: 0 8px 20px rgba(137,110,206,.08);
    transition: .35s;
}

.pd-back:hover {
    transform: translateY(-4px);
    background: linear-gradient(135deg,#F2E9FF,#E9F7FF);
    box-shadow: 0 12px 25px rgba(137,110,206,.18);
}

/* ===== OVERVIEW ===== */

.pd-overview {
    display: grid;
    grid-template-columns: minmax(0,1fr) 245px;
    gap: 20px;
    margin-bottom: 22px;
    animation: pdEntrance .8s ease both;
}

.pd-main-card {
    background:
        radial-gradient(circle at 85% 15%,rgba(255,255,255,.7),transparent 28%),
        linear-gradient(125deg,#E6D8FF 0%,#F8DDF4 48%,#D9F1FF 100%);
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 27px;
    padding: 30px;
    position: relative;
    overflow: hidden;
    min-height: 190px;
    box-shadow:
        0 18px 40px rgba(158,126,224,.13),
        inset 0 1px 0 white;
    transition: .4s;
}

.pd-main-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 45px rgba(158,126,224,.2);
}

.pd-main-card::before {
    content: '✧';
    position: absolute;
    font-size: 130px;
    right: 20px;
    bottom: -35px;
    color: rgba(255,255,255,.55);
    animation: pdFloat 8s ease-in-out infinite;
}

.pd-main-card::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 180px;
    right: -70px;
    top: -85px;
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 50%;
    box-shadow: 0 0 0 20px rgba(255,255,255,.18),
                0 0 0 40px rgba(255,255,255,.13);
}

.pd-main-label {
    color: #8B6ACB;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 2px;
    position: relative;
    z-index: 2;
}

.pd-code {
    font-family: 'Space Grotesk',sans-serif;
    font-size: clamp(24px,4vw,32px);
    font-weight: 700;
    margin: 16px 0 12px;
    color: #654CA2;
    position: relative;
    z-index: 2;
    overflow-wrap: anywhere;
}

.pd-date {
    color: #947AAE;
    font-size: 11px;
    position: relative;
    z-index: 2;
}

.pd-date strong {
    color: #755BAE;
}

.pd-status-card {
    background: rgba(255,255,255,.85);
    backdrop-filter: blur(15px);
    border: 1px solid #F0E5FF;
    border-radius: 27px;
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    box-shadow: 0 15px 35px rgba(150,117,255,.1);
    animation: pdGlow 5s infinite;
    transition: .3s;
}

.pd-status-card:hover {
    transform: translateY(-4px) rotate(.5deg);
}

.pd-status-label {
    font-size: 10px;
    color: #A39AB8;
    font-weight: 900;
    letter-spacing: 1.2px;
    margin-bottom: 17px;
}

.pd-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    width: fit-content;
    padding: 10px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 900;
    box-shadow: 0 5px 15px rgba(0,0,0,.04);
}

.pd-status::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 8px currentColor;
}

.status-menunggu {
    color: #D69A43;
    background: linear-gradient(135deg,#FFF4DB,#FFF9EA);
    border: 1px solid #FFE5B3;
}

.status-diproses {
    color: #648DDC;
    background: linear-gradient(135deg,#E6F2FF,#F0F8FF);
    border: 1px solid #D2E6FF;
}

.status-selesai {
    color: #39A982;
    background: linear-gradient(135deg,#DDFBF0,#F0FFF9);
    border: 1px solid #C8F3E2;
}

/* ===== CONTENT CARDS ===== */

.pd-content-card {
    background: rgba(255,255,255,.88);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(235,225,255,.95);
    border-radius: 25px;
    padding: 27px;
    margin-bottom: 20px;
    box-shadow:
        0 12px 35px rgba(120,91,190,.07),
        inset 0 1px 0 rgba(255,255,255,.95);
    position: relative;
    overflow: hidden;
    animation: pdEntrance .8s ease both;
    transition: .35s;
}

.pd-content-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 45px rgba(120,91,190,.12);
}

.pd-content-card:nth-of-type(2) {
    animation-delay: .1s;
}

.pd-content-card:nth-of-type(3) {
    animation-delay: .2s;
}

.pd-content-card:nth-of-type(4) {
    animation-delay: .3s;
}

.pd-content-card::after {
    content: '';
    position: absolute;
    width: 130px;
    height: 130px;
    right: -70px;
    bottom: -70px;
    border-radius: 50%;
    background: radial-gradient(circle,#E8DEFF,transparent 70%);
    opacity: .5;
    pointer-events: none;
}

.pd-section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 22px;
    position: relative;
    z-index: 1;
}

.pd-section-icon {
    width: 48px;
    height: 48px;
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg,#E6D8FF,#F8DDF4,#D9F1FF);
    color: #8864DB;
    font-size: 23px;
    box-shadow: 0 8px 18px rgba(160,126,226,.12);
    transition: .4s;
}

.pd-content-card:hover .pd-section-icon {
    transform: rotate(-8deg) scale(1.08);
}

.pd-section-heading h2 {
    font-family: 'Space Grotesk',sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #69558D;
    margin: 0 0 5px;
}

.pd-section-heading p {
    color: #AAA0BD;
    font-size: 10px;
    margin: 0;
}

/* ===== DATA GRID ===== */

.pd-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 0 25px;
    position: relative;
    z-index: 1;
}

.pd-item {
    padding: 17px 0;
    border-bottom: 1px dashed #EAE2F7;
    min-width: 0;
    transition: .3s;
}

.pd-item:hover {
    padding-left: 8px;
    border-bottom-color: #C6B0FF;
}

.pd-item.full {
    grid-column: 1/-1;
}

.pd-item label {
    display: block;
    color: #A79CB9;
    font-size: 10px;
    font-weight: 800;
    margin-bottom: 9px;
    letter-spacing: .3px;
}

.pd-item strong {
    display: block;
    color: #625374;
    font-size: 12px;
    font-weight: 900;
    overflow-wrap: anywhere;
}

.pd-type {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 900;
    border: 1px solid transparent;
}

.pd-type::before {
    content: '✦';
    font-size: 9px;
}

.type-organik {
    color: #319D78;
    background: linear-gradient(135deg,#DDFBF0,#F0FFF9);
    border-color: #C9F2E3;
}

.type-anorganik {
    color: #8761D7;
    background: linear-gradient(135deg,#EDE4FF,#F8F2FF);
    border-color: #E1D3FF;
}

.type-residu {
    color: #D56F94;
    background: linear-gradient(135deg,#FFE5F0,#FFF5FA);
    border-color: #FFD6E7;
}

.pd-weight {
    color: #8561D8 !important;
    font-family: 'Space Grotesk',sans-serif;
    font-size: 23px !important;
    background: linear-gradient(90deg,#8761D8,#5FBDEB);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ===== DESCRIPTION ===== */

.pd-description {
    background: linear-gradient(135deg,#F6F0FF,#FDF4FB,#F0FAFF);
    border: 1px solid #EDE2FF;
    border-radius: 17px;
    padding: 20px;
    color: #746483;
    font-size: 12px;
    line-height: 1.9;
    white-space: pre-line;
    position: relative;
    z-index: 1;
}

.pd-description::before {
    content: '✧  CATATAN';
    display: block;
    color: #9B7ADB;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

/* ===== TIMELINE ===== */

.pd-timeline {
    position: relative;
    padding-left: 22px;
    border-left: 2px dashed #DCCBFF;
    margin-left: 8px;
}

.pd-timeline-item {
    position: relative;
    padding: 0 0 24px 15px;
}

.pd-timeline-item:last-child {
    padding-bottom: 0;
}

.pd-timeline-item::before {
    content: '✦';
    position: absolute;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg,#C8B2FF,#F7BCE0,#A9E2FF);
    color: white;
    font-size: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    left: -35px;
    top: -3px;
    box-shadow: 0 0 0 5px #F8F4FF,0 5px 15px rgba(150,117,255,.2);
}

.pd-timeline-item strong {
    display: block;
    color: #75618D;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 6px;
}

.pd-timeline-item span {
    color: #A79BB9;
    font-size: 10px;
}

/* ===== BUTTONS ===== */

.pd-actions {
    display: flex;
    justify-content: flex-end;
    gap: 13px;
    flex-wrap: wrap;
    margin-top: 27px;
    animation: pdEntrance .9s ease both;
}

.pd-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    padding: 14px 22px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 900;
    text-decoration: none;
    transition: .35s;
    position: relative;
    overflow: hidden;
}

.pd-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -120%;
    width: 100%;
    height: 100%;
    background: linear-gradient(100deg,transparent,rgba(255,255,255,.4),transparent);
    transition: .5s;
}

.pd-btn:hover::before {
    left: 120%;
}

.pd-btn:hover {
    transform: translateY(-5px) scale(1.03);
}

.pd-btn-edit {
    background: linear-gradient(115deg,#9471F5,#C27CEB,#72C8F5);
    background-size: 200% 100%;
    color: white;
    border: 1px solid rgba(255,255,255,.6);
    box-shadow: 0 10px 25px rgba(148,113,245,.25);
}

.pd-btn-edit:hover {
    background-position: 100% 0;
    box-shadow: 0 15px 30px rgba(148,113,245,.35);
}

.pd-btn-back {
    background: rgba(255,255,255,.9);
    border: 1px solid #E6DDF8;
    color: #9278CB;
    box-shadow: 0 8px 20px rgba(130,105,195,.07);
}

.pd-btn-back:hover {
    background: linear-gradient(135deg,#F1E8FF,#EAF8FF);
}

/* ===== RESPONSIVE ===== */

@media(max-width:800px) {
    .pd-overview {
        grid-template-columns: 1fr;
    }

    .pd-status-card {
        min-height: 120px;
    }

    .pd-galaxy-decor {
        opacity: .55;
        transform: scale(.75);
        transform-origin: top right;
    }
}

@media(max-width:600px) {
    .petugas-detail {
        padding: 5px 0 25px;
    }

    .pd-top {
        align-items: flex-start;
        margin-bottom: 22px;
    }

    .pd-heading h1 {
        font-size: 26px;
    }

    .pd-main-card {
        padding: 24px;
        min-height: 165px;
        border-radius: 23px;
    }

    .pd-code {
        font-size: 24px;
    }

    .pd-content-card {
        padding: 20px;
        border-radius: 22px;
    }

    .pd-grid {
        grid-template-columns: 1fr;
    }

    .pd-item.full {
        grid-column: auto;
    }

    .pd-section-heading h2 {
        font-size: 14px;
    }

    .pd-galaxy-decor {
        top: 170px;
        right: -5px;
        opacity: .35;
    }

    .pd-actions {
        flex-direction: column-reverse;
    }

    .pd-btn {
        width: 100%;
        box-sizing: border-box;
    }
}

@media(prefers-reduced-motion:reduce) {
    .petugas-detail *,
    .petugas-detail *::before,
    .petugas-detail *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>

<div class="petugas-detail">

    {{-- FLOATING GALAXY PLANET --}}
    <div class="pd-galaxy-decor">
        <div class="pd-planet"></div>
        <span class="pd-star">✦</span>
        <span class="pd-star">✧</span>
        <span class="pd-star">✦</span>
    </div>

    {{-- HEADER --}}
    <div class="pd-top">
        <div class="pd-heading">
            <small>SIPEKA / Riwayat Pencatatan</small>
            <h1>Detail Catatan Sampah </h1>
            <p>Jelajahi informasi lengkap dari catatan sampah yang telah kamu buat.</p>
        </div>

        <a href="{{ route('petugas.waste.index') }}" class="pd-back">
            <span></span> Kembali ke daftar
        </a>
    </div>

    {{-- OVERVIEW --}}
    <div class="pd-overview">

        <div class="pd-main-card">
            <div class="pd-main-label">✦ IDENTITAS PENCATATAN</div>

            <div class="pd-code">
                {{ $wasteRecord->waste_code }}
            </div>

            <div class="pd-date">
                Dicatat pada
                <strong>
                    {{ $wasteRecord->created_at?->format('d F Y, H:i') ?? '-' }}
                </strong>
            </div>
        </div>

        <div class="pd-status-card">
            <span class="pd-status-label">✧ STATUS PENANGANAN</span>

            <div>
                <span class="pd-status status-{{ $wasteRecord->status }}">
                    {{ ucfirst($wasteRecord->status) }}
                </span>
            </div>
        </div>

    </div>

    {{-- INFORMASI SAMPAH --}}
    <div class="pd-content-card">

        <div class="pd-section-heading">
            <div class="pd-section-icon">♻</div>
            <div>
                <h2>Informasi Sampah</h2>
                <p>Data utama hasil penerimaan dan pemeriksaan sampah.</p>
            </div>
        </div>

        <div class="pd-grid">

            <div class="pd-item">
                <label>✦ Tanggal Masuk</label>
                <strong>
                    {{ $wasteRecord->received_date?->format('d F Y') ?? '-' }}
                </strong>
            </div>

            <div class="pd-item">
                <label>✦ Nama Sampah</label>
                <strong>{{ $wasteRecord->waste_name }}</strong>
            </div>

            <div class="pd-item">
                <label>✦ Kategori Sampah</label>
                <strong>
                    <span class="pd-type type-{{ $wasteRecord->waste_type }}">
                        {{ ucfirst($wasteRecord->waste_type) }}
                    </span>
                </strong>
            </div>

            <div class="pd-item">
                <label>✦ Asal atau Sumber Sampah</label>
                <strong>{{ $wasteRecord->source }}</strong>
            </div>

            <div class="pd-item">
                <label>✦ Berat Sampah</label>
                <strong class="pd-weight">
                    {{ number_format((float) $wasteRecord->weight, 2, ',', '.') }}
                    {{ $wasteRecord->unit }}
                </strong>
            </div>

            <div class="pd-item">
                <label>✦ Lokasi Penyimpanan</label>
                <strong>{{ $wasteRecord->storage_location ?: '-' }}</strong>
            </div>

        </div>

    </div>

    {{-- RIWAYAT --}}
    <div class="pd-content-card">

        <div class="pd-section-heading">
            <div class="pd-section-icon">🪐</div>
            <div>
                <h2>Riwayat Pencatatan</h2>
                <p>Informasi petugas dan waktu perubahan data.</p>
            </div>
        </div>

        <div class="pd-grid">

            <div class="pd-item">
                <label>✦ Dicatat Oleh</label>
                <strong>
                    {{ $wasteRecord->recorder?->name ?? 'Tidak diketahui' }}
                </strong>
            </div>

            <div class="pd-item">
                <label>✦ Terakhir Diperbarui</label>
                <strong>
                    {{ $wasteRecord->updated_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

        </div>

        <div class="pd-timeline" style="margin-top:25px;">

            <div class="pd-timeline-item">
                <strong>Data berhasil dibuat ✨</strong>
                <span>
                    {{ $wasteRecord->created_at?->format('d F Y, H:i') ?? '-' }}
                </span>
            </div>

            <div class="pd-timeline-item">
                <strong>Pembaruan terakhir 🪄</strong>
                <span>
                    {{ $wasteRecord->updated_at?->format('d F Y, H:i') ?? '-' }}
                </span>
            </div>

        </div>

    </div>

    {{-- KETERANGAN --}}
    <div class="pd-content-card">

        <div class="pd-section-heading">
            <div class="pd-section-icon">💌</div>
            <div>
                <h2>Keterangan Tambahan</h2>
                <p>Catatan kondisi atau informasi pendukung.</p>
            </div>
        </div>

        <div class="pd-description">
            {{ $wasteRecord->description ?: 'Tidak ada keterangan tambahan.' }}
        </div>

    </div>

    {{-- ACTIONS --}}
    <div class="pd-actions">

        <a href="{{ route('petugas.waste.index') }}" class="pd-btn pd-btn-back">
            <span></span> Kembali ke Daftar
        </a>

        <a
            href="{{ route('petugas.waste.edit', $wasteRecord->id) }}"
            class="pd-btn pd-btn-edit"
        >
            <span>✎</span> Edit Catatan 
        </a>

    </div>

</div>

@endsection
