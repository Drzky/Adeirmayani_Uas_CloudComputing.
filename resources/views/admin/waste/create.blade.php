
@extends('layouts.app')

@section('title', 'Tambah Data Sampah')
@section('page-title', 'Tambah Data Sampah')

@section('content')

<style>
    .form-page {
        max-width: 950px;
        margin: 0 auto;
    }

    .form-heading {
        margin-bottom: 22px;
    }

    .form-heading h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 25px;
        color: #19152F;
        margin-bottom: 7px;
    }

    .form-heading p {
        font-size: 12px;
        color: #9691AA;
    }

    .form-card {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 8px 30px rgba(48,34,91,.045);
    }

    .form-section-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 16px;
        color: #19152F;
        margin-bottom: 6px;
    }

    .form-section-desc {
        font-size: 11px;
        color: #9691AA;
        margin-bottom: 24px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-field {
        min-width: 0;
    }

    .form-field.full {
        grid-column: 1 / -1;
    }

    .form-field label {
        display: block;
        color: #514B68;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-field input,
    .form-field select,
    .form-field textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #EAE6F4;
        border-radius: 10px;
        background: #FBFAFE;
        color: #28243F;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        outline: none;
        transition: .2s;
    }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
        border-color: #7657F6;
        background: white;
        box-shadow: 0 0 0 3px rgba(118,87,246,.08);
    }

    .form-field textarea {
        resize: vertical;
        min-height: 110px;
    }

    .form-hint {
        font-size: 10px;
        color: #9691AA;
        margin-top: 7px;
    }

    .required {
        color: #E36B85;
    }

    .form-error {
        margin-top: 7px;
        font-size: 11px;
        color: #D94D6C;
    }

    .form-alert {
        padding: 13px 16px;
        margin-bottom: 20px;
        border-radius: 11px;
        background: #FFF0F3;
        border: 1px solid #F5C6D0;
        color: #C44D69;
        font-size: 12px;
    }

    .form-divider {
        border: none;
        border-top: 1px solid #F0EDF6;
        margin: 25px 0;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-cancel,
    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        background: white;
        border: 1px solid #EAE6F4;
        color: #777087;
    }

    .btn-cancel:hover {
        background: #F5F3FC;
    }

    .btn-save {
        border: none;
        color: white;
        background: linear-gradient(135deg, #7657F6, #A35BEB);
        box-shadow: 0 5px 15px rgba(118,87,246,.2);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(118,87,246,.3);
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-field.full {
            grid-column: auto;
        }

        .form-card {
            padding: 19px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-save {
            width: 100%;
        }
    }
</style>

<div class="form-page">

    <div class="form-heading">
        <h1>Tambah Data Sampah</h1>
        <p>Masukkan informasi sampah yang diterima oleh PT Sirkula Hijau Nusantara.</p>
    </div>

    @if($errors->any())
        <div class="form-alert">
            <strong>Data belum dapat disimpan.</strong>
            <ul style="padding-left:18px; margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <h2 class="form-section-title">Informasi Sampah Masuk</h2>

        <p class="form-section-desc">
            Lengkapi informasi berikut. Kolom bertanda
            <span class="required">*</span> wajib diisi.
        </p>

        <form method="POST" action="{{ route('admin.waste.store') }}">
            @csrf

            <div class="form-grid">

                <div class="form-field">
                    <label for="received_date">
                        Tanggal Masuk <span class="required">*</span>
                    </label>

                    <input
                        id="received_date"
                        type="date"
                        name="received_date"
                        value="{{ old('received_date', now()->format('Y-m-d')) }}"
                        required
                    >

                    @error('received_date')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="waste_name">
                        Nama Sampah <span class="required">*</span>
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
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="waste_type">
                        Jenis Sampah <span class="required">*</span>
                    </label>

                    <select id="waste_type" name="waste_type" required>
                        <option value="">Pilih jenis sampah</option>
                        <option value="organik" @selected(old('waste_type') == 'organik')>Organik</option>
                        <option value="anorganik" @selected(old('waste_type') == 'anorganik')>Anorganik</option>
                        <option value="residu" @selected(old('waste_type') == 'residu')>Residu</option>
                    </select>

                    @error('waste_type')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="source">
                        Sumber Sampah <span class="required">*</span>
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
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="weight">
                        Berat Sampah (kg) <span class="required">*</span>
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

                    <div class="form-hint">
                        Berat sampah dicatat menggunakan kilogram (kg).
                    </div>

                    @error('weight')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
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
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="status">
                        Status Penanganan <span class="required">*</span>
                    </label>

                    <select id="status" name="status" required>
                        <option value="menunggu" @selected(old('status', 'menunggu') == 'menunggu')>Menunggu</option>
                        <option value="diproses" @selected(old('status') == 'diproses')>Diproses</option>
                        <option value="selesai" @selected(old('status') == 'selesai')>Selesai</option>
                    </select>

                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="description">Keterangan Tambahan</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan catatan tambahan jika diperlukan..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            <div class="form-actions">

                <a href="{{ route('admin.waste.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    Simpan Data Sampah
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
