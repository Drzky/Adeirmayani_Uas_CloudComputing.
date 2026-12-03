
@extends('layouts.app')

@section('title', 'Detail Daur Ulang')
@section('page-title', 'Detail Daur Ulang')

@section('content')
<style>
.recycle-detail-page{max-width:900px;display:grid;gap:16px;color:#19152F}
.recycle-detail-card{background:white;border:1px solid #EBE7F5;border-radius:14px;padding:21px}
.recycle-detail-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding-bottom:15px;border-bottom:1px solid #F0EDF5}
.recycle-detail-top h2{font:700 19px 'Space Grotesk';margin:0 0 5px}
.recycle-detail-top p{font-size:11px;color:#9993AD;margin:0}
.recycle-detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px 15px;margin-top:20px}
.recycle-detail-item small{display:block;color:#9993AD;font-size:10px;margin-bottom:6px}
.recycle-detail-item strong{font-size:12px;color:#39354E}
.recycle-detail-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:20px}
.recycle-detail-actions a,.recycle-detail-actions button{padding:10px 14px;border:0;border-radius:8px;text-decoration:none;font:600 11px 'DM Sans';cursor:pointer}
.recycle-primary{background:#239D80;color:white}
.recycle-secondary{background:#F1EFF7;color:#625D75}
.recycle-danger{background:#FFE9ED;color:#D64B65}
@media(max-width:550px){.recycle-detail-grid{grid-template-columns:1fr}.recycle-detail-card{padding:15px}}
</style>

<div class="recycle-detail-page">
    <section class="recycle-detail-card">
        <div class="recycle-detail-top">
            <div>
                <h2>Detail Aktivitas Daur Ulang</h2>
                <p>Kode: {{ $wasteRecycling->recycling_code }}</p>
            </div>
            <span style="background:#E0F8F1;color:#16866D;padding:6px 10px;border-radius:20px;font-size:10px;font-weight:700">
                {{ ucfirst($wasteRecycling->status) }}
            </span>
        </div>

        <div class="recycle-detail-grid">
            <div class="recycle-detail-item"><small>Kode Daur Ulang</small><strong>{{ $wasteRecycling->recycling_code }}</strong></div>
            <div class="recycle-detail-item"><small>Tanggal Pengolahan</small><strong>{{ $wasteRecycling->recycling_date?->format('d F Y') }}</strong></div>
            <div class="recycle-detail-item"><small>Kode Pemilahan Asal</small><strong>{{ $wasteRecycling->wasteSorting?->sorting_code ?? '-' }}</strong></div>
            <div class="recycle-detail-item"><small>Jenis Sampah Asal</small><strong>{{ ucfirst($wasteRecycling->wasteSorting?->waste_type ?? '-') }}</strong></div>
            <div class="recycle-detail-item"><small>Bahan yang Diolah</small><strong>{{ $wasteRecycling->material_name }}</strong></div>
            <div class="recycle-detail-item"><small>Berat Bahan Masuk</small><strong>{{ number_format((float)$wasteRecycling->input_weight,2,',','.') }} kg</strong></div>
            <div class="recycle-detail-item"><small>Hasil Pengolahan</small><strong>{{ $wasteRecycling->output_name }}</strong></div>
            <div class="recycle-detail-item"><small>Berat Hasil</small><strong>{{ number_format((float)$wasteRecycling->output_weight,2,',','.') }} kg</strong></div>
            <div class="recycle-detail-item"><small>Petugas</small><strong>{{ $wasteRecycling->officer?->name ?? 'Belum ditentukan' }}</strong></div>
            <div class="recycle-detail-item"><small>Status</small><strong>{{ ucfirst($wasteRecycling->status) }}</strong></div>
            <div class="recycle-detail-item" style="grid-column:1/-1"><small>Keterangan</small><strong>{{ $wasteRecycling->description ?: 'Tidak ada keterangan.' }}</strong></div>
        </div>

        <div class="recycle-detail-actions">
            <a href="{{ route('admin.daur-ulang.index') }}" class="recycle-secondary">Kembali</a>
            <a href="{{ route('admin.daur-ulang.edit',$wasteRecycling->id) }}" class="recycle-primary">Edit Data</a>
            <form method="POST" action="{{ route('admin.daur-ulang.destroy',$wasteRecycling->id) }}" onsubmit="return confirm('Hapus data daur ulang ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="recycle-danger">Hapus</button>
            </form>
        </div>
    </section>
</div>
@endsection
