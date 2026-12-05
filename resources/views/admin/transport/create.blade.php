
@extends('layouts.app')

@section('title', 'Tambah Pengangkutan')
@section('page-title', 'Tambah Pengangkutan')

@section('content')

@php
    $officers = \App\Models\User::where('role', 'petugas')->orderBy('name')->get();
@endphp

<div class="transport-form-page">

    {{-- GALAXY BACKGROUND --}}
    <div class="form-galaxy-bg">
        <span class="bg-star star-a">✦</span>
        <span class="bg-star star-b">✧</span>
        <span class="bg-star star-c">✦</span>
        <span class="bg-star star-d">✧</span>
    </div>

    {{-- HERO BANNER --}}
    <section class="form-hero">

        <div class="hero-orbit orbit-one"></div>
        <div class="hero-orbit orbit-two"></div>
        <div class="hero-planet"></div>
        <div class="hero-planet-ring"></div>

        <span class="hero-spark spark-one">✦</span>
        <span class="hero-spark spark-two">✧</span>
        <span class="hero-spark spark-three">✦</span>
        <span class="hero-spark spark-four">✧</span>

        <div class="hero-content">

            <div class="hero-eyebrow">
                <span>✦</span>
                SIPEKA GALAXY MANAGEMENT
            </div>

            <h1>Tambah Pengangkutan</h1>

            <p>
                Siapkan perjalanan pengangkutan sampah dengan mengatur
                rute, armada, jadwal, dan petugas lapangan.
            </p>

            <div class="hero-decoration-line">
                <span></span>
                <span></span>
                <span></span>
            </div>

        </div>

        <a href="{{ route('admin.transport.index') }}" class="btn-back">
            <span class="back-icon">←</span>
            Kembali
        </a>

    </section>


    {{-- FORM --}}
    <form action="{{ route('admin.transport.store') }}" method="POST">
        @csrf

        <div class="form-layout">

            {{-- INFORMASI PENGANGKUTAN --}}
            <section class="form-card">

                <div class="card-heading">

                    <div class="card-heading-icon icon-blue">
                        <span>01</span>
                        <div class="icon-orbit"></div>
                    </div>

                    <div>
                        <span class="card-eyebrow">TRANSPORT INFORMATION</span>
                        <h3>Informasi Pengangkutan</h3>
                        <p>Masukkan informasi utama perjalanan pengangkutan.</p>
                    </div>

                    <div class="card-heading-spark">✦</div>

                </div>

                <div class="form-grid">

                    <div class="field">
                        <label for="transport_date">
                            Tanggal Pengangkutan <span>*</span>
                        </label>

                        <input
                            type="date"
                            id="transport_date"
                            name="transport_date"
                            value="{{ old('transport_date', date('Y-m-d')) }}"
                            required
                        >

                        @error('transport_date')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">
                        <label for="waste_type">
                            Jenis Sampah <span>*</span>
                        </label>

                        <select id="waste_type" name="waste_type" required>
                            <option value="">Pilih jenis sampah</option>
                            <option value="organik" {{ old('waste_type') == 'organik' ? 'selected' : '' }}>
                                Organik
                            </option>
                            <option value="anorganik" {{ old('waste_type') == 'anorganik' ? 'selected' : '' }}>
                                Anorganik
                            </option>
                            <option value="residu" {{ old('waste_type') == 'residu' ? 'selected' : '' }}>
                                Residu
                            </option>
                        </select>

                        @error('waste_type')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">
                        <label for="origin">
                            Lokasi Asal <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="origin"
                            name="origin"
                            value="{{ old('origin') }}"
                            placeholder="Contoh: TPS Desa Sukamaju"
                            required
                        >

                        @error('origin')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">
                        <label for="destination">
                            Lokasi Tujuan <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="destination"
                            name="destination"
                            value="{{ old('destination') }}"
                            placeholder="Contoh: TPA Regional"
                            required
                        >

                        @error('destination')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">
                        <label for="weight">
                            Berat Sampah (kg) <span>*</span>
                        </label>

                        <div class="input-with-unit">
                            <input
                                type="number"
                                id="weight"
                                name="weight"
                                step="0.01"
                                min="0.01"
                                value="{{ old('weight') }}"
                                placeholder="Contoh: 150"
                                required
                            >

                            <span class="input-unit">KG</span>
                        </div>

                        @error('weight')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">
                        <label for="status">
                            Status Pengangkutan <span>*</span>
                        </label>

                        <select id="status" name="status" required>
                            <option value="dijadwalkan" {{ old('status', 'dijadwalkan') == 'dijadwalkan' ? 'selected' : '' }}>
                                Dijadwalkan
                            </option>

                            <option value="dalam_perjalanan" {{ old('status') == 'dalam_perjalanan' ? 'selected' : '' }}>
                                Dalam Perjalanan
                            </option>

                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>

                        @error('status')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

            </section>


            {{-- INFORMASI ARMADA DAN PETUGAS --}}
            <section class="form-card">

                <div class="card-heading">

                    <div class="card-heading-icon icon-pink">
                        <span>02</span>
                        <div class="icon-orbit"></div>
                    </div>

                    <div>
                        <span class="card-eyebrow">FLEET & OFFICER</span>
                        <h3>Informasi Armada dan Petugas</h3>
                        <p>Tentukan kendaraan dan petugas yang ditugaskan.</p>
                    </div>

                    <div class="card-heading-spark">✧</div>

                </div>


                <div class="form-grid">

                    <div class="field">
                        <label for="vehicle_number">
                            Nomor Kendaraan <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="vehicle_number"
                            name="vehicle_number"
                            value="{{ old('vehicle_number') }}"
                            placeholder="Contoh: B 1234 XYZ"
                            required
                        >

                        @error('vehicle_number')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">
                        <label for="driver_name">
                            Nama Pengemudi <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="driver_name"
                            name="driver_name"
                            value="{{ old('driver_name') }}"
                            placeholder="Nama pengemudi"
                            required
                        >

                        @error('driver_name')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field full">

                        <label for="officer_id">
                            Petugas Penanggung Jawab
                        </label>

                        <select id="officer_id" name="officer_id">
                            <option value="">Belum ditentukan</option>

                            @foreach($officers as $officer)
                                <option
                                    value="{{ $officer->id }}"
                                    {{ old('officer_id') == $officer->id ? 'selected' : '' }}
                                >
                                    {{ $officer->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('officer_id')
                            <small class="error">{{ $message }}</small>
                        @enderror

                        <small class="hint">
                            ✦ Pilih akun Petugas agar tugas ini muncul di halaman Pengangkutan Petugas.
                        </small>

                    </div>


                    <div class="field full">

                        <label for="description">
                            Catatan Pengangkutan
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Tambahkan catatan jika diperlukan..."
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>

                </div>

            </section>

        </div>


        {{-- FORM ACTIONS --}}
        <div class="form-actions">

            <div class="form-action-note">
                <span>✦</span>
                Pastikan informasi sudah sesuai sebelum disimpan.
            </div>

            <div class="form-action-buttons">

                <a href="{{ route('admin.transport.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-submit">
                    <span>Simpan Pengangkutan</span>
                    <span class="submit-arrow">→</span>
                </button>

            </div>

        </div>

    </form>

</div>


<style>

/* =========================================================
   SIPEKA CUTE GALAXY DREAMLAND
   Pastel Galaxy | Soft Glass | Lightweight CSS
========================================================= */

.transport-form-page {
    --blue: #b9e2ff;
    --pink: #f7c8e8;
    --lilac: #d4c8ff;
    --purple: #9581d5;
    --text: #554d79;
    --muted: #9992b3;

    position: relative;
    isolation: isolate;
    color: var(--text);
    padding-bottom: 35px;
}

.transport-form-page * {
    box-sizing: border-box;
}

/* =========================================================
   BACKGROUND GALAXY
========================================================= */

.form-galaxy-bg {
    position: absolute;
    inset: 0;
    z-index: -1;
    overflow: hidden;
    pointer-events: none;
}

.bg-star {
    position: absolute;
    color: #c4b5f4;
    opacity: .45;
    font-size: 25px;
    animation: starFloat 5s ease-in-out infinite;
}

.star-a {
    top: 250px;
    left: -8px;
}

.star-b {
    top: 550px;
    right: 10px;
    animation-delay: 1s;
}

.star-c {
    top: 900px;
    left: 15px;
    font-size: 17px;
    animation-delay: 2s;
}

.star-d {
    top: 1200px;
    right: 20px;
    animation-delay: 1.5s;
}

/* =========================================================
   HERO BANNER
========================================================= */

.transport-form-page .form-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 230px;
    padding: 34px 36px;
    margin-bottom: 26px;
    border-radius: 26px;

    background:
        radial-gradient(ellipse at 75% 0%, rgba(255,255,255,.92), transparent 27%),
        radial-gradient(ellipse at 100% 100%, rgba(255,192,232,.9), transparent 38%),
        radial-gradient(ellipse at 0% 100%, rgba(165,219,255,.9), transparent 40%),
        linear-gradient(120deg, #c3e7ff 0%, #d9d0ff 48%, #f9d8f0 100%);

    border: 1px solid rgba(255,255,255,.95);
    box-shadow: 0 12px 35px rgba(166,151,214,.14);
}

.transport-form-page .form-hero::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 320px;
    height: 320px;
    top: -140px;
    right: -70px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.7);
    box-shadow:
        0 0 0 25px rgba(255,255,255,.1),
        0 0 0 50px rgba(255,255,255,.07);
}

