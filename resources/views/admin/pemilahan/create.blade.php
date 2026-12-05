
@extends('layouts.app')

@section('title', 'Tambah Pemilahan')
@section('page-title', 'Tambah Pemilahan')

@section('content')
<style>
/* ==========================================
   SIPEKA - CUTE GALAXY DREAMLAND
   Add Waste Sorting | Pastel Galaxy UI
========================================== */

.sort-form-page {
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
   DREAM GALAXY BANNER
========================================== */

.sort-form-banner {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 260px;
    display: flex;
    align-items: center;
    padding: 38px 42px;
    margin-bottom: 28px;
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,.9);
    background:
        radial-gradient(ellipse at 78% 20%, rgba(255,255,255,.95), transparent 27%),
        radial-gradient(ellipse at 12% 95%, rgba(255,190,229,.7), transparent 38%),
        radial-gradient(ellipse at 95% 95%, rgba(176,211,255,.85), transparent 42%),
        linear-gradient(120deg, #d7efff 0%, #e5ddff 45%, #ffe1f2 100%);
    box-shadow:
        0 15px 38px rgba(180,164,225,.14),
        inset 0 0 35px rgba(255,255,255,.35);
}

.sort-form-banner::before {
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
    animation: bannerGlow 8s ease-in-out infinite;
}

.sort-form-banner::after {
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

.sort-banner-content {
    position: relative;
    z-index: 3;
    max-width: 550px;
}

.sort-banner-tag {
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

.sort-banner-tag span {
    color: #bc91ed;
    font-size: 15px;
    animation: twinkle 2.8s ease-in-out infinite;
}

.sort-form-banner h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(28px, 4vw, 40px);
    line-height: 1.12;
    letter-spacing: -1.5px;
    font-weight: 800;
    margin: 0 0 15px;
    color: #625580;
}

.sort-form-banner h1 span {
    background: linear-gradient(90deg, #8099e8, #b58ae0, #e19bc5);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.sort-form-banner p {
    max-width: 420px;
    color: #84799f;
    font-size: 12px;
    line-height: 1.9;
    margin: 0;
}

/* ==========================================
   PASTEL PLANET DECORATION
========================================== */

.sort-galaxy-art {
    position: absolute;
    width: 280px;
    height: 250px;
    right: 25px;
    top: 5px;
    pointer-events: none;
}

.sort-galaxy-planet {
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

.sort-galaxy-planet::before {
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

.sort-galaxy-planet::after {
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

.sort-galaxy-orbit {
    position: absolute;
    width: 225px;
    height: 225px;
    top: 5px;
    right: 25px;
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 50%;
    transform: rotate(30deg) scaleY(.55);
}

.sort-galaxy-orbit::before {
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

.sort-galaxy-orbit::after {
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

.sort-galaxy-star {
    position: absolute;
    color: #fff;
    text-shadow: 0 0 10px #fff, 0 0 20px #c4a9ff;
    animation: twinkle 3s ease-in-out infinite;
}

.sort-galaxy-star.star-a {
    top: 22px;
    left: 25px;
    font-size: 22px;
}

.sort-galaxy-star.star-b {
    bottom: 30px;
    left: 25px;
    font-size: 16px;
    animation-delay: .8s;
}

.sort-galaxy-star.star-c {
    top: 30px;
    right: 15px;
    font-size: 14px;
    animation-delay: 1.3s;
}

.sort-galaxy-star.star-d {
    bottom: 15px;
    right: 45px;
    font-size: 24px;
    animation-delay: 1.8s;
}

/* ==========================================
   FORM CARD
========================================== */

.sort-form-card {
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

.sort-form-card::before {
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

.sort-form-heading {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 27px;
    padding-bottom: 23px;
    border-bottom: 1px solid #f0ebf8;
}

.sort-form-heading-icon {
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

.sort-form-heading h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.5px;
    color: #625580;
    margin: 0 0 7px;
}

.sort-form-heading p {
    font-size: 11px;
    line-height: 1.7;
    color: #9991ae;
    margin: 0;
}

/* ==========================================
   VALIDATION ALERT
========================================== */

.sort-form-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 15px 17px;
    margin-bottom: 23px;
    border: 1px solid #f6d5e5;
    border-radius: 14px;
    color: #a65e83;
    background: linear-gradient(120deg, #fff3f8, #fff8fc);
    font-size: 11px;
    line-height: 1.7;
}

.sort-form-alert-icon {
    flex-shrink: 0;
    width: 25px;
    height: 25px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: #ffe0ef;
    color: #d17ba4;
    font-weight: 800;
}

/* ==========================================
   INPUT GRID
========================================== */

.sort-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 21px 20px;
}

.sort-field {
    display: grid;
    gap: 9px;
    align-content: start;
}

.sort-field.full {
    grid-column: 1 / -1;
}

.sort-field label {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    font-weight: 800;
    color: #71678e;
}

.sort-field label::before {
    content: "";
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: linear-gradient(135deg, #a9d8ff, #d4b9ff);
}

.sort-field input,
.sort-field select,
.sort-field textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #e9e3f3;
    border-radius: 13px;
    padding: 13px 14px;
    font: 12px 'DM Sans', sans-serif;
    background: linear-gradient(135deg, #fff, #fdfbff);
    color: #655b81;
    outline: none;
    transition:
        border-color .22s ease,
        box-shadow .22s ease,
        background .22s ease;
}

.sort-field input:hover,
.sort-field select:hover,
.sort-field textarea:hover {
    border-color: #d7c9f5;
}

.sort-field input:focus,
.sort-field select:focus,
.sort-field textarea:focus {
    border-color: #b9a4f5;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(194,177,244,.16);
}

.sort-field input::placeholder,
.sort-field textarea::placeholder {
    color: #b7b0c8;
}

.sort-field textarea {
    min-height: 115px;
    resize: vertical;
    line-height: 1.7;
}

.sort-error {
    font-size: 10px;
    color: #dc729d;
    padding-left: 3px;
}

/* ==========================================
   ACTION BUTTONS
========================================== */

.sort-form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 30px;
    padding-top: 23px;
    border-top: 1px solid #f0ebf8;
}

.sort-save,
.sort-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 22px;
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

.sort-save {
    color: white;
    background: linear-gradient(110deg, #91cfff, #b29cf6 55%, #e5a4d0);
    box-shadow: 0 7px 18px rgba(180,157,233,.25);
}

.sort-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 24px rgba(180,157,233,.35);
}

.sort-save span {
    color: white;
    animation: twinkle 2.5s ease-in-out infinite;
}

.sort-cancel {
    color: #81769d;
    background: #f5f1fb;
    border: 1px solid #ebe4f7;
}

.sort-cancel:hover {
    background: #eee7fa;
    transform: translateY(-2px);
}

.sort-save:active,
.sort-cancel:active {
    transform: translateY(0);
}

/* ==========================================
   LIGHT CSS ANIMATIONS
========================================== */

@keyframes planetDrift {
    0%, 100% {
        transform: translateY(0) rotate(-3deg);
    }
    50% {
        transform: translateY(-10px) rotate(3deg);
    }
}

@keyframes twinkle {
    0%, 100% {
        opacity: .55;
        transform: scale(.9);
    }
    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}

@keyframes bannerGlow {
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
    .sort-form-banner {
        min-height: 225px;
        padding: 30px;
        border-radius: 24px;
    }

    .sort-galaxy-art {
        right: -45px;
        opacity: .65;
        transform: scale(.82);
    }

    .sort-banner-content {
        max-width: 80%;
    }

    .sort-form-card {
        padding: 25px;
        border-radius: 23px;
    }
}

@media (max-width: 600px) {
    .sort-form-page {
        padding: 5px 0 25px;
    }

    .sort-form-banner {
        min-height: 195px;
        padding: 24px 21px;
        margin-bottom: 20px;
    }

    .sort-banner-content {
        max-width: 100%;
    }

    .sort-form-banner h1 {
        font-size: 28px;
    }

    .sort-form-banner p {
        max-width: 260px;
        font-size: 11px;
    }

    .sort-galaxy-art {
        right: -115px;
        top: 15px;
        opacity: .35;
        transform: scale(.68);
    }

    .sort-form-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .sort-field.full {
        grid-column: auto;
    }

    .sort-form-card {
        padding: 20px 17px;
    }

    .sort-form-heading {
        gap: 12px;
    }

    .sort-form-heading h2 {
        font-size: 18px;
    }

    .sort-form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .sort-save,
    .sort-cancel {
        width: 100%;
        box-sizing: border-box;
    }
}

/* Respect device animation preference */

@media (prefers-reduced-motion: reduce) {
    .sort-form-page *,
    .sort-form-page *::before,
    .sort-form-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="sort-form-page">

    {{-- CUTE GALAXY DREAMLAND BANNER --}}
    <section class="sort-form-banner">
        <div class="sort-banner-content">
            <div class="sort-banner-tag">
                <span>✦</span>
                SIPEKA GALAXY
                <span>✧</span>
            </div>

            <h1>Tambah Data<br><span>Pemilahan Sampah</span></h1>

            <p>
                Catat aktivitas pemilahan sampah dengan lebih mudah.
                Setiap data baru adalah langkah kecil menuju lingkungan
                yang lebih bersih dan teratur.
            </p>
        </div>

        <div class="sort-galaxy-art" aria-hidden="true">
            <div class="sort-galaxy-orbit"></div>
            <div class="sort-galaxy-planet"></div>
            <span class="sort-galaxy-star star-a">✦</span>
            <span class="sort-galaxy-star star-b">✧</span>
            <span class="sort-galaxy-star star-c">✦</span>
            <span class="sort-galaxy-star star-d">✧</span>
        </div>
    </section>

    {{-- FORM CARD --}}
    <div class="sort-form-card">

        <div class="sort-form-heading">
            <div class="sort-form-heading-icon">✧</div>
            <div>
                <h2>Formulir Pemilahan Baru</h2>
                <p>Isi informasi berikut untuk menambahkan data pemilahan ke SIPEKA.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="sort-form-alert">
                <div class="sort-form-alert-icon">!</div>
                <div>
                    <strong>Data belum dapat disimpan.</strong><br>
                    Periksa kembali data yang kamu masukkan dan pastikan semua kolom wajib sudah sesuai.
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.pemilahan.store') }}">
            @csrf

            <div class="sort-form-grid">

                <div class="sort-field full">
                    <label>Data Sampah Asal *</label>
                    <select name="waste_record_id" required>
                        <option value="">Pilih data sampah</option>
                        @foreach($wasteRecords as $record)
                            <option value="{{ $record->id }}" @selected(old('waste_record_id') == $record->id)>
                                {{ $record->waste_code }} - {{ $record->waste_name }} ({{ $record->weight }} kg)
                            </option>
                        @endforeach
                    </select>
                    @error('waste_record_id')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Tanggal Pemilahan *</label>
                    <input type="date" name="sorting_date" value="{{ old('sorting_date',date('Y-m-d')) }}" required>
                    @error('sorting_date')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Jenis Sampah *</label>
                    <select name="waste_type" required>
                        <option value="">Pilih jenis</option>
                        @foreach(['organik','anorganik','residu'] as $type)
                            <option value="{{ $type }}" @selected(old('waste_type') == $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    @error('waste_type')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Berat yang Dipilah (kg) *</label>
                    <input type="number" name="weight" min="0.01" step="0.01" value="{{ old('weight') }}" placeholder="Contoh: 25.50" required>
                    @error('weight')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Status *</label>
                    <select name="status" required>
                        @foreach(['menunggu','diproses','selesai'] as $status)
                            <option value="{{ $status }}" @selected(old('status','menunggu') == $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field full">
                    <label>Petugas Penanggung Jawab</label>
                    <select name="sorted_by">
                        <option value="">Pilih petugas (opsional)</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" @selected(old('sorted_by') == $officer->id)>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                    @error('sorted_by')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field full">
                    <label>Keterangan</label>
                    <textarea name="description" placeholder="Tambahkan keterangan jika diperlukan">{{ old('description') }}</textarea>
                    @error('description')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

            </div>

            <div class="sort-form-actions">
                <a href="{{ route('admin.pemilahan.index') }}" class="sort-cancel">Batal</a>
                <button type="submit" class="sort-save">
                    <span>✦</span> Simpan Pemilahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
