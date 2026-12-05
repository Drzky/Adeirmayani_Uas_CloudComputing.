
@extends('layouts.app')

@section('title', 'Tambah Daur Ulang')

@section('content')

<style>
/* =========================================================
   SIPEKA • CUTE GALAXY FANTASY 3D
   Pastel Nebula | Lavender | Baby Blue | Pink | Cyan
   Laravel form logic preserved
========================================================= */

.recycle-galaxy {
    --purple: #A58AFF;
    --lavender: #D9C9FF;
    --pink: #FFA9D6;
    --blue: #8FD7FF;
    --cyan: #9CEFE8;
    --white: #FFFFFF;
    --text: #6E5B94;
    --muted: #A79BBE;

    position: relative;
    isolation: isolate;
    max-width: 1100px;
    margin: 10px auto 45px;
    padding: 25px;

    color: var(--text);
    overflow: hidden;
    border-radius: 32px;

    background:
        radial-gradient(ellipse at 5% 5%, #D9C9FF88, transparent 40%),
        radial-gradient(ellipse at 100% 0%, #FFCBEA88, transparent 38%),
        radial-gradient(ellipse at 80% 100%, #B9E9FF99, transparent 40%),
        linear-gradient(145deg, #FFFFFF, #F8F2FF 50%, #F0FAFF);

    box-shadow:
        0 20px 60px #BBA5E522,
        0 0 0 1px #FFFFFF;
}

/* GALAXY STARS */

.recycle-galaxy::before {
    content: "";
    position: absolute;
    inset: -50%;
    z-index: -2;
    pointer-events: none;

    background:
        conic-gradient(
            from 0deg,
            transparent,
            #BFA7FF33,
            #FFA9D633,
            #8FD7FF44,
            #9CEFE833,
            transparent
        );

    filter: blur(65px);
    animation: pastelGalaxyRotate 30s linear infinite;
}

.recycle-galaxy::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;

    opacity: .5;

    background-image:
        radial-gradient(3px 3px at 10% 20%, #BBA3FF 50%, transparent),
        radial-gradient(2px 2px at 70% 30%, #FFA9D6 50%, transparent),
        radial-gradient(3px 3px at 35% 75%, #8ACFFF 50%, transparent),
        radial-gradient(2px 2px at 90% 85%, #B5F2E9 50%, transparent),
        radial-gradient(2px 2px at 50% 50%, #D4B8FF 50%, transparent);

    background-size: 180px 180px;
    animation: pastelStarDrift 35s linear infinite;
}

@keyframes pastelGalaxyRotate {
    to { transform: rotate(360deg); }
}

@keyframes pastelStarDrift {
    to { background-position: 250px 250px; }
}

@keyframes pastelTwinkle {
    0%,100% { opacity: .5; transform: scale(.8); }
    50% { opacity: 1; transform: scale(1.25); }
}

@keyframes pastelFloat {
    0%,100% { transform: translateY(0) rotate(-3deg); }
    50% { transform: translateY(-14px) rotate(4deg); }
}

@keyframes pastelEntrance {
    from {
        opacity: 0;
        transform: translateY(25px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes pastelShimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

@keyframes pastelOrbit {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes pastelGlow {
    0%,100% { box-shadow: 0 0 15px #C7B0FF33; }
    50% { box-shadow: 0 0 35px #E4B7FF77; }
}

@keyframes pastelPop {
    0% { transform: scale(.85); opacity: 0; }
    70% { transform: scale(1.04); }
    100% { transform: scale(1); opacity: 1; }
}

/* FLOATING DECOR */

.recycle-galaxy-decor {
    position: absolute;
    pointer-events: none;
    user-select: none;
    z-index: 0;
}

.recycle-galaxy-decor.star-one {
    top: 30px;
    right: 35%;
    color: #B69AFF;
    font-size: 22px;
    animation: pastelTwinkle 3s infinite;
}

.recycle-galaxy-decor.star-two {
    top: 220px;
    right: 25px;
    color: #FFABD8;
    font-size: 28px;
    animation: pastelFloat 5s ease-in-out infinite;
}

.recycle-galaxy-decor.star-three {
    bottom: 150px;
    left: 20px;
    color: #8DD9FF;
    font-size: 24px;
    animation: pastelTwinkle 4s infinite;
}

/* HERO */

.recycle-galaxy-hero {
    position: relative;
    z-index: 1;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;

    padding: 28px 10px 35px;

    animation: pastelEntrance .8s ease both;
}

.recycle-galaxy-kicker {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    padding: 9px 15px;
    border-radius: 100px;

    color: #9477D2;
    background: linear-gradient(110deg, #F0E6FF, #FFE9F6, #E4F7FF);
    border: 1px solid #FFFFFF;

    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.5px;

    box-shadow: 0 6px 18px #C7B0FF22;
}

.recycle-galaxy-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;

    background: linear-gradient(135deg, #A68BFF, #FF9FD4);
    box-shadow: 0 0 12px #C9A7FF;

    animation: pastelTwinkle 2s infinite;
}

.recycle-galaxy-hero h1 {
    margin: 20px 0 13px;

    font-size: clamp(30px, 5vw, 52px);
    font-weight: 1000;
    letter-spacing: -1.5px;
    line-height: 1.12;

    color: #6F5A9C;
}

.recycle-galaxy-hero h1 span {
    background: linear-gradient(
        100deg,
        #9275E3,
        #C68AE5,
        #F19CCB,
        #73BDEB,
        #9275E3
    );

    background-size: 250% 100%;
    animation: pastelShimmer 6s linear infinite;

    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.recycle-galaxy-hero p {
    margin: 0;
    max-width: 560px;

    color: #9A8EAE;
    font-size: 14px;
    line-height: 1.9;
}

/* PLANET 3D */

.recycle-galaxy-orbit {
    position: relative;
    flex: 0 0 165px;
    height: 165px;

    display: grid;
    place-items: center;

    perspective: 500px;
    animation: pastelFloat 5s ease-in-out infinite;
}

.recycle-galaxy-orbit .orbit-ring {
    position: absolute;
    width: 130px;
    height: 130px;

    border: 2px solid #B7A0FF88;
    border-radius: 50%;

    box-shadow:
        0 0 20px #C7B0FF33,
        inset 0 0 20px #C7B0FF22;
}

.recycle-galaxy-orbit .orbit-ring:nth-child(2) {
    width: 105px;
    height: 105px;

    border-color: #FFB2D988;
    transform: rotateX(60deg) rotateY(35deg);
}

.recycle-galaxy-orbit .orbit-ring:nth-child(3) {
    width: 155px;
    height: 65px;

    border-color: #8FD7FF99;
    transform: rotate(45deg);
}

.recycle-galaxy-orbit .orbit-core {
    position: relative;
    z-index: 2;

    display: grid;
    place-items: center;

    width: 75px;
    height: 75px;
    border-radius: 27px;

    font-size: 35px;

    background: linear-gradient(
        135deg,
        #BBA5FF,
        #F7B8DE 55%,
        #9BDFFF
    );

    border: 2px solid #FFFFFF;

    box-shadow:
        0 15px 35px #BBA5FF44,
        inset 0 2px 5px #FFFFFFAA;

    transform: rotate(-10deg);
}

/* HUD */

.recycle-galaxy-hud {
    position: relative;
    z-index: 1;

    display: flex;
    flex-wrap: wrap;
    gap: 10px;

    margin-bottom: 25px;

    animation: pastelEntrance .9s ease both;
}

.recycle-galaxy-hud-item {
    display: flex;
    align-items: center;
    gap: 9px;

    padding: 11px 15px;
    border-radius: 15px;

    border: 1px solid #FFFFFF;
    background: linear-gradient(135deg, #FFFFFFCC, #F2E9FFCC, #E8F8FFCC);

    color: #9581B5;
    font-size: 11px;
    font-weight: 800;

    box-shadow: 0 7px 18px #BBA5E51A;
    backdrop-filter: blur(12px);

    transition: .3s ease;
}

.recycle-galaxy-hud-item:hover {
    transform: translateY(-4px) scale(1.03);
    box-shadow: 0 12px 25px #BBA5E533;
}

.recycle-galaxy-hud-item span {
    font-size: 17px;
}

/* FORM PANEL */

.recycle-galaxy-panel {
    position: relative;
    z-index: 1;

    padding: 2px;
    border-radius: 27px;

    background: linear-gradient(
        120deg,
        #B7A0FF,
        #FFAEDB,
        #8FD7FF,
        #B5F0E6,
        #B7A0FF
    );

    background-size: 300% 300%;

    animation:
        pastelShimmer 10s linear infinite,
        pastelEntrance 1s ease both;

    box-shadow:
        0 15px 40px #BBA5E533,
        0 0 50px #E5C8FF22;
}

.recycle-galaxy-panel-inner {
    position: relative;
    overflow: hidden;

    padding: 30px;
    border-radius: 25px;

    background:
        radial-gradient(ellipse at 0 0, #F2E8FFAA, transparent 40%),
        radial-gradient(ellipse at 100% 100%, #E3F7FFAA, transparent 40%),
        linear-gradient(145deg, #FFFFFF, #FCF8FF 55%, #F5FCFF);
}

.recycle-galaxy-panel-inner::after {
    content: "✦";
    position: absolute;
    top: 25px;
    right: 30px;

    color: #C5B0FF;
    font-size: 23px;

    pointer-events: none;
    animation: pastelTwinkle 3s infinite;
}

/* SECTION HEADING */

.recycle-galaxy-section-title {
    display: flex;
    align-items: center;
    gap: 13px;

    margin-bottom: 22px;
}

.recycle-galaxy-section-icon {
    display: grid;
    place-items: center;

    width: 48px;
    height: 48px;
    border-radius: 17px;

    font-size: 22px;
    color: white;

    background: linear-gradient(
        135deg,
        #A58AFF,
        #E8A9E0,
        #8FD7FF
    );

    border: 2px solid #FFFFFF;

    box-shadow:
        0 9px 20px #BBA5E544,
        inset 0 2px 3px #FFFFFF66;

    animation: pastelGlow 4s ease-in-out infinite;
}

.recycle-galaxy-section-title h2 {
    margin: 0;

    color: #735D9D;
    font-size: 19px;
    font-weight: 900;
}

.recycle-galaxy-section-title p {
    margin: 5px 0 0;

    color: #A69AB9;
    font-size: 11px;
}

/* INFO NOTE */

.recycle-galaxy-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;

    padding: 16px 18px;
    margin-bottom: 25px;

    border: 1px solid #E6D9FF;
    border-radius: 16px;

    background: linear-gradient(
        110deg,
        #F3E9FF,
        #FFF0F8,
        #EAF8FF
    );

    color: #8C78B2;
    font-size: 12px;
    line-height: 1.8;

    box-shadow: inset 0 1px 0 #FFFFFF;
}

.recycle-galaxy-note span {
    font-size: 20px;
}

.recycle-galaxy-note strong {
    color: #9675D5;
    font-weight: 900;
}

/* FORM GRID */

.recycle-galaxy-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.recycle-galaxy-group {
    min-width: 0;
    margin-bottom: 4px;
}

.recycle-galaxy-group.full {
    grid-column: 1 / -1;
}

.recycle-galaxy-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;

    margin-bottom: 10px;

    color: #78649F;
    font-size: 12px;
    font-weight: 900;
}

.recycle-galaxy-label small {
    color: #B1A4C9;
    font-size: 9px;
    letter-spacing: 1px;
}

/* INPUT */

.recycle-galaxy-control {
    display: block;
    width: 100%;
    box-sizing: border-box;

    padding: 14px 16px;

    border: 1px solid #E7DDF8;
    border-radius: 15px;

    background: #FFFFFFDD;
    color: #6E5B94;

    font-family: inherit;
    font-size: 13px;

    outline: none;

    box-shadow:
        0 5px 15px #BBA5E511,
        inset 0 1px 2px #FFFFFF;

    transition: all .3s ease;
}

.recycle-galaxy-control::placeholder {
    color: #B5A9C9;
}

.recycle-galaxy-control:hover {
    border-color: #C6B2FF;
    background: #FFFFFF;
    transform: translateY(-1px);
}

.recycle-galaxy-control:focus {
    border-color: #AA91F2;
    background: #FFFFFF;

    box-shadow:
        0 0 0 4px #C9B5FF22,
        0 9px 22px #BBA5E522;

    transform: translateY(-2px);
}

.recycle-galaxy-control option {
    background: #FFFFFF;
    color: #6E5B94;
}

.recycle-galaxy-error {
    margin-top: 8px;

    color: #DE6DA8;
    font-size: 11px;
    font-weight: 800;
}

/* DIVIDER */

.recycle-galaxy-divider {
    height: 2px;
    margin: 28px 0;

    background: linear-gradient(
        90deg,
        transparent,
        #C6B2FF,
        #FFB8DF,
        #A5DEFF,
        transparent
    );

    opacity: .65;
}

/* BUTTON AREA */

.recycle-galaxy-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;

    margin-top: 28px;
}

.recycle-galaxy-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 14px 20px;

    border: 1px solid #E4D9F8;
    border-radius: 15px;

    background: linear-gradient(135deg, #FFFFFF, #F5EEFF, #EEF9FF);

    color: #937AB9;
    font-size: 12px;
    font-weight: 900;
    text-decoration: none;

    box-shadow: 0 6px 15px #BBA5E511;
    transition: .3s ease;
}

.recycle-galaxy-back:hover {
    color: #7C61B4;
    border-color: #C9B5FF;

    transform: translateY(-3px);

    box-shadow: 0 12px 23px #BBA5E533;
}

.recycle-galaxy-save {
    position: relative;
    overflow: hidden;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    padding: 16px 26px;

    border: 2px solid #FFFFFF;
    border-radius: 16px;

    background: linear-gradient(
        110deg,
        #A58AFF,
        #D39AEF,
        #F5A9D7,
        #8FD7FF
    );

    background-size: 250% 100%;

    color: white;
    font-family: inherit;
    font-size: 12px;
    font-weight: 1000;
    letter-spacing: .5px;

    cursor: pointer;

    box-shadow:
        0 9px 22px #BBA5E544,
        inset 0 1px 3px #FFFFFF88;

    transition: .35s ease;
    animation: pastelShimmer 7s linear infinite;
}

.recycle-galaxy-save::before {
    content: "";
    position: absolute;

    top: -50%;
    left: -50%;

    width: 35%;
    height: 200%;

    background: #FFFFFF77;
    filter: blur(10px);

    transform: skewX(-25deg);
    animation: pastelShine 4s ease-in-out infinite;
}

@keyframes pastelShine {
    0% { left: -60%; }
    100% { left: 150%; }
}

.recycle-galaxy-save:hover {
    transform: translateY(-4px) scale(1.025);

    box-shadow:
        0 15px 30px #BBA5E566,
        0 0 35px #E7C4FF55;
}

.recycle-galaxy-save:active {
    transform: scale(.97);
}

.recycle-galaxy-save span {
    position: relative;
    z-index: 1;
}

/* FOOTER */

.recycle-galaxy-footer {
    text-align: center;
    margin-top: 22px;

    color: #B1A4C9;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.recycle-galaxy-footer span {
    color: #B69AFF;
    animation: pastelTwinkle 3s infinite;
}

/* RESPONSIVE */

@media(max-width:700px) {
    .recycle-galaxy {
        padding: 15px;
        border-radius: 23px;
        margin-top: 5px;
    }

    .recycle-galaxy-hero {
        padding: 20px 5px 25px;
        gap: 10px;
    }

    .recycle-galaxy-hero h1 {
        font-size: 30px;
    }

    .recycle-galaxy-hero p {
        font-size: 12px;
    }

    .recycle-galaxy-orbit {
        flex-basis: 90px;
        height: 100px;
        transform: scale(.75);
    }

    .recycle-galaxy-panel-inner {
        padding: 22px 17px;
    }

    .recycle-galaxy-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .recycle-galaxy-group.full {
        grid-column: auto;
    }

    .recycle-galaxy-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .recycle-galaxy-back,
    .recycle-galaxy-save {
        width: 100%;
        box-sizing: border-box;
    }

    .recycle-galaxy-hud-item {
        font-size: 10px;
        padding: 9px 11px;
    }
}

@media(max-width:420px) {
    .recycle-galaxy-orbit {
        display: none;
    }

    .recycle-galaxy-hero h1 {
        font-size: 28px;
    }

    .recycle-galaxy-kicker {
        font-size: 9px;
        letter-spacing: 1px;
    }

    .recycle-galaxy-section-title h2 {
        font-size: 16px;
    }

    .recycle-galaxy-label {
        font-size: 11px;
    }
}

/* ACCESSIBILITY */

@media(prefers-reduced-motion: reduce) {
    .recycle-galaxy *,
    .recycle-galaxy::before,
    .recycle-galaxy::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>

<div class="recycle-galaxy" id="recycleGalaxy">

    {{-- DECOR GALAXY --}}
    <div class="recycle-galaxy-decor star-one">✦</div>
    <div class="recycle-galaxy-decor star-two">✧</div>
    <div class="recycle-galaxy-decor star-three">✦</div>

    {{-- HERO --}}
    <div class="recycle-galaxy-hero">

        <div>
            <div class="recycle-galaxy-kicker">
                <span class="recycle-galaxy-dot"></span>
                SIPEKA - ECO GALAXY ONLINE
            </div>

            <h1>
                TAMBAH<br>
                <span>DAUR ULANG</span>
            </h1>

            <p>
                Ubah limbah menjadi sesuatu yang bernilai.
                Catat proses daur ulang material dan jadilah bagian
                dari perjalanan menuju bumi yang lebih bersih.
            </p>
        </div>

        <div class="recycle-galaxy-orbit">
            <div class="orbit-ring"></div>
            <div class="orbit-ring"></div>
            <div class="orbit-ring"></div>
            <div class="orbit-core">♻️</div>
        </div>

    </div>

    {{-- HUD --}}
    <div class="recycle-galaxy-hud">

        <div class="recycle-galaxy-hud-item">
             ECO PROCESS
        </div>

        <div class="recycle-galaxy-hud-item">
             RECYCLE DATA
        </div>

        <div class="recycle-galaxy-hud-item">
             FUTURE IS GREEN
        </div>

    </div>

    {{-- FORM PANEL --}}
    <div class="recycle-galaxy-panel">

        <div class="recycle-galaxy-panel-inner">

            <div class="recycle-galaxy-section-title">

                <div class="recycle-galaxy-section-icon">✦</div>

                <div>
                    <h2>Form Data Daur Ulang</h2>
                    <p>Lengkapi data proses pengolahan material</p>
                </div>

            </div>

            <div class="recycle-galaxy-note">
                <span></span>

                <div>
                    <strong>CATAT PROSES DAUR ULANG</strong><br>
                    Pilih data pemilahan yang sudah selesai,
                    kemudian masukkan material dan hasil pengolahannya.
                </div>
            </div>

            <form action="{{ route('petugas.daur-ulang.store') }}" method="POST">
                @csrf

                <div class="recycle-galaxy-grid">

                    {{-- DATA PEMILAHAN --}}
                    <div class="recycle-galaxy-group full">

                        <label class="recycle-galaxy-label" for="waste_sorting_id">
                            <span>01 / DATA PEMILAHAN</span>
                            <small>WAJIB DIISI</small>
                        </label>

                        <select name="waste_sorting_id"
                                id="waste_sorting_id"
                                class="recycle-galaxy-control"
                                required>

                            <option value=""> Pilih data pemilahan</option>

                            @foreach($sortings as $sorting)
                                <option value="{{ $sorting->id }}"
                                    {{ old('waste_sorting_id') == $sorting->id ? 'selected' : '' }}>

                                    {{ $sorting->sorting_code }} -
                                    {{ $sorting->wasteRecord->waste_name ?? 'Sampah' }}
                                    ({{ $sorting->weight }} kg)

                                </option>
                            @endforeach

                        </select>

                        @error('waste_sorting_id')
                            <div class="recycle-galaxy-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- TANGGAL --}}
                    <div class="recycle-galaxy-group">

                        <label class="recycle-galaxy-label" for="recycling_date">
                            <span>02 / TANGGAL PROSES</span>
                            <small>WAJIB</small>
                        </label>

                        <input type="date"
                               name="recycling_date"
                               id="recycling_date"
                               class="recycle-galaxy-control"
                               value="{{ old('recycling_date', date('Y-m-d')) }}"
                               required>

                        @error('recycling_date')
                            <div class="recycle-galaxy-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- MATERIAL --}}
                    <div class="recycle-galaxy-group">

                        <label class="recycle-galaxy-label" for="material_name">
                            <span>03 / MATERIAL</span>
                            <small>WAJIB</small>
                        </label>

                        <input type="text"
                               name="material_name"
                               id="material_name"
                               class="recycle-galaxy-control"
                               value="{{ old('material_name') }}"
                               placeholder="Contoh: Plastik PET"
                               required>

                        @error('material_name')
                            <div class="recycle-galaxy-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- INPUT WEIGHT --}}
                    <div class="recycle-galaxy-group">

                        <label class="recycle-galaxy-label" for="input_weight">
                            <span>04 / INPUT WEIGHT</span>
                            <small>KG · WAJIB</small>
                        </label>

                        <input type="number"
                               name="input_weight"
                               id="input_weight"
                               class="recycle-galaxy-control"
                               value="{{ old('input_weight') }}"
                               min="0.01"
                               step="0.01"
                               placeholder="20.00"
                               required>

                        @error('input_weight')
                            <div class="recycle-galaxy-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- OUTPUT MATERIAL --}}
                    <div class="recycle-galaxy-group">

                        <label class="recycle-galaxy-label" for="output_name">
                            <span>05 / OUTPUT MATERIAL</span>
                            <small>WAJIB</small>
                        </label>

                        <input type="text"
                               name="output_name"
                               id="output_name"
                               class="recycle-galaxy-control"
                               value="{{ old('output_name') }}"
                               placeholder="Contoh: Biji plastik"
                               required>

                        @error('output_name')
                            <div class="recycle-galaxy-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- OUTPUT WEIGHT --}}
                    <div class="recycle-galaxy-group">

                        <label class="recycle-galaxy-label" for="output_weight">
                            <span>06 / OUTPUT WEIGHT</span>
                            <small>KG · WAJIB</small>
                        </label>

                        <input type="number"
                               name="output_weight"
                               id="output_weight"
                               class="recycle-galaxy-control"
                               value="{{ old('output_weight') }}"
                               min="0"
                               step="0.01"
                               placeholder="15.50"
                               required>

                        @error('output_weight')
                            <div class="recycle-galaxy-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="recycle-galaxy-group full">

                        <label class="recycle-galaxy-label" for="description">
                            <span>07 / KETERANGAN PROSES</span>
                            <small>OPSIONAL</small>
                        </label>

                        <input type="text"
                               name="description"
                               id="description"
                               class="recycle-galaxy-control"
                               value="{{ old('description') }}"
                               placeholder="Tambahkan catatan proses daur ulang...">

                        @error('description')
                            <div class="recycle-galaxy-error">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <div class="recycle-galaxy-divider"></div>

                {{-- ACTION BUTTON --}}
                <div class="recycle-galaxy-actions">

                    <a href="{{ route('petugas.daur-ulang.index') }}"
                       class="recycle-galaxy-back">

                        KEMBALI

                    </a>

                    <button type="submit" class="recycle-galaxy-save">

                        <span> SIMPAN DATA DAUR ULANG</span>

                    </button>

                </div>

            </form>

            <div class="recycle-galaxy-footer">
                <span>✦</span>
                SIPEKA ECO GALAXY · BUILD A GREENER FUTURE
                <span>✦</span>
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const galaxy = document.getElementById('recycleGalaxy');

    if (!galaxy) return;

    /*
    |----------------------------------------------------------
    | MOUSE SPOTLIGHT
    |----------------------------------------------------------
    */

    const finePointer = window.matchMedia('(pointer: fine)').matches;

    if (finePointer) {

        galaxy.addEventListener('mousemove', function (e) {

            const rect = galaxy.getBoundingClientRect();

            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            galaxy.style.setProperty('--mouse-x', x + 'px');
            galaxy.style.setProperty('--mouse-y', y + 'px');

        });

    }

    /*
    |----------------------------------------------------------
    | SAVE BUTTON LOADING EFFECT
    |----------------------------------------------------------
    | Form tetap dikirim normal ke Laravel.
    */

    const form = galaxy.querySelector('form');
    const saveButton = galaxy.querySelector('.recycle-galaxy-save');

    if (form && saveButton) {

        form.addEventListener('submit', function () {

            if (!form.checkValidity()) return;

            saveButton.style.opacity = '.8';

            saveButton.querySelector('span').textContent =
                'MENYIMPAN DATA...';

        });

    }

});
</script>

@endsection
