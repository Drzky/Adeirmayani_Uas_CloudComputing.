
@extends('layouts.app')

@section('title', 'Edit Pemilahan')
@section('page-title', 'Edit Pemilahan')

@section('content')
<style>
.sort-edit-page{max-width:850px;color:#19152F}
.sort-edit-card{background:white;border:1px solid #EBE7F5;border-radius:15px;padding:24px}
.sort-edit-card h2{font:700 19px 'Space Grotesk';margin:0 0 6px}
.sort-edit-card>p{font-size:11px;color:#9993AD;margin:0 0 22px}
.sort-edit-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.sort-edit-field{display:grid;gap:7px}
.sort-edit-field.full{grid-column:1/-1}
.sort-edit-field label{font-size:11px;font-weight:700;color:#55516A}
.sort-edit-field input,.sort-edit-field select,.sort-edit-field textarea{width:100%;border:1px solid #E8E5F0;border-radius:8px;padding:10px;font:12px 'DM Sans';background:white}
.sort-edit-field textarea{min-height:90px;resize:vertical}
.sort-edit-error{font-size:10px;color:#D64B65}
.sort-edit-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:22px}
.sort-edit-actions a,.sort-edit-actions button{padding:10px 15px;border:0;border-radius:8px;text-decoration:none;font:600 11px 'DM Sans';cursor:pointer}
.sort-edit-save{background:#7657F6;color:white}
.sort-edit-cancel{background:#F1EFF7;color:#625D75}
@media(max-width:600px){.sort-edit-grid{grid-template-columns:1fr}.sort-edit-field.full{grid-column:auto}.sort-edit-card{padding:16px}}
</style>

<div class="sort-edit-page">
    <div class="sort-edit-card">
        <h2>Edit Data Pemilahan</h2>
        <p>Perbarui informasi aktivitas pemilahan sampah.</p>

        <form method="POST" action="{{ route('admin.pemilahan.update',$wasteSorting->id) }}">
            @csrf
            @method('PUT')

            <div class="sort-edit-grid">
                <div class="sort-edit-field full">
                    <label>Data Sampah Asal *</label>
                    <select name="waste_record_id" required>
                        @foreach($wasteRecords as $record)
                            <option value="{{ $record->id }}" @selected(old('waste_record_id',$wasteSorting->waste_record_id)==$record->id)>
                                {{ $record->waste_code }} - {{ $record->waste_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('waste_record_id')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Tanggal Pemilahan *</label>
                    <input type="date" name="sorting_date" value="{{ old('sorting_date',$wasteSorting->sorting_date?->format('Y-m-d')) }}" required>
                    @error('sorting_date')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Jenis Sampah *</label>
                    <select name="waste_type" required>
                        @foreach(['organik','anorganik','residu'] as $type)
                            <option value="{{ $type }}" @selected(old('waste_type',$wasteSorting->waste_type)==$type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    @error('waste_type')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Berat Dipilah (kg) *</label>
                    <input type="number" name="weight" min="0.01" step="0.01" value="{{ old('weight',$wasteSorting->weight) }}" required>
                    @error('weight')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field">
                    <label>Status *</label>
                    <select name="status" required>
                        @foreach(['menunggu','diproses','selesai'] as $status)
                            <option value="{{ $status }}" @selected(old('status',$wasteSorting->status)==$status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field full">
                    <label>Petugas Penanggung Jawab</label>
                    <select name="sorted_by">
                        <option value="">Belum ditentukan</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" @selected(old('sorted_by',$wasteSorting->sorted_by)==$officer->id)>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                    @error('sorted_by')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-edit-field full">
                    <label>Keterangan</label>
                    <textarea name="description">{{ old('description',$wasteSorting->description) }}</textarea>
                    @error('description')<span class="sort-edit-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="sort-edit-actions">
                <a href="{{ route('admin.pemilahan.show',$wasteSorting->id) }}" class="sort-edit-cancel">Batal</a>
                <button type="submit" class="sort-edit-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
