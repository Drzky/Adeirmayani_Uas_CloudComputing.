@extends('layouts.app')

@section('title', 'Edit Data Sampah')

@section('content')

<style>
    .galaxy-edit,
    .galaxy-edit * {
        box-sizing: border-box;
    }

    .galaxy-edit {
        --blue: #8ecaff;
        --pink: #ffbce2;
        --lilac: #c9b5ff;
        --peach: #ffd5c2;
        --text: #53658d;
        --muted: #8998b7;

        position: relative;
        isolation: isolate;
        min-height: 100vh;
        padding: 38px 28px 55px;
        overflow: hidden;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        background:
            radial-gradient(ellipse at 8% 8%, rgba(173, 220, 255, .85), transparent 32%),
            radial-gradient(ellipse at 92% 15%, rgba(255, 196, 230, .8), transparent 32%),
            radial-gradient(ellipse at 80% 90%, rgba(211, 190, 255, .75), transparent 35%),
            radial-gradient(ellipse at 15% 90%, rgba(255, 222, 204, .65), transparent 28%),
            linear-gradient(135deg, #f8fcff 0%, #fff7fc 48%, #f7f4ff 100%);
    }

    /* Soft galaxy glow */
    .galaxy-edit::before,
    .galaxy-edit::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(2px);
    }

    .galaxy-edit::before {
        width: 280px;
        height: 280px;
        top: 120px;
        left: -100px;
        background: radial-gradient(circle, rgba(160, 214, 255, .5), transparent 70%);
        animation: galaxyFloat 12s ease-in-out infinite alternate;
    }

    .galaxy-edit::after {
        width: 320px;
        height: 320px;
        right: -100px;
        bottom: 50px;
        background: radial-gradient(circle, rgba(255, 186, 224, .45), transparent 70%);
        animation: galaxyFloat 15s ease-in-out infinite alternate-reverse;
    }

    .galaxy-container {
        width: 100%;
        max-width: 1080px;
        margin: 0 auto;
        animation: galaxyEnter .65s ease both;
    }

    /* Header */
    .galaxy-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 30px;
    }

    .galaxy-heading {
        max-width: 700px;
    }

    .galaxy-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        margin-bottom: 15px;
        border: 1px solid rgba(174, 202, 255, .55);
        border-radius: 50px;
        background: rgba(255, 255, 255, .68);
        color: #7b91c0;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        box-shadow: 0 5px 18px rgba(167, 193, 255, .13);
    }

    .galaxy-eyebrow span {
        color: #a99aff;
        font-size: 16px;
        animation: starTwinkle 2.4s ease-in-out infinite;
    }

    .galaxy-header h1 {
        margin: 0 0 10px;
        color: #52658f;
        font-size: clamp(25px, 4vw, 36px);
        font-weight: 800;
        letter-spacing: -.8px;
        line-height: 1.25;
    }

    .galaxy-header h1 .title-glow {
        color: #8b9df0;
        text-shadow: 0 3px 18px rgba(171, 173, 255, .22);
    }

    .galaxy-header p {
        margin: 0;
        color: #8796b5;
        font-size: 14px;
        line-height: 1.7;
    }

    .galaxy-header-decoration {
        flex-shrink: 0;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 105px;
        height: 105px;
        border: 1px solid rgba(255, 255, 255, .9);
        border-radius: 30px;
        background: linear-gradient(145deg, rgba(255,255,255,.85), rgba(226,238,255,.65));
        box-shadow:
            0 15px 35px rgba(153, 181, 239, .2),
            inset 0 1px 0 rgba(255,255,255,.9);
        transform: rotate(5deg);
    }

    .galaxy-header-decoration .big-star {
        font-size: 45px;
        color: #a9a6ff;
        text-shadow: 0 0 20px rgba(176, 167, 255, .8);
        animation: starTwinkle 3s ease-in-out infinite;
    }

    .galaxy-header-decoration .small-star {
        position: absolute;
        color: #ffaddc;
        font-size: 19px;
    }

    .galaxy-header-decoration .small-star.one {
        top: 15px;
        right: 15px;
    }

    .galaxy-header-decoration .small-star.two {
        bottom: 15px;
        left: 15px;
        color: #8ecaff;
    }

    /* Main glass card */
    .galaxy-card {
        position: relative;
        overflow: hidden;
        padding: 35px;
        border: 1px solid rgba(255, 255, 255, .95);
        border-radius: 30px;
        background: rgba(255, 255, 255, .78);
        box-shadow:
            0 22px 65px rgba(145, 167, 222, .18),
            0 4px 18px rgba(205, 177, 224, .08),
            inset 0 1px 0 rgba(255, 255, 255, .95);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .galaxy-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #9ed8ff, #d0baff, #ffbde2, #ffd6bd);
    }

    .galaxy-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 23px;
        border-bottom: 1px solid #edf0fb;
    }

    .galaxy-card-heading {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .galaxy-icon-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 17px;
        background: linear-gradient(145deg, #d8efff, #e9ddff 60%, #ffe0f2);
        color: #8296df;
        font-size: 25px;
        box-shadow: 0 8px 18px rgba(177, 190, 245, .2);
    }

    .galaxy-card-top h3 {
        margin: 0 0 5px;
        color: #53658d;
        font-size: 19px;
        font-weight: 750;
    }

    .galaxy-card-top p {
        margin: 0;
        color: #99a5bf;
        font-size: 12px;
    }

    .galaxy-card-badge {
        flex-shrink: 0;
        padding: 8px 13px;
        border: 1px solid #e5e8ff;
        border-radius: 50px;
        background: linear-gradient(135deg, #f1f5ff, #fff1fa);
        color: #8a91c5;
        font-size: 11px;
        font-weight: 700;
    }

    /* Form */
    .galaxy-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        color: #68799e;
        font-size: 12px;
        font-weight: 700;
    }

    .form-group label .label-star {
        color: #b5a9ff;
        font-size: 13px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        min-width: 0;
        padding: 14px 16px;
        border: 1px solid #e1e8f8;
        border-radius: 15px;
        outline: none;
        background: linear-gradient(145deg, #fcfdff, #faf9ff);
        color: #53658d;
        font-family: inherit;
        font-size: 13px;
        transition:
            border-color .2s ease,
            box-shadow .2s ease,
            background .2s ease,
            transform .2s ease;
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #b1bbd0;
    }

    .form-group input:hover,
    .form-group select:hover,
    .form-group textarea:hover {
        border-color: #cbd9ff;
        background: #fff;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #a7baff;
        background: #fff;
        box-shadow:
            0 0 0 4px rgba(173, 194, 255, .16),
            0 5px 15px rgba(177, 188, 244, .08);
    }

    .form-group input[readonly] {
        border-style: dashed;
        background: linear-gradient(135deg, #f1f5ff, #fdf4ff);
        color: #8b9bc2;
        font-weight: 700;
        letter-spacing: .4px;
        cursor: default;
    }

    .form-group select {
        appearance: none;
        -webkit-appearance: none;
        padding-right: 40px;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2394A4C6' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
    }

    .form-group textarea {
        min-height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .field-error {
        display: block;
        margin-top: 7px;
        color: #dc77a4;
        font-size: 11px;
        line-height: 1.5;
    }

    .alert-error {
        margin-bottom: 25px;
        padding: 17px 20px;
        border: 1px solid #ffd8e9;
        border-radius: 17px;
        background: linear-gradient(135deg, #fff1f7, #fff8fc);
        color: #c66c99;
        font-size: 13px;
        box-shadow: 0 8px 20px rgba(255, 185, 221, .1);
    }

    .alert-error strong {
        display: block;
        margin-bottom: 8px;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 20px;
    }

    /* Buttons */
    .galaxy-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 35px;
        padding-top: 25px;
        border-top: 1px solid #edf0fb;
    }

    .galaxy-action-note {
        color: #a0abc2;
        font-size: 11px;
    }

    .galaxy-action-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn-galaxy {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 47px;
        padding: 12px 23px;
        border: 1px solid transparent;
        border-radius: 15px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition:
            transform .2s ease,
            box-shadow .2s ease,
            background .2s ease;
    }

    .btn-cancel {
        border-color: #e6eafa;
        background: linear-gradient(135deg, #fff, #f6f8ff);
        color: #7e8eae;
    }

    .btn-cancel:hover {
        transform: translateY(-2px);
        background: #fff;
        box-shadow: 0 8px 20px rgba(162, 177, 220, .16);
    }

    .btn-save {
        position: relative;
        overflow: hidden;
        border-color: rgba(255, 255, 255, .8);
        background: linear-gradient(110deg, #9bd8ff, #b9c8ff 48%, #d5baff 75%, #ffbde2);
        color: #475985;
        box-shadow:
            0 8px 20px rgba(163, 185, 255, .25),
            inset 0 1px 0 rgba(255, 255, 255, .7);
    }

    .btn-save::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 70%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,.45), transparent);
        transform: skewX(-20deg);
        transition: left .5s ease;
    }

    .btn-save:hover::before {
        left: 140%;
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow:
            0 12px 27px rgba(163, 185, 255, .34),
            0 0 20px rgba(210, 187, 255, .2);
    }

    .btn-save:active,
    .btn-cancel:active {
        transform: translateY(0) scale(.98);
    }

    .galaxy-footer {
        margin-top: 22px;
        text-align: center;
        color: #a1acc5;
        font-size: 11px;
    }

    .galaxy-footer span {
        color: #b7aaff;
    }

    /* Lightweight animations */
    @keyframes galaxyEnter {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes galaxyFloat {
        from {
            transform: translate3d(0, 0, 0) scale(1);
        }
        to {
            transform: translate3d(15px, -18px, 0) scale(1.08);
        }
    }

    @keyframes starTwinkle {
        0%, 100% {
            opacity: .75;
            transform: scale(1);
        }
        50% {
            opacity: 1;
            transform: scale(1.12);
        }
    }

    /* Tablet */
    @media (max-width: 850px) {
        .galaxy-edit {
            padding: 28px 20px 40px;
        }

        .galaxy-card {
            padding: 27px;
        }

        .galaxy-header-decoration {
            width: 85px;
            height: 85px;
        }

        .galaxy-header-decoration .big-star {
            font-size: 37px;
        }
    }

    /* Mobile */
    @media (max-width: 600px) {
        .galaxy-edit {
            padding: 23px 14px 35px;
        }

        .galaxy-header {
            gap: 12px;
            margin-bottom: 22px;
        }

        .galaxy-header h1 {
            font-size: 25px;
        }

        .galaxy-header p {
            font-size: 12px;
        }

        .galaxy-eyebrow {
            font-size: 9px;
            padding: 6px 11px;
        }

        .galaxy-header-decoration {
            width: 62px;
            height: 62px;
            border-radius: 20px;
        }

        .galaxy-header-decoration .big-star {
            font-size: 28px;
        }

        .galaxy-header-decoration .small-star {
            font-size: 12px;
        }

        .galaxy-card {
            padding: 22px 18px;
            border-radius: 24px;
        }

        .galaxy-card-top {
            align-items: flex-start;
            margin-bottom: 25px;
            padding-bottom: 20px;
        }

        .galaxy-card-heading {
            gap: 11px;
        }

        .galaxy-icon-box {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            font-size: 21px;
        }

        .galaxy-card-top h3 {
            font-size: 16px;
        }

        .galaxy-card-top p {
            font-size: 10px;
            line-height: 1.5;
        }

        .galaxy-card-badge {
            display: none;
        }

        .galaxy-form {
            grid-template-columns: 1fr;
            gap: 21px;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 13px 14px;
            font-size: 13px;
        }

        .galaxy-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 17px;
            margin-top: 27px;
        }

        .galaxy-action-note {
            text-align: center;
        }

        .galaxy-action-buttons {
            flex-direction: column-reverse;
            width: 100%;
        }

        .btn-galaxy {
            width: 100%;
        }

        .galaxy-footer {
            font-size: 10px;
        }
    }

    /* Respect users who prefer less motion */
    @media (prefers-reduced-motion: reduce) {
        .galaxy-edit *,
        .galaxy-edit *::before,
        .galaxy-edit *::after {
            animation: none !important;
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }
</style>

<div class="galaxy-edit">
    <div class="galaxy-container">

        <header class="galaxy-header">
            <div class="galaxy-heading">
                <div class="galaxy-eyebrow">
                    <span>✦</span>
                    SIPEKA • GALAXY SPACE
                </div>

                <h1>
                    Edit <span class="title-glow">Data Sampah</span> ✧
                </h1>

                <p>
                    Perbarui informasi data sampah dengan mudah dan tetap terorganisir.
                </p>
            </div>

            <div class="galaxy-header-decoration" aria-hidden="true">
                <span class="big-star">✦</span>
                <span class="small-star one">✧</span>
                <span class="small-star two">✦</span>
            </div>
        </header>

        <section class="galaxy-card">

            <div class="galaxy-card-top">
                <div class="galaxy-card-heading">
                    <div class="galaxy-icon-box">✧</div>

                    <div>
                        <h3>Informasi Data Sampah</h3>
                        <p>Pastikan informasi yang diperbarui sudah benar.</p>
                    </div>
                </div>

                <div class="galaxy-card-badge">
                    ✦ EDIT RECORD
                </div>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>✧ Periksa kembali data yang kamu masukkan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('admin.waste.update', $wasteRecord->id) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="galaxy-form">

                    <div class="form-group">
                        <label>Kode Sampah <span class="label-star">✦</span></label>
                        <input
                            type="text"
                            value="{{ $wasteRecord->waste_code }}"
                            readonly
                        >
                    </div>

                    <div class="form-group">
                        <label>Tanggal Penerimaan <span class="label-star">✦</span></label>
                        <input
                            type="date"
                            name="received_date"
                            value="{{ old('received_date', $wasteRecord->received_date ? \Carbon\Carbon::parse($wasteRecord->received_date)->format('Y-m-d') : '') }}"
                            required
                        >
                        @error('received_date')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama Sampah <span class="label-star">✦</span></label>
                        <input
                            type="text"
                            name="waste_name"
                            placeholder="Masukkan nama sampah"
                            value="{{ old('waste_name', $wasteRecord->waste_name) }}"
                            required
                        >
                        @error('waste_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis Sampah <span class="label-star">✦</span></label>
                        <select name="waste_type" required>
                            <option value="organik" {{ old('waste_type', $wasteRecord->waste_type) == 'organik' ? 'selected' : '' }}>
                                Organik
                            </option>
                            <option value="anorganik" {{ old('waste_type', $wasteRecord->waste_type) == 'anorganik' ? 'selected' : '' }}>
                                Anorganik
                            </option>
                            <option value="residu" {{ old('waste_type', $wasteRecord->waste_type) == 'residu' ? 'selected' : '' }}>
                                Residu
                            </option>
                        </select>
                        @error('waste_type')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sumber Sampah <span class="label-star">✦</span></label>
                        <input
                            type="text"
                            name="source"
                            placeholder="Contoh: Rumah tangga"
                            value="{{ old('source', $wasteRecord->source) }}"
                            required
                        >
                        @error('source')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Berat Sampah <span class="label-star">✦</span></label>
                        <input
                            type="number"
                            name="weight"
                            step="0.01"
                            min="0.01"
                            placeholder="Masukkan berat sampah"
                            value="{{ old('weight', $wasteRecord->weight) }}"
                            required
                        >
                        @error('weight')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Satuan Berat <span class="label-star">✦</span></label>
                        <select name="unit" required>
                            <option value="kg" {{ old('unit', $wasteRecord->unit) == 'kg' ? 'selected' : '' }}>
                                Kilogram (kg)
                            </option>
                            <option value="ton" {{ old('unit', $wasteRecord->unit) == 'ton' ? 'selected' : '' }}>
                                Ton
                            </option>
                        </select>
                        @error('unit')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Lokasi Penyimpanan</label>
                        <input
                            type="text"
                            name="storage_location"
                            placeholder="Masukkan lokasi penyimpanan"
                            value="{{ old('storage_location', $wasteRecord->storage_location) }}"
                        >
                        @error('storage_location')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Status Sampah <span class="label-star">✦</span></label>
                        <select name="status" required>
                            <option value="menunggu" {{ old('status', $wasteRecord->status) == 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>
                            <option value="diproses" {{ old('status', $wasteRecord->status) == 'diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>
                            <option value="selesai" {{ old('status', $wasteRecord->status) == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Keterangan</label>
                        <textarea
                            name="description"
                            placeholder="Tambahkan keterangan jika diperlukan..."
                        >{{ old('description', $wasteRecord->description) }}</textarea>
                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="galaxy-actions">
                    <div class="galaxy-action-note">
                        <span>✦</span> Pastikan semua data sudah sesuai sebelum disimpan.
                    </div>

                    <div class="galaxy-action-buttons">
                        <a
                            href="{{ route('admin.waste.index') }}"
                            class="btn-galaxy btn-cancel"
                        >
                            Kembali
                        </a>

                        <button type="submit" class="btn-galaxy btn-save">
                            <span>✦</span> Simpan Perubahan
                        </button>
                    </div>
                </div>

            </form>
        </section>

        <div class="galaxy-footer">
            Made with <span>✦</span> SIPEKA Galaxy Dreamland
        </div>

    </div>
</div>

@endsection