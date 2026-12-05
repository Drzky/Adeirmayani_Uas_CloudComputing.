
@extends('layouts.app')

@section('title', 'Tambah Daur Ulang')
@section('page-title', 'Tambah Daur Ulang')

@section('content')
<style>
/* =========================================================
   SIPEKA — CUTE GALAXY DREAMLAND
   Pastel universe • Lightweight CSS • Responsive
========================================================= */

.recycle-form-page {
    --galaxy-blue: #8CCFFF;
    --galaxy-pink: #FFB9DE;
    --galaxy-purple: #C9B7FF;
    --galaxy-peach: #FFD7BD;
    --galaxy-mint: #A9F0DE;
    --galaxy-ink: #51476E;
    --galaxy-muted: #8981A3;

    position: relative;
    isolation: isolate;
    max-width: 1150px;
    margin: 0 auto;
    padding: 12px 8px 40px;
    color: var(--galaxy-ink);
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
}

/* DREAMY BACKGROUND */
.recycle-form-page::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -3;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 5% 8%, rgba(255,190,225,.43), transparent 32%),
        radial-gradient(ellipse at 95% 12%, rgba(155,215,255,.45), transparent 32%),
        radial-gradient(ellipse at 80% 75%, rgba(205,185,255,.30), transparent 35%),
        radial-gradient(ellipse at 10% 90%, rgba(255,218,190,.30), transparent 35%);
}

/* Tiny galaxy stars */
.recycle-stars {
    position: absolute;
    inset: 0;
    z-index: -2;
    pointer-events: none;
    background-image:
        radial-gradient(circle, #B9A7FF 1.2px, transparent 1.8px),
        radial-gradient(circle, #FFB8DC 1.3px, transparent 2px),
        radial-gradient(circle, #90CFFF 1px, transparent 1.8px),
        radial-gradient(circle, #FFFFFF 1.5px, transparent 2.3px);
    background-size: 87px 93px, 131px 121px, 173px 157px, 61px 71px;
    background-position: 10px 15px, 42px 55px, 20px 90px, 30px 18px;
    opacity: .65;
}

/* HERO */
.recycle-form-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 30px 34px;
    margin-bottom: 26px;
    border-radius: 30px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.85);
    background:
        linear-gradient(115deg,
            rgba(255,226,242,.92),
            rgba(231,243,255,.96) 48%,
            rgba(241,231,255,.92));
    box-shadow:
        0 15px 40px rgba(151,139,202,.12),
        inset 0 1px 0 rgba(255,255,255,.95);
}

.recycle-form-hero::before {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    right: 90px;
    top: -170px;
    background: rgba(255,255,255,.50);
    box-shadow: 0 0 80px rgba(255,255,255,.8);
}

.recycle-form-hero::after {
    content: "";
    position: absolute;
    width: 160px;
    height: 160px;
    right: 25%;
    bottom: -120px;
    border-radius: 50%;
    background: rgba(190,221,255,.50);
    filter: blur(5px);
}

.recycle-hero-copy {
    position: relative;
    z-index: 2;
}

.recycle-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    margin-bottom: 14px;
    border-radius: 30px;
    background: rgba(255,255,255,.70);
    border: 1px solid rgba(255,255,255,.9);
    color: #8C76BD;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
    box-shadow: 0 5px 15px rgba(175,155,220,.10);
}

.recycle-hero-tag span {
    color: #E79CCB;
    animation: recycleTwinkle 2.8s ease-in-out infinite;
}

.recycle-form-hero h1 {
    margin: 0;
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -1px;
    color: #51476E;
}

.recycle-form-hero h1 .recycle-gradient-text {
    background: linear-gradient(90deg, #8C9FF0, #D58EC9, #E8A987);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.recycle-form-hero p {
    margin: 12px 0 0;
    max-width: 500px;
    color: #827A9D;
    font-size: 13px;
    line-height: 1.8;
}

.recycle-hero-art {
    position: relative;
    z-index: 2;
    width: 150px;
    height: 150px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
}

.recycle-planet {
    position: absolute;
    width: 88px;
    height: 88px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 25%, #FFFFFF 0%, #E9E2FF 18%, #BBA8F4 60%, #A39BEA 100%);
    box-shadow:
        inset -10px -12px 22px rgba(120,103,180,.16),
        0 0 25px rgba(186,170,255,.45),
        0 12px 30px rgba(155,143,214,.18);
    animation: recyclePlanetFloat 5s ease-in-out infinite;
}

.recycle-planet::before {
    content: "";
    position: absolute;
    width: 125px;
    height: 36px;
    border: 7px solid rgba(255,190,223,.78);
    border-top-color: rgba(255,255,255,.9);
    border-bottom-color: rgba(164,207,255,.8);
    border-radius: 50%;
    left: -20px;
    top: 26px;
    transform: rotate(-25deg);
    box-shadow: 0 0 13px rgba(215,178,255,.25);
}

.recycle-planet::after {
    content: "✦";
    position: absolute;
    top: -18px;
    right: -22px;
    color: #E9A8D4;
    font-size: 23px;
    text-shadow: 0 0 12px #FFB9DE;
}

.recycle-orbit-star {
    position: absolute;
    top: 4px;
    right: 10px;
    color: #FFB4D8;
    font-size: 25px;
    animation: recycleTwinkle 3s ease-in-out infinite;
}

.recycle-orbit-star.two {
    top: auto;
    right: auto;
    left: 0;
    bottom: 15px;
    color: #9FCBFF;
    font-size: 20px;
    animation-delay: 1s;
}

.recycle-orbit-star.three {
    top: 20px;
    left: 10px;
    right: auto;
    color: #D2B4FF;
    font-size: 14px;
    animation-delay: .5s;
}

/* PROGRESS / INFO STRIP */
.recycle-form-info {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 15px;
    margin-bottom: 24px;
}

.recycle-info-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px 20px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,.85);
    background: rgba(255,255,255,.67);
    box-shadow: 0 8px 25px rgba(165,151,210,.08);
    backdrop-filter: blur(8px);
    transition: transform .25s ease, box-shadow .25s ease;
}

