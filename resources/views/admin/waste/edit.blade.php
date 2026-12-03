
@extends('layouts.app')

@section('content')
@php
    $officers = \App\Models\User::where('role', 'petugas')->orderBy('name')->get();
@endphp

<div class="transport-form-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">SIPEKA / PENGANGKUTAN</span>
            <h1>Tambah Pengangkutan</h1>
            <p>Buat jadwal pengangkutan dan tentukan petugas lapangan yang bertanggung jawab.</p>
        </div>
        <a href="{{ route('admin.transport.index') }}" class="btn-back">← Kembali</a>
    </div>

    <form action="{{ route('admin.transport.store') }}" method="POST">
        @csrf

        <div class="form-layout">
            <section class="form-card">
                <div class="card-heading">
                    <span class="heading-icon">01</span>
                    <div>
                        <h3>Informasi Pengangkutan</h3>
                        <p>Masukkan informasi utama perjalanan.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="transport_date">Tanggal Pengangkutan *</label>
                        <input type="date" id="transport_date" name="transport_date"
                            value="{{ old('transport_date', date('Y-m-d')) }}" required>
                        @error('transport_date') <small class="error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="waste_type">Jenis Sampah *</label>
                        <select id="waste_type" name="waste_type" required>
                            <option value="">Pilih jenis sampah</option>
                            <option value="organik" {{ old('waste_type') == 'organik' ? 'selected' : '' }}>Organik</option>
                            <option value="anorganik" {{ old('waste_type') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                            <option value="residu" {{ old('waste_type') == 'residu' ? 'selected' : '' }}>Residu</option>
                        </select>
                        @error('waste_type') <small class="error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="origin">Lokasi Asal *</label>
                        <input type="text" id="origin" name="origin" value="{{ old('origin') }}"
                            placeholder="Contoh: TPS Desa Sukamaju" required>
                        @error('origin') <small class="error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="destination">Lokasi Tujuan *</label>
                        <input type="text" id="destination" name="destination" value="{{ old('destination') }}"
                            placeholder="Contoh: TPA Regional" required>
                        @error('destination') <small class="error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="weight">Berat Sampah (kg) *</label>
                        <input type="number" id="weight" name="weight" step="0.01" min="0.01"
                            value="{{ old('weight') }}" placeholder="Contoh: 150" required>
                        @error('weight') <small class="error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="status">Status Pengangkutan *</label>
                        <select id="status" name="status" required>
                            <option value="dijadwalkan" {{ old('status', 'dijadwalkan') == 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                            <option value="dalam_perjalanan" {{ old('status') == 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status') <small class="error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>

            <section class="form-card">
                <div class="card-heading">
                    <span class="heading-icon">02</span>
                    <div>
                        <h3>Informasi Armada dan Petugas</h3>
                        <p>Tentukan kendaraan dan petugas yang ditugaskan.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="vehicle_number">Nomor Kendaraan *</label>
                        <input type="text" id="vehicle_number" name="vehicle_number"
                            value="{{ old('vehicle_number') }}" placeholder="Contoh: B 1234 XYZ" required>
                        @error('vehicle_number') <small class="error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="driver_name">Nama Pengemudi *</label>
                        <input type="text" id="driver_name" name="driver_name"
                            value="{{ old('driver_name') }}" placeholder="Nama pengemudi" required>
                        @error('driver_name') <small class="error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full">
                        <label for="officer_id">Petugas Penanggung Jawab</label>
                        <select id="officer_id" name="officer_id">
                            <option value="">Belum ditentukan</option>
                            @foreach($officers as $officer)
                                <option value="{{ $officer->id }}" {{ old('officer_id') == $officer->id ? 'selected' : '' }}>
                                    {{ $officer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('officer_id') <small class="error">{{ $message }}</small> @enderror
                        <small class="hint">Pilih akun Petugas agar tugas ini muncul di halaman Pengangkutan Petugas.</small>
                    </div>

                    <div class="field full">
                        <label for="description">Catatan Pengangkutan</label>
                        <textarea id="description" name="description" rows="4"
                            placeholder="Tambahkan catatan jika diperlukan...">{{ old('description') }}</textarea>
                        @error('description') <small class="error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.transport.index') }}" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-submit">Simpan Pengangkutan →</button>
        </div>
    </form>
</div>

<style>
.transport-form-page{color:#19152F;padding-bottom:35px}
.transport-form-page .page-heading{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:25px}
.transport-form-page .eyebrow{font-size:11px;letter-spacing:2px;font-weight:800;color:#7657F6}
.transport-form-page h1{font-size:28px;margin:8px 0;color:#19152F}
.transport-form-page .page-heading p,.transport-form-page .card-heading p{color:#88849A;font-size:13px;margin:5px 0}
.transport-form-page .btn-back,.transport-form-page .btn-cancel{padding:11px 17px;border:1px solid #e6e2f0;border-radius:12px;text-decoration:none;color:#514b69;background:white;font-size:13px;font-weight:700}
.transport-form-page .form-layout{display:grid;gap:20px}
.transport-form-page .form-card{background:#fff;border:1px solid #ebe8f2;border-radius:19px;padding:25px;margin-bottom:18px}
.transport-form-page .card-heading{display:flex;align-items:center;gap:13px;margin-bottom:23px}
.transport-form-page .heading-icon{background:#f0ebff;color:#7657F6;border-radius:11px;padding:12px;font-weight:800}
.transport-form-page h3{font-size:17px;margin:0}
.transport-form-page .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:19px}
.transport-form-page .field{display:flex;flex-direction:column;gap:8px}
.transport-form-page .field.full{grid-column:1/-1}
.transport-form-page label{font-size:12px;font-weight:700;color:#514b69}
.transport-form-page input,.transport-form-page select,.transport-form-page textarea{width:100%;box-sizing:border-box;padding:12px 13px;border:1px solid #e6e2ef;border-radius:10px;background:#fff;color:#19152F;font:inherit;font-size:13px;outline:none}
.transport-form-page input:focus,.transport-form-page select:focus,.transport-form-page textarea:focus{border-color:#7657F6;box-shadow:0 0 0 3px #7657F618}
.transport-form-page .hint{font-size:11px;color:#89849a}
.transport-form-page .error{color:#dc4668;font-size:11px}
.transport-form-page .form-actions{display:flex;justify-content:flex-end;gap:12px;margin-top:8px}
.transport-form-page .btn-submit{border:0;border-radius:11px;padding:13px 20px;background:#7657F6;color:#fff;font-weight:700;cursor:pointer}
@media(max-width:650px){.transport-form-page .form-grid{grid-template-columns:1fr}.transport-form-page .field.full{grid-column:auto}.transport-form-page .page-heading{align-items:flex-start;flex-direction:column}}
</style>
@endsection
