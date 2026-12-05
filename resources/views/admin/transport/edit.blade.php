
@extends('layouts.app')

@section('title', 'Edit Jadwal Pengangkutan')
@section('page-title', 'Edit Jadwal Pengangkutan')

@section('content')

@php
    $officers = \App\Models\User::where('role', 'petugas')
        ->orderBy('name')
        ->get();
@endphp

<style>


.transport-edit {
    --galaxy-blue: #8BCBFF;
    --galaxy-pink: #FFB8DA;
    --galaxy-lilac: #C8B7FF;
    --galaxy-purple: #9A83F8;
    --galaxy-peach: #FFD5C2;
    --galaxy-ink: #484267;
    --galaxy-muted: #928DAA;
    --galaxy-border: #EBE6FA;

    position: relative;
    max-width: 1100px;
    margin: 0 auto;
    padding: 12px 0 35px;
    color: var(--galaxy-ink);
    font-family: 'DM Sans', sans-serif;
    isolation: isolate;
}

/* Background glow */

.transport-edit::before,
.transport-edit::after {
    content: "";
    position: absolute;
    z-index: -1;
    pointer-events: none;
    border-radius: 50%;
    filter: blur(45px);
    opacity: .48;
}

.transport-edit::before {
    width: 240px;
    height: 240px;
    background: #D9C9FF;
    top: 30px;
    right: -70px;
}

.transport-edit::after {
    width: 210px;
    height: 210px;
    background: #FFD5E9;
    left: -80px;
    bottom: 100px;
}

.transport-edit * {
    box-sizing: border-box;
}

/* =========================================
   DREAMY HERO BANNER
========================================= */