.recycle-info-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(165,151,210,.15);
}

.recycle-info-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 15px;
    font-size: 20px;
    background: linear-gradient(135deg, #E2F3FF, #C9E5FF);
}

.recycle-info-item:nth-child(2) .recycle-info-icon {
    background: linear-gradient(135deg, #FFE6F4, #FFD0E9);
}

.recycle-info-item:nth-child(3) .recycle-info-icon {
    background: linear-gradient(135deg, #E9E0FF, #D9CBFF);
}

.recycle-info-item strong {
    display: block;
    color: #64587F;
    font-size: 12px;
    font-weight: 800;
}

.recycle-info-item span {
    display: block;
    margin-top: 4px;
    color: #A09AB5;
    font-size: 10px;
    line-height: 1.5;
}

/* MAIN GLASS CARD */
.recycle-form-card {
    position: relative;
    overflow: hidden;
    padding: 0;
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,.94);
    background: rgba(255,255,255,.82);
    box-shadow:
        0 20px 60px rgba(143,130,192,.14),
        0 5px 15px rgba(172,161,211,.07),
        inset 0 1px 0 rgba(255,255,255,.98);
    backdrop-filter: blur(12px);
}

.recycle-card-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 27px 32px;
    border-bottom: 1px solid #F1ECFA;
    background: linear-gradient(110deg,
        rgba(255,235,246,.60),
        rgba(239,247,255,.70),
        rgba(247,239,255,.65));
}

.recycle-card-icon {
    width: 53px;
    height: 53px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 18px;
    font-size: 25px;
    background: linear-gradient(135deg, #FFD7EA, #DCCFFF 55%, #BEE5FF);
    box-shadow: 0 7px 18px rgba(193,168,235,.20);
}

.recycle-card-header h2 {
    margin: 0;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 19px;
    font-weight: 800;
    color: #51476E;
}

.recycle-card-header p {
    margin: 6px 0 0;
    color: #9289AB;
    font-size: 11px;
    line-height: 1.6;
}

.recycle-form-content {
    padding: 30px 32px 32px;
}

/* SECTION DIVIDER */
.recycle-section-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 20px;
    color: #7D6BA8;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 13px;
    font-weight: 800;
}

.recycle-section-heading:not(:first-child) {
    margin-top: 30px;
}

