
@extends('layouts.app')

@section('title', 'Tambah Daur Ulang')
@section('page-title', 'Tambah Daur Ulang')

@section('content')
<style>
.recycle-form-page{max-width:850px;color:#19152F}
.recycle-form-card{background:white;border:1px solid #EBE7F5;border-radius:15px;padding:24px}
.recycle-form-card h2{font:700 19px 'Space Grotesk';margin:0 0 6px}
.recycle-form-card>p{font-size:11px;color:#9993AD;margin:0 0 22px}
.recycle-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.recycle-field{display:grid;gap:7px}
.recycle-field.full{grid-column:1/-1}
.recycle-field label{font-size:11px;font-weight:700;color:#55516A}
.recycle-field input,.recycle-field select,.recycle-field textarea{width:100%;border:1px solid #E8E5F0;border-radius:8px;padding:10px;font:12px 'DM Sans';background:white;color:#39354E}
.recycle-field textarea{min-height:90px;resize:vertical}
.recycle-field input:focus,.recycle-field select:focus,.recycle-field textarea:focus{outline:none;border-color:#239D80}
.recycle-error{font-size:10px;color:#D64B65}
.recycle-form-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:22px}
.recycle-save,.recycle-cancel{padding:10px 15px;border:0;border-radius:8px;text-decoration:none;font:600 11px 'DM Sans';cursor:pointer}
.recycle-save{background:#239D80;color:white}
.recycle-cancel{background:#F1EFF7;color:#625D75}
@media(max-width:600px){.recycle-form-grid{grid-template-columns:1fr}.recycle-field.full{grid-column:auto}.recycle-form-card{padding:16px}}
</style>

<div class="recycle-form-page">
    <div class="recycle-form-card">
        <h2>Tambah Aktivitas Daur Ulang</h2>
        <p>Catat bahan yang diolah dan hasil dari proses daur ulang.</p>

        <form method="POST" action="{{ route('admin.daur-ulang.store') }}">
            @csrf
            <div class="recycle-form-grid">
                <div class="recycle-field full">
                    <label>Asal Data Pemilahan *</label>
                    <select name="waste_sorting_id" required>
                        <option value="">Pilih data pemilahan yang selesai</option>
                        @foreach($sortings as $sorting)
                            <option value="{{ $sorting->id }}" @selected(old('waste_sorting_id')==$sorting->id)>
                                {{ $sorting->sorting_code }} - {{ $sorting->wasteRecord?->waste_name ?? $sorting->waste_type }} ({{ $sorting->weight }} kg)
                            </option>
                        @endforeach
                    </select>
                    @error('waste_sorting_id')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field">
                    <label>Tanggal Pengolahan *</label>
                    <input type="date" name="recycling_date" value="{{ old('recycling_date',date('Y-m-d')) }}" required>
                    @error('recycling_date')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field">
                    <label>Nama Bahan yang Diolah *</label>
                    <input type="text" name="material_name" value="{{ old('material_name') }}" placeholder="Contoh: Botol plastik" required>
                    @error('material_name')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field">
                    <label>Berat Bahan Masuk (kg) *</label>
                    <input type="number" name="input_weight" min="0.01" step="0.01" value="{{ old('input_weight') }}" placeholder="Contoh: 20" required>
                    @error('input_weight')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field">
                    <label>Nama Hasil Pengolahan *</label>
                    <input type="text" name="output_name" value="{{ old('output_name') }}" placeholder="Contoh: Biji plastik" required>
                    @error('output_name')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field">
                    <label>Berat Hasil (kg) *</label>
                    <input type="number" name="output_weight" min="0" step="0.01" value="{{ old('output_weight',0) }}" required>
                    @error('output_weight')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field">
                    <label>Status *</label>
                    <select name="status" required>
                        @foreach(['menunggu','diproses','selesai'] as $status)
                            <option value="{{ $status }}" @selected(old('status','menunggu')==$status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field full">
                    <label>Petugas Penanggung Jawab</label>
                    <select name="processed_by">
                        <option value="">Pilih petugas (opsional)</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" @selected(old('processed_by')==$officer->id)>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                    @error('processed_by')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-field full">
                    <label>Keterangan</label>
                    <textarea name="description" placeholder="Jelaskan proses pengolahan jika diperlukan">{{ old('description') }}</textarea>
                    @error('description')<span class="recycle-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="recycle-form-actions">
                <a href="{{ route('admin.daur-ulang.index') }}" class="recycle-cancel">Batal</a>
                <button type="submit" class="recycle-save">Simpan Daur Ulang</button>
            </div>
        </form>
    </div>
</div>
@endsection