.transport-edit .galaxy-banner {
    position: relative;
    overflow: hidden;
    padding: 34px 35px;
    margin-bottom: 27px;
    border-radius: 28px;
    background:
        radial-gradient(ellipse at 85% 15%, rgba(255,255,255,.95), transparent 25%),
        radial-gradient(ellipse at 70% 100%, rgba(255,190,225,.65), transparent 38%),
        radial-gradient(ellipse at 5% 5%, rgba(255,255,255,.7), transparent 25%),
        linear-gradient(120deg, #B8DEFF 0%, #D5C9FF 47%, #F8CDE8 100%);
    border: 1px solid rgba(255,255,255,.9);
    box-shadow:
        0 14px 38px rgba(157,142,224,.15),
        inset 0 1px 0 rgba(255,255,255,.9);
    animation: galaxyEnter .65s ease both;
}

.transport-edit .galaxy-banner::before {
    content: "";
    position: absolute;
    width: 310px;
    height: 310px;
    right: -65px;
    top: -145px;
    border-radius: 50%;
    background: rgba(255,255,255,.3);
    border: 1px solid rgba(255,255,255,.65);
    box-shadow:
        0 0 0 20px rgba(255,255,255,.08),
        0 0 0 42px rgba(255,255,255,.07);
}

.transport-edit .galaxy-banner::after {
    content: "";
    position: absolute;
    width: 175px;
    height: 175px;
    right: 65px;
    bottom: -115px;
    border-radius: 50%;
    background: linear-gradient(140deg, #A9D7FF, #D6B9FF 55%, #FFCAE5);
    box-shadow:
        inset -13px -13px 24px rgba(137,112,206,.16),
        0 0 30px rgba(255,255,255,.7);
    border: 1px solid rgba(255,255,255,.65);
}

.transport-edit .banner-content {
    position: relative;
    z-index: 2;
    max-width: 690px;
}

.transport-edit .banner-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    margin-bottom: 15px;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 30px;
    background: rgba(255,255,255,.48);
    color: #6D62A0;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    backdrop-filter: blur(8px);
}

.transport-edit .banner-label span {
    color: #A18BF9;
    animation: sparkle 2s ease-in-out infinite;
}

.transport-edit .banner-title {
    margin: 0 0 12px;
    color: #48416E;
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(25px, 4vw, 35px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.8px;
}

.transport-edit .banner-title .title-glow {
    color: #806CE0;
    text-shadow: 0 3px 16px rgba(255,255,255,.8);
}

.transport-edit .banner-desc {
    max-width: 520px;
    margin: 0;
    color: #68618E;
    font-size: 13px;
    line-height: 1.8;
}

.transport-edit .banner-code {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 21px;
    padding: 11px 16px;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 14px;
    background: rgba(255,255,255,.55);
    color: #7665B5;
    font-size: 11px;
    font-weight: 800;
    box-shadow: 0 4px 15px rgba(137,117,208,.08);
    backdrop-filter: blur(10px);
}

.transport-edit .banner-code .code-star {
    color: #A18BF9;
    font-size: 15px;
}

/* Sparkle decorations */

.transport-edit .banner-sparkle {
    position: absolute;
    z-index: 1;
    color: white;
    text-shadow: 0 0 12px rgba(255,255,255,.9);
    pointer-events: none;
    animation: sparkle 3s ease-in-out infinite;
}

.transport-edit .sparkle-one {
    top: 28px;
    right: 165px;
    font-size: 24px;
}

.transport-edit .sparkle-two {
    right: 35px;
    bottom: 48px;
    font-size: 18px;
    animation-delay: .7s;
}

.transport-edit .sparkle-three {
    top: 110px;
    right: 40px;
    font-size: 13px;
    animation-delay: 1.3s;
}

.transport-edit .sparkle-four {
    right: 250px;
    bottom: 30px;
    font-size: 12px;
    animation-delay: .4s;
}

/* =========================================
   VALIDATION ALERT
========================================= */

.transport-edit .form-alert {
    padding: 17px 20px;
    margin-bottom: 22px;
    border-radius: 17px;
    background: linear-gradient(120deg, #FFF0F5, #FFF8FC);
    border: 1px solid #F7CDDF;
    color: #B84F79;
    font-size: 12px;
    box-shadow: 0 7px 20px rgba(222,142,180,.08);
}

.transport-edit .form-alert strong {
    font-size: 13px;
}

.transport-edit .form-alert ul {
    padding-left: 20px;
    margin: 8px 0 0;
    line-height: 1.8;
}

/* =========================================
   FORM CARDS
========================================= */

.transport-edit .form-card {
    position: relative;
    padding: 30px;
    margin-bottom: 22px;
    border-radius: 25px;
    background: rgba(255,255,255,.88);
    border: 1px solid rgba(255,255,255,.95);
    box-shadow:
        0 12px 38px rgba(111,97,165,.075),
        0 0 0 1px rgba(222,216,247,.35);
    backdrop-filter: blur(12px);
    animation: galaxyEnter .7s ease both;
}

.transport-edit .form-card:nth-of-type(2) {
    animation-delay: .1s;
}

.transport-edit .section-heading {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 27px;
}

.transport-edit .section-icon {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 47px;
    height: 47px;
    border-radius: 16px;
    background: linear-gradient(135deg, #D9EBFF, #E8DDFF);
    color: #8878D7;
    font-size: 21px;
    box-shadow: 0 5px 14px rgba(159,147,224,.13);
}

.transport-edit .section-icon.pink {
    background: linear-gradient(135deg, #FFE0ED, #E9DCFF);
    color: #C17FBB;
}

.transport-edit .section-title {
    margin: 1px 0 7px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 18px;
    font-weight: 800;
    color: #514A76;
}

.transport-edit .section-desc {
    margin: 0;
    color: #9690AC;
    font-size: 11px;
    line-height: 1.8;
}

.transport-edit .required {
    color: #E779A8;
    font-weight: 800;
}

/* =========================================
   FORM GRID & FIELDS
========================================= */

.transport-edit .form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 23px;
}

.transport-edit .form-field {
    min-width: 0;
}

.transport-edit .form-field.full {
    grid-column: 1 / -1;
}

.transport-edit .form-field label {
    display: block;
    margin-bottom: 9px;
    color: #655D86;
    font-size: 12px;
    font-weight: 800;
}

.transport-edit .field-wrap {
    position: relative;
}

.transport-edit .form-field input,
.transport-edit .form-field select,
.transport-edit .form-field textarea {
    display: block;
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #E8E2F5;
    border-radius: 14px;
    background: linear-gradient(145deg, #FCFBFF, #F8FAFF);
    color: #514A76;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    outline: none;
    transition:
        border-color .22s ease,
        box-shadow .22s ease,
        background .22s ease,
        transform .22s ease;
}

.transport-edit .form-field input:hover,
.transport-edit .form-field select:hover,
.transport-edit .form-field textarea:hover {
    border-color: #D3C6F5;
    background: #FFFFFF;
}

.transport-edit .form-field input:focus,
.transport-edit .form-field select:focus,
.transport-edit .form-field textarea:focus {
    border-color: #A99AF2;
    background: #FFFFFF;
    box-shadow:
        0 0 0 4px rgba(177,161,247,.14),
        0 5px 15px rgba(160,144,218,.08);
}

.transport-edit .form-field input::placeholder,
.transport-edit .form-field textarea::placeholder {
    color: #B3AEC6;
}

.transport-edit .form-field select {
    cursor: pointer;
}

.transport-edit .form-field textarea {
    resize: vertical;
    min-height: 125px;
    line-height: 1.8;
}

.transport-edit .form-hint {
    margin-top: 8px;
    color: #A09AB5;
    font-size: 10px;
    line-height: 1.7;
}

.transport-edit .form-error {
    margin-top: 8px;
    color: #D95884;
    font-size: 11px;
    font-weight: 700;
}

.transport-edit .form-divider {
    height: 1px;
    border: none;
    margin: 30px 0;
    background: linear-gradient(
        90deg,
        transparent,
        #E8DDF9 15%,
        #F5DCEC 50%,
        #E8DDF9 85%,
        transparent
    );
}

/* =========================================
   BUTTONS
========================================= */

.transport-edit .form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 13px;
    flex-wrap: wrap;
}

.transport-edit .btn-cancel,
.transport-edit .btn-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 47px;
    padding: 13px 22px;
    border-radius: 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        background .22s ease;
}

.transport-edit .btn-cancel {
    background: linear-gradient(135deg, #FFFFFF, #F8F6FF);
    border: 1px solid #E7E0F5;
    color: #817A9D;
}

.transport-edit .btn-cancel:hover {
    background: #F5F0FF;
    transform: translateY(-2px);
    box-shadow: 0 7px 17px rgba(147,130,205,.1);
}

.transport-edit .btn-save {
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.55);
    color: #FFFFFF;
    background: linear-gradient(115deg, #87C9FF 0%, #A99AF5 48%, #E9A8D2 100%);
    box-shadow:
        0 7px 19px rgba(161,144,224,.23),
        inset 0 1px 0 rgba(255,255,255,.35);
}

.transport-edit .btn-save::before {
    content: "";
    position: absolute;
    top: 0;
    left: -120%;
    width: 70%;
    height: 100%;
    background: linear-gradient(100deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg);
    transition: left .6s ease;
}

.transport-edit .btn-save:hover::before {
    left: 150%;
}

.transport-edit .btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 25px rgba(161,144,224,.3);
}

.transport-edit .btn-save:active,
.transport-edit .btn-cancel:active {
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
        transform: scale(1.13);
    }
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 760px) {
    .transport-edit {
        padding: 8px 0 25px;
    }

    .transport-edit .galaxy-banner {
        padding: 27px 24px;
        border-radius: 23px;
    }

    .transport-edit .banner-title {
        font-size: 27px;
    }

    .transport-edit .banner-desc {
        max-width: 420px;
        font-size: 12px;
    }

    .transport-edit .galaxy-banner::before {
        right: -140px;
    }

    .transport-edit .galaxy-banner::after {
        right: -10px;
        opacity: .7;
    }

    .transport-edit .sparkle-one {
        right: 90px;
    }

    .transport-edit .sparkle-four {
        right: 160px;
    }

    .transport-edit .form-card {
        padding: 23px;
        border-radius: 21px;
    }

    .transport-edit .form-grid {
        gap: 19px;
    }
}

@media (max-width: 520px) {
    .transport-edit .galaxy-banner {
        padding: 24px 20px;
    }

    .transport-edit .banner-title {
        font-size: 24px;
    }

    .transport-edit .banner-desc {
        font-size: 11px;
    }

    .transport-edit .banner-code {
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .transport-edit .form-card {
        padding: 19px 17px;
    }

    .transport-edit .form-grid {
        grid-template-columns: 1fr;
    }

    .transport-edit .form-field.full {
        grid-column: auto;
    }

    .transport-edit .section-heading {
        gap: 12px;
    }

    .transport-edit .section-icon {
        width: 40px;
        height: 40px;
        border-radius: 13px;
    }

    .transport-edit .section-title {
        font-size: 16px;
    }

    .transport-edit .form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .transport-edit .btn-cancel,
    .transport-edit .btn-save {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .transport-edit *,
    .transport-edit *::before,
    .transport-edit *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="transport-edit">

    {{-- GALAXY HERO BANNER --}}
    <div class="galaxy-banner">

        <span class="banner-sparkle sparkle-one">✦</span>
        <span class="banner-sparkle sparkle-two">✧</span>
        <span class="banner-sparkle sparkle-three">✦</span>
        <span class="banner-sparkle sparkle-four">✧</span>

        <div class="banner-content">

            <div class="banner-label">
                <span>✦</span>
                SIPEKA · GALAXY MANAGEMENT
            </div>

            <h1 class="banner-title">
                Edit Jadwal<br>
                <span class="title-glow">Pengangkutan ✧</span>
            </h1>

            <p class="banner-desc">
                Perbarui perjalanan sampah, informasi armada, dan penugasan
                petugas dalam satu ruang pengelolaan yang lebih nyaman.
            </p>

            <div class="banner-code">
                <span class="code-star">✦</span>
                KODE PENGANGKUTAN :
                {{ $wasteTransport->transport_code }}
            </div>

        </div>
    </div>

    {{-- VALIDATION ALERT --}}
    @if($errors->any())
        <div class="form-alert">
            <strong>✦ Perubahan belum dapat disimpan.</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.transport.update', $wasteTransport->id) }}"
    >
        @csrf
        @method('PUT')

        {{-- INFORMASI PERJALANAN --}}
        <div class="form-card">

            <div class="section-heading">
                <div class="section-icon">✦</div>

                <div>
                    <h2 class="section-title">Informasi Perjalanan</h2>
                    <p class="section-desc">
                        Perbarui informasi utama perjalanan pengangkutan.
                        Kolom bertanda <span class="required">*</span> wajib diisi.
                    </p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-field">
                    <label for="transport_date">
                        Tanggal Pengangkutan <span class="required">*</span>
                    </label>

                    <input
                        type="date"
                        id="transport_date"
                        name="transport_date"
                        value="{{ old('transport_date', $wasteTransport->transport_date?->format('Y-m-d')) }}"
                        required
                    >

                    @error('transport_date')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="waste_type">
                        Jenis Sampah <span class="required">*</span>
                    </label>

                    <select id="waste_type" name="waste_type" required>
                        <option value="">Pilih jenis sampah</option>
                        <option value="organik" @selected(old('waste_type', $wasteTransport->waste_type) == 'organik')>Organik</option>
                        <option value="anorganik" @selected(old('waste_type', $wasteTransport->waste_type) == 'anorganik')>Anorganik</option>
                        <option value="residu" @selected(old('waste_type', $wasteTransport->waste_type) == 'residu')>Residu</option>
                    </select>

                    @error('waste_type')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="origin">
                        Lokasi Asal <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="origin"
                        name="origin"
                        value="{{ old('origin', $wasteTransport->origin) }}"
                        placeholder="Contoh: TPS Desa Sukamaju"
                        required
                    >

                    @error('origin')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="destination">
                        Lokasi Tujuan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="destination"
                        name="destination"
                        value="{{ old('destination', $wasteTransport->destination) }}"
                        placeholder="Contoh: TPA Regional"
                        required
                    >

                    @error('destination')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="weight">
                        Berat Sampah (kg) <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        id="weight"
                        name="weight"
                        step="0.01"
                        min="0.01"
                        value="{{ old('weight', $wasteTransport->weight) }}"
                        placeholder="Contoh: 150.00"
                        required
                    >

                    <div class="form-hint">
                        ✧ Berat sampah dicatat menggunakan kilogram (kg).
                    </div>

                    @error('weight')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="status">
                        Status Pengangkutan <span class="required">*</span>
                    </label>

                    <select id="status" name="status" required>
                        <option value="dijadwalkan" @selected(old('status', $wasteTransport->status) == 'dijadwalkan')>
                            Dijadwalkan
                        </option>

                        <option value="dalam_perjalanan" @selected(old('status', $wasteTransport->status) == 'dalam_perjalanan')>
                            Dalam Perjalanan
                        </option>

                        <option value="selesai" @selected(old('status', $wasteTransport->status) == 'selesai')>
                            Selesai
                        </option>
                    </select>

                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            {{-- INFORMASI ARMADA --}}
            <div class="section-heading">
                <div class="section-icon pink">✧</div>

                <div>
                    <h2 class="section-title">Informasi Armada & Petugas</h2>
                    <p class="section-desc">
                        Perbarui kendaraan, pengemudi, dan petugas yang bertanggung jawab.
                    </p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-field">
                    <label for="vehicle_number">
                        Nomor Kendaraan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="vehicle_number"
                        name="vehicle_number"
                        value="{{ old('vehicle_number', $wasteTransport->vehicle_number) }}"
                        placeholder="Contoh: B 1234 XYZ"
                        required
                    >

                    @error('vehicle_number')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="driver_name">
                        Nama Pengemudi <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="driver_name"
                        name="driver_name"
                        value="{{ old('driver_name', $wasteTransport->driver_name) }}"
                        placeholder="Nama pengemudi"
                        required
                    >

                    @error('driver_name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="officer_id">
                        Petugas Penanggung Jawab
                    </label>

                    <select id="officer_id" name="officer_id">
                        <option value="">Belum ditentukan</option>

                        @foreach($officers as $officer)
                            <option
                                value="{{ $officer->id }}"
                                @selected(old('officer_id', $wasteTransport->officer_id) == $officer->id)
                            >
                                {{ $officer->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="form-hint">
                        ✧ Petugas yang dipilih akan menerima tugas pengangkutan pada akunnya.
                    </div>

                    @error('officer_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="description">
                        Keterangan Tambahan
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan catatan atau instruksi pengangkutan..."
                    >{{ old('description', $wasteTransport->description) }}</textarea>

                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            {{-- FORM ACTIONS --}}
            <div class="form-actions">

                <a
                    href="{{ route('admin.transport.index') }}"
                    class="btn-cancel"
                >
                    Kembali
                </a>

                <button type="submit" class="btn-save">
                    <span>✦</span>
                    Simpan Perubahan
                    <span>→</span>
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
