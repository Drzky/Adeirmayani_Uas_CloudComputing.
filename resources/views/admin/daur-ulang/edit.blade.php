
@extends('layouts.app')

@section('title', 'Edit Daur Ulang')
@section('page-title', 'Edit Daur Ulang')

@section('content')
<style>
.recycle-edit-page{max-width:850px;color:#19152F}
.recycle-edit-card{background:white;border:1px solid #EBE7F5;border-radius:15px;padding:24px}
.recycle-edit-card h2{font:700 19px 'Space Grotesk';margin:0 0 6px}
.recycle-edit-card>p{font-size:11px;color:#9993AD;margin:0 0 22px}
.recycle-edit-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.recycle-edit-field{display:grid;gap:7px}
.recycle-edit-field.full{grid-column:1/-1}
.recycle-edit-field label{font-size:11px;font-weight:700;color:#55516A}
.recycle-edit-field input,.recycle-edit-field select,.recycle-edit-field textarea{width:100%;border:1px solid #E8E5F0;border-radius:8px;padding:10px;font:12px 'DM Sans';background:white}
.recycle-edit-field textarea{min-height:90px;resize:vertical}
.recycle-edit-error{font-size:10px;color:#D64B65}
.recycle-edit-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:22px}
.recycle-edit-actions a,.recycle-edit-actions button{padding:10px 15px;border:0;border-radius:8px;text-decoration:none;font:600 11px 'DM Sans';cursor:pointer}
.recycle-edit-save{background:#239D80;color:white}
.recycle-edit-cancel{background:#F1EFF7;color:#625D75}
@media(max-width:600px){.recycle-edit-grid{grid-template-columns:1fr}.recycle-edit-field.full{grid-column:auto}.recycle-edit-card{padding:16px}}
</style>

<div class="recycle-edit-page">
    <div class="recycle-edit-card">
        <h2>Edit Data Daur Ulang</h2>
        <p>Perbarui informasi bahan dan hasil pengolahan sampah.</p>

        <form method="POST" action="{{ route('admin.daur-ulang.update',$wasteRecycling->id) }}">
            @csrf
            @method('PUT')

            <div class="recycle-edit-grid">
                <div class="recycle-edit-field full">
                    <label>Asal Data Pemilahan *</label>
                    <select name="waste_sorting_id" required>
                        @foreach($sortings as $sorting)
                            <option value="{{ $sorting->id }}" @selected(old('waste_sorting_id',$wasteRecycling->waste_sorting_id)==$sorting->id)>
                                {{ $sorting->sorting_code }} - {{ $sorting->wasteRecord?->waste_name ?? $sorting->waste_type }}
                            </option>
                        @endforeach
                    </select>
                    @error('waste_sorting_id')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field">
                    <label>Tanggal Pengolahan *</label>
                    <input type="date" name="recycling_date" value="{{ old('recycling_date',$wasteRecycling->recycling_date?->format('Y-m-d')) }}" required>
                    @error('recycling_date')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field">
                    <label>Nama Bahan yang Diolah *</label>
                    <input type="text" name="material_name" value="{{ old('material_name',$wasteRecycling->material_name) }}" required>
                    @error('material_name')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field">
                    <label>Berat Bahan Masuk (kg) *</label>
                    <input type="number" name="input_weight" min="0.01" step="0.01" value="{{ old('input_weight',$wasteRecycling->input_weight) }}" required>
                    @error('input_weight')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field">
                    <label>Nama Hasil Pengolahan *</label>
                    <input type="text" name="output_name" value="{{ old('output_name',$wasteRecycling->output_name) }}" required>
                    @error('output_name')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field">
                    <label>Berat Hasil (kg) *</label>
                    <input type="number" name="output_weight" min="0" step="0.01" value="{{ old('output_weight',$wasteRecycling->output_weight) }}" required>
                    @error('output_weight')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field">
                    <label>Status *</label>
                    <select name="status" required>
                        @foreach(['menunggu','diproses','selesai'] as $status)
                            <option value="{{ $status }}" @selected(old('status',$wasteRecycling->status)==$status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field full">
                    <label>Petugas Penanggung Jawab</label>
                    <select name="processed_by">
                        <option value="">Belum ditentukan</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" @selected(old('processed_by',$wasteRecycling->processed_by)==$officer->id)>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                    @error('processed_by')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="recycle-edit-field full">
                    <label>Keterangan</label>
                    <textarea name="description">{{ old('description',$wasteRecycling->description) }}</textarea>
                    @error('description')<span class="recycle-edit-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="recycle-edit-actions">
                <a href="{{ route('admin.daur-ulang.show',$wasteRecycling->id) }}" class="recycle-edit-cancel">Batal</a>
                <button type="submit" class="recycle-edit-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
