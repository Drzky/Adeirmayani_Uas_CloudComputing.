
@extends('layouts.app')

@section('title', 'Detail Data Sampah')
@section('page-title', 'Detail Data Sampah')

@section('content')

<div class="waste-detail-page">

    {{-- BACKGROUND GALAXY GLOW --}}
    <div class="wd-bg-glow wd-glow-blue"></div>
    <div class="wd-bg-glow wd-glow-pink"></div>

    @php
        $statusLabels = [
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
        ];

        $statusLabel = $statusLabels[$wasteRecord->status] ?? ucfirst($wasteRecord->status);
    @endphp

    {{-- ==================================================
         GALAXY HERO BANNER
    =================================================== --}}
    <section class="wd-hero">

        <div class="wd-hero-inner">

            <div class="wd-hero-content">

                <div class="wd-eyebrow">
                    <span class="wd-eyebrow-star">✦</span>
                    SIPEKA / WASTE MANAGEMENT
                    <span class="wd-eyebrow-star">✧</span>
                </div>

                <h1>
                    Detail Data<br>
                    <span>Sampah</span>
                </h1>

                <p>
                    Jelajahi informasi lengkap pencatatan sampah
                    yang tersimpan dalam sistem SIPEKA.
                    Semua data dalam satu ruang pengelolaan.
                </p>

                <div class="wd-hero-bottom">

                    <div class="wd-hero-mini">
                        <span class="wd-mini-dot"></span>
                        Waste Record Details
                    </div>

                    <div class="wd-hero-divider"></div>

                    <span class="wd-hero-decoration">✦</span>
                    Smart & Sustainable
                </div>

            </div>

            {{-- GALAXY PLANET --}}
            <div class="wd-space-art">

                <div class="wd-nebula"></div>

                <div class="wd-orbit wd-orbit-a"></div>
                <div class="wd-orbit wd-orbit-b"></div>
                <div class="wd-orbit wd-orbit-c"></div>

                <div class="wd-planet wd-main-planet">

                    <div class="wd-planet-light"></div>

                    <div class="wd-planet-cloud wd-cloud-a"></div>
                    <div class="wd-planet-cloud wd-cloud-b"></div>
                    <div class="wd-planet-cloud wd-cloud-c"></div>

                    <div class="wd-planet-shine"></div>

                </div>

                <div class="wd-mini-planet"></div>

                <div class="wd-star wd-star-a">✦</div>
                <div class="wd-star wd-star-b">✧</div>
                <div class="wd-star wd-star-c">✦</div>
                <div class="wd-star wd-star-d">✧</div>
                <div class="wd-star wd-star-e">✦</div>

                <div class="wd-floating-dot wd-dot-a"></div>
                <div class="wd-floating-dot wd-dot-b"></div>

            </div>

            <a href="{{ route('admin.waste.index') }}" class="wd-hero-back">
                <span>←</span>
                Kembali
            </a>

        </div>

        <div class="wd-hero-bottom-line"></div>

    </section>

    {{-- ==================================================
         RECORD OVERVIEW
    =================================================== --}}
    <section class="wd-overview">

        <div class="wd-overview-icon">
            <div class="wd-overview-icon-inner">
                ✦
            </div>
        </div>

        <div class="wd-overview-info">

            <span class="wd-overview-label">
                KODE DATA SAMPAH
            </span>

            <h2>{{ $wasteRecord->waste_code }}</h2>

            <p>
                ✧ Data tercatat pada
                {{ $wasteRecord->created_at?->format('d/m/Y H:i') ?? '-' }}
            </p>

        </div>

        <div class="wd-overview-status">

            <span class="wd-status-caption">STATUS DATA</span>

            <span class="wd-status-badge wd-status-{{ $wasteRecord->status }}">

                <span class="wd-status-dot"></span>

                {{ $statusLabel }}

            </span>

        </div>

    </section>

    {{-- ==================================================
         MAIN INFORMATION CARD
    =================================================== --}}
    <section class="wd-main-card">

        <div class="wd-card-top-line"></div>

        {{-- CARD TITLE --}}
        <div class="wd-card-heading">

            <div class="wd-heading-icon wd-heading-blue">
                <span>01</span>
            </div>

            <div class="wd-heading-text">
                <h3>Informasi Sampah</h3>
                <p>Rincian data sampah yang tercatat dalam sistem.</p>
            </div>

            <div class="wd-heading-sparkle">✧</div>

        </div>

        {{-- INFORMATION GRID --}}
        <div class="wd-info-grid">

            {{-- TANGGAL --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-blue">
                    <span>01</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Tanggal Masuk</span>

                    <strong>
                        {{ $wasteRecord->received_date?->format('d/m/Y') ?? '-' }}
                    </strong>

                </div>

                <div class="wd-item-star">✧</div>

            </div>

            {{-- NAMA --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-pink">
                    <span>02</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Nama Sampah</span>

                    <strong>
                        {{ $wasteRecord->waste_name }}
                    </strong>

                </div>

                <div class="wd-item-star">✦</div>

            </div>

            {{-- JENIS --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-lilac">
                    <span>03</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Jenis Sampah</span>

                    <strong>

                        <span class="wd-type-badge wd-type-{{ $wasteRecord->waste_type }}">
                            <span class="wd-type-dot"></span>
                            {{ ucfirst($wasteRecord->waste_type) }}
                        </span>

                    </strong>

                </div>

                <div class="wd-item-star">✧</div>

            </div>

            {{-- SUMBER --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-peach">
                    <span>04</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Sumber Sampah</span>

                    <strong>
                        {{ $wasteRecord->source }}
                    </strong>

                </div>

                <div class="wd-item-star">✦</div>

            </div>

            {{-- BERAT --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-blue">
                    <span>05</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Berat Sampah</span>

                    <strong class="wd-weight-value">

                        {{ number_format((float) $wasteRecord->weight, 2, ',', '.') }}

                        <span>{{ $wasteRecord->unit }}</span>

                    </strong>

                </div>

                <div class="wd-item-star">✧</div>

            </div>

            {{-- LOKASI --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-pink">
                    <span>06</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Lokasi Penyimpanan</span>

                    <strong>
                        {{ $wasteRecord->storage_location ?: '-' }}
                    </strong>

                </div>

                <div class="wd-item-star">✦</div>

            </div>

        </div>

        {{-- ==================================================
             RECORDING INFORMATION
        =================================================== --}}
        <div class="wd-section-separator">

            <div class="wd-separator-star">✦</div>

            <div class="wd-separator-line"></div>

            <span>RECORD INFORMATION</span>

            <div class="wd-separator-line"></div>

            <div class="wd-separator-star">✧</div>

        </div>

        <div class="wd-card-heading wd-heading-record">

            <div class="wd-heading-icon wd-heading-pink">
                <span>02</span>
            </div>

            <div class="wd-heading-text">
                <h3>Informasi Pencatatan</h3>
                <p>Riwayat pencatatan dan pembaruan informasi.</p>
            </div>

            <div class="wd-heading-sparkle wd-sparkle-pink">✧</div>

        </div>

        <div class="wd-info-grid wd-record-grid">

            {{-- RECORDER --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-lilac">
                    <span>07</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Dicatat Oleh</span>

                    <strong>
                        {{ $wasteRecord->recorder?->name ?? 'Tidak diketahui' }}
                    </strong>

                </div>

                <div class="wd-item-star">✧</div>

            </div>

            {{-- UPDATED --}}
            <div class="wd-info-item">

                <div class="wd-info-icon wd-icon-peach">
                    <span>08</span>
                </div>

                <div class="wd-info-content">

                    <span class="wd-info-label">Terakhir Diperbarui</span>

                    <strong>
                        {{ $wasteRecord->updated_at?->format('d/m/Y H:i') ?? '-' }}
                    </strong>

                </div>

                <div class="wd-item-star">✦</div>

            </div>

        </div>

        {{-- ==================================================
             DESCRIPTION
        =================================================== --}}
        <div class="wd-description-section">

            <div class="wd-description-heading">

                <div class="wd-description-icon">
                    ✧
                </div>

                <div>
                    <h4>Keterangan Tambahan</h4>
                    <p>Informasi pendukung pada catatan sampah.</p>
                </div>

            </div>

            <div class="wd-description-box">

                <div class="wd-description-decoration">
                    <span>✦</span>
                    <span>✧</span>
                </div>

                <p>
                    {{ $wasteRecord->description ?: 'Tidak ada keterangan tambahan.' }}
                </p>

            </div>

        </div>

        {{-- ==================================================
             ACTION BUTTONS
        =================================================== --}}
        <div class="wd-card-actions">

            <div class="wd-action-note">

                <span>✦</span>

                <p>
                    Informasi data sampah tersimpan dalam sistem SIPEKA.
                </p>

            </div>

            <div class="wd-action-buttons">

                <a
                    href="{{ route('admin.waste.index') }}"
                    class="wd-btn wd-btn-back"
                >
                    <span class="wd-btn-arrow">←</span>
                    Kembali ke Data Sampah
                </a>

                <a
                    href="{{ route('admin.waste.edit', $wasteRecord->id) }}"
                    class="wd-btn wd-btn-edit"
                >
                    <span>✧</span>
                    Ubah Data
                    <span class="wd-btn-next">→</span>
                </a>

            </div>

        </div>

    </section>

    {{-- FOOTER DECORATION --}}
    <div class="wd-page-footer">

        <div class="wd-footer-line"></div>

        <span>✦</span>

        <p>SIPEKA · Smart Waste Management</p>

        <span>✧</span>

        <div class="wd-footer-line"></div>

    </div>

</div>

<style>

/* =====================================================
   SIPEKA CUTE GALAXY DREAMLAND
   DETAIL DATA SAMPAH
   Pure CSS / Lightweight / Responsive
===================================================== */

.waste-detail-page {

    --wd-blue: #B7DDFF;
    --wd-blue-light: #E2F2FF;
    --wd-blue-deep: #78B5F0;

    --wd-pink: #FFD0E9;
    --wd-pink-deep: #D99AC5;

    --wd-lilac: #D3C6FF;
    --wd-purple: #9880E6;

    --wd-peach: #FFE1D4;

    --wd-text: #5B4D79;
    --wd-muted: #9B91AD;
    --wd-border: #EAE3F6;

    position: relative;
    isolation: isolate;

    max-width: 1100px;
    margin: 0 auto;
    padding: 0 0 30px;

    color: var(--wd-text);

    font-family: 'DM Sans', sans-serif;

}

.waste-detail-page *,
.waste-detail-page *::before,
.waste-detail-page *::after {
    box-sizing: border-box;
}

.waste-detail-page a {
    text-decoration: none;
}

/* =====================================================
   BACKGROUND GLOW
===================================================== */

.waste-detail-page .wd-bg-glow {

    position: absolute;

    width: 280px;
    height: 280px;

    border-radius: 50%;

    z-index: -1;

    pointer-events: none;

}

.waste-detail-page .wd-glow-blue {

    top: 140px;
    left: -140px;

    background: radial-gradient(
        circle,
        rgba(174, 215, 255, .23),
        transparent 70%
    );

}

.waste-detail-page .wd-glow-pink {

    top: 620px;
    right: -130px;

    background: radial-gradient(
        circle,
        rgba(255, 196, 231, .22),
        transparent 70%
    );

}

/* =====================================================
   HERO BANNER
===================================================== */

.waste-detail-page .wd-hero {

    position: relative;

    margin-bottom: 27px;

    overflow: hidden;

    border-radius: 27px;

    background:

        radial-gradient(
            ellipse at 80% 10%,
            rgba(255,255,255,.92),
            transparent 32%
        ),

        radial-gradient(
            ellipse at 95% 100%,
            rgba(255, 192, 230, .8),
            transparent 45%
        ),

        radial-gradient(
            ellipse at 0% 100%,
            rgba(168, 219, 255, .72),
            transparent 42%
        ),

        linear-gradient(
            120deg,
            #D8EEFF 0%,
            #E5E0FF 48%,
            #F9DDF0 100%
        );

    border: 1px solid rgba(255,255,255,.9);

    box-shadow:

        0 14px 35px rgba(166, 154, 223, .14),

        inset 0 1px 0 rgba(255,255,255,.95);

}

.waste-detail-page .wd-hero::before {

    content: "";

    position: absolute;

    inset: 0;

    pointer-events: none;

    background-image:

        radial-gradient(
            circle at 9% 22%,
            rgba(255,255,255,.95) 0 2px,
            transparent 3px
        ),

        radial-gradient(
            circle at 25% 77%,
            rgba(255,255,255,.8) 0 2px,
            transparent 3px
        ),

        radial-gradient(
            circle at 46% 17%,
            rgba(255,255,255,.95) 0 2px,
            transparent 3px
        ),

        radial-gradient(
            circle at 67% 72%,
            rgba(255,255,255,.9) 0 2px,
            transparent 3px
        ),

        radial-gradient(
            circle at 87% 24%,
            rgba(255,255,255,.9) 0 2px,
            transparent 3px
        );

}

.waste-detail-page .wd-hero-inner {

    position: relative;

    min-height: 270px;

    display: flex;

    align-items: center;

    padding: 36px 38px;

}

.waste-detail-page .wd-hero-content {

    position: relative;

    z-index: 3;

    max-width: 590px;

}

.waste-detail-page .wd-eyebrow {

    display: inline-flex;

    align-items: center;

    gap: 10px;

    padding: 9px 14px;

    border-radius: 30px;

    background: rgba(255,255,255,.65);

    border: 1px solid rgba(255,255,255,.85);

    color: #8471B7;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 1.5px;

    backdrop-filter: blur(7px);

}

.waste-detail-page .wd-eyebrow-star {

    color: #B49BE8;

    animation: wd-twinkle 3s ease-in-out infinite;

}

.waste-detail-page .wd-hero h1 {

    margin: 19px 0 12px;

    color: #594B78;

    font-family: 'Space Grotesk', sans-serif;

    font-size: clamp(29px, 3.4vw, 39px);

    font-weight: 800;

    letter-spacing: -1px;

    line-height: 1.2;

}

.waste-detail-page .wd-hero h1 span {

    color: #9378DA;

}

.waste-detail-page .wd-hero p {

    max-width: 455px;

    margin: 0;

    color: #81759C;

    font-size: 12px;

    line-height: 1.9;

}

.waste-detail-page .wd-hero-bottom {

    display: flex;

    align-items: center;

    gap: 10px;

    flex-wrap: wrap;

    margin-top: 21px;

    color: #8D7BB7;

    font-size: 10px;

    font-weight: 700;

}

.waste-detail-page .wd-hero-decoration {

    color: #B29AE6;

}

.waste-detail-page .wd-hero-mini {

    display: inline-flex;

    align-items: center;

    gap: 8px;

}

.waste-detail-page .wd-mini-dot {

    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #A994E8;

    box-shadow: 0 0 8px rgba(169,148,232,.6);

}

.waste-detail-page .wd-hero-divider {

    width: 4px;
    height: 4px;

    border-radius: 50%;

    background: #B4A5D9;

}

/* =====================================================
   HERO PLANET ART
===================================================== */

.waste-detail-page .wd-space-art {

    position: absolute;

    top: 50%;
    right: 32px;

    width: 285px;
    height: 230px;

    transform: translateY(-50%);

    pointer-events: none;

}

.waste-detail-page .wd-nebula {

    position: absolute;

    top: 30px;
    right: 35px;

    width: 210px;
    height: 170px;

    border-radius: 50%;

    background: radial-gradient(
        ellipse,
        rgba(255,255,255,.68),
        rgba(206,190,255,.2) 42%,
        transparent 75%
    );

    filter: blur(3px);

}

.waste-detail-page .wd-main-planet {

    position: absolute;

    top: 47px;
    right: 75px;

    width: 125px;
    height: 125px;

    overflow: hidden;

    border-radius: 50%;

    background:

        radial-gradient(
            circle at 28% 20%,
            #FFFFFF 0%,
            #F2EAFF 20%,
            #C8BDF9 55%,
            #A5C9F5 100%
        );

    box-shadow:

        0 0 38px rgba(189, 176, 255, .5),

        inset -13px -16px 25px rgba(128, 118, 200, .14),

        inset 9px 8px 20px rgba(255,255,255,.9);

    animation: wd-planet-float 6s ease-in-out infinite;

}

.waste-detail-page .wd-planet-light {

    position: absolute;

    top: 17px;
    left: 21px;

    width: 42px;
    height: 27px;

    border-radius: 50%;

    background: rgba(255,255,255,.45);

    filter: blur(1px);

    transform: rotate(-35deg);

}

.waste-detail-page .wd-planet-cloud {

    position: absolute;

    border-radius: 50%;

    background: rgba(160, 153, 221, .15);

    box-shadow: inset 2px 2px 5px rgba(255,255,255,.3);

}

.waste-detail-page .wd-cloud-a {

    top: 50px;
    left: 67px;

    width: 25px;
    height: 18px;

    transform: rotate(25deg);

}

.waste-detail-page .wd-cloud-b {

    top: 77px;
    left: 35px;

    width: 18px;
    height: 12px;

}

.waste-detail-page .wd-cloud-c {

    top: 30px;
    left: 80px;

    width: 14px;
    height: 10px;

}

.waste-detail-page .wd-mini-planet {

    position: absolute;

    top: 30px;
    right: 30px;

    width: 38px;
    height: 38px;

    border-radius: 50%;

    background: linear-gradient(
        135deg,
        #FFFFFF,
        #FFC9E9 65%,
        #D8B9FF
    );

    box-shadow: 0 0 20px rgba(255,196,230,.8);

}

.waste-detail-page .wd-orbit {

    position: absolute;

    border-radius: 50%;

    border: 1px solid rgba(255,255,255,.8);

}

.waste-detail-page .wd-orbit-a {

    top: 65px;
    right: 35px;

    width: 205px;
    height: 80px;

    border-width: 2px;

    transform: rotate(-28deg);

}

.waste-detail-page .wd-orbit-b {

    top: 63px;
    right: 35px;

    width: 205px;
    height: 82px;

    border-color: rgba(174,156,240,.52);

    transform: rotate(34deg);

}

.waste-detail-page .wd-orbit-c {

    top: 87px;
    right: 54px;

    width: 160px;
    height: 60px;

    border-color: rgba(255,255,255,.55);

    transform: rotate(63deg);

}

.waste-detail-page .wd-star {

    position: absolute;

    color: white;

    text-shadow: 0 0 12px #A995F9;

    animation: wd-twinkle 3s ease-in-out infinite;

}

.waste-detail-page .wd-star-a {

    top: 17px;
    left: 23px;

    font-size: 24px;

}

.waste-detail-page .wd-star-b {

    bottom: 17px;
    right: 27px;

    font-size: 22px;

    animation-delay: .7s;

}

.waste-detail-page .wd-star-c {

    top: 32px;
    right: 4px;

    font-size: 13px;

    animation-delay: 1.4s;

}

.waste-detail-page .wd-star-d {

    bottom: 30px;
    left: 30px;

    font-size: 15px;

    animation-delay: 1s;

}

.waste-detail-page .wd-star-e {

    top: 140px;
    left: 8px;

    font-size: 11px;

    animation-delay: 1.7s;

}

.waste-detail-page .wd-floating-dot {

    position: absolute;

    width: 5px;
    height: 5px;

    border-radius: 50%;

    background: white;

    box-shadow: 0 0 9px rgba(255,255,255,.9);

}

.waste-detail-page .wd-dot-a {

    top: 75px;
    left: 48px;

}

.waste-detail-page .wd-dot-b {

    bottom: 25px;
    right: 75px;

}

.waste-detail-page .wd-hero-bottom-line {

    height: 4px;

    background: linear-gradient(
        90deg,
        #B7DFFF,
        #C7B7FF,
        #FFC7E7,
        #FFE1D4
    );

}

/* =====================================================
   HERO BACK BUTTON
===================================================== */

.waste-detail-page .wd-hero-back {

    position: absolute;

    top: 20px;
    right: 20px;

    z-index: 5;

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 10px 13px;

    border-radius: 11px;

    color: #8171B3;

    background: rgba(255,255,255,.67);

    border: 1px solid rgba(255,255,255,.85);

    font-size: 10px;

    font-weight: 800;

    transition: background .2s ease, transform .2s ease;

}

.waste-detail-page .wd-hero-back:hover {

    background: rgba(255,255,255,.95);

    transform: translateY(-2px);

}

/* =====================================================
   RECORD OVERVIEW
===================================================== */

.waste-detail-page .wd-overview {

    display: flex;

    align-items: center;

    gap: 17px;

    padding: 23px 26px;

    margin-bottom: 23px;

    border-radius: 22px;

    background: linear-gradient(
        110deg,
        rgba(255,255,255,.96),
        rgba(246,243,255,.96),
        rgba(250,239,249,.9)
    );

    border: 1px solid rgba(225,216,245,.85);

    box-shadow: 0 8px 24px rgba(166,154,223,.09);

}

.waste-detail-page .wd-overview-icon {

    width: 57px;
    height: 57px;

    flex-shrink: 0;

    display: grid;

    place-items: center;

    border-radius: 18px;

    background: linear-gradient(
        135deg,
        #E1F1FF,
        #E9E1FF,
        #FCE4F4
    );

    border: 1px solid white;

    box-shadow: 0 5px 15px rgba(167,155,223,.15);

}

.waste-detail-page .wd-overview-icon-inner {

    color: #A28BDE;

    font-size: 25px;

    animation: wd-twinkle 3s ease-in-out infinite;

}

.waste-detail-page .wd-overview-info {

    flex: 1;

    min-width: 0;

}

.waste-detail-page .wd-overview-label {

    display: block;

    margin-bottom: 7px;

    color: #9B91AD;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 1.5px;

}

.waste-detail-page .wd-overview-info h2 {

    margin: 0;

    color: #8F78D4;

    font-family: 'Space Grotesk', sans-serif;

    font-size: 24px;

    font-weight: 800;

    overflow-wrap: anywhere;

}

.waste-detail-page .wd-overview-info p {

    margin: 8px 0 0;

    color: #9B91AD;

    font-size: 10px;

    line-height: 1.7;

}

.waste-detail-page .wd-overview-status {

    display: flex;

    flex-direction: column;

    align-items: flex-end;

    gap: 10px;

}

.waste-detail-page .wd-status-caption {

    color: #A39AAF;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 1px;

}

.waste-detail-page .wd-status-badge {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 10px 14px;

    border-radius: 30px;

    font-size: 10px;

    font-weight: 800;

    white-space: nowrap;

}

.waste-detail-page .wd-status-dot {

    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: currentColor;

}

.waste-detail-page .wd-status-menunggu {

    color: #C18C48;

    background: #FFF4E2;

    border: 1px solid #FFE6C5;

}

.waste-detail-page .wd-status-diproses {

    color: #7699D6;

    background: #EDF4FF;

    border: 1px solid #DAE9FF;

}

.waste-detail-page .wd-status-selesai {

    color: #6EAE93;

    background: #EAF8F0;

    border: 1px solid #D7F0E3;

}

/* =====================================================
   MAIN DETAIL CARD
===================================================== */

.waste-detail-page .wd-main-card {

    position: relative;

    padding: 30px;

    overflow: hidden;

    border-radius: 24px;

    background: rgba(255,255,255,.95);

    border: 1px solid rgba(224,216,244,.85);

    box-shadow:

        0 10px 32px rgba(165,153,220,.09),

        inset 0 1px 0 rgba(255,255,255,.95);

}

.waste-detail-page .wd-card-top-line {

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 4px;

    background: linear-gradient(
        90deg,
        #A9D8FF,
        #BFB0FF,
        #E9C6FF,
        #FFC9E8
    );

}

/* =====================================================
   CARD HEADING
===================================================== */

.waste-detail-page .wd-card-heading {

    display: flex;

    align-items: center;

    gap: 15px;

    margin-bottom: 24px;

}

.waste-detail-page .wd-heading-icon {

    width: 47px;
    height: 47px;

    flex-shrink: 0;

    display: grid;

    place-items: center;

    border-radius: 15px;

    font-family: 'Space Grotesk', sans-serif;

    font-size: 14px;

    font-weight: 800;

    border: 1px solid rgba(255,255,255,.9);

    box-shadow: 0 5px 14px rgba(168,155,219,.12);

}

.waste-detail-page .wd-heading-blue {

    color: #7B9FE0;

    background: linear-gradient(
        135deg,
        #DFF0FF,
        #E7E4FF
    );

}

.waste-detail-page .wd-heading-pink {

    color: #C17FAD;

    background: linear-gradient(
        135deg,
        #FCE4F5,
        #EDE4FF
    );

}

.waste-detail-page .wd-heading-text {

    flex: 1;

    min-width: 0;

}

.waste-detail-page .wd-heading-text h3 {

    margin: 0 0 7px;

    color: #5B4D79;

    font-family: 'Space Grotesk', sans-serif;

    font-size: 17px;

    font-weight: 800;

}

.waste-detail-page .wd-heading-text p {

    margin: 0;

    color: #9B91AD;

    font-size: 10px;

    line-height: 1.7;

}

.waste-detail-page .wd-heading-sparkle {

    color: #B6A1E9;

    font-size: 24px;

    animation: wd-twinkle 3s ease-in-out infinite;

}

.waste-detail-page .wd-sparkle-pink {

    color: #E2A3CF;

}

/* =====================================================
   INFORMATION GRID
===================================================== */

.waste-detail-page .wd-info-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 14px;

}

.waste-detail-page .wd-info-item {

    position: relative;

    display: flex;

    align-items: center;

    gap: 14px;

    min-width: 0;

    padding: 18px 17px;

    border-radius: 16px;

    background: linear-gradient(
        115deg,
        #FCFBFF,
        #FAF8FF
    );

    border: 1px solid #F0EAF8;

    transition:
        transform .2s ease,
        border-color .2s ease,
        box-shadow .2s ease;

}

.waste-detail-page .wd-info-item:hover {

    transform: translateY(-3px);

    border-color: #DDD1F7;

    box-shadow: 0 8px 19px rgba(171,155,223,.12);

}

.waste-detail-page .wd-info-icon {

    width: 43px;
    height: 43px;

    flex-shrink: 0;

    display: grid;

    place-items: center;

    border-radius: 14px;

    font-family: 'Space Grotesk', sans-serif;

    font-size: 11px;

    font-weight: 800;

    border: 1px solid rgba(255,255,255,.95);

}

.waste-detail-page .wd-icon-blue {

    color: #7B9FE0;

    background: linear-gradient(
        135deg,
        #E2F2FF,
        #E8E7FF
    );

}

.waste-detail-page .wd-icon-pink {

    color: #C47EAC;

    background: linear-gradient(
        135deg,
        #FCE6F5,
        #F2E4FF
    );

}

.waste-detail-page .wd-icon-lilac {

    color: #8F7BCD;

    background: linear-gradient(
        135deg,
        #ECE5FF,
        #E5EFFF
    );

}

.waste-detail-page .wd-icon-peach {

    color: #C58F85;

    background: linear-gradient(
        135deg,
        #FFEDE4,
        #FCE4F4
    );

}

.waste-detail-page .wd-info-content {

    flex: 1;

    min-width: 0;

}

.waste-detail-page .wd-info-label {

    display: block;

    margin-bottom: 8px;

    color: #A39AAF;

    font-size: 10px;

    line-height: 1.5;

}

.waste-detail-page .wd-info-content strong {

    display: block;

    color: #5E5179;

    font-size: 12px;

    font-weight: 800;

    line-height: 1.7;

    overflow-wrap: anywhere;

}

.waste-detail-page .wd-item-star {

    position: absolute;

    top: 12px;
    right: 13px;

    color: #C5B4ED;

    font-size: 12px;

    opacity: .7;

}

/* =====================================================
   TYPE BADGE
===================================================== */

.waste-detail-page .wd-type-badge {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    padding: 7px 10px;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 800;

}

.waste-detail-page .wd-type-dot {

    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: currentColor;

}

.waste-detail-page .wd-type-organik {

    color: #65A78B;

    background: #E8F7EF;

}

.waste-detail-page .wd-type-anorganik {

    color: #9278D8;

    background: #F0EBFF;

}

.waste-detail-page .wd-type-residu {

    color: #D28A8A;

    background: #FFF0F0;

}

.waste-detail-page .wd-weight-value {

    color: #8875D0 !important;

}

.waste-detail-page .wd-weight-value span {

    display: inline-block;

    margin-left: 4px;

    color: #A39AAF;

    font-size: 10px;

    font-weight: 700;

}

/* =====================================================
   SECTION SEPARATOR
===================================================== */

.waste-detail-page .wd-section-separator {

    display: flex;

    align-items: center;

    gap: 12px;

    margin: 32px 0 28px;

}

.waste-detail-page .wd-separator-line {

    flex: 1;

    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        #E9DFF5,
        transparent
    );

}

.waste-detail-page .wd-section-separator > span {

    color: #B1A2CC;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 1.4px;

    white-space: nowrap;

}

.waste-detail-page .wd-separator-star {

    color: #BDA8E8;

    font-size: 14px;

}

/* =====================================================
   DESCRIPTION
===================================================== */

.waste-detail-page .wd-description-section {

    margin-top: 27px;

}

.waste-detail-page .wd-description-heading {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 15px;

}

.waste-detail-page .wd-description-icon {

    width: 40px;
    height: 40px;

    display: grid;

    place-items: center;

    flex-shrink: 0;

    border-radius: 13px;

    color: #C08FCB;

    background: linear-gradient(
        135deg,
        #FCE5F4,
        #EDE5FF
    );

    border: 1px solid white;

    font-size: 18px;

}

.waste-detail-page .wd-description-heading h4 {

    margin: 0 0 6px;

    color: #65557F;

    font-family: 'Space Grotesk', sans-serif;

    font-size: 14px;

    font-weight: 800;

}

.waste-detail-page .wd-description-heading p {

    margin: 0;

    color: #A39AAF;

    font-size: 10px;

    line-height: 1.7;

}

.waste-detail-page .wd-description-box {

    position: relative;

    min-height: 90px;

    padding: 20px 22px;

    overflow: hidden;

    border-radius: 16px;

    background:

        radial-gradient(
            ellipse at 100% 0%,
            rgba(238,225,255,.65),
            transparent 40%
        ),

        linear-gradient(
            120deg,
            #F5F9FF,
            #F8F4FF,
            #FFF7FC
        );

    border: 1px solid #EAE3F6;

}

.waste-detail-page .wd-description-box p {

    position: relative;

    z-index: 2;

    margin: 0;

    color: #716384;

    font-size: 12px;

    line-height: 1.9;

    white-space: pre-line;

    overflow-wrap: anywhere;

}

.waste-detail-page .wd-description-decoration {

    position: absolute;

    top: 13px;
    right: 17px;

    display: flex;

    gap: 10px;

    color: #C7B5EA;

    font-size: 17px;

    opacity: .7;

}

/* =====================================================
   ACTIONS
===================================================== */

.waste-detail-page .wd-card-actions {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

    flex-wrap: wrap;

    margin-top: 29px;

    padding-top: 22px;

    border-top: 1px solid #F0EAF7;

}

.waste-detail-page .wd-action-note {

    display: flex;

    align-items: center;

    gap: 10px;

}

.waste-detail-page .wd-action-note > span {

    color: #B4A0E6;

    font-size: 17px;

}

.waste-detail-page .wd-action-note p {

    margin: 0;

    color: #A39AAF;

    font-size: 10px;

    line-height: 1.7;

}

.waste-detail-page .wd-action-buttons {

    display: flex;

    align-items: center;

    gap: 12px;

}

.waste-detail-page .wd-btn {

    min-height: 45px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    padding: 12px 18px;

    border-radius: 12px;

    font-size: 11px;

    font-weight: 800;

    transition:
        transform .2s ease,
        box-shadow .2s ease,
        background .2s ease;

}

.waste-detail-page .wd-btn-back {

    color: #8A7EA2;

    background: #FAF8FE;

    border: 1px solid #E8E1F3;

}

.waste-detail-page .wd-btn-back:hover {

    color: #7765B9;

    background: #F2EDFF;

    transform: translateY(-2px);

}

.waste-detail-page .wd-btn-arrow {

    font-size: 15px;

}

.waste-detail-page .wd-btn-edit {

    color: white;

    background: linear-gradient(
        120deg,
        #9B82F0,
        #88B9F6 70%,
        #A5D2FA
    );

    border: 1px solid rgba(255,255,255,.8);

    box-shadow: 0 6px 17px rgba(145,130,221,.22);

}

.waste-detail-page .wd-btn-edit:hover {

    transform: translateY(-3px);

    box-shadow: 0 11px 23px rgba(145,130,221,.3);

}

.waste-detail-page .wd-btn-next {

    font-size: 15px;

    transition: transform .2s ease;

}

.waste-detail-page .wd-btn-edit:hover .wd-btn-next {

    transform: translateX(3px);

}

/* =====================================================
   PAGE FOOTER
===================================================== */

.waste-detail-page .wd-page-footer {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 13px;

    margin-top: 25px;

    color: #B0A2CB;

}

.waste-detail-page .wd-page-footer > span {

    color: #C1AEE9;

    font-size: 13px;

}

.waste-detail-page .wd-page-footer p {

    margin: 0;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: .7px;

}

.waste-detail-page .wd-footer-line {

    width: 55px;

    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        #E3D9F2
    );

}

/* =====================================================
   ANIMATIONS
   Lightweight transform + opacity only
===================================================== */

@keyframes wd-twinkle {

    0%, 100% {
        opacity: .65;
        transform: scale(.92);
    }

    50% {
        opacity: 1;
        transform: scale(1.12);
    }

}

@keyframes wd-planet-float {

    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-8px);
    }

}

/* =====================================================
   RESPONSIVE TABLET
===================================================== */

@media (max-width: 900px) {

    .waste-detail-page .wd-hero-inner {

        min-height: 260px;

        padding: 30px;

    }

    .waste-detail-page .wd-hero-content {

        max-width: 65%;

    }

    .waste-detail-page .wd-space-art {

        right: -10px;

        opacity: .75;

    }

}

/* =====================================================
   RESPONSIVE MOBILE
===================================================== */

@media (max-width: 650px) {

    .waste-detail-page .wd-hero-inner {

        min-height: 310px;

        padding: 25px 22px;

        align-items: flex-start;

    }

    .waste-detail-page .wd-hero-content {

        max-width: 100%;

    }

    .waste-detail-page .wd-hero h1 {

        font-size: 28px;

    }

    .waste-detail-page .wd-hero p {

        max-width: 300px;

        font-size: 11px;

    }

    .waste-detail-page .wd-space-art {

        top: 62%;

        right: -100px;

        opacity: .28;

        transform: translateY(-50%) scale(.85);

    }

    .waste-detail-page .wd-hero-back {

        top: auto;

        right: 19px;

        bottom: 18px;

    }

    .waste-detail-page .wd-overview {

        align-items: flex-start;

        flex-wrap: wrap;

        padding: 20px;

    }

    .waste-detail-page .wd-overview-info {

        flex-basis: calc(100% - 75px);

    }

    .waste-detail-page .wd-overview-status {

        align-items: flex-start;

        margin-left: 74px;

    }

    .waste-detail-page .wd-main-card {

        padding: 22px 18px;

        border-radius: 21px;

    }

    .waste-detail-page .wd-info-grid {

        grid-template-columns: 1fr;

        gap: 11px;

    }

    .waste-detail-page .wd-info-item {

        padding: 16px;

    }

    .waste-detail-page .wd-card-heading h3 {

        font-size: 15px;

    }

    .waste-detail-page .wd-card-actions {

        align-items: stretch;

        flex-direction: column;

    }

    .waste-detail-page .wd-action-buttons {

        flex-direction: column-reverse;

        align-items: stretch;

    }

    .waste-detail-page .wd-btn {

        width: 100%;

    }

}

/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 380px) {

    .waste-detail-page .wd-hero h1 {

        font-size: 25px;

    }

    .waste-detail-page .wd-eyebrow {

        font-size: 8px;

        letter-spacing: 1px;

    }

    .waste-detail-page .wd-overview-info h2 {

        font-size: 20px;

    }

    .waste-detail-page .wd-main-card {

        padding: 19px 14px;

    }

    .waste-detail-page .wd-card-heading {

        gap: 10px;

    }

    .waste-detail-page .wd-heading-icon {

        width: 40px;
        height: 40px;

        border-radius: 12px;

    }

    .waste-detail-page .wd-heading-text h3 {

        font-size: 14px;

    }

    .waste-detail-page .wd-heading-sparkle {

        font-size: 18px;

    }

    .waste-detail-page .wd-info-item {

        gap: 11px;

        padding: 14px 12px;

    }

}

/* =====================================================
   ACCESSIBILITY
===================================================== */

@media (prefers-reduced-motion: reduce) {

    .waste-detail-page *,
    .waste-detail-page *::before,
    .waste-detail-page *::after {

        animation: none !important;

        transition: none !important;

        scroll-behavior: auto !important;

    }

}

</style>

@endsection
