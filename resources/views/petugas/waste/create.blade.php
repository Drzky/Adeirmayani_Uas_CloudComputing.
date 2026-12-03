
@extends('layouts.app')

@section('title', 'Pencatatan Sampah')
@section('page-title', 'Pencatatan Sampah')

@section('content')

<style>
    .petugas-entry {
        max-width: 1100px;
        margin: 0 auto;
        color: #19152F;
    }

    .entry-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 22px;
        background: linear-gradient(120deg, #19152F, #393064);
        color: white;
        margin-bottom: 23px;
    }

    .entry-hero::after {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(185,165,255,.2);
        border-radius: 50%;
        right: 35px;
        top: -85px;
        box-shadow: 0 0 0 25px rgba(185,165,255,.04),
                    0 0 0 50px rgba(185,165,255,.03);
    }

    .entry-hero small {
        color: #36DCC0;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .entry-hero h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 25px;
        font-weight: 700;
        margin: 10px 0 7px;
        position: relative;
        z-index: 1;
    }

    .entry-hero p {
        color: #D0CBE4;
        font-size: 12px;
        margin: 0;
        max-width: 520px;
        line-height: 1.7;
        position: relative;
        z-index: 1;
    }

    .entry-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 270px;
        gap: 20px;
        align-items: start;
    }

    .entry-form-card,
    .entry-guide {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(48,34,91,.035);
    }

    .entry-form-card {
        padding: 25px;
    }

    .entry-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 23px;
    }

    .entry-icon {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F0ECFF;
        color: #7657F6;
        font-size: 20px;
    }

    .entry-card-heading h2 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .entry-card-heading p {
        color: #9691AA;
        font-size: 11px;
        margin: 0;
    }

    .entry-section-label {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 25px 0 16px;
        color: #7657F6;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .entry-section-label::after {
        content: '';
        height: 1px;
        background: #EEEAF6;
        flex: 1;
    }

    .entry-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .entry-field {
        min-width: 0;
    }

    .entry-field.full {
        grid-column: 1 / -1;
    }

    .entry-field label {
        display: block;
        color: #514B68;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .entry-field label span {
        color: #E36B85;
    }

    .entry-field input,
    .entry-field select,
    .entry-field textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #EAE6F4;
        border-radius: 10px;
        background: #FBFAFE;
        color: #28243F;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        outline: none;
        transition: .2s;
    }

    .entry-field input:focus,
    .entry-field select:focus,
    .entry-field textarea:focus {
        border-color: #7657F6;
        background: white;
        box-shadow: 0 0 0 3px rgba(118,87,246,.08);
    }

    .entry-field textarea {
        min-height: 100px;
        resize: vertical;
    }

    .entry-field input::placeholder,
    .entry-field textarea::placeholder {
        color: #B2AEC1;
    }

    .entry-hint {
        margin-top: 6px;
        color: #9691AA;
        font-size: 10px;
    }

    .entry-error {
        margin-top: 6px;
        color: #D94D6C;
        font-size: 10px;
    }

    .entry-alert {
        padding: 14px 16px;
        margin-bottom: 18px;
        border-radius: 11px;
        background: #FFF0F3;
        border: 1px solid #F5C6D0;
        color: #C44D69;
        font-size: 12px;
    }

    .entry-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #F0EDF6;
    }

    .entry-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 19px;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .entry-btn-cancel {
        background: white;
        border: 1px solid #EAE6F4;
        color: #777087;
    }

    .entry-btn-save {
        border: none;
        color: white;
        background: linear-gradient(135deg, #7657F6, #9A65EB);
        box-shadow: 0 5px 14px rgba(118,87,246,.2);
    }

    .entry-btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(118,87,246,.27);
    }

    .entry-guide {
        padding: 21px;
    }

    .guide-heading {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .guide-item {
        display: flex;
        gap: 11px;
        padding: 13px 0;
        border-bottom: 1px solid #F0EDF6;
    }

    .guide-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .guide-number {
        flex-shrink: 0;
        width: 27px;
        height: 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #F0ECFF;
        color: #7657F6;
        font-size: 11px;
        font-weight: 800;
    }

    .guide-item strong {
        display: block;
        font-size: 11px;
        color: #39334F;
        margin-bottom: 4px;
    }

    .guide-item p {
        color: #9691AA;
        font-size: 10px;
        line-height: 1.6;
        margin: 0;
    }

    .guide-note {
        background: #E9FBF7;
        border: 1px solid #C8F2E9;
        border-radius: 12px;
        padding: 13px;
        margin-top: 20px;
        color: #267D6D;
        font-size: 10px;
        line-height: 1.7;
    }

    @media(max-width: 850px) {
        .entry-layout {
            grid-template-columns: 1fr;
        }

        .entry-guide {
            order: -1;
        }
    }

    @media(max-width: 600px) {
        .entry-hero {
            padding: 23px 20px;
        }

        .entry-form-card {
            padding: 19px;
        }

        .entry-grid {
            grid-template-columns: 1fr;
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
</style>

<div class="petugas-entry">

    <div class="entry-hero">
        <small>SIPEKA / Petugas Lapangan</small>
        <h1>Pencatatan Sampah Masuk</h1>
        <p>
            Catat setiap sampah yang diterima dengan informasi yang
            lengkap dan akurat untuk mendukung pengelolaan operasional.
        </p>
    </div>

    @if($errors->any())
        <div class="entry-alert">
            <strong>Data belum dapat disimpan.</strong>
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
                            <option value="organik" @selected(old('waste_type') == 'organik')>Organik</option>
                            <option value="anorganik" @selected(old('waste_type') == 'anorganik')>Anorganik</option>
                            <option value="residu" @selected(old('waste_type') == 'residu')>Residu</option>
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
                            <option value="menunggu" @selected(old('status', 'menunggu') == 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(old('status') == 'diproses')>Diproses</option>
                            <option value="selesai" @selected(old('status') == 'selesai')>Selesai</option>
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
                    <a href="{{ route('petugas.waste.index') }}"
                       class="entry-btn entry-btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="entry-btn entry-btn-save">
                        Simpan Pencatatan
                    </button>
                </div>

            </form>
        </div>

        <aside class="entry-guide">

            <div class="guide-heading">Panduan Pencatatan</div>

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
                <strong>Informasi Sistem</strong><br>
                Kode sampah dibuat otomatis oleh sistem. Nama petugas
                juga dicatat berdasarkan akun yang sedang digunakan.
            </div>

        </aside>

    </div>

</div>

@endsection
