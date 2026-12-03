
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
    max-width: 1050px;
    margin: 0 auto;
    color: #19152F;
}

.transport-edit .form-heading {
    margin-bottom: 22px;
}

.transport-edit .form-heading h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 25px;
    margin-bottom: 7px;
}

.transport-edit .form-heading p {
    font-size: 12px;
    color: #9691AA;
}

.transport-edit .form-card {
    background: white;
    border: 1px solid #EAE6F4;
    border-radius: 20px;
    padding: 28px;
    margin-bottom: 20px;
    box-shadow: 0 8px 30px rgba(48,34,91,.045);
}

.transport-edit .section-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    margin-bottom: 6px;
}

.transport-edit .section-desc {
    font-size: 11px;
    color: #9691AA;
    margin-bottom: 24px;
}

.transport-edit .code-label {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 8px;
    background: #F0EBFF;
    color: #7657F6;
    font-size: 11px;
    font-weight: 700;
    margin-top: 8px;
}

.transport-edit .form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.transport-edit .form-field {
    min-width: 0;
}

.transport-edit .form-field.full {
    grid-column: 1 / -1;
}

.transport-edit .form-field label {
    display: block;
    color: #514B68;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
}

.transport-edit .form-field input,
.transport-edit .form-field select,
.transport-edit .form-field textarea {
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

.transport-edit .form-field input:focus,
.transport-edit .form-field select:focus,
.transport-edit .form-field textarea:focus {
    border-color: #7657F6;
    background: white;
    box-shadow: 0 0 0 3px rgba(118,87,246,.08);
}

.transport-edit .form-field textarea {
    resize: vertical;
    min-height: 110px;
}

.transport-edit .required {
    color: #E36B85;
}

.transport-edit .form-hint {
    font-size: 10px;
    color: #9691AA;
    margin-top: 7px;
}

.transport-edit .form-error {
    margin-top: 7px;
    font-size: 11px;
    color: #D94D6C;
}

.transport-edit .form-divider {
    border: none;
    border-top: 1px solid #F0EDF6;
    margin: 25px 0;
}

.transport-edit .form-alert {
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 11px;
    background: #FFF0F3;
    border: 1px solid #F5C6D0;
    color: #C44D69;
    font-size: 12px;
}

.transport-edit .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
}

.transport-edit .btn-cancel,
.transport-edit .btn-save {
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

.transport-edit .btn-cancel {
    background: white;
    border: 1px solid #EAE6F4;
    color: #777087;
}

.transport-edit .btn-save {
    border: none;
    color: white;
    background: linear-gradient(135deg, #7657F6, #A35BEB);
    box-shadow: 0 5px 15px rgba(118,87,246,.2);
}

.transport-edit .btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(118,87,246,.3);
}

@media(max-width: 650px) {
    .transport-edit .form-grid {
        grid-template-columns: 1fr;
    }

    .transport-edit .form-field.full {
        grid-column: auto;
    }

    .transport-edit .form-card {
        padding: 19px;
    }

    .transport-edit .form-actions {
        flex-direction: column-reverse;
    }

    .transport-edit .btn-cancel,
    .transport-edit .btn-save {
        width: 100%;
    }
}
</style>

<div class="transport-edit">

    <div class="form-heading">
        <h1>Edit Jadwal Pengangkutan</h1>
        <p>
            Perbarui informasi perjalanan, armada, dan penugasan
            petugas pengangkutan.
        </p>

        <span class="code-label">
            KODE: {{ $wasteTransport->transport_code }}
        </span>
    </div>

    @if($errors->any())
        <div class="form-alert">
            <strong>Perubahan belum dapat disimpan.</strong>
            <ul style="padding-left:18px; margin-top:7px;">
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

        <div class="form-card">

            <h2 class="section-title">Informasi Perjalanan</h2>
            <p class="section-desc">
                Perbarui informasi utama perjalanan pengangkutan.
                Kolom bertanda <span class="required">*</span> wajib diisi.
            </p>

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
                        Berat sampah dicatat menggunakan kilogram (kg).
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

            <h2 class="section-title">Informasi Armada dan Petugas</h2>
            <p class="section-desc">
                Perbarui kendaraan, pengemudi, dan petugas yang bertanggung jawab.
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
                        Petugas yang dipilih akan menerima tugas pengangkutan pada akunnya.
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

            <div class="form-actions">

                <a
                    href="{{ route('admin.transport.show', $wasteTransport->id) }}"
                    class="btn-cancel"
                >
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    Simpan Perubahan →
                </button>

            </div>

        </div>
    </form>

</div>

@endsection
