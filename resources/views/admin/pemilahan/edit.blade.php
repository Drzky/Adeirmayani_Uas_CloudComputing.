
@extends('layouts.app')

@section('title', 'Edit Pemilahan')
@section('page-title', 'Edit Pemilahan')

@section('content')
<style>
/* =========================================
   CUTE GALAXY DREAMLAND - EDIT PEMILAHAN
   Pastel Galaxy | Lightweight CSS Animation
========================================= */

.sort-edit-page {
    --galaxy-blue: #a9d8ff;
    --galaxy-pink: #ffd0eb;
    --galaxy-lilac: #d9caff;
    --galaxy-purple: #a58bff;
    --galaxy-text: #51466f;
    --galaxy-muted: #9690ae;

    max-width: 1000px;
    margin: 0 auto;
    padding: 8px 0 35px;
    color: var(--galaxy-text);
    font-family: 'DM Sans', sans-serif;
}

/* =========================================
   DREAMLAND BANNER
========================================= */

.sort-edit-banner {
    position: relative;
    min-height: 235px;
    overflow: hidden;
    isolation: isolate;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 35px 40px;
    margin-bottom: 27px;
    border-radius: 28px;
    background:
        radial-gradient(ellipse at 80% 15%, rgba(255,255,255,.95), transparent 28%),
        radial-gradient(ellipse at 12% 100%, rgba(255,196,230,.8), transparent 40%),
        radial-gradient(ellipse at 90% 100%, rgba(190,213,255,.9), transparent 45%),
        linear-gradient(125deg, #d9efff 0%, #e8ddff 48%, #ffe0f2 100%);
    border: 1px solid rgba(255,255,255,.9);
    box-shadow:
        0 12px 35px rgba(174,155,225,.13),
        inset 0 0 30px rgba(255,255,255,.35);
}

.sort-edit-banner::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 330px;
    height: 330px;
    top: -150px;
    right: 5%;
    border-radius: 50%;
    background: rgba(255,255,255,.35);
    box-shadow:
        0 0 0 35px rgba(255,255,255,.10),
        0 0 0 70px rgba(255,255,255,.07);
    animation: galaxyBreath 8s ease-in-out infinite;
}

.sort-edit-banner::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 260px;
    height: 260px;
    left: 42%;
    bottom: -190px;
    border-radius: 50%;
    background: rgba(255,190,228,.35);
    filter: blur(12px);
}

.sort-banner-content {
    position: relative;
    z-index: 2;
    max-width: 570px;
}

.sort-banner-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    border: 1px solid rgba(255,255,255,.8);
    background: rgba(255,255,255,.45);
    border-radius: 30px;
    color: #8573b9;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    backdrop-filter: blur(8px);
    margin-bottom: 16px;
}

.sort-banner-label span {
    color: #bd91ed;
    font-size: 15px;
    animation: sparkle 2.5s ease-in-out infinite;
}

.sort-edit-banner h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(25px, 4vw, 37px);
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -1.3px;
    margin: 0 0 12px;
    color: #66578f;
}

.sort-edit-banner h1 span {
    background: linear-gradient(90deg, #7f8de1, #bd81c8, #e49dbf);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.sort-edit-banner p {
    max-width: 430px;
    font-size: 12px;
    line-height: 1.8;
    color: #81779e;
    margin: 0;
}

/* Planet & Orbit */

.sort-galaxy-art {
    position: absolute;
    width: 240px;
    height: 210px;
    right: 35px;
    top: 10px;
    pointer-events: none;
}

.sort-planet {
    position: absolute;
    width: 110px;
    height: 110px;
    right: 58px;
    top: 43px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 28% 23%, #fff 0%, #e8f5ff 9%, transparent 22%),
        linear-gradient(135deg, #b4ddff, #d7c6ff 55%, #ffd5ed);
    box-shadow:
        inset -12px -10px 20px rgba(151,130,213,.14),
        0 0 25px rgba(255,255,255,.85),
        0 0 45px rgba(188,176,255,.35);
    animation: planetFloat 6s ease-in-out infinite;
}

.sort-planet::before {
    content: "";
    position: absolute;
    width: 130px;
    height: 34px;
    border: 7px solid rgba(255,255,255,.7);
    border-left-color: rgba(210,185,255,.6);
    border-right-color: rgba(255,201,231,.7);
    border-radius: 50%;
    top: 38px;
    left: -12px;
    transform: rotate(-25deg);
    box-shadow: 0 0 12px rgba(255,255,255,.45);
}

.sort-planet::after {
    content: "";
    position: absolute;
    width: 17px;
    height: 17px;
    right: 15px;
    top: 24px;
    border-radius: 50%;
    background: rgba(255,255,255,.6);
    box-shadow: -30px 42px 0 -5px rgba(255,255,255,.45);
}

.sort-orbit {
    position: absolute;
    width: 200px;
    height: 200px;
    right: 13px;
    top: 1px;
    border: 1px solid rgba(255,255,255,.6);
    border-radius: 50%;
    transform: rotate(28deg) scaleY(.55);
}

.sort-orbit::after {
    content: "";
    position: absolute;
    width: 10px;
    height: 10px;
    top: 25px;
    left: 28px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 0 14px #fff, 0 0 22px #c4a9ff;
}

.sort-galaxy-star {
    position: absolute;
    color: white;
    text-shadow: 0 0 12px #fff, 0 0 20px #c4a9ff;
    animation: sparkle 3s ease-in-out infinite;
}

.sort-galaxy-star.s1 { top: 25px; left: 25px; font-size: 20px; }
.sort-galaxy-star.s2 { top: 145px; left: 15px; font-size: 14px; animation-delay: .8s; }
.sort-galaxy-star.s3 { top: 30px; right: 15px; font-size: 13px; animation-delay: 1.4s; }
.sort-galaxy-star.s4 { bottom: 10px; right: 35px; font-size: 23px; animation-delay: 1.9s; }

/* =========================================
   MAIN CARD
========================================= */

.sort-edit-card {
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,.94);
    border: 1px solid #eee7fa;
    border-radius: 25px;
    padding: 30px;
    box-shadow:
        0 12px 35px rgba(169,153,214,.10),
        0 2px 8px rgba(195,181,230,.06);
}

.sort-edit-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #b9e2ff, #d7c5ff, #ffcce9, #b9e2ff);
    background-size: 200% 100%;
    animation: gradientFlow 8s linear infinite;
}

