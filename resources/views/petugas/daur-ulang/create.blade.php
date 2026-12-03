
@extends('layouts.petugas')

@section('title', 'Tambah Daur Ulang')

@section('content')
<style>
    .recycle-form-page { max-width:850px; color:#19152F; }
    .recycle-form-heading { margin-bottom:22px; }
    .recycle-form-heading h1 { font-size:25px; font-weight:800; margin:0 0 6px; }
    .recycle-form-heading p { color:#77738A; font-size:14px; margin:0; }
    .recycle-form-panel { background:white; border:1px solid #ECE9F5; border-radius:15px; padding:25px; }
    .recycle-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
    .recycle-form-group { margin-bottom:18px; }
    .recycle-form-group.full { grid-column:1/-1; }
    .recycle-form-group label { display:block; font-size:13px; font-weight:700; margin-bottom:8px; }
    .recycle-control { width:100%; border:1px solid #E4E0EF; border-radius:9px; padding:11px 12px; font-size:13px; color:#19152F; background:white; }
    .recycle-control:focus { outline:none; border-color:#36BFA9; box-shadow:0 0 0 3px #36BFA920; }
    .recycle-error { color:#D64056; font-size:12px; margin-top:5px; }
    .recycle-note { background:#E9FAF6; color:#16866F; padding:12px 14px; border-radius:9px; font-size:12px; margin-bottom:20px; }
    .recycle-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:8px; }
    .recycle-cancel { padding:11px 17px; border-radius:9px; background:#F0EEF6; color:#625D73; text-decoration:none; font-size:13px; font-weight:700; }
    .recycle-save { border:0; padding:11px 18px; border-radius:9px; background:#36BFA9; color:white; font-size:13px; font-weight:700; cursor:pointer; }
    @media(max-width:600px) { .recycle-form-grid { grid-template-columns:1fr; } .recycle-form-group.full { grid-column:auto; } .recycle-form-panel { padding:17px; } }
</style>

<div class="recycle-form-page">
    <div class="recycle-form-heading">
        <h1>Tambah Data Daur Ulang</h1>
        <p>Masukkan informasi proses dan hasil pengolahan sampah.</p>
    </div>

    <div class="recycle-form-panel">
        <div class="recycle-note">
            Pilih data pemilahan yang sudah berstatus selesai sebagai sumber proses daur ulang.
        </div>

        <form action="{{ route('petugas.daur-ulang.store') }}" method="POST">
            @csrf

            <div class="recycle-form-grid">
                <div class="recycle-form-group full">
                    <label for="waste_sorting_id">Data Pemilahan</label>
                    <select name="waste_sorting_id" id="waste_sorting_id" class="recycle-control" required>
                        <option value="">Pilih data pemilahan</option>
                        @foreach($sortings as $sorting)
                            <option value="{{ $sorting->id }}" {{ old('waste_sorting_id') == $sorting->id ? 'selected' : '' }}>
                                {{ $sorting->sorting_code }} - {{ $sorting->wasteRecord->waste_name ?? 'Sampah' }}
                                ({{ $sorting->weight }} kg)
                            </option>
                        @endforeach
                    </select>
                    @error('waste_sorting_id') <div class="recycle-error">{{ $message }}</div> @enderror
                </div>

                <div class="recycle-form-group">
                    <label for="recycling_date">Tanggal Daur Ulang</label>
                    <input type="date" name="recycling_date" id="recycling_date" class="recycle-control"
                           value="{{ old('recycling_date', date('Y-m-d')) }}" required>
                    @error('recycling_date') <div class="recycle-error">{{ $message }}</div> @enderror
                </div>

                <div class="recycle-form-group">
                    <label for="material_name">Material yang Diolah</label>
                    <input type="text" name="material_name" id="material_name" class="recycle-control"
                           value="{{ old('material_name') }}" placeholder="Contoh: Plastik PET" required>
                    @error('material_name') <div class="recycle-error">{{ $message }}</div> @enderror
                </div>

                <div class="recycle-form-group">
                    <label for="input_weight">Berat Bahan Masuk (kg)</label>
                    <input type="number" name="input_weight" id="input_weight" class="recycle-control"
                           value="{{ old('input_weight') }}" min="0.01" step="0.01" placeholder="Contoh: 20.00" required>
                    @error('input_weight') <div class="recycle-error">{{ $message }}</div> @enderror
                </div>

                <div class="recycle-form-group">
                    <label for="output_name">Nama Hasil Daur Ulang</label>
                    <input type="text" name="output_name" id="output_name" class="recycle-control"
                           value="{{ old('output_name') }}" placeholder="Contoh: Biji plastik" required>
                    @error('output_name') <div class="recycle-error">{{ $message }}</div> @enderror
                </div>

                <div class="recycle-form-group">
                    <label for="output_weight">Berat Hasil (kg)</label>
                    <input type="number" name="output_weight" id="output_weight" class="recycle-control"
                           value="{{ old('output_weight') }}" min="0" step="0.01" placeholder="Contoh: 15.50" required>
                    @error('output_weight') <div class="recycle-error">{{ $message }}</div> @enderror
                </div>

                <div class="recycle-form-group full">
                    <label for="description">Keterangan</label>
                    <input type="text" name="description" id="description" class="recycle-control"
                           value="{{ old('description') }}" placeholder="Keterangan proses (opsional)">
                    @error('description') <div class="recycle-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="recycle-actions">
                <a href="{{ route('petugas.daur-ulang.index') }}" class="recycle-cancel">Batal</a>
                <button type="submit" class="recycle-save">Simpan Daur Ulang</button>
            </div>
        </form>
    </div>
</div>
@endsection