.transport-form-page .form-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 220px;
    height: 220px;
    left: 45%;
    bottom: -160px;
    border-radius: 50%;
    background: rgba(255,255,255,.22);
}

.transport-form-page .hero-content {
    position: relative;
    z-index: 3;
    max-width: 570px;
}

.transport-form-page .hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 8px 14px;
    margin-bottom: 16px;
    border-radius: 30px;
    background: rgba(255,255,255,.53);
    border: 1px solid rgba(255,255,255,.8);
    color: #8274b0;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.4px;
    backdrop-filter: blur(8px);
}

.transport-form-page .hero-eyebrow span {
    color: #b09af0;
    font-size: 15px;
}

.transport-form-page .form-hero h1 {
    margin: 0;
    color: #514875;
    font-size: clamp(27px, 3vw, 36px);
    font-weight: 900;
    letter-spacing: -1px;
    line-height: 1.2;
}

.transport-form-page .form-hero p {
    max-width: 450px;
    margin: 12px 0 0;
    color: #797294;
    font-size: 12px;
    line-height: 1.8;
}

.transport-form-page .hero-decoration-line {
    display: flex;
    gap: 5px;
    margin-top: 20px;
}

.transport-form-page .hero-decoration-line span {
    width: 25px;
    height: 4px;
    border-radius: 10px;
    background: rgba(255,255,255,.85);
}