.recycle-section-heading span {
    display: inline-grid;
    place-items: center;
    width: 28px;
    height: 28px;
    border-radius: 10px;
    background: linear-gradient(135deg, #FDE1F1, #E5DEFF);
    font-size: 14px;
}

.recycle-section-heading::after {
    content: "";
    height: 1px;
    flex: 1;
    background: linear-gradient(90deg, #E8DDF9, transparent);
}

/* FORM GRID */
.recycle-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: 21px 23px;
}

.recycle-field {
    display: grid;
    align-content: start;
    gap: 9px;
    min-width: 0;
}

.recycle-field.full {
    grid-column: 1 / -1;
}

.recycle-field label {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #675D82;
    font-size: 11px;
    font-weight: 800;
}

.recycle-field label .recycle-label-icon {
    color: #B19DDF;
    font-size: 13px;
}

.recycle-field input,
.recycle-field select,
.recycle-field textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #E9E3F4;
    border-radius: 14px;
    padding: 13px 15px;
    font: 12px 'DM Sans', sans-serif;
    color: #51476E;
    background:
        linear-gradient(180deg, #FFFFFF, #FCFAFF);
    box-shadow: inset 0 2px 4px rgba(165,151,201,.025);
    transition:
        border-color .22s ease,
        box-shadow .22s ease,
        background .22s ease,
        transform .22s ease;
}

.recycle-field input,
.recycle-field select {
    min-height: 47px;
}

.recycle-field textarea {
    min-height: 115px;
    line-height: 1.7;
    resize: vertical;
}

.recycle-field input::placeholder,
.recycle-field textarea::placeholder {
    color: #B9B1CA;
}

.recycle-field input:hover,
.recycle-field select:hover,
.recycle-field textarea:hover {
    border-color: #D7C9F1;
    background: #FFFFFF;
}

.recycle-field input:focus,
.recycle-field select:focus,
.recycle-field textarea:focus {
    outline: none;
    border-color: #B9A5F2;
    background: #FFFFFF;
    box-shadow:
        0 0 0 4px rgba(197,179,255,.17),
        0 5px 18px rgba(190,171,236,.10);
}

.recycle-field select {
    cursor: pointer;
}

.recycle-field select option {
    color: #51476E;
    background: #FFFFFF;
}

.recycle-field input[type="date"] {
    color-scheme: light;
}

.recycle-error {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #E16B98;
    font-size: 10px;
    font-weight: 700;
}

.recycle-error::before {
    content: "✦";
    font-size: 10px;
}

/* HELPER NOTE */
.recycle-form-note {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 15px 18px;
    margin-top: 28px;
    border: 1px solid #E8DEFF;
    border-radius: 16px;
    background: linear-gradient(110deg, #FDF0FA, #F1F5FF);
    color: #8B7BAA;
    font-size: 11px;
    line-height: 1.7;
}

.recycle-form-note span {
    flex-shrink: 0;
    font-size: 18px;
}

/* BUTTONS */
.recycle-form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 30px;
    padding-top: 24px;
    border-top: 1px solid #F0EAF8;
}

.recycle-save,
.recycle-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 47px;
    padding: 13px 23px;
    border: 0;
    border-radius: 15px;
    text-decoration: none;
    font: 800 12px 'DM Sans', sans-serif;
    cursor: pointer;
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        filter .22s ease;
}

