
@extends('layouts.app')

@section('title', 'Perbarui Catatan Sampah')
@section('page-title', 'Perbarui Catatan Sampah')

@section('content')

<style>
/* =========================================
   SIPEKA CUTE GALAXY AURORA 3D
   Pastel cosmic - bright - animated
========================================= */

.petugas-edit {
    --lavender: #a78bfa;
    --purple: #8259e8;
    --babyblue: #a5d8ff;
    --cyan: #8be9fd;
    --pink: #ffb8dc;
    --gold: #ffe29a;
    --ink: #46376c;
    --muted: #887da8;

    max-width: 1250px;
    margin: 0 auto;
    padding: 10px;
    color: var(--ink);
    position: relative;
    isolation: isolate;
    font-family: 'DM Sans', sans-serif;
}

/* GALAXY BACKGROUND */

.petugas-edit::before {
    content: "";
    position: fixed;
    inset: 0;
    z-index: -2;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 10% 10%, #f4dfff 0%, transparent 35%),
        radial-gradient(ellipse at 90% 15%, #c8eaff 0%, transparent 35%),
        radial-gradient(ellipse at 70% 90%, #ffe0f0 0%, transparent 35%),
        radial-gradient(ellipse at 20% 80%, #d8d0ff 0%, transparent 35%),
        linear-gradient(135deg, #fffaff, #f4f0ff, #edf8ff);
    animation: galaxyBreath 12s ease-in-out infinite alternate;
}

.petugas-edit::after {
    content: "✦       ✧           ✦        ·       ✧     ✦";
    position: fixed;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    color: #a88be9;
    font-size: 25px;
    letter-spacing: 45px;
    line-height: 120px;
    opacity: .15;
    animation: starDrift 35s linear infinite;
    overflow: hidden;
}

@keyframes galaxyBreath {
    0% { filter: hue-rotate(0deg); }
    100% { filter: hue-rotate(12deg); }
}

@keyframes starDrift {
    0% { transform: translateY(0); }
    100% { transform: translateY(-180px); }
}

@keyframes floatCosmic {
    0%, 100% { transform: translateY(0) rotate(-3deg); }
    50% { transform: translateY(-13px) rotate(3deg); }
}

@keyframes twinkle {
    0%, 100% { opacity: .45; transform: scale(.8); }
    50% { opacity: 1; transform: scale(1.2); }
}

@keyframes auroraMove {
    0% { transform: translateX(-10%) rotate(-5deg); }
    100% { transform: translateX(10%) rotate(5deg); }
}

@keyframes orbitSpin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes shine {
    0% { background-position: -200% center; }
    100% { background-position: 200% center; }
}

@keyframes appear {
    from {
        opacity: 0;
        transform: translateY(25px) scale(.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* HERO */

.pe-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    padding: 35px 38px;
    margin-bottom: 27px;
    border-radius: 28px;
    color: #fff;
    background:
        linear-gradient(120deg,
            rgba(136, 100, 225, .94),
            rgba(164, 130, 244, .92),
            rgba(117, 181, 240, .94));
    border: 1px solid rgba(255,255,255,.7);
    box-shadow:
        0 18px 45px rgba(130, 100, 220, .22),
        inset 0 1px 1px rgba(255,255,255,.65);
    animation: appear .7s ease both;
}

.pe-hero::before {
    content: "";
    position: absolute;
    width: 500px;
    height: 250px;
    top: -110px;
    right: -90px;
    border-radius: 50%;
    background: linear-gradient(120deg,
        rgba(255,255,255,.35),
        rgba(255,185,222,.25),
        rgba(139,233,253,.35));
    filter: blur(25px);
    animation: auroraMove 8s ease-in-out infinite alternate;
    z-index: -1;
}

.pe-hero::after {
    content: "✦  ✧  ·  ✦  ✧";
    position: absolute;
    right: 35px;
    top: 25px;
    color: #fff;
    font-size: 22px;
    letter-spacing: 15px;
    opacity: .7;
    animation: twinkle 3s infinite;
}

.pe-hero small {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    border-radius: 50px;
    color: #fff;
    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.3);
    backdrop-filter: blur(10px);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.pe-hero h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 800;
    letter-spacing: -.8px;
    margin: 18px 0 9px;
    position: relative;
    z-index: 2;
    text-shadow: 0 3px 15px rgba(80,50,150,.15);
}

.pe-hero p {
    color: rgba(255,255,255,.9);
    font-size: 12px;
    line-height: 1.8;
    margin: 0;
    max-width: 550px;
    position: relative;
    z-index: 2;
}

.pe-code {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 20px;
    padding: 11px 17px;
    border-radius: 13px;
    color: #fff;
    background: rgba(255,255,255,.19);
    border: 1px solid rgba(255,255,255,.4);
    box-shadow: inset 0 1px 1px rgba(255,255,255,.2);
    backdrop-filter: blur(10px);
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 1px;
}

.pe-code::before {
    content: "✧";
    color: #ffe29a;
    font-size: 18px;
}

/* FLOATING PLANET */

.pe-planet {
    position: absolute;
    right: 75px;
    bottom: 10px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 25%,
            #fff 0%, #dff5ff 10%, #b6d5ff 30%,
            #c9aaff 60%, #f4c5f0 100%);
    box-shadow:
        0 0 30px rgba(255,255,255,.6),
        0 0 70px rgba(211,190,255,.65),
        inset -15px -20px 35px rgba(122,90,190,.18),
        inset 10px 10px 25px rgba(255,255,255,.6);
    animation: floatCosmic 5s ease-in-out infinite;
}

.pe-planet::before {
    content: "";
    position: absolute;
    width: 170px;
    height: 40px;
    border: 5px solid rgba(255,255,255,.7);
    border-top-color: #ffe2f3;
    border-bottom-color: #b9dcff;
    border-radius: 50%;
    top: 40px;
    left: -25px;
    transform: rotate(-25deg);
    box-shadow: 0 0 15px rgba(255,255,255,.6);
}

.pe-planet::after {
    content: "✦";
    position: absolute;
    right: -20px;
    top: -10px;
    color: #fff4bd;
    font-size: 25px;
    animation: twinkle 2s infinite;
}

.pe-star {
    position: absolute;
    color: white;
    font-size: 20px;
    animation: twinkle 3s ease-in-out infinite;
}

.pe-star.one {
    right: 225px;
    top: 55px;
}

.pe-star.two {
    right: 35px;
    bottom: 40px;
    animation-delay: 1s;
}

.pe-star.three {
    right: 160px;
    top: 100px;
    animation-delay: 1.5s;
}

/* LAYOUT */

.pe-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 290px;
    gap: 24px;
    align-items: start;
}

.pe-form-card,
.pe-side-card {
    position: relative;
    background: rgba(255,255,255,.75);
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 25px;
    box-shadow:
        0 15px 45px rgba(137,109,199,.12),
        inset 0 1px 1px rgba(255,255,255,.9);
    backdrop-filter: blur(18px);
    transition: transform .35s, box-shadow .35s;
}

.pe-form-card {
    padding: 30px;
    animation: appear .8s ease both;
}

.pe-form-card:hover,
.pe-side-card:hover {
    box-shadow:
        0 20px 50px rgba(137,109,199,.18),
        0 0 25px rgba(194,170,255,.1);
}

.pe-side-card {
    padding: 24px;
    animation: appear 1s ease both;
}

/* CARD HEADER */

.pe-heading {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 26px;
}

.pe-icon {
    width: 52px;
    height: 52px;
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 23px;
    background: linear-gradient(135deg, #a88bfa, #78c7f9, #f7a9d5);
    box-shadow: 0 8px 20px rgba(157,131,230,.25);
    animation: floatCosmic 4s ease-in-out infinite;
}

.pe-heading h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 17px;
    font-weight: 800;
    color: #59447f;
    margin: 0 0 5px;
}

.pe-heading p {
    color: #9b8bb7;
    font-size: 11px;
    margin: 0;
}

/* FORM SECTION */

.pe-section {
    color: #8a68d8;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 1px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 30px 0 18px;
}

.pe-section::before {
    content: "✧";
    font-size: 17px;
    color: #f29bc9;
}

.pe-section::after {
    content: "";
    height: 2px;
    background: linear-gradient(90deg, #dacaff, #c9edff, transparent);
    flex: 1;
    border-radius: 5px;
}

/* INPUT GRID */

.pe-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.pe-field {
    min-width: 0;
}

.pe-field.full {
    grid-column: 1 / -1;
}

.pe-field label {
    display: block;
    color: #66547f;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 9px;
}

.pe-field label span {
    color: #f080b5;
}

.pe-field input,
.pe-field select,
.pe-field textarea {
    width: 100%;
    padding: 14px 15px;
    border: 1.5px solid #e4dcfa;
    border-radius: 14px;
    background: rgba(250,248,255,.9);
    color: #51436d;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    outline: none;
    transition:
        border-color .3s,
        box-shadow .3s,
        transform .3s,
        background .3s;
}

.pe-field input:hover,
.pe-field select:hover,
.pe-field textarea:hover {
    border-color: #c4b0f9;
    background: #fff;
    transform: translateY(-1px);
}

.pe-field input:focus,
.pe-field select:focus,
.pe-field textarea:focus {
    border-color: #a48af2;
    background: #fff;
    box-shadow:
        0 0 0 4px rgba(164,138,242,.12),
        0 5px 20px rgba(164,138,242,.1);
    transform: translateY(-2px);
}

.pe-field textarea {
    min-height: 120px;
    resize: vertical;
    line-height: 1.8;
}

.pe-field input::placeholder,
.pe-field textarea::placeholder {
    color: #b6a9cc;
}

.pe-hint {
    margin-top: 7px;
    color: #9b8bb7;
    font-size: 10px;
}

.pe-error {
    margin-top: 7px;
    color: #d84e89;
    font-size: 10px;
    font-weight: 700;
}

/* VALIDATION ALERT */

.pe-alert {
    padding: 17px 20px;
    margin-bottom: 22px;
    border-radius: 17px;
    background: linear-gradient(120deg, #fff0f6, #fff7fc);
    border: 1px solid #f6c9df;
    color: #c54b80;
    box-shadow: 0 8px 20px rgba(225,128,177,.1);
    animation: appear .4s ease;
    font-size: 12px;
}

.pe-alert ul {
    line-height: 1.8;
}

/* ACTION BUTTONS */

.pe-actions {
    display: flex;
    justify-content: flex-end;
    gap: 13px;
    flex-wrap: wrap;
    margin-top: 30px;
    padding-top: 24px;
    border-top: 1px solid #eee7fb;
}

.pe-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 23px;
    border-radius: 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 900;
    text-decoration: none;
    cursor: pointer;
    transition: all .3s ease;
    position: relative;
    overflow: hidden;
}

.pe-btn:hover {
    transform: translateY(-4px) scale(1.02);
}

.pe-btn:active {
    transform: scale(.97);
}

.pe-btn-cancel {
    background: rgba(255,255,255,.9);
    border: 1.5px solid #e4dcfa;
    color: #8d7ba8;
    box-shadow: 0 5px 15px rgba(137,109,199,.07);
}

.pe-btn-cancel:hover {
    background: #fff0f8;
    border-color: #f3b7d8;
    color: #bd68a0;
    box-shadow: 0 8px 20px rgba(239,155,202,.2);
}

.pe-btn-save {
    background: linear-gradient(110deg,
        #9b78ed,
        #7cbcf5,
        #d78ae7,
        #9b78ed);
    background-size: 250% 100%;
    border: 1px solid rgba(255,255,255,.65);
    color: white;
    box-shadow:
        0 8px 22px rgba(155,120,237,.28),
        inset 0 1px 1px rgba(255,255,255,.35);
    animation: shine 6s linear infinite;
}

.pe-btn-save:hover {
    box-shadow:
        0 12px 28px rgba(155,120,237,.4),
        0 0 20px rgba(200,170,255,.3);
}

/* SIDEBAR */

.pe-side-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 900;
    color: #684b9a;
    margin-bottom: 8px;
}

.pe-side-subtitle {
    color: #9b8bb7;
    font-size: 11px;
    margin-bottom: 18px;
    line-height: 1.7;
}

.pe-side-item {
    display: flex;
    gap: 13px;
    padding: 16px 0;
    border-bottom: 1px solid #eee7fb;
    transition: transform .3s;
}

.pe-side-item:hover {
    transform: translateX(5px);
}

.pe-side-item:last-child {
    border-bottom: none;
}

.pe-side-number {
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border-radius: 12px;
    background: linear-gradient(135deg, #e5d8ff, #cceeff);
    color: #805fc5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 900;
    box-shadow: 0 5px 12px rgba(155,130,215,.12);
}

.pe-side-item strong {
    display: block;
    color: #66517f;
    font-size: 11px;
    margin-bottom: 5px;
}

.pe-side-item p {
    color: #9b8bb7;
    font-size: 10px;
    line-height: 1.8;
    margin: 0;
}

/* GALAXY NOTE */

.pe-note {
    padding: 16px;
    border-radius: 16px;
    background:
        linear-gradient(135deg,
            rgba(223,255,249,.9),
            rgba(226,244,255,.9),
            rgba(242,230,255,.9));
    border: 1px solid rgba(185,225,250,.8);
    color: #6383a3;
    font-size: 10px;
    line-height: 1.8;
    margin-top: 20px;
    box-shadow: inset 0 1px 1px rgba(255,255,255,.8);
}

.pe-note strong {
    color: #7b6bc1;
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .pe-layout {
        grid-template-columns: 1fr;
    }

    .pe-side-card {
        order: -1;
    }

    .pe-planet {
        right: 50px;
        width: 90px;
        height: 90px;
    }

    .pe-planet::before {
        width: 130px;
        left: -20px;
        top: 30px;
    }
}

@media(max-width: 600px) {
    .petugas-edit {
        padding: 5px;
    }

    .pe-hero {
        padding: 25px 22px;
        border-radius: 22px;
    }

    .pe-hero h1 {
        font-size: 25px;
        max-width: 260px;
    }

    .pe-hero p {
        max-width: 260px;
    }

    .pe-planet {
        width: 60px;
        height: 60px;
        right: 25px;
        bottom: 15px;
        opacity: .75;
    }

    .pe-planet::before {
        width: 90px;
        height: 25px;
        left: -15px;
        top: 20px;
        border-width: 3px;
    }

    .pe-star.one {
        right: 100px;
    }

    .pe-star.two {
        right: 15px;
    }

    .pe-star.three {
        right: 60px;
    }

    .pe-form-card {
        padding: 21px 17px;
        border-radius: 22px;
    }

    .pe-side-card {
        padding: 21px;
        border-radius: 22px;
    }

    .pe-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .pe-field.full {
        grid-column: auto;
    }

    .pe-actions {
        flex-direction: column-reverse;
    }

    .pe-btn {
        width: 100%;
    }
}

/* ACCESSIBILITY */

@media(prefers-reduced-motion: reduce) {
    .petugas-edit *,
    .petugas-edit *::before,
    .petugas-edit *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>

<div class="petugas-edit">

    <div class="pe-hero">

        <small>✦ SIPEKA COSMIC DATA ✦</small>

        <h1>Perbarui Catatan Sampah</h1>

        <p>
            Perbarui informasi pengelolaan sampah dengan tampilan
            yang lebih nyaman dan menyenangkan. Pastikan semua data
            sesuai kondisi terbaru sebelum disimpan.
        </p>

        <div class="pe-code">
            {{ $wasteRecord->waste_code }}
        </div>

        <div class="pe-planet"></div>
        <span class="pe-star one">✦</span>
        <span class="pe-star two">✧</span>
        <span class="pe-star three">✦</span>

    </div>

    @if($errors->any())
        <div class="pe-alert">
            <strong>✨ Perubahan belum dapat disimpan.</strong>

            <ul style="padding-left:18px; margin:7px 0 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pe-layout">

        <div class="pe-form-card">

            <div class="pe-heading">

                <div class="pe-icon">✎</div>

                <div>
                    <h2>Formulir Pembaruan</h2>
                    <p>Periksa kembali setiap informasi sebelum menyimpan.</p>
                </div>

            </div>

            <form
                method="POST"
                action="{{ route('petugas.waste.update', $wasteRecord->id) }}"
            >
                @csrf
                @method('PUT')

                <div class="pe-section">
                    Identitas dan Penerimaan
                </div>

                <div class="pe-grid">

                    <div class="pe-field">
                        <label for="received_date">
                            Tanggal Masuk <span>*</span>
                        </label>

                        <input
                            id="received_date"
                            type="date"
                            name="received_date"
                            value="{{ old('received_date', $wasteRecord->received_date?->format('Y-m-d')) }}"
                            required
                        >

                        @error('received_date')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pe-field">
                        <label for="waste_name">
                            Nama Sampah <span>*</span>
                        </label>

                        <input
                            id="waste_name"
                            type="text"
                            name="waste_name"
                            value="{{ old('waste_name', $wasteRecord->waste_name) }}"
                            placeholder="Contoh: Botol plastik"
                            required
                        >

                        @error('waste_name')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pe-field">
                        <label for="waste_type">
                            Kategori Sampah <span>*</span>
                        </label>

                        <select id="waste_type" name="waste_type" required>
                            <option value="">Pilih kategori</option>

                            <option value="organik" @selected(old('waste_type', $wasteRecord->waste_type) == 'organik')>
                                Organik
                            </option>

                            <option value="anorganik" @selected(old('waste_type', $wasteRecord->waste_type) == 'anorganik')>
                                Anorganik
                            </option>

                            <option value="residu" @selected(old('waste_type', $wasteRecord->waste_type) == 'residu')>
                                Residu
                            </option>
                        </select>

                        @error('waste_type')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pe-field">
                        <label for="source">
                            Asal atau Sumber Sampah <span>*</span>
                        </label>

                        <input
                            id="source"
                            type="text"
                            name="source"
                            value="{{ old('source', $wasteRecord->source) }}"
                            placeholder="Contoh: Area perkantoran"
                            required
                        >

                        @error('source')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="pe-section">
                    Pengukuran dan Penanganan
                </div>

                <div class="pe-grid">

                    <div class="pe-field">
                        <label for="weight">
                            Berat Sampah <span>*</span>
                        </label>

                        <input
                            id="weight"
                            type="number"
                            name="weight"
                            step="0.01"
                            min="0.01"
                            value="{{ old('weight', $wasteRecord->weight) }}"
                            placeholder="Contoh: 25.50"
                            required
                        >

                        @error('weight')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pe-field">
                        <label for="unit">
                            Satuan Berat <span>*</span>
                        </label>

                        <select id="unit" name="unit" required>
                            <option value="kg" @selected(old('unit', $wasteRecord->unit) == 'kg')>
                                Kilogram (kg)
                            </option>

                            <option value="ton" @selected(old('unit', $wasteRecord->unit) == 'ton')>
                                Ton
                            </option>
                        </select>

                        @error('unit')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pe-field">
                        <label for="storage_location">
                            Lokasi Penyimpanan
                        </label>

                        <input
                            id="storage_location"
                            type="text"
                            name="storage_location"
                            value="{{ old('storage_location', $wasteRecord->storage_location) }}"
                            placeholder="Contoh: Gudang A"
                        >

                        @error('storage_location')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pe-field">
                        <label for="status">
                            Status Penanganan <span>*</span>
                        </label>

                        <select id="status" name="status" required>
                            <option value="menunggu" @selected(old('status', $wasteRecord->status) == 'menunggu')>
                                Menunggu
                            </option>

                            <option value="diproses" @selected(old('status', $wasteRecord->status) == 'diproses')>
                                Diproses
                            </option>

                            <option value="selesai" @selected(old('status', $wasteRecord->status) == 'selesai')>
                                Selesai
                            </option>
                        </select>

                        @error('status')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pe-field full">
                        <label for="description">
                            Keterangan Tambahan
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Tambahkan catatan jika terdapat perubahan kondisi..."
                        >{{ old('description', $wasteRecord->description) }}</textarea>

                        @error('description')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="pe-actions">

                    <a
                        href="{{ route('petugas.waste.show', $wasteRecord->id) }}"
                        class="pe-btn pe-btn-cancel"
                    >
                        <span>↩</span>
                        Batal
                    </a>

                    <button type="submit" class="pe-btn pe-btn-save">
                        <span>✧</span>
                        Simpan Perubahan
                        <span>✨</span>
                    </button>

                </div>

            </form>

        </div>

        <aside class="pe-side-card">

            <div class="pe-side-title">
                ✨ Cosmic Checklist
            </div>

            <div class="pe-side-subtitle">
                Pastikan semua informasi sudah benar sebelum menyimpan perubahan.
            </div>

            <div class="pe-side-item">
                <div class="pe-side-number">01</div>

                <div>
                    <strong>Identitas Sampah</strong>
                    <p>Pastikan nama dan kategori sampah sesuai kondisi aktual.</p>
                </div>
            </div>

            <div class="pe-side-item">
                <div class="pe-side-number">02</div>

                <div>
                    <strong>Berat dan Satuan</strong>
                    <p>Gunakan hasil penimbangan terbaru dan satuan yang tepat.</p>
                </div>
            </div>

            <div class="pe-side-item">
                <div class="pe-side-number">03</div>

                <div>
                    <strong>Status Penanganan</strong>
                    <p>Sesuaikan status dengan proses penanganan sampah.</p>
                </div>
            </div>

            <div class="pe-side-item">
                <div class="pe-side-number">04</div>

                <div>
                    <strong>Keterangan Tambahan</strong>
                    <p>Tambahkan catatan jika ada informasi yang perlu diketahui.</p>
                </div>
            </div>

            <div class="pe-note">
                <strong>🌙 Catatan Sistem</strong><br>
                Kode data sampah tidak dapat diubah. Waktu pembaruan
                akan tercatat otomatis setelah perubahan berhasil disimpan.
            </div>

        </aside>

    </div>

</div>

@endsection
