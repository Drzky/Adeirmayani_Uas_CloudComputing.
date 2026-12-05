
@extends('layouts.app')

@section('title', 'Tambah Data Sampah')
@section('page-title', 'Tambah Data Sampah')

@section('content')

<style>
/* =====================================================
   SIPEKA - CUTE GALAXY DREAMLAND
   Pastel Galaxy / Lightweight / Responsive
===================================================== */

.wm-form-page {
    --galaxy-blue: #A8D7FF;
    --galaxy-blue-dark: #76B5F4;
    --galaxy-lilac: #C9B9FF;
    --galaxy-purple: #9B83F1;
    --galaxy-pink: #FFC9E8;
    --galaxy-peach: #FFE0D0;
    --galaxy-mint: #C4F1E4;
    --galaxy-text: #574A76;
    --galaxy-muted: #9A91AC;
    --galaxy-border: #EAE3F6;

    max-width: 1050px;
    margin: 0 auto;
    color: var(--galaxy-text);
    font-family: 'DM Sans', sans-serif;
    position: relative;
    isolation: isolate;
}

.wm-form-page *,
.wm-form-page *::before,
.wm-form-page *::after {
    box-sizing: border-box;
}

.wm-form-page a {
    text-decoration: none;
}

/* =====================================================
   BACKGROUND GLOW
===================================================== */

.wmf-background-glow {
    position: absolute;
    top: 80px;
    left: -90px;
    width: 230px;
    height: 230px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(172, 207, 255, .22), transparent 70%);
    pointer-events: none;
    z-index: -1;
}

.wmf-background-glow-two {
    position: absolute;
    bottom: 100px;
    right: -80px;
    width: 230px;
    height: 230px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(244, 192, 231, .22), transparent 70%);
    pointer-events: none;
    z-index: -1;
}

/* =====================================================
   DREAM GALAXY BANNER
===================================================== */

.wmf-hero {
    position: relative;
    min-height: 225px;
    padding: 32px 35px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    overflow: hidden;
    border-radius: 26px;
    background:
        radial-gradient(ellipse at 75% 0%, rgba(255,255,255,.8), transparent 30%),
        radial-gradient(ellipse at 85% 110%, rgba(255,190,226,.7), transparent 42%),
        linear-gradient(115deg, #D6EDFF 0%, #E3DEFF 48%, #F9DFF1 100%);
    border: 1px solid rgba(255,255,255,.9);
    box-shadow:
        0 12px 32px rgba(164, 157, 225, .12),
        inset 0 1px 0 rgba(255,255,255,.9);
}

.wmf-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 14% 20%, white 0 2px, transparent 3px),
        radial-gradient(circle at 30% 75%, white 0 2px, transparent 3px),
        radial-gradient(circle at 48% 15%, white 0 2px, transparent 3px),
        radial-gradient(circle at 65% 65%, white 0 2px, transparent 3px),
        radial-gradient(circle at 90% 30%, white 0 2px, transparent 3px);
    pointer-events: none;
}

.wmf-hero-content {
    position: relative;
    z-index: 3;
    max-width: 600px;
}

.wmf-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 7px 13px;
    border-radius: 30px;
    color: #8070BC;
    background: rgba(255,255,255,.58);
    border: 1px solid rgba(255,255,255,.8);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    backdrop-filter: blur(8px);
}

.wmf-hero-tag span {
    color: #B493E8;
    animation: wmf-twinkle 2.5s ease-in-out infinite;
}