.recycle-save {
    color: #FFFFFF;
    background: linear-gradient(100deg, #9C9FF0, #C69BE9 50%, #E9A8CF);
    box-shadow:
        0 8px 20px rgba(186,153,225,.28),
        inset 0 1px 0 rgba(255,255,255,.35);
}

.recycle-save:hover {
    transform: translateY(-3px);
    filter: brightness(1.04);
    box-shadow:
        0 12px 25px rgba(186,153,225,.35),
        0 0 18px rgba(225,182,239,.25);
}

.recycle-cancel {
    color: #817695;
    border: 1px solid #E9E2F4;
    background: linear-gradient(135deg, #FFFFFF, #F8F5FF);
}

.recycle-cancel:hover {
    transform: translateY(-2px);
    background: #F0EAFF;
    box-shadow: 0 7px 16px rgba(183,166,219,.12);
}

.recycle-save:active,
.recycle-cancel:active {
    transform: scale(.98);
}

/* ANIMATIONS — CSS ONLY */
@keyframes recyclePlanetFloat {
    0%, 100% { transform: translateY(0) rotate(-4deg); }
    50% { transform: translateY(-9px) rotate(4deg); }
}

@keyframes recycleTwinkle {
    0%, 100% { opacity: .55; transform: scale(.90); }
    50% { opacity: 1; transform: scale(1.12); }
}

/* ACCESSIBILITY */
@media (prefers-reduced-motion: reduce) {
    .recycle-form-page *,
    .recycle-form-page *::before,
    .recycle-form-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}

/* TABLET */
@media (max-width: 900px) {
    .recycle-form-page {
        padding: 8px 4px 30px;
    }

    .recycle-form-hero {
        padding: 25px;
        border-radius: 25px;
    }

    .recycle-form-info {
        gap: 10px;
    }

    .recycle-info-item {
        padding: 14px;
    }

    .recycle-info-icon {
        width: 38px;
        height: 38px;
        font-size: 18px;
    }

    .recycle-form-content {
        padding: 25px;
    }
}

/* MOBILE */
@media (max-width: 600px) {
    .recycle-form-hero {
        padding: 24px 20px;
        border-radius: 22px;
    }

    .recycle-form-hero h1 {
        font-size: 25px;
    }

    .recycle-form-hero p {
        font-size: 11px;
    }

    .recycle-hero-art {
        width: 90px;
        height: 100px;
        transform: scale(.75);
        transform-origin: center;
        margin-right: -10px;
    }

    .recycle-form-info {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .recycle-info-item {
        padding: 12px 15px;
        border-radius: 16px;
    }

    .recycle-form-card {
        border-radius: 22px;
    }

    .recycle-card-header {
        padding: 21px 18px;
        gap: 12px;
    }

    .recycle-card-icon {
        width: 45px;
        height: 45px;
        border-radius: 15px;
        font-size: 22px;
    }

    .recycle-card-header h2 {
        font-size: 16px;
    }

    .recycle-card-header p {
        font-size: 10px;
    }

    .recycle-form-content {
        padding: 22px 18px;
    }

    .recycle-form-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .recycle-field.full {
        grid-column: auto;
    }

    .recycle-section-heading {
        font-size: 12px;
    }

    .recycle-form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .recycle-save,
    .recycle-cancel {
        width: 100%;
        box-sizing: border-box;
    }
}

/* EXTRA SMALL */
@media (max-width: 380px) {
    .recycle-form-hero {
        padding: 20px 15px;
    }

    .recycle-hero-art {
        width: 65px;
        margin-right: -15px;
    }

    .recycle-form-hero h1 {
        font-size: 22px;
    }

    .recycle-form-content {
        padding: 18px 14px;
    }
}
</style>

<div class="recycle-form-page">

    <div class="recycle-stars"></div>

    {{-- GALAXY HERO --}}
    <div class="recycle-form-hero">

        <div class="recycle-hero-copy">
            <div class="recycle-hero-tag">
                <span>✦</span> SIPEKA - ECO UNIVERSE
            </div>

            <h1>
                Tambah Aktivitas<br>
                <span class="recycle-gradient-text">Daur Ulang </span>
            </h1>

            <p>
                Setiap bahan yang diolah adalah langkah kecil menuju
                bumi yang lebih bersih. Yuk, catat perjalanan daur ulang
                dan ciptakan perubahan dari sekarang!
            </p>
        </div>

        <div class="recycle-hero-art">
            <div class="recycle-planet"></div>
            <div class="recycle-orbit-star">✦</div>
            <div class="recycle-orbit-star two">✧</div>
            <div class="recycle-orbit-star three">✦</div>
        </div>

    </div>

    {{-- QUICK INFO --}}
    <div class="recycle-form-info">

        <div class="recycle-info-item">
            <div class="recycle-info-icon">✧</div>
            <div>
                <strong>Eco Transformation</strong>
                <span>Ubah limbah jadi sesuatu yang bermanfaat</span>
            </div>
        </div>

        <div class="recycle-info-item">
            <div class="recycle-info-icon">✧</div>
            <div>
                <strong>Record Your Journey</strong>
                <span>Catat setiap proses pengolahan dengan rapi</span>
            </div>
        </div>

        <div class="recycle-info-item">
            <div class="recycle-info-icon">✧</div>
            <div>
                <strong>Little Steps, Big Impact</strong>
                <span>Kontribusi kecil untuk bumi yang lebih baik</span>
            </div>
        </div>

    </div>

    {{-- MAIN FORM CARD --}}
    <div class="recycle-form-card">

        <div class="recycle-card-header">
            <div class="recycle-card-icon">✧</div>

            <div>
                <h2>Recycle Mission Form</h2>
                <p>Lengkapi informasi di bawah untuk menyimpan aktivitas daur ulang.</p>
            </div>
        </div>

        <div class="recycle-form-content">

            <form method="POST" action="{{ route('admin.daur-ulang.store') }}">
                @csrf

                {{-- MATERIAL SOURCE --}}
                <div class="recycle-section-heading">
                    <span>✧</span>
                    Data Asal & Material
                </div>

                <div class="recycle-form-grid">

                    <div class="recycle-field full">
                        <label>
                            <span class="recycle-label-icon"></span>
                            Asal Data Pemilahan 
                        </label>

                        <select name="waste_sorting_id" required>
    <option value="">Pilih data pemilahan</option>

    @foreach ($sortings as $sorting)
        <option value="{{ $sorting->id }}">
            {{ $sorting->sorting_code }}
            - {{ $sorting->wasteRecord->waste_name ?? 'Data sampah' }}
            - Status: {{ $sorting->status }}
        </option>
    @endforeach
</select> 

                        @error('waste_sorting_id')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-field">
                        <label>
                            <span class="recycle-label-icon"></span>
                            Tanggal Pengolahan *
                        </label>

                        <input
                            type="date"
                            name="recycling_date"
                            value="{{ old('recycling_date',date('Y-m-d')) }}"
                            required
                        >

                        @error('recycling_date')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-field">
                        <label>
                            <span class="recycle-label-icon"></span>
                            Nama Bahan yang Diolah *
                        </label>

                        <input
                            type="text"
                            name="material_name"
                            value="{{ old('material_name') }}"
                            placeholder="Contoh: Botol plastik"
                            required
                        >

                        @error('material_name')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- WEIGHT --}}
                <div class="recycle-section-heading">
                    <span>⚖️</span>
                    Berat & Hasil Transformasi
                </div>

                <div class="recycle-form-grid">

                    <div class="recycle-field">
                        <label>
                            <span class="recycle-label-icon">⚖️</span>
                            Berat Bahan Masuk (kg) *
                        </label>

                        <input
                            type="number"
                            name="input_weight"
                            min="0.01"
                            step="0.01"
                            value="{{ old('input_weight') }}"
                            placeholder="Contoh: 20"
                            required
                        >

                        @error('input_weight')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-field">
                        <label>
                            <span class="recycle-label-icon"></span>
                            Nama Hasil Pengolahan *
                        </label>

                        <input
                            type="text"
                            name="output_name"
                            value="{{ old('output_name') }}"
                            placeholder="Contoh: Biji plastik"
                            required
                        >

                        @error('output_name')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-field">
                        <label>
                            <span class="recycle-label-icon"></span>
                            Berat Hasil (kg) *
                        </label>

                        <input
                            type="number"
                            name="output_weight"
                            min="0"
                            step="0.01"
                            value="{{ old('output_weight',0) }}"
                            placeholder="Contoh: 18.5"
                            required
                        >

                        @error('output_weight')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-field">
                        <label>
                            <span class="recycle-label-icon"></span>
                            Status *
                        </label>

                        <select name="status" required>
                            @foreach(['menunggu','diproses','selesai'] as $status)
                                <option value="{{ $status }}" @selected(old('status','menunggu')==$status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>

                        @error('status')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- OFFICER --}}
                <div class="recycle-section-heading">
                    <span>👩‍🚀</span>
                    Tim & Catatan Misi
                </div>

                <div class="recycle-form-grid">

                    <div class="recycle-field full">
                        <label>
                            <span class="recycle-label-icon">🧑‍🚀</span>
                            Petugas Penanggung Jawab
                        </label>

                        <select name="processed_by">
                            <option value="">Pilih petugas (opsional)</option>

                            @foreach($officers as $officer)
                                <option value="{{ $officer->id }}" @selected(old('processed_by')==$officer->id)>
                                    {{ $officer->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('processed_by')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-field full">
                        <label>
                            <span class="recycle-label-icon">💌</span>
                            Keterangan
                        </label>

                        <textarea
                            name="description"
                            placeholder="Jelaskan proses pengolahan, kondisi bahan, atau catatan lainnya..."
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <span class="recycle-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- NOTE --}}
                <div class="recycle-form-note">
                    <span>💡</span>
                    <div>
                        <strong>Little Eco Reminder!</strong><br>
                        Pastikan data berat bahan dan hasil pengolahan sudah sesuai.
                        Setiap catatan daur ulang membantu SIPEKA memantau perjalanan
                        sampah menjadi sesuatu yang lebih bernilai.
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="recycle-form-actions">

                    <a href="{{ route('admin.daur-ulang.index') }}" class="recycle-cancel">
                        <span></span>
                        Batal
                    </a>

                    <button type="submit" class="recycle-save">
                        
                        Simpan Daur Ulang
                        
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