.sort-edit-card-header {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 27px;
    padding-bottom: 22px;
    border-bottom: 1px solid #f0ebf8;
}

.sort-edit-icon {
    flex-shrink: 0;
    width: 49px;
    height: 49px;
    display: grid;
    place-items: center;
    border-radius: 16px;
    background: linear-gradient(135deg, #d9efff, #e8d9ff 60%, #ffdeef);
    color: #8c7bc1;
    font-size: 23px;
    box-shadow: 0 5px 14px rgba(189,174,231,.15);
}

.sort-edit-card h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.4px;
    margin: 2px 0 7px;
    color: #5e527d;
}

.sort-edit-card-header p {
    font-size: 11px;
    color: #9a93b0;
    line-height: 1.7;
    margin: 0;
}

/* =========================================
   FORM GRID
========================================= */

.sort-edit-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 21px 20px;
}

.sort-edit-field {
    display: grid;
    gap: 9px;
    align-content: start;
}

.sort-edit-field.full {
    grid-column: 1 / -1;
}

.sort-edit-field label {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    font-weight: 800;
    color: #71678e;
}

.sort-edit-field label::before {
    content: "";
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: linear-gradient(135deg, #a9d8ff, #d4b9ff);
}

.sort-edit-field input,
.sort-edit-field select,
.sort-edit-field textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #e9e3f3;
    border-radius: 13px;
    padding: 13px 14px;
    font: 12px 'DM Sans', sans-serif;
    color: #665b83;
    background: linear-gradient(135deg, #fff, #fdfbff);
    outline: none;
    transition:
        border-color .22s ease,
        box-shadow .22s ease,
        background .22s ease;
}

.sort-edit-field input:hover,
.sort-edit-field select:hover,
.sort-edit-field textarea:hover {
    border-color: #d7c9f5;
}

.sort-edit-field input:focus,
.sort-edit-field select:focus,
.sort-edit-field textarea:focus {
    border-color: #b9a4f5;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(194,177,244,.16);
}

.sort-edit-field input::placeholder,
.sort-edit-field textarea::placeholder {
    color: #b7b0c8;
}

.sort-edit-field textarea {
    min-height: 115px;
    resize: vertical;
    line-height: 1.7;
}

.sort-edit-error {
    font-size: 10px;
    color: #dc729d;
    padding-left: 3px;
}

/* =========================================
   FORM ACTIONS
========================================= */

.sort-edit-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid #f0ebf8;
}

.sort-edit-actions a,
.sort-edit-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 21px;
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

.sort-edit-cancel {
    background: #f5f1fb;
    color: #81769d;
    border: 1px solid #ebe4f7 !important;
}

.sort-edit-cancel:hover {
    background: #eee7fa;
    transform: translateY(-2px);
}

.sort-edit-save {
    color: #fff;
    background: linear-gradient(110deg, #9bcfff, #b5a2f6 55%, #e5a9d1);
    box-shadow: 0 7px 18px rgba(180,157,233,.25);
}

.sort-edit-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 23px rgba(180,157,233,.35);
}

.sort-edit-save:active,
.sort-edit-cancel:active {
    transform: translateY(0);
}

/* =========================================
   LIGHTWEIGHT ANIMATIONS
========================================= */

@keyframes planetFloat {
    0%, 100% { transform: translateY(0) rotate(-3deg); }
    50% { transform: translateY(-9px) rotate(3deg); }
}

@keyframes sparkle {
    0%, 100% { opacity: .55; transform: scale(.9); }
    50% { opacity: 1; transform: scale(1.12); }
}

@keyframes galaxyBreath {
    0%, 100% { transform: scale(1); opacity: .65; }
    50% { transform: scale(1.06); opacity: .9; }
}

