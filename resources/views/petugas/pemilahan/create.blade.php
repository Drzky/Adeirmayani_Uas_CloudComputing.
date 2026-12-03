
@extends('layouts.petugas')

@section('title', 'Tambah Pemilahan')

@section('content')
<style>
    .form-page { max-width:850px; color:#19152F; }
    .form-heading { margin-bottom:22px; }
    .form-heading h1 { font-size:25px; font-weight:800; margin:0 0 6px; }
    .form-heading p { color:#77738A; font-size:14px; margin:0; }
    .form-panel { background:white; border:1px solid #ECE9F5; border-radius:15px; padding:25px; }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
    .form-group { margin-bottom:18px; }
    .form-group.full { grid-column:1/-1; }
    .form-group label { display:block; font-size:13px; font-weight:700; margin-bottom:8px; }
    .form-control { width:100%; border:1px solid #E4E0EF; border-radius:9px; padding:11px 12px; font-size:13px; color:#19152F; background:#fff; }
    .form-control:focus { outline:none; border-color:#7657F6; box-shadow:0 0 0 3px #7657F620; }
    .form-error { color:#D64056; font-size:12px; margin-top:5px; }
    .form-note { background:#F2F0FF; color:#6650C9; padding:12px 14px; border-radius:9px; font-size:12px; margin-bottom:20px; }
    .form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:8px; }
    .btn-cancel { padding:11px 17px; border-radius:9px; background:#F0EEF6; color:#625D73; text-decoration:none; font-size:13px; font-weight:700; }
    .btn-save { border:0; padding:11px 18px; border-radius:9px; background:#7657F6; color:white; font-size:13px; font-weight:700; cursor:pointer; }
    @media(max-width:600px) { .form-grid { grid-template-columns:1fr; } .form-group.full { grid-column:auto; } .form-panel { padding:17px; } }
</style>

<div class="form-page">
    <div class="form-heading">
        <h1>Tambah Data Pemilahan</h1>
        <p>Masukkan informasi hasil pemilahan sampah yang kamu kerjakan.</p>
    </div>

    <div class="form-panel">
        <div class="form-note">
            Pastikan data sampah sumber sudah tercatat sebelum membuat aktivitas pemilahan.
        </div>

        <form action="{{ route('petugas.pemilahan.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group full">
                    <label for="waste_record_id">Data Sampah Sumber</label>
                    <select name="waste_record_id" id="waste_record_id" class="form-control" required>
                        <option value="">Pilih data sampah</option>
                        @foreach($wasteRecords as $record)
                            <option value="{{ $record->id }}" {{ old('waste_record_id') == $record->id ? 'selected' : '' }}>
                                {{ $record->waste_code }} - {{ $record->waste_name }} ({{ $record->weight }} kg)
                            </option>
                        @endforeach
                    </select>
                    @error('waste_record_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="sorting_date">Tanggal Pemilahan</label>
                    <input type="date" name="sorting_date" id="sorting_date" class="form-control"
                           value="{{ old('sorting_date', date('Y-m-d')) }}" required>
                    @error('sorting_date') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="waste_type">Jenis Sampah</label>
                    <select name="waste_type" id="waste_type" class="form-control" required>
                        <option value="">Pilih jenis</option>
                        <option value="organik" {{ old('waste_type') == 'organik' ? 'selected' : '' }}>Organik</option>
                        <option value="anorganik" {{ old('waste_type') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                        <option value="residu" {{ old('waste_type') == 'residu' ? 'selected' : '' }}>Residu</option>
                    </select>
                    @error('waste_type') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="weight">Berat Hasil Pemilahan (kg)</label>
                    <input type="number" name="weight" id="weight" class="form-control"
                           value="{{ old('weight') }}" min="0.01" step="0.01" placeholder="Contoh: 25.50" required>
                    @error('weight') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Keterangan</label>
                    <input type="text" name="description" id="description" class="form-control"
                           value="{{ old('description') }}" placeholder="Keterangan tambahan (opsional)">
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('petugas.pemilahan.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">Simpan Pemilahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