.wmf-hero h1 {
    margin: 18px 0 10px;
    color: #554779;
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(27px, 3.4vw, 37px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -.8px;
}

.wmf-hero h1 em {
    color: #9077D8;
    font-style: normal;
}

.wmf-hero p {
    max-width: 470px;
    margin: 0;
    color: #7D739B;
    font-size: 12px;
    line-height: 1.8;
}

.wmf-hero-footer {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 18px;
    color: #8D7CB9;
    font-size: 10px;
    font-weight: 700;
}

.wmf-hero-footer span {
    color: #BA91E7;
}

/* Hero planet artwork */

.wmf-space-art {
    position: absolute;
    top: 50%;
    right: 20px;
    width: 240px;
    height: 190px;
    transform: translateY(-50%);
    pointer-events: none;
}

.wmf-planet {
    position: absolute;
    width: 112px;
    height: 112px;
    top: 35px;
    right: 60px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 25%, #FFFFFF 0%, #E9DFFF 25%, #B9B8F5 65%, #A3C8F6 100%);
    box-shadow:
        0 0 35px rgba(186, 176, 255, .45),
        inset -10px -12px 25px rgba(137, 127, 208, .14),
        inset 8px 7px 18px rgba(255,255,255,.8);
    animation: wmf-planet-float 5s ease-in-out infinite;
}

.wmf-planet::after {
    content: "";
    position: absolute;
    width: 36px;
    height: 22px;
    top: 33px;
    left: 24px;
    border-radius: 50%;
    background: rgba(255,255,255,.4);
    transform: rotate(-30deg);
}

.wmf-orbit {
    position: absolute;
    top: 60px;
    right: 22px;
    width: 190px;
    height: 66px;
    border: 2px solid rgba(255,255,255,.8);
    border-radius: 50%;
    transform: rotate(-30deg);
}

.wmf-orbit-two {
    position: absolute;
    top: 57px;
    right: 20px;
    width: 185px;
    height: 75px;
    border: 1px solid rgba(177, 154, 240, .48);
    border-radius: 50%;
    transform: rotate(34deg);
}

.wmf-satellite {
    position: absolute;
    top: 39px;
    right: 25px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: linear-gradient(135deg, #FFFFFF, #FFC5E7);
    box-shadow: 0 0 17px rgba(255,190,228,.9);
}

.wmf-star {
    position: absolute;
    color: white;
    text-shadow: 0 0 12px #A995F9;
    animation: wmf-twinkle 3s ease-in-out infinite;
}

.wmf-star-one {
    top: 15px;
    left: 30px;
    font-size: 24px;
}

.wmf-star-two {
    bottom: 12px;
    right: 28px;
    font-size: 21px;
    animation-delay: .8s;
}

.wmf-star-three {
    top: 22px;
    right: 4px;
    font-size: 13px;
    animation-delay: 1.4s;
}

/* =====================================================
   FORM INTRO
===================================================== */

.wmf-form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.wmf-form-heading h2 {
    margin: 0 0 7px;
    color: #5A4D78;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 19px;
    font-weight: 800;
}

.wmf-form-heading p {
    margin: 0;
    color: #9A91AC;
    font-size: 11px;
    line-height: 1.7;
}

.wmf-form-step {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 13px;
    color: #8A78CD;
    background: linear-gradient(120deg, #F0EBFF, #EAF4FF);
    border: 1px solid #E3DCF8;
    border-radius: 25px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* =====================================================
   ERROR ALERT
===================================================== */

.wmf-alert {
    padding: 15px 18px;
    margin-bottom: 20px;
    border-radius: 14px;
    background: linear-gradient(110deg, #FFF0F6, #FFF9FC);
    border: 1px solid #F5D0E2;
    color: #C45D83;
    font-size: 11px;
    animation: wmf-fade-up .35s ease both;
}

.wmf-alert strong {
    display: block;
    margin-bottom: 7px;
    font-size: 12px;
}

.wmf-alert ul {
    padding-left: 18px;
    margin: 7px 0 0;
    line-height: 1.8;
}

/* =====================================================
   FORM CARD
===================================================== */

.wmf-form-card {
    position: relative;
    padding: 30px;
    border-radius: 24px;
    background: rgba(255,255,255,.9);
    border: 1px solid rgba(220, 211, 247, .8);
    box-shadow:
        0 10px 30px rgba(168, 155, 219, .09),
        inset 0 1px 0 rgba(255,255,255,.9);
    overflow: hidden;
}

.wmf-form-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #A7D7FF, #C5B5FF, #FFC5E7, #FFD8C4);
}

.wmf-section-header {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 27px;
}

.wmf-section-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 15px;
    color: #9277D7;
    background: linear-gradient(135deg, #E9E2FF, #E5F3FF);
    border: 1px solid rgba(255,255,255,.8);
    font-size: 19px;
    box-shadow: 0 4px 13px rgba(175, 158, 225, .12);
}

.wmf-section-header h3 {
    margin: 2px 0 6px;
    color: #5B4D79;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 17px;
    font-weight: 800;
}

.wmf-section-header p {
    margin: 0;
    color: #9A91AC;
    font-size: 10px;
    line-height: 1.7;
}

.wmf-required {
    color: #DF7EA6;
    font-weight: 800;
}

/* =====================================================
   FORM GRID & FIELDS
===================================================== */

.wmf-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 23px 21px;
}

.wmf-field {
    min-width: 0;
}

.wmf-field.full {
    grid-column: 1 / -1;
}

.wmf-field label {
    display: block;
    margin-bottom: 9px;
    color: #65577F;
    font-size: 11px;
    font-weight: 800;
}

.wmf-field input,
.wmf-field select,
.wmf-field textarea {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #E8E0F4;
    border-radius: 12px;
    background: #FCFAFF;
    color: #5D5078;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.wmf-field input::placeholder,
.wmf-field textarea::placeholder {
    color: #B2A9C1;
}

.wmf-field input,
.wmf-field select {
    min-height: 45px;
}

.wmf-field input:focus,
.wmf-field select:focus,
.wmf-field textarea:focus {
    border-color: #B3A1F5;
    background: white;
    box-shadow: 0 0 0 4px rgba(179, 161, 245, .13);
}

.wmf-field textarea {
    resize: vertical;
    min-height: 125px;
    line-height: 1.7;
}

.wmf-field select {
    cursor: pointer;
}

.wmf-field select option {
    color: #5D5078;
    background: white;
}

.wmf-hint {
    margin-top: 8px;
    color: #A39AAF;
    font-size: 9px;
    line-height: 1.6;
}

.wmf-error {
    margin-top: 7px;
    color: #D96A8B;
    font-size: 10px;
    line-height: 1.6;
}

/* =====================================================
   DIVIDER & FORM ACTIONS
===================================================== */

.wmf-divider {
    height: 1px;
    margin: 28px 0 22px;
    border: none;
    background: linear-gradient(90deg, transparent, #EAE2F5 15%, #EAE2F5 85%, transparent);
}

.wmf-form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.wmf-btn-cancel,
.wmf-btn-save {
    min-height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 22px;
    border-radius: 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
}

.wmf-btn-cancel {
    color: #8D81A5;
    background: #FAF8FE;
    border: 1px solid #E8E1F3;
}

.wmf-btn-cancel:hover {
    color: #7765B9;
    background: #F2EDFF;
}

.wmf-btn-save {
    color: white;
    background: linear-gradient(120deg, #9A82F1, #83B9F8 65%, #9DCDF8);
    border: 1px solid rgba(255,255,255,.8);
    box-shadow: 0 7px 17px rgba(145, 130, 221, .22);
}

.wmf-btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 22px rgba(145, 130, 221, .3);
}

.wmf-btn-save span {
    font-size: 16px;
    font-weight: 400;
}

/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes wmf-twinkle {
    0%, 100% {
        opacity: .65;
        transform: scale(.9);
    }
    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}

@keyframes wmf-planet-float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-7px);
    }
}

@keyframes wmf-fade-up {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 800px) {
    .wmf-hero {
        min-height: 245px;
        padding: 28px;
    }

    .wmf-hero-content {
        max-width: 70%;
    }

    .wmf-space-art {
        right: -30px;
        opacity: .65;
    }

    .wmf-form-card {
        padding: 25px;
    }
}

@media (max-width: 600px) {
    .wmf-hero {
        min-height: 265px;
        padding: 25px 22px;
        align-items: flex-start;
    }

    .wmf-hero-content {
        max-width: 100%;
    }

    .wmf-hero h1 {
        font-size: 26px;
        max-width: 300px;
    }

    .wmf-hero p {
        max-width: 300px;
    }

    .wmf-space-art {
        top: 55%;
        right: -70px;
        opacity: .25;
        transform: translateY(-50%) scale(.85);
    }

    .wmf-form-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .wmf-form-card {
        padding: 20px;
        border-radius: 20px;
    }

    .wmf-form-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .wmf-field.full {
        grid-column: auto;
    }

    .wmf-form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .wmf-btn-cancel,
    .wmf-btn-save {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .wmf-hero h1 {
        font-size: 23px;
    }

    .wmf-section-header h3 {
        font-size: 15px;
    }

    .wmf-form-card {
        padding: 17px;
    }
}

/* Respect reduced motion settings */
@media (prefers-reduced-motion: reduce) {
    .wmf-form-page *,
    .wmf-form-page *::before,
    .wmf-form-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="wm-form-page">

    <div class="wmf-background-glow"></div>
    <div class="wmf-background-glow-two"></div>

    {{-- GALAXY HERO BANNER --}}
    <section class="wmf-hero">

        <div class="wmf-hero-content">

            <div class="wmf-hero-tag">
                <span>✦</span>
                SIPEKA / WASTE MANAGEMENT
                <span>✧</span>
            </div>

            <h1>
                Tambah Data<br>
                <em>Sampah Masuk</em>
            </h1>

            <p>
                Catat setiap sampah yang masuk dengan mudah dan terstruktur.
                Lengkapi informasi untuk mendukung pengelolaan lingkungan
                yang lebih terorganisir.
            </p>

            <div class="wmf-hero-footer">
                <span>✦</span>
                Smart Waste Management
                <span>✧</span>
                Sustainable Future
            </div>

        </div>

        <div class="wmf-space-art">
            <div class="wmf-orbit"></div>
            <div class="wmf-orbit-two"></div>
            <div class="wmf-planet"></div>
            <div class="wmf-satellite"></div>
            <span class="wmf-star wmf-star-one">✦</span>
            <span class="wmf-star wmf-star-two">✧</span>
            <span class="wmf-star wmf-star-three">✦</span>
        </div>

    </section>

    {{-- FORM HEADING --}}
    <div class="wmf-form-heading">

        <div>
            <h2>Informasi Sampah Baru</h2>
            <p>Isi formulir berikut untuk menambahkan data inventaris sampah ke SIPEKA.</p>
        </div>

        <div class="wmf-form-step">
            <span>✦</span>
            Formulir Data Sampah
        </div>

    </div>

    {{-- ERROR ALERT --}}
    @if($errors->any())
        <div class="wmf-alert">

            <strong>Data belum dapat disimpan.</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="wmf-form-card">

        <div class="wmf-section-header">

            <div class="wmf-section-icon">✧</div>

            <div>
                <h3>Detail Penerimaan Sampah</h3>
                <p>
                    Lengkapi informasi sesuai kondisi sampah yang diterima.
                    Kolom bertanda <span class="wmf-required">*</span> wajib diisi.
                </p>
            </div>

        </div>

        <form method="POST" action="{{ route('admin.waste.store') }}">
            @csrf

            <div class="wmf-form-grid">

                {{-- TANGGAL MASUK --}}
                <div class="wmf-field">

                    <label for="received_date">
                        Tanggal Masuk <span class="wmf-required">*</span>
                    </label>

                    <input
                        id="received_date"
                        type="date"
                        name="received_date"
                        value="{{ old('received_date', now()->format('Y-m-d')) }}"
                        required
                    >

                    @error('received_date')
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- NAMA SAMPAH --}}
                <div class="wmf-field">

                    <label for="waste_name">
                        Nama Sampah <span class="wmf-required">*</span>
                    </label>

                    <input
                        id="waste_name"
                        type="text"
                        name="waste_name"
                        value="{{ old('waste_name') }}"
                        placeholder="Contoh: Sampah botol plastik"
                        required
                    >

                    @error('waste_name')
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- JENIS SAMPAH --}}
                <div class="wmf-field">

                    <label for="waste_type">
                        Jenis Sampah <span class="wmf-required">*</span>
                    </label>

                    <select id="waste_type" name="waste_type" required>
                        <option value="">Pilih jenis sampah</option>
                        <option value="organik" @selected(old('waste_type') == 'organik')>Organik</option>
                        <option value="anorganik" @selected(old('waste_type') == 'anorganik')>Anorganik</option>
                        <option value="residu" @selected(old('waste_type') == 'residu')>Residu</option>
                    </select>

                    @error('waste_type')
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- SUMBER SAMPAH --}}
                <div class="wmf-field">

                    <label for="source">
                        Sumber Sampah <span class="wmf-required">*</span>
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
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- BERAT --}}
                <div class="wmf-field">

                    <label for="weight">
                        Berat Sampah (kg) <span class="wmf-required">*</span>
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

                    <div class="wmf-hint">
                        ✧ Berat sampah dicatat menggunakan kilogram (kg).
                    </div>

                    @error('weight')
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- LOKASI PENYIMPANAN --}}
                <div class="wmf-field">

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
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- STATUS --}}
                <div class="wmf-field">

                    <label for="status">
                        Status Penanganan <span class="wmf-required">*</span>
                    </label>

                    <select id="status" name="status" required>
                        <option value="menunggu" @selected(old('status', 'menunggu') == 'menunggu')>Menunggu</option>
                        <option value="diproses" @selected(old('status') == 'diproses')>Diproses</option>
                        <option value="selesai" @selected(old('status') == 'selesai')>Selesai</option>
                    </select>

                    @error('status')
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- KETERANGAN --}}
                <div class="wmf-field full">

                    <label for="description">
                        Keterangan Tambahan
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan catatan tambahan jika diperlukan..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="wmf-error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            <hr class="wmf-divider">

            {{-- ACTIONS --}}
            <div class="wmf-form-actions">

                <a href="{{ route('admin.waste.index') }}" class="wmf-btn-cancel">
                    Kembali
                </a>

                <button type="submit" class="wmf-btn-save">
                    <span>✦</span>
                    Simpan Data Sampah
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