.transport-form-page .hero-decoration-line span:nth-child(2) {
    width: 12px;
    background: rgba(255,255,255,.55);
}

/* HERO PLANET AND ORBIT */

.transport-form-page .hero-orbit {
    position: absolute;
    z-index: 1;
    pointer-events: none;
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 50%;
}

.transport-form-page .orbit-one {
    width: 220px;
    height: 85px;
    right: 85px;
    top: 70px;
    transform: rotate(-28deg);
}

.transport-form-page .orbit-two {
    width: 180px;
    height: 60px;
    right: 105px;
    top: 85px;
    transform: rotate(30deg);
    border-color: rgba(255,255,255,.4);
}

.transport-form-page .hero-planet {
    position: absolute;
    z-index: 2;
    width: 100px;
    height: 100px;
    right: 145px;
    top: 58px;
    border-radius: 50%;

    background:
        radial-gradient(circle at 30% 25%, #fff 0%, #f8eaff 15%, transparent 42%),
        linear-gradient(140deg, #c8b6ff 0%, #f4c8eb 58%, #a9ddff 100%);

    box-shadow:
        inset -10px -10px 22px rgba(142,119,200,.16),
        0 0 30px rgba(255,255,255,.65);

    animation: planetFloat 6s ease-in-out infinite;
}

.transport-form-page .hero-planet-ring {
    position: absolute;
    z-index: 3;
    width: 140px;
    height: 38px;
    right: 125px;
    top: 89px;
    border: 4px solid rgba(255,255,255,.75);
    border-radius: 50%;
    transform: rotate(-25deg);
}

.transport-form-page .hero-spark {
    position: absolute;
    z-index: 3;
    color: white;
    text-shadow: 0 0 12px rgba(255,255,255,.9);
    pointer-events: none;
    animation: sparkle 3s ease-in-out infinite;
}

.transport-form-page .spark-one {
    right: 300px;
    top: 30px;
    font-size: 22px;
}

.transport-form-page .spark-two {
    right: 35px;
    top: 50px;
    font-size: 20px;
    animation-delay: .7s;
}

.transport-form-page .spark-three {
    right: 270px;
    bottom: 28px;
    font-size: 17px;
    animation-delay: 1.4s;
}

.transport-form-page .spark-four {
    right: 45px;
    bottom: 35px;
    font-size: 25px;
    animation-delay: 1.8s;
}

/* BACK BUTTON */

.transport-form-page .btn-back {
    position: relative;
    z-index: 4;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    padding: 13px 17px;
    border-radius: 14px;
    background: rgba(255,255,255,.75);
    border: 1px solid rgba(255,255,255,.95);
    box-shadow: 0 7px 20px rgba(155,137,205,.12);
    color: #7969b4;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    transition: transform .25s ease, box-shadow .25s ease;
}

.transport-form-page .btn-back:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(155,137,205,.2);
    color: #7969b4;
}

.transport-form-page .back-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    border-radius: 9px;
    background: linear-gradient(135deg, #d8c9ff, #b9e2ff);
    color: white;
    font-size: 17px;
}

/* =========================================================
   FORM LAYOUT
========================================================= */

.transport-form-page .form-layout {
    display: grid;
    gap: 23px;
}

.transport-form-page .form-card {
    position: relative;
    overflow: hidden;
    padding: 28px;
    margin-bottom: 0;
    border-radius: 23px;
    background: rgba(255,255,255,.86);
    border: 1px solid rgba(255,255,255,.98);
    box-shadow: 0 10px 30px rgba(160,149,198,.1);
    backdrop-filter: blur(8px);
}

.transport-form-page .form-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 30px;
    right: 30px;
    height: 3px;
    border-radius: 0 0 10px 10px;
    background: linear-gradient(90deg, #b6ddff, #d0c0ff, #f5c5e8);
}

.transport-form-page .card-heading {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 27px;
}

.transport-form-page .card-heading-icon {
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
    width: 53px;
    height: 53px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    font-size: 17px;
    font-weight: 900;
}

.transport-form-page .icon-blue {
    background: linear-gradient(135deg, #d8efff, #e4ddff);
    color: #8173c0;
}

.transport-form-page .icon-pink {
    background: linear-gradient(135deg, #ffe0f1, #e1ddff);
    color: #b77fb6;
}

.transport-form-page .icon-orbit {
    position: absolute;
    width: 70px;
    height: 25px;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 50%;
    transform: rotate(-30deg);
}

.transport-form-page .card-heading > div:nth-child(2) {
    min-width: 0;
}

.transport-form-page .card-eyebrow {
    display: block;
    margin-bottom: 5px;
    color: #a49abd;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1.5px;
}

.transport-form-page .card-heading h3 {
    margin: 0;
    color: #5b527c;
    font-size: 17px;
    font-weight: 900;
}

.transport-form-page .card-heading p {
    color: #a09ab5;
    font-size: 11px;
    margin: 6px 0 0;
    line-height: 1.6;
}

.transport-form-page .card-heading-spark {
    margin-left: auto;
    color: #d1c2f6;
    font-size: 22px;
    animation: sparkle 4s ease-in-out infinite;
}

/* =========================================================
   FORM FIELDS
========================================================= */

.transport-form-page .form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 23px 20px;
}

.transport-form-page .field {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 0;
}

.transport-form-page .field.full {
    grid-column: 1 / -1;
}

.transport-form-page label {
    font-size: 12px;
    font-weight: 800;
    color: #696184;
}

.transport-form-page label span {
    color: #d78cb9;
}

.transport-form-page input,
.transport-form-page select,
.transport-form-page textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 15px;
    border: 1px solid #e8e2f5;
    border-radius: 13px;
    background: #fcfbff;
    color: #625a80;
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.transport-form-page input::placeholder,
.transport-form-page textarea::placeholder {
    color: #b0a9c2;
}

.transport-form-page input:hover,
.transport-form-page select:hover,
.transport-form-page textarea:hover {
    border-color: #d5c8f2;
}

.transport-form-page input:focus,
.transport-form-page select:focus,
.transport-form-page textarea:focus {
    border-color: #b8a6f3;
    background: white;
    box-shadow: 0 0 0 4px rgba(194,178,255,.16);
}

.transport-form-page textarea {
    resize: vertical;
    min-height: 110px;
    line-height: 1.7;
}

.transport-form-page .input-with-unit {
    position: relative;
}

.transport-form-page .input-with-unit input {
    padding-right: 55px;
}

.transport-form-page .input-unit {
    position: absolute;
    top: 50%;
    right: 15px;
    transform: translateY(-50%);
    color: #9c91c2;
    font-size: 10px;
    font-weight: 900;
    pointer-events: none;
}

.transport-form-page .hint {
    color: #a29bb8;
    font-size: 10px;
    line-height: 1.7;
}

.transport-form-page .error {
    color: #d86f98;
    font-size: 11px;
    font-weight: 700;
}

/* =========================================================
   FORM ACTIONS
========================================================= */

.transport-form-page .form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    margin-top: 24px;
    padding: 20px 24px;
    border-radius: 20px;
    background: linear-gradient(120deg, #f1ecff, #edf7ff 60%, #fff1fa);
    border: 1px solid rgba(255,255,255,.95);
}

.transport-form-page .form-action-note {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #9389b0;
    font-size: 11px;
    line-height: 1.6;
}

.transport-form-page .form-action-note span {
    color: #b29be9;
    font-size: 16px;
}

.transport-form-page .form-action-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
}

.transport-form-page .btn-cancel {
    padding: 13px 19px;
    border: 1px solid #e4ddf2;
    border-radius: 13px;
    text-decoration: none;
    color: #82789f;
    background: rgba(255,255,255,.75);
    font-size: 12px;
    font-weight: 800;
    transition: background .2s ease, transform .2s ease;
}

.transport-form-page .btn-cancel:hover {
    background: white;
    transform: translateY(-2px);
    color: #82789f;
}

.transport-form-page .btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 13px;
    padding: 13px 20px;
    background: linear-gradient(135deg, #b4a2f1, #94cbf1);
    color: white;
    font-size: 12px;
    font-weight: 900;
    cursor: pointer;
    box-shadow: 0 7px 18px rgba(166,151,221,.2);
    transition: transform .25s ease, box-shadow .25s ease;
}

.transport-form-page .btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(166,151,221,.27);
}

