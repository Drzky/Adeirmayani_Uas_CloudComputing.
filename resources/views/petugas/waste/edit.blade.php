
@extends('layouts.app')

@section('title', 'Perbarui Catatan Sampah')
@section('page-title', 'Perbarui Catatan Sampah')

@section('content')

<style>
    .petugas-edit {
        max-width: 1050px;
        margin: 0 auto;
        color: #19152F;
    }

    .pe-hero {
        padding: 25px 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #19152F, #393064);
        color: white;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .pe-hero::after {
        content: '';
        position: absolute;
        width: 170px;
        height: 170px;
        border: 1px solid rgba(185,165,255,.2);
        border-radius: 50%;
        right: 30px;
        top: -85px;
        box-shadow: 0 0 0 25px rgba(185,165,255,.04),
                    0 0 0 50px rgba(185,165,255,.03);
    }

    .pe-hero small {
        color: #36DCC0;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .pe-hero h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 24px;
        margin: 9px 0 6px;
        position: relative;
        z-index: 1;
    }

    .pe-hero p {
        color: #D0CBE4;
        font-size: 11px;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .pe-code {
        display: inline-block;
        margin-top: 15px;
        padding: 8px 13px;
        border-radius: 9px;
        background: rgba(185,165,255,.15);
        border: 1px solid rgba(185,165,255,.25);
        color: #D8CCFF;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .pe-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 265px;
        gap: 19px;
        align-items: start;
    }

    .pe-form-card,
    .pe-side-card {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(48,34,91,.035);
    }

    .pe-form-card {
        padding: 25px;
    }

    .pe-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 22px;
    }

    .pe-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F0ECFF;
        color: #7657F6;
        font-size: 18px;
    }

    .pe-heading h2 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 15px;
        margin: 0 0 4px;
    }

    .pe-heading p {
        color: #9691AA;
        font-size: 10px;
        margin: 0;
    }

    .pe-section {
        color: #7657F6;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 24px 0 15px;
    }

    .pe-section::after {
        content: '';
        height: 1px;
        background: #EEEAF6;
        flex: 1;
    }

    .pe-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .pe-field {
        min-width: 0;
    }

    .pe-field.full {
        grid-column: 1 / -1;
    }

    .pe-field label {
        display: block;
        color: #514B68;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .pe-field label span {
        color: #E36B85;
    }

    .pe-field input,
    .pe-field select,
    .pe-field textarea {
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

    .pe-field input:focus,
    .pe-field select:focus,
    .pe-field textarea:focus {
        border-color: #7657F6;
        background: white;
        box-shadow: 0 0 0 3px rgba(118,87,246,.08);
    }

    .pe-field textarea {
        min-height: 105px;
        resize: vertical;
    }

    .pe-field input::placeholder,
    .pe-field textarea::placeholder {
        color: #B2AEC1;
    }

    .pe-hint {
        margin-top: 6px;
        color: #9691AA;
        font-size: 10px;
    }

    .pe-required {
        color: #E36B85;
    }

    .pe-error {
        margin-top: 6px;
        color: #D94D6C;
        font-size: 10px;
    }

    .pe-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 11px;
        background: #FFF0F3;
        border: 1px solid #F5C6D0;
        color: #C44D69;
        font-size: 11px;
    }

    .pe-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #F0EDF6;
    }

    .pe-btn {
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

    .pe-btn:hover {
        transform: translateY(-2px);
    }

    .pe-btn-cancel {
        background: white;
        border: 1px solid #EAE6F4;
        color: #777087;
    }

    .pe-btn-save {
        background: linear-gradient(135deg, #7657F6, #A35BEB);
        border: none;
        color: white;
        box-shadow: 0 5px 15px rgba(118,87,246,.2);
    }

    .pe-side-card {
        padding: 21px;
    }

    .pe-side-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .pe-side-item {
        display: flex;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #F0EDF6;
    }

    .pe-side-item:last-child {
        border-bottom: none;
    }

    .pe-side-number {
        flex-shrink: 0;
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: #F0ECFF;
        color: #7657F6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 800;
    }

    .pe-side-item strong {
        display: block;
        color: #39334F;
        font-size: 10px;
        margin-bottom: 4px;
    }

    .pe-side-item p {
        color: #9691AA;
        font-size: 10px;
        line-height: 1.6;
        margin: 0;
    }

    .pe-note {
        padding: 13px;
        border-radius: 11px;
        background: #E9FBF7;
        border: 1px solid #C8F2E9;
        color: #267D6D;
        font-size: 10px;
        line-height: 1.7;
        margin-top: 18px;
    }

    @media(max-width: 850px) {
        .pe-layout {
            grid-template-columns: 1fr;
        }

        .pe-side-card {
            order: -1;
        }
    }

    @media(max-width: 600px) {
        .pe-hero {
            padding: 22px 19px;
        }

        .pe-form-card {
            padding: 19px;
        }

        .pe-grid {
            grid-template-columns: 1fr;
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
</style>

<div class="petugas-edit">

    <div class="pe-hero">
        <small>SIPEKA / Pembaruan Data</small>
        <h1>Perbarui Catatan Sampah</h1>
        <p>
            Sesuaikan informasi pencatatan dengan kondisi terbaru
            agar data operasional tetap akurat.
        </p>

        <div class="pe-code">
            {{ $wasteRecord->waste_code }}
        </div>
    </div>

    @if($errors->any())
        <div class="pe-alert">
            <strong>Perubahan belum dapat disimpan.</strong>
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
                            <option value="organik" @selected(old('waste_type', $wasteRecord->waste_type) == 'organik')>Organik</option>
                            <option value="anorganik" @selected(old('waste_type', $wasteRecord->waste_type) == 'anorganik')>Anorganik</option>
                            <option value="residu" @selected(old('waste_type', $wasteRecord->waste_type) == 'residu')>Residu</option>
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
                            <option value="kg" @selected(old('unit', $wasteRecord->unit) == 'kg')>Kilogram (kg)</option>
                            <option value="ton" @selected(old('unit', $wasteRecord->unit) == 'ton')>Ton</option>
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
                            <option value="menunggu" @selected(old('status', $wasteRecord->status) == 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(old('status', $wasteRecord->status) == 'diproses')>Diproses</option>
                            <option value="selesai" @selected(old('status', $wasteRecord->status) == 'selesai')>Selesai</option>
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
                        Batal
                    </a>

                    <button type="submit" class="pe-btn pe-btn-save">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

        <aside class="pe-side-card">

            <div class="pe-side-title">Perhatikan Sebelum Menyimpan</div>

            <div class="pe-side-item">
                <div class="pe-side-number">01</div>
                <div>
                    <strong>Periksa Identitas</strong>
                    <p>Pastikan nama dan kategori sampah sesuai kondisi aktual.</p>
                </div>
            </div>

            <div class="pe-side-item">
                <div class="pe-side-number">02</div>
                <div>
                    <strong>Pastikan Berat</strong>
                    <p>Gunakan hasil penimbangan terbaru dan satuan yang tepat.</p>
                </div>
            </div>

            <div class="pe-side-item">
                <div class="pe-side-number">03</div>
                <div>
                    <strong>Perbarui Status</strong>
                    <p>Sesuaikan status dengan proses penanganan sampah.</p>
                </div>
            </div>

            <div class="pe-side-item">
                <div class="pe-side-number">04</div>
                <div>
                    <strong>Lengkapi Keterangan</strong>
                    <p>Tambahkan catatan jika ada informasi yang perlu diketahui.</p>
                </div>
            </div>

            <div class="pe-note">
                <strong>Catatan Sistem</strong><br>
                Kode data sampah tidak dapat diubah. Waktu pembaruan
                akan tercatat otomatis setelah perubahan berhasil disimpan.
            </div>

        </aside>

    </div>

</div>

@endsection
