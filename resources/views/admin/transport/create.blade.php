
@extends('layouts.app')

@section('title', 'Tambah Jadwal Pengangkutan')
@section('page-title', 'Tambah Jadwal Pengangkutan')

@section('content')

@php
    $officers = \App\Models\User::where('role', 'petugas')
        ->orderBy('name')
        ->get();
@endphp

<style>
.transport-create {
    max-width: 1050px;
    margin: 0 auto;
    color: #19152F;
}

.transport-create .form-heading {
    margin-bottom: 22px;
}

.transport-create .form-heading h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 25px;
    margin-bottom: 7px;
}

.transport-create .form-heading p {
    font-size: 12px;
    color: #9691AA;
}

.transport-create .form-card {
    background: white;
    border: 1px solid #EAE6F4;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 8px 30px rgba(48,34,91,.045);
}

.transport-create .section-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    margin-bottom: 6px;
}

.transport-create .section-desc {
    font-size: 11px;
    color: #9691AA;
    margin-bottom: 24px;
}

.transport-create .form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.transport-create .form-field {
    min-width: 0;
}

.transport-create .form-field.full {
    grid-column: 1 / -1;
}

.transport-create .form-field label {
    display: block;
    color: #514B68;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
}

.transport-create .form-field input,
.transport-create .form-field select,
.transport-create .form-field textarea {
    width: 100%;
    box-sizing: border-box;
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

.transport-create .form-field input:focus,
.transport-create .form-field select:focus,
.transport-create .form-field textarea:focus {
    border-color: #7657F6;
    background: white;
    box-shadow: 0 0 0 3px rgba(118,87,246,.08);
}

.transport-create .form-field textarea {
    resize: vertical;
    min-height: 110px;
}

.transport-create .required {
    color: #E36B85;
}

.transport-create .form-hint {
    font-size: 10px;
    color: #9691AA;
    margin-top: 7px;
}

.transport-create .form-error {
    margin-top: 7px;
    font-size: 11px;
    color: #D94D6C;
}

.transport-create .form-alert {
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 11px;
    background: #FFF0F3;
    border: 1px solid #F5C6D0;
    color: #C44D69;
    font-size: 12px;
}

.transport-create .form-divider {
    border: none;
    border-top: 1px solid #F0EDF6;
    margin: 25px 0;
}

.transport-create .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
}

.transport-create .btn-cancel,
.transport-create .btn-save {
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

.transport-create .btn-cancel {
    background: white;
    border: 1px solid #EAE6F4;
    color: #777087;
}

.transport-create .btn-save {
    border: none;
    color: white;
    background: linear-gradient(135deg, #7657F6, #A35BEB);
    box-shadow: 0 5px 15px rgba(118,87,246,.2);
}

.transport-create .btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(118,87,246,.3);
}

@media(max-width: 650px) {
    .transport-create .form-grid {
        grid-template-columns: 1fr;
    }

    .transport-create .form-field.full {
        grid-column: auto;
    }

    .transport-create .form-card {
        padding: 19px;
    }

    .transport-create .form-actions {
        flex-direction: column-reverse;
    }

    .transport-create .btn-cancel,
    .transport-create .btn-save {
        width: 100%;
    }
}
</style>

<div class="transport-create">

    <div class="form-heading">
        <h1>Tambah Jadwal Pengangkutan</h1>
        <p>
            Buat jadwal perjalanan pengangkutan sampah dan tentukan
            petugas yang bertanggung jawab.
        </p>
    </div>

    @if($errors->any())
        <div class="form-alert">
            <strong>Jadwal belum dapat disimpan.</strong>
            <ul style="padding-left:18px; margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <h2 class="section-title">Informasi Perjalanan</h2>
        <p class="section-desc">
            Lengkapi informasi perjalanan pengangkutan.
            Kolom bertanda <span class="required">*</span> wajib diisi.
        </p>

        <form method="POST" action="{{ route('admin.transport.store') }}">
            @csrf

            <div class="form-grid">

                <div class="form-field">
                    <label for="transport_date">
                        Tanggal Pengangkutan <span class="required">*</span>
                    </label>
                    <input
                        type="date"
                        id="transport_date"
                        name="transport_date"
                        value="{{ old('transport_date', now()->format('Y-m-d')) }}"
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
                        <option value="organik" @selected(old('waste_type') == 'organik')>Organik</option>
                        <option value="anorganik" @selected(old('waste_type') == 'anorganik')>Anorganik</option>
                        <option value="residu" @selected(old('waste_type') == 'residu')>Residu</option>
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
                        value="{{ old('origin') }}"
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
                        value="{{ old('destination') }}"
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
                        value="{{ old('weight') }}"
                        placeholder="Contoh: 150.00"
                        required
                    >
                    <div class="form-hint">Masukkan berat sampah dalam kilogram (kg).</div>
                    @error('weight')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="status">
                        Status Pengangkutan <span class="required">*</span>
                    </label>
                    <select id="status" name="status" required>
                        <option value="dijadwalkan" @selected(old('status', 'dijadwalkan') == 'dijadwalkan')>Dijadwalkan</option>
                        <option value="dalam_perjalanan" @selected(old('status') == 'dalam_perjalanan')>Dalam Perjalanan</option>
                        <option value="selesai" @selected(old('status') == 'selesai')>Selesai</option>
                    </select>
                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            <h2 class="section-title">Informasi Armada dan Petugas</h2>
            <p class="section-desc">
                Tentukan kendaraan, pengemudi, serta petugas lapangan.
            </p>

            <div class="form-grid">

                <div class="form-field">
                    <label for="vehicle_number">
                        Nomor Kendaraan <span class="required">*</span>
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
                        value="{{ old('driver_name') }}"
                        placeholder="Masukkan nama pengemudi"
                        required
                    >
                    @error('driver_name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="officer_id">Petugas Penanggung Jawab</label>
                    <select id="officer_id" name="officer_id">
                        <option value="">Pilih petugas (opsional)</option>
                        @foreach($officers as $officer)
                            <option
                                value="{{ $officer->id }}"
                                @selected(old('officer_id') == $officer->id)
                            >
                                {{ $officer->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-hint">
                        Pilih petugas agar jadwal pengangkutan muncul pada akun Petugas yang ditugaskan.
                    </div>
                    @error('officer_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="description">Keterangan Tambahan</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan catatan atau instruksi pengangkutan jika diperlukan..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            <div class="form-actions">
                <a href="{{ route('admin.transport.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    Simpan Jadwal Pengangkutan →
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