@keyframes gradientFlow {
    0% { background-position: 0% 50%; }
    100% { background-position: 200% 50%; }
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 760px) {
    .sort-edit-banner {
        min-height: 205px;
        padding: 28px;
        border-radius: 23px;
    }

    .sort-galaxy-art {
        right: -55px;
        opacity: .6;
        transform: scale(.8);
    }

    .sort-banner-content {
        max-width: 80%;
    }

    .sort-edit-card {
        padding: 24px;
        border-radius: 22px;
    }
}

@media (max-width: 600px) {
    .sort-edit-page {
        padding: 5px 0 25px;
    }

    .sort-edit-banner {
        min-height: 190px;
        padding: 24px 21px;
        margin-bottom: 20px;
    }

    .sort-banner-content {
        max-width: 100%;
    }

    .sort-edit-banner h1 {
        font-size: 27px;
    }

    .sort-edit-banner p {
        max-width: 260px;
        font-size: 11px;
    }

    .sort-galaxy-art {
        right: -105px;
        top: 20px;
        opacity: .32;
        transform: scale(.68);
    }

    .sort-edit-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .sort-edit-field.full {
        grid-column: auto;
    }

    .sort-edit-card {
        padding: 20px 17px;
    }

    .sort-edit-card-header {
        gap: 12px;
    }

    .sort-edit-card h2 {
        font-size: 18px;
    }

    .sort-edit-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .sort-edit-actions a,
    .sort-edit-actions button {
        width: 100%;
        box-sizing: border-box;
    }
}

@media (prefers-reduced-motion: reduce) {
    .sort-edit-page *,
    .sort-edit-page *::before,
    .sort-edit-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="sort-edit-page">

    {{-- DREAMLAND BANNER --}}
    <section class="sort-edit-banner">
        <div class="sort-banner-content">
            <div class="sort-banner-label">
                <span>✦</span>
                GALAXY DREAMLAND
                <span>✧</span>
            </div>

            <h1>Edit Data<br><span>Pemilahan Sampah</span></h1>

            <p>
                Perbarui informasi aktivitas pemilahan sampah dengan mudah.
                Setiap perubahan membantu menjaga data SIPEKA tetap teratur.
            </p>
        </div>

        <div class="sort-galaxy-art" aria-hidden="true">
            <div class="sort-orbit"></div>
            <div class="sort-planet"></div>
            <span class="sort-galaxy-star s1">✦</span>
            <span class="sort-galaxy-star s2">✧</span>
            <span class="sort-galaxy-star s3">✦</span>
            <span class="sort-galaxy-star s4">✧</span>
        </div>
    </section>

    {{-- FORM CARD --}}
    <div class="sort-edit-card">

        <div class="sort-edit-card-header">
            <div class="sort-edit-icon">✧</div>
            <div>
                <h2>Perbarui Informasi Pemilahan</h2>
                <p>Lengkapi dan sesuaikan data berikut sebelum menyimpan perubahan.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pemilahan.update',$wasteSorting->id) }}">
            @csrf
            @method('PUT')

            <div class="sort-edit-grid">

                <div class="sort-edit-field full">
                    <label>Data Sampah Asal *</label>
                    <select name="waste_record_id" required>
                        @foreach($wasteRecords as $record)
                            <option value="{{ $record->id }}" @selected(old('waste_record_id',$wasteSorting->waste_record_id)==$record->id)>
                                {{ $record->waste_code }} - {{ $record->waste_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('waste_record_id')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Tanggal Pemilahan *</label>
                    <input type="date" name="sorting_date" value="{{ old('sorting_date',$wasteSorting->sorting_date?->format('Y-m-d')) }}" required>
                    @error('sorting_date')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Jenis Sampah *</label>
                    <select name="waste_type" required>
                        @foreach(['organik','anorganik','residu'] as $type)
                            <option value="{{ $type }}" @selected(old('waste_type',$wasteSorting->waste_type)==$type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    @error('waste_type')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Berat Dipilah (kg) *</label>
                    <input type="number" name="weight" min="0.01" step="0.01" value="{{ old('weight',$wasteSorting->weight) }}" required>
                    @error('weight')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Status *</label>
                    <select name="status" required>
                        @foreach(['menunggu','diproses','selesai'] as $status)
                            <option value="{{ $status }}" @selected(old('status',$wasteSorting->status)==$status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field full">
                    <label>Petugas Penanggung Jawab</label>
                    <select name="sorted_by">
                        <option value="">Belum ditentukan</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" @selected(old('sorted_by',$wasteSorting->sorted_by)==$officer->id)>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                    @error('sorted_by')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field full">
                    <label>Keterangan</label>
                    <textarea name="description">{{ old('description',$wasteSorting->description) }}</textarea>
                    @error('description')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

            </div>

            <div class="sort-edit-actions">
                <a href="{{ route('admin.pemilahan.index') }}" class="sort-edit-cancel">Batal</a>
                <button type="submit" class="sort-edit-save">
                    <span>✦</span> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
