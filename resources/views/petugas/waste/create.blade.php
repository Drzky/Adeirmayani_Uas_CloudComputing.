
@extends('layouts.app')

@section('title', 'Pencatatan Sampah')
@section('page-title', 'Pencatatan Sampah')

@section('content')

<style>
/* =========================================================
   SIPEKA - CUTE GALAXY FANTASY 3D
   Lavender / Baby Blue / Pink / Cyan / White / Gold
========================================================= */

.petugas-entry {
    --purple: #9675ef;
    --lavender: #c5adff;
    --babyblue: #a9dcff;
    --cyan: #9cecf5;
    --pink: #ffb8df;
    --gold: #ffe6a5;
    --ink: #5a477f;
    --muted: #9b8bb8;

    max-width: 1250px;
    margin: 0 auto;
    padding: 12px;
    position: relative;
    isolation: isolate;
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
}

/* COSMIC BACKGROUND */

.petugas-entry::before {
    content: "";
    position: fixed;
    inset: -10%;
    z-index: -3;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 10% 15%, #f8dcff 0%, transparent 32%),
        radial-gradient(ellipse at 85% 12%, #cceeff 0%, transparent 35%),
        radial-gradient(ellipse at 75% 80%, #ffe0f1 0%, transparent 35%),
        radial-gradient(ellipse at 20% 85%, #d9d0ff 0%, transparent 40%),
        linear-gradient(130deg, #fffaff, #f5f1ff, #effaff);
    animation: cosmicColor 15s ease-in-out infinite alternate;
}

.petugas-entry::after {
    content: "✦     ✧        ·       ✦      ✧       ✦       ·";
    position: fixed;
    inset: 0;
    z-index: -2;
    pointer-events: none;
    font-size: 24px;
    line-height: 135px;
    letter-spacing: 30px;
    color: #a68be5;
    opacity: .18;
    animation: cosmicStars 30s linear infinite;
}

@keyframes cosmicColor {
    0% {
        transform: scale(1);
        filter: hue-rotate(0deg);
    }
    100% {
        transform: scale(1.08);
        filter: hue-rotate(15deg);
    }
}

@keyframes cosmicStars {
    from { transform: translateY(0); }
    to { transform: translateY(-250px); }
}

@keyframes cosmicFloat {
    0%, 100% {
        transform: translateY(0) rotate(-3deg);
    }
    50% {
        transform: translateY(-15px) rotate(3deg);
    }
}

@keyframes sparkle {
    0%, 100% {
        opacity: .4;
        transform: scale(.7) rotate(0deg);
    }
    50% {
        opacity: 1;
        transform: scale(1.25) rotate(25deg);
    }
}

@keyframes auroraWave {
    0% { transform: translateX(-10%) rotate(-8deg); }
    100% { transform: translateX(10%) rotate(8deg); }
}

@keyframes orbitRotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes cardEntrance {
    from {
        opacity: 0;
        transform: translateY(30px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes buttonShimmer {
    0% { background-position: -200% center; }
    100% { background-position: 200% center; }
}

@keyframes shootingStar {
    0% {
        transform: translate(0, 0) rotate(-25deg);
        opacity: 0;
    }
    15% { opacity: 1; }
    45% { opacity: 0; }
    100% {
        transform: translate(-250px, 180px) rotate(-25deg);
        opacity: 0;
    }
}

/* HERO GALAXY */

.entry-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    padding: 37px 40px;
    border-radius: 30px;
    margin-bottom: 28px;
    color: white;
    background:
        linear-gradient(120deg,
            rgba(154,119,237,.96),
            rgba(190,147,239,.94),
            rgba(122,190,245,.96));
    border: 1px solid rgba(255,255,255,.8);
    box-shadow:
        0 20px 55px rgba(143,111,219,.25),
        inset 0 1px 2px rgba(255,255,255,.7);
    animation: cardEntrance .8s ease both;
}

.entry-hero::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 700px;
    height: 300px;
    top: -130px;
    right: -150px;
    border-radius: 50%;
    background:
        linear-gradient(120deg,
            rgba(255,255,255,.4),
            rgba(255,182,222,.35),
            rgba(153,239,255,.4));
    filter: blur(35px);
    animation: auroraWave 8s ease-in-out infinite alternate;
}

.entry-hero::after {
    content: "";
    position: absolute;
    width: 4px;
    height: 100px;
    right: 240px;
    top: 15px;
    border-radius: 20px;
    background: linear-gradient(transparent, #fff, transparent);
    filter: drop-shadow(0 0 8px white);
    animation: shootingStar 7s ease-in-out infinite;
}

.entry-hero small {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 15px;
    border-radius: 50px;
    color: white;
    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.4);
    backdrop-filter: blur(12px);
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.entry-hero h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(25px, 3vw, 37px);
    font-weight: 900;
    letter-spacing: -.8px;
    margin: 20px 0 10px;
    position: relative;
    z-index: 2;
    text-shadow: 0 5px 20px rgba(88,62,151,.18);
}

.entry-hero p {
    color: rgba(255,255,255,.94);
    font-size: 12px;
    line-height: 1.9;
    margin: 0;
    max-width: 550px;
    position: relative;
    z-index: 2;
}

/* PLANET AND ORBIT */

.entry-planet {
    position: absolute;
    width: 135px;
    height: 135px;
    right: 95px;
    bottom: 20px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 28% 25%,
            #fff 0%,
            #e8f8ff 12%,
            #bbd9ff 35%,
            #d0b8ff 65%,
            #ffcae8 100%);
    box-shadow:
        0 0 35px rgba(255,255,255,.7),
        0 0 80px rgba(222,190,255,.7),
        inset -18px -22px 40px rgba(128,95,200,.2),
        inset 10px 10px 25px rgba(255,255,255,.7);
    animation: cosmicFloat 5s ease-in-out infinite;
}

.entry-planet::before {
    content: "";
    position: absolute;
    width: 195px;
    height: 48px;
    top: 43px;
    left: -30px;
    border-radius: 50%;
    border: 5px solid rgba(255,255,255,.75);
    border-top-color: #ffdfef;
    border-bottom-color: #b9e9ff;
    transform: rotate(-25deg);
    box-shadow: 0 0 18px rgba(255,255,255,.5);
}

.entry-planet::after {
    content: "✦";
    position: absolute;
    right: -18px;
    top: -10px;
    color: #fff5c7;
    font-size: 30px;
    animation: sparkle 2s infinite;
}

.entry-orbit {
    position: absolute;
    width: 230px;
    height: 230px;
    right: 48px;
    bottom: -25px;
    border: 1px dashed rgba(255,255,255,.45);
    border-radius: 50%;
    animation: orbitRotate 25s linear infinite;
}

.entry-orbit::before {
    content: "✧";
    position: absolute;
    top: 20px;
    left: 20px;
    font-size: 20px;
    color: #fff5c7;
}

.entry-star {
    position: absolute;
    color: white;
    font-size: 22px;
    animation: sparkle 3s ease-in-out infinite;
}

.entry-star.one {
    right: 280px;
    top: 50px;
}

.entry-star.two {
    right: 40px;
    bottom: 35px;
    animation-delay: 1s;
}

.entry-star.three {
    right: 190px;
    top: 120px;
    animation-delay: 1.5s;
}

/* LAYOUT */

.entry-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    gap: 25px;
    align-items: start;
}

.entry-form-card,
.entry-guide {
    position: relative;
    background: rgba(255,255,255,.76);
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 27px;
    backdrop-filter: blur(20px);
    box-shadow:
        0 18px 50px rgba(143,111,219,.12),
        inset 0 1px 1px rgba(255,255,255,.95);
    transition: box-shadow .35s, transform .35s;
}

.entry-form-card {
    padding: 32px;
    animation: cardEntrance .9s ease both;
}

.entry-guide {
    padding: 25px;
    animation: cardEntrance 1.1s ease both;
}

.entry-form-card:hover,
.entry-guide:hover {
    box-shadow:
        0 22px 60px rgba(143,111,219,.18),
        0 0 25px rgba(197,173,255,.12);
}

/* FORM HEADER */

.entry-card-heading {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 28px;
}

.entry-icon {
    width: 55px;
    height: 55px;
    flex-shrink: 0;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #c9b5ff, #a5ddff, #ffbce1);
    color: white;
    font-size: 25px;
    box-shadow:
        0 10px 25px rgba(165,144,224,.25),
        inset 0 1px 1px rgba(255,255,255,.7);
    animation: cosmicFloat 4s ease-in-out infinite;
}

.entry-card-heading h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 17px;
    font-weight: 900;
    color: #694c99;
    margin: 0 0 5px;
}

.entry-card-heading p {
    color: #9b8bb8;
    font-size: 11px;
    line-height: 1.7;
    margin: 0;
}

/* SECTION DIVIDERS */

.entry-section-label {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 30px 0 18px;
    color: #8966d4;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.entry-section-label::before {
    content: "✧";
    font-size: 18px;
    color: #f09cc9;
}

.entry-section-label::after {
    content: "";
    height: 2px;
    background: linear-gradient(90deg, #d7c7ff, #c5ecff, transparent);
    flex: 1;
    border-radius: 10px;
}

/* FORM GRID */

.entry-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 21px;
}

.entry-field {
    min-width: 0;
}

.entry-field.full {
    grid-column: 1 / -1;
}

.entry-field label {
    display: block;
    color: #66547f;
    font-size: 11px;
    font-weight: 900;
    margin-bottom: 10px;
}

.entry-field label span {
    color: #ef80b6;
}

.entry-field input,
.entry-field select,
.entry-field textarea {
    width: 100%;
    padding: 15px 16px;
    border: 1.5px solid #e3dafa;
    border-radius: 15px;
    background: rgba(250,248,255,.9);
    color: #55436f;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    outline: none;
    transition:
        border-color .3s,
        box-shadow .3s,
        transform .3s,
        background .3s;
}

.entry-field input:hover,
.entry-field select:hover,
.entry-field textarea:hover {
    border-color: #c5b1fa;
    background: white;
    transform: translateY(-2px);
}

.entry-field input:focus,
.entry-field select:focus,
.entry-field textarea:focus {
    border-color: #a78af1;
    background: white;
    box-shadow:
        0 0 0 4px rgba(167,138,241,.13),
        0 8px 22px rgba(167,138,241,.1);
    transform: translateY(-2px);
}

.entry-field textarea {
    min-height: 125px;
    resize: vertical;
    line-height: 1.8;
}

.entry-field input::placeholder,
.entry-field textarea::placeholder {
    color: #b6a8cd;
}

.entry-hint {
    margin-top: 8px;
    color: #9b8bb8;
    font-size: 10px;
    line-height: 1.7;
}

.entry-error {
    margin-top: 8px;
    color: #d94d86;
    font-size: 10px;
    font-weight: 800;
}

/* VALIDATION ALERT */

.entry-alert {
    padding: 18px 21px;
    margin-bottom: 23px;
    border-radius: 18px;
    background: linear-gradient(120deg, #fff0f6, #fff9fd);
    border: 1px solid #f5c8df;
    color: #c44d81;
    box-shadow: 0 10px 25px rgba(225,128,177,.1);
    font-size: 12px;
    animation: cardEntrance .4s ease;
}

.entry-alert ul {
    line-height: 1.8;
}

/* BUTTONS */

.entry-actions {
    display: flex;
    justify-content: flex-end;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 30px;
    padding-top: 25px;
    border-top: 1px solid #eee7fb;
}

.entry-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 24px;
    border-radius: 15px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 900;
    text-decoration: none;
    cursor: pointer;
    transition: all .3s ease;
    position: relative;
    overflow: hidden;
}

.entry-btn:hover {
    transform: translateY(-4px) scale(1.02);
}

.entry-btn:active {
    transform: scale(.97);
}

.entry-btn-cancel {
    background: rgba(255,255,255,.9);
    border: 1.5px solid #e3dafa;
    color: #8e7aa9;
    box-shadow: 0 5px 15px rgba(143,111,219,.07);
}

.entry-btn-cancel:hover {
    background: #fff0f8;
    border-color: #f3b6d9;
    color: #bb679e;
    box-shadow: 0 10px 25px rgba(239,155,202,.2);
}

.entry-btn-save {
    background: linear-gradient(110deg,
        #9b78ed,
        #7dbdf5,
        #dc8de9,
        #9b78ed);
    background-size: 250% 100%;
    border: 1px solid rgba(255,255,255,.7);
    color: white;
    box-shadow:
        0 10px 25px rgba(155,120,237,.3),
        inset 0 1px 1px rgba(255,255,255,.4);
    animation: buttonShimmer 6s linear infinite;
}

.entry-btn-save:hover {
    box-shadow:
        0 15px 30px rgba(155,120,237,.4),
        0 0 25px rgba(200,170,255,.35);
}

/* SIDE GUIDE */

.guide-heading {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 900;
    color: #694c99;
    margin-bottom: 8px;
}

.guide-subtitle {
    color: #9b8bb8;
    font-size: 11px;
    line-height: 1.8;
    margin-bottom: 18px;
}

.guide-item {
    display: flex;
    gap: 14px;
    padding: 17px 0;
    border-bottom: 1px solid #eee7fb;
    transition: transform .3s;
}

.guide-item:hover {
    transform: translateX(6px);
}

.guide-item:last-child {
    border-bottom: none;
}

.guide-number {
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(135deg, #e7d9ff, #c9eeff);
    color: #8062c5;
    font-size: 11px;
    font-weight: 900;
    box-shadow: 0 5px 15px rgba(155,130,215,.15);
}

.guide-item strong {
    display: block;
    font-size: 11px;
    color: #69517f;
    margin-bottom: 5px;
}

.guide-item p {
    color: #9b8bb8;
    font-size: 10px;
    line-height: 1.8;
    margin: 0;
}

/* INFO NOTE */

.guide-note {
    background: linear-gradient(135deg,
        rgba(223,255,249,.95),
        rgba(225,244,255,.95),
        rgba(244,232,255,.95));
    border: 1px solid rgba(185,225,250,.8);
    border-radius: 17px;
    padding: 17px;
    margin-top: 22px;
    color: #6984a4;
    font-size: 10px;
    line-height: 1.8;
    box-shadow: inset 0 1px 1px rgba(255,255,255,.9);
}

.guide-note strong {
    color: #7c6ac1;
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .entry-layout {
        grid-template-columns: 1fr;
    }

    .entry-guide {
        order: -1;
    }

    .entry-planet {
        width: 95px;
        height: 95px;
        right: 55px;
    }

    .entry-planet::before {
        width: 145px;
        left: -25px;
        top: 30px;
    }

    .entry-orbit {
        width: 180px;
        height: 180px;
        right: 20px;
    }
}

@media(max-width: 600px) {
    .petugas-entry {
        padding: 5px;
    }

    .entry-hero {
        padding: 26px 22px;
        border-radius: 23px;
    }

    .entry-hero h1 {
        font-size: 25px;
        max-width: 250px;
    }

    .entry-hero p {
        max-width: 255px;
    }

    .entry-planet {
        width: 58px;
        height: 58px;
        right: 24px;
        bottom: 15px;
        opacity: .8;
    }

    .entry-planet::before {
        width: 90px;
        height: 25px;
        left: -15px;
        top: 18px;
        border-width: 3px;
    }

    .entry-orbit {
        width: 110px;
        height: 110px;
        right: 0;
        bottom: 0;
    }

    .entry-star.one {
        right: 100px;
    }

    .entry-star.two {
        right: 15px;
    }

    .entry-star.three {
        right: 65px;
    }

    .entry-form-card {
        padding: 22px 17px;
        border-radius: 23px;
    }

    .entry-guide {
        padding: 22px;
        border-radius: 23px;
    }

    .entry-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .entry-field.full {
        grid-column: auto;
    }

    .entry-actions {
        flex-direction: column-reverse;
    }

    .entry-btn {
        width: 100%;
    }
}

/* REDUCE MOTION WHEN REQUESTED BY DEVICE */

@media(prefers-reduced-motion: reduce) {
    .petugas-entry *,
    .petugas-entry *::before,
    .petugas-entry *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>

<div class="petugas-entry">

    <div class="entry-hero">

        <small> SIPEKA COSMIC DATA </small>

        <h1>Pencatatan Sampah Masuk</h1>

        <p>
            Catat setiap sampah yang diterima dengan informasi yang
            lengkap dan akurat untuk mendukung pengelolaan operasional.
            Setiap data adalah langkah kecil menuju lingkungan yang lebih baik.
        </p>

        <div class="entry-planet"></div>
        <div class="entry-orbit"></div>

        <span class="entry-star one">✦</span>
        <span class="entry-star two">✧</span>
        <span class="entry-star three">✦</span>

    </div>

    @if($errors->any())
        <div class="entry-alert">
            <strong>✨ Data belum dapat disimpan.</strong>

            <ul style="padding-left:18px; margin:7px 0 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="entry-layout">

        <div class="entry-form-card">

            <div class="entry-card-heading">

                <div class="entry-icon">♻</div>

                <div>
                    <h2>Formulir Penerimaan Sampah</h2>
                    <p>Isi formulir berdasarkan hasil pemeriksaan sampah.</p>
                </div>

            </div>

            <form method="POST" action="{{ route('petugas.waste.store') }}">
                @csrf

                <div class="entry-section-label">
                    Informasi Penerimaan
                </div>

                <div class="entry-grid">

                    <div class="entry-field">
                        <label for="received_date">
                            Tanggal Masuk <span>*</span>
                        </label>

                        <input
                            id="received_date"
                            type="date"
                            name="received_date"
                            value="{{ old('received_date', now()->format('Y-m-d')) }}"
                            required
                        >

                        @error('received_date')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="entry-field">
                        <label for="waste_name">
                            Nama Sampah <span>*</span>
                        </label>

                        <input
                            id="waste_name"
                            type="text"
                            name="waste_name"
                            value="{{ old('waste_name') }}"
                            placeholder="Contoh: Botol plastik"
                            required
                        >

                        @error('waste_name')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="entry-field">
                        <label for="waste_type">
                            Kategori Sampah <span>*</span>
                        </label>

                        <select id="waste_type" name="waste_type" required>
                            <option value="">Pilih kategori</option>

                            <option value="organik" @selected(old('waste_type') == 'organik')>
                                Organik
                            </option>

                            <option value="anorganik" @selected(old('waste_type') == 'anorganik')>
                                Anorganik
                            </option>

                            <option value="residu" @selected(old('waste_type') == 'residu')>
                                Residu
                            </option>
                        </select>

                        @error('waste_type')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="entry-field">
                        <label for="source">
                            Asal atau Sumber Sampah <span>*</span>
                        </label>

                        <input
                            id="source"
                            type="text"
                            name="source"
                            value="{{ old('source') }}"
                            placeholder="Contoh: Area perkantoran"
                            required
                        >

                        @error('source')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="entry-section-label">
                    Pengukuran dan Penanganan
                </div>

                <div class="entry-grid">

                    <div class="entry-field">
                        <label for="weight">
                            Berat Sampah (kg) <span>*</span>
                        </label>

                        <input
                            id="weight"
                            type="number"
                            name="weight"
                            step="0.01"
                            min="0.01"
                            value="{{ old('weight') }}"
                            placeholder="Contoh: 25.50"
                            required
                        >

                        <input type="hidden" name="unit" value="kg">

                        <div class="entry-hint">
                            Gunakan satuan kilogram (kg).
                        </div>

                        @error('weight')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="entry-field">
                        <label for="storage_location">
                            Lokasi Penyimpanan
                        </label>

                        <input
                            id="storage_location"
                            type="text"
                            name="storage_location"
                            value="{{ old('storage_location') }}"
                            placeholder="Contoh: Gudang A"
                        >

                        @error('storage_location')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="entry-field">
                        <label for="status">
                            Status Penanganan <span>*</span>
                        </label>

                        <select id="status" name="status" required>
                            <option value="menunggu" @selected(old('status', 'menunggu') == 'menunggu')>
                                Menunggu
                            </option>

                            <option value="diproses" @selected(old('status') == 'diproses')>
                                Diproses
                            </option>

                            <option value="selesai" @selected(old('status') == 'selesai')>
                                Selesai
                            </option>
                        </select>

                        @error('status')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="entry-field full">
                        <label for="description">
                            Keterangan Tambahan
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Tuliskan kondisi sampah atau catatan pemeriksaan..."
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <div class="entry-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="entry-actions">

                    <a
                        href="{{ route('petugas.waste.index') }}"
                        class="entry-btn entry-btn-cancel"
                    >
                         Batal
                    </a>

                    <button type="submit" class="entry-btn entry-btn-save">
                        ✧ Simpan Pencatatan 
                    </button>

                </div>

            </form>

        </div>

        <aside class="entry-guide">

            <div class="guide-heading">
                 Cosmic Checklist
            </div>

            <div class="guide-subtitle">
                Panduan singkat agar pencatatan sampah lebih akurat dan terstruktur.
            </div>

            <div class="guide-item">
                <div class="guide-number">01</div>

                <div>
                    <strong>Periksa Sampah</strong>
                    <p>Identifikasi nama, kategori, dan asal sampah yang diterima.</p>
                </div>
            </div>

            <div class="guide-item">
                <div class="guide-number">02</div>

                <div>
                    <strong>Ukur Berat</strong>
                    <p>Pastikan berat sampah ditimbang dan dicatat dalam kilogram.</p>
                </div>
            </div>

            <div class="guide-item">
                <div class="guide-number">03</div>

                <div>
                    <strong>Tentukan Lokasi</strong>
                    <p>Masukkan lokasi penyimpanan agar sampah mudah ditemukan.</p>
                </div>
            </div>

            <div class="guide-item">
                <div class="guide-number">04</div>

                <div>
                    <strong>Perbarui Status</strong>
                    <p>Pilih status penanganan sesuai kondisi sampah saat dicatat.</p>
                </div>
            </div>

            <div class="guide-note">
                <strong>🌙 Informasi Sistem</strong><br>
                Kode sampah dibuat otomatis oleh sistem. Nama petugas
                juga dicatat berdasarkan akun yang sedang digunakan.
            </div>

        </aside>

    </div>

</div>

@endsection
