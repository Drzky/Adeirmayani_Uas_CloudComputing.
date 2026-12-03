
@extends('layouts.petugas')

@section('title', 'Detail Daur Ulang')

@section('content')
<style>
    .recycle-detail-page { max-width:900px; color:#19152F; }
    .recycle-detail-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:22px; flex-wrap:wrap; }
    .recycle-detail-heading h1 { font-size:25px; font-weight:800; margin:0 0 5px; }
    .recycle-detail-heading p { color:#77738A; margin:0; font-size:13px; }
    .recycle-back { color:#269B88; text-decoration:none; font-size:13px; font-weight:700; }
    .recycle-detail-panel { background:white; border:1px solid #ECE9F5; border-radius:15px; padding:23px; margin-bottom:17px; }
    .recycle-detail-panel h3 { font-size:15px; font-weight:800; margin:0 0 18px; }
    .recycle-detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .recycle-detail-item span { display:block; color:#89859A; font-size:12px; margin-bottom:6px; }
    .recycle-detail-item strong { font-size:14px; font-weight:700; overflow-wrap:anywhere; }
    .recycle-detail-status { display:inline-block; padding:6px 11px; border-radius:20px; background:#E9FAF6; color:#16866F; font-size:11px; font-weight:700; }
    .recycle-description { font-size:13px; color:#625D73; line-height:1.7; }
    @media(max-width:600px) { .recycle-detail-grid { grid-template-columns:1fr; } .recycle-detail-panel { padding:17px; } }
</style>

<div class="recycle-detail-page">
    <div class="recycle-detail-heading">
        <div>
            <h1>Detail Daur Ulang</h1>
            <p>Informasi lengkap proses dan hasil daur ulang sampah.</p>
        </div>
        <a href="{{ route('petugas.daur-ulang.index') }}" class="recycle-back">← Kembali</a>
    </div>

    <div class="recycle-detail-panel">
        <h3>Informasi Proses Daur Ulang</h3>
        <div class="recycle-detail-grid">
            <div class="recycle-detail-item">
                <span>Kode Daur Ulang</span>
                <strong>{{ $wasteRecycling->recycling_code }}</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Tanggal Proses</span>
                <strong>{{ $wasteRecycling->recycling_date?->format('d/m/Y') }}</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Material yang Diolah</span>
                <strong>{{ $wasteRecycling->material_name }}</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Berat Bahan Masuk</span>
                <strong>{{ number_format((float) $wasteRecycling->input_weight, 2, ',', '.') }} kg</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Nama Hasil</span>
                <strong>{{ $wasteRecycling->output_name }}</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Berat Hasil</span>
                <strong>{{ number_format((float) $wasteRecycling->output_weight, 2, ',', '.') }} kg</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Status</span>
                <strong><span class="recycle-detail-status">{{ ucfirst($wasteRecycling->status) }}</span></strong>
            </div>
            <div class="recycle-detail-item">
                <span>Petugas</span>
                <strong>{{ $wasteRecycling->officer->name ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="recycle-detail-panel">
        <h3>Sumber Data Pemilahan</h3>
        <div class="recycle-detail-grid">
            <div class="recycle-detail-item">
                <span>Kode Pemilahan</span>
                <strong>{{ $wasteRecycling->wasteSorting->sorting_code ?? '-' }}</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Tanggal Pemilahan</span>
                <strong>{{ $wasteRecycling->wasteSorting?->sorting_date?->format('d/m/Y') ?? '-' }}</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Jenis Sampah</span>
                <strong>{{ ucfirst($wasteRecycling->wasteSorting->waste_type ?? '-') }}</strong>
            </div>
            <div class="recycle-detail-item">
                <span>Berat Hasil Pemilahan</span>
                <strong>{{ $wasteRecycling->wasteSorting->weight ?? '-' }} kg</strong>
            </div>
        </div>
    </div>

    <div class="recycle-detail-panel">
        <h3>Keterangan</h3>
        <p class="recycle-description">{{ $wasteRecycling->description ?: 'Tidak ada keterangan tambahan.' }}</p>
    </div>
</div>
@endsection
