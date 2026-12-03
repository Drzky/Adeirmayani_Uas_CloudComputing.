
@extends('layouts.app')

@section('title', 'Tambah Pemilahan')
@section('page-title', 'Tambah Pemilahan')

@section('content')
<style>
.sort-form-page{max-width:850px;color:#19152F}
.sort-form-card{background:white;border:1px solid #EBE7F5;border-radius:15px;padding:24px}
.sort-form-card h2{font:700 19px 'Space Grotesk';margin:0 0 6px}
.sort-form-card>p{font-size:11px;color:#9993AD;margin:0 0 22px}
.sort-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.sort-field{display:grid;gap:7px}
.sort-field.full{grid-column:1/-1}
.sort-field label{font-size:11px;font-weight:700;color:#55516A}
.sort-field input,.sort-field select,.sort-field textarea{width:100%;border:1px solid #E8E5F0;border-radius:8px;padding:10px;font:12px 'DM Sans';background:#fff;color:#39354E}
.sort-field textarea{min-height:90px;resize:vertical}
.sort-field input:focus,.sort-field select:focus,.sort-field textarea:focus{outline:none;border-color:#7657F6}
.sort-error{font-size:10px;color:#D64B65}
.sort-form-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:22px}
.sort-save,.sort-cancel{padding:10px 15px;border:0;border-radius:8px;text-decoration:none;font:600 11px 'DM Sans';cursor:pointer}
.sort-save{background:#7657F6;color:white}
.sort-cancel{background:#F1EFF7;color:#625D75}
@media(max-width:600px){.sort-form-grid{grid-template-columns:1fr}.sort-field.full{grid-column:auto}.sort-form-card{padding:16px}}
</style>

<div class="sort-form-page">
    <div class="sort-form-card">
        <h2>Tambah Data Pemilahan</h2>
        <p>Lengkapi informasi sampah yang telah dipilah.</p>

        @if($errors->any())
            <div style="background:#FFF0F1;color:#B4233C;padding:12px;border-radius:8px;font-size:11px;margin-bottom:15px">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form method="POST" action="{{ route('admin.pemilahan.store') }}">
            @csrf
            <div class="sort-form-grid">
                <div class="sort-field full">
                    <label>Data Sampah Asal *</label>
                    <select name="waste_record_id" required>
                        <option value="">Pilih data sampah</option>
                        @foreach($wasteRecords as $record)
                            <option value="{{ $record->id }}" @selected(old('waste_record_id') == $record->id)>
                                {{ $record->waste_code }} - {{ $record->waste_name }} ({{ $record->weight }} kg)
                            </option>
                        @endforeach
                    </select>
                    @error('waste_record_id')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Tanggal Pemilahan *</label>
                    <input type="date" name="sorting_date" value="{{ old('sorting_date',date('Y-m-d')) }}" required>
                    @error('sorting_date')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Jenis Sampah *</label>
                    <select name="waste_type" required>
                        <option value="">Pilih jenis</option>
                        @foreach(['organik','anorganik','residu'] as $type)
                            <option value="{{ $type }}" @selected(old('waste_type') == $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    @error('waste_type')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Berat yang Dipilah (kg) *</label>
                    <input type="number" name="weight" min="0.01" step="0.01" value="{{ old('weight') }}" placeholder="Contoh: 25.50" required>
                    @error('weight')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field">
                    <label>Status *</label>
                    <select name="status" required>
                        @foreach(['menunggu','diproses','selesai'] as $status)
                            <option value="{{ $status }}" @selected(old('status','menunggu') == $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field full">
                    <label>Petugas Penanggung Jawab</label>
                    <select name="sorted_by">
                        <option value="">Pilih petugas (opsional)</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" @selected(old('sorted_by') == $officer->id)>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                    @error('sorted_by')<span class="sort-error">{{ $message }}</span>@enderror
                </div>

                <div class="sort-field full">
                    <label>Keterangan</label>
                    <textarea name="description" placeholder="Tambahkan keterangan jika diperlukan">{{ old('description') }}</textarea>
                    @error('description')<span class="sort-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="sort-form-actions">
                <a href="{{ route('admin.pemilahan.index') }}" class="sort-cancel">Batal</a>
                <button type="submit" class="sort-save">Simpan Pemilahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