.transport-form-page .submit-arrow {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: rgba(255,255,255,.22);
    font-size: 17px;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes planetFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-7px);
    }
}

@keyframes sparkle {
    0%, 100% {
        opacity: .65;
        transform: scale(1);
    }

    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}

@keyframes starFloat {
    0%, 100% {
        opacity: .35;
        transform: translateY(0);
    }

    50% {
        opacity: .7;
        transform: translateY(-5px);
    }
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 850px) {
    .transport-form-page .form-hero {
        min-height: 240px;
        padding: 28px;
    }

    .transport-form-page .hero-planet {
        width: 75px;
        height: 75px;
        right: 75px;
        top: 40px;
    }

    .transport-form-page .hero-planet-ring {
        width: 105px;
        height: 28px;
        right: 60px;
        top: 62px;
    }

    .transport-form-page .orbit-one {
        right: 30px;
        top: 55px;
    }

    .transport-form-page .orbit-two {
        right: 45px;
        top: 70px;
    }

    .transport-form-page .spark-one {
        right: 200px;
    }
}

@media(max-width: 650px) {
    .transport-form-page .form-hero {
        align-items: flex-start;
        flex-direction: column;
        justify-content: center;
        gap: 22px;
        padding: 25px 20px;
        border-radius: 21px;
    }

    .transport-form-page .form-hero h1 {
        font-size: 27px;
    }

    .transport-form-page .form-hero p {
        max-width: 290px;
        font-size: 11px;
    }

    .transport-form-page .hero-planet {
        width: 60px;
        height: 60px;
        right: 25px;
        top: 22px;
    }

    .transport-form-page .hero-planet-ring {
        width: 85px;
        height: 24px;
        right: 13px;
        top: 39px;
    }

    .transport-form-page .orbit-one {
        width: 140px;
        right: 0;
        top: 25px;
    }

    .transport-form-page .orbit-two {
        right: 10px;
        top: 38px;
    }

    .transport-form-page .spark-one {
        right: 140px;
        top: 18px;
    }

    .transport-form-page .spark-three {
        right: 130px;
    }

    .transport-form-page .form-grid {
        grid-template-columns: 1fr;
        gap: 19px;
    }

    .transport-form-page .field.full {
        grid-column: auto;
    }

    .transport-form-page .form-card {
        padding: 22px 18px;
        border-radius: 19px;
    }

    .transport-form-page .card-heading {
        gap: 11px;
        margin-bottom: 22px;
    }

    .transport-form-page .card-heading-icon {
        width: 45px;
        height: 45px;
        border-radius: 14px;
    }

    .transport-form-page .card-heading h3 {
        font-size: 15px;
    }

    .transport-form-page .card-heading p {
        font-size: 10px;
    }

    .transport-form-page .card-eyebrow {
        font-size: 8px;
    }

    .transport-form-page .form-actions {
        align-items: flex-start;
        flex-direction: column;
        padding: 18px;
    }

    .transport-form-page .form-action-buttons {
        width: 100%;
    }

    .transport-form-page .btn-cancel {
        flex: 1;
        text-align: center;
    }

    .transport-form-page .btn-submit {
        flex: 2;
    }
}

@media(max-width: 380px) {
    .transport-form-page .form-action-buttons {
        flex-direction: column;
    }

    .transport-form-page .btn-cancel,
    .transport-form-page .btn-submit {
        width: 100%;
    }

    .transport-form-page .form-hero h1 {
        font-size: 23px;
    }
}

/* Respect reduced motion settings */

@media(prefers-reduced-motion: reduce) {
    .transport-form-page *,
    .transport-form-page *::before,
    .transport-form-page *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>

@endsection
