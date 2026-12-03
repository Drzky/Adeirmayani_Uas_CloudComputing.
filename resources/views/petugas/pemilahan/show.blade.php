
@extends('layouts.petugas')

@section('title', 'Detail Pemilahan')

@section('content')
<style>
    .detail-page { max-width:900px; color:#19152F; }
    .detail-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:22px; flex-wrap:wrap; }
    .detail-heading h1 { font-size:25px; font-weight:800; margin:0 0 5px; }
    .detail-heading p { color:#77738A; margin:0; font-size:13px; }
    .back-link { color:#7657F6; text-decoration:none; font-size:13px; font-weight:700; }
    .detail-panel { background:white; border:1px solid #ECE9F5; border-radius:15px; padding:23px; margin-bottom:17px; }
    .detail-panel h3 { font-size:15px; font-weight:800; margin:0 0 18px; }
    .detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .detail-item span { display:block; color:#89859A; font-size:12px; margin-bottom:6px; }
    .detail-item strong { font-size:14px; font-weight:700; overflow-wrap:anywhere; }
    .detail-status { display:inline-block; padding:6px 11px; border-radius:20px; background:#EEE9FF; color:#6848D8; font-size:11px; font-weight:700; }
    .detail-description { font-size:13px; color:#625D73; line-height:1.7; }
    @media(max-width:600px) { .detail-grid { grid-template-columns:1fr; } .detail-panel { padding:17px; } }
</style>

<div class="detail-page">
    <div class="detail-heading">
        <div>
            <h1>Detail Pemilahan</h1>
            <p>Informasi lengkap aktivitas pemilahan sampah.</p>
        </div>
        <a href="{{ route('petugas.pemilahan.index') }}" class="back-link">← Kembali</a>
    </div>

    <div class="detail-panel">
        <h3>Informasi Pemilahan</h3>
        <div class="detail-grid">
            <div class="detail-item">
                <span>Kode Pemilahan</span>
                <strong>{{ $wasteSorting->sorting_code }}</strong>
            </div>
            <div class="detail-item">
                <span>Tanggal Pemilahan</span>
                <strong>{{ $wasteSorting->sorting_date?->format('d/m/Y') }}</strong>
            </div>
            <div class="detail-item">
                <span>Jenis Sampah</span>
                <strong>{{ ucfirst($wasteSorting->waste_type) }}</strong>
            </div>
            <div class="detail-item">
                <span>Berat Hasil Pemilahan</span>
                <strong>{{ number_format((float) $wasteSorting->weight, 2, ',', '.') }} kg</strong>
            </div>
            <div class="detail-item">
                <span>Status</span>
                <strong><span class="detail-status">{{ ucfirst($wasteSorting->status) }}</span></strong>
            </div>
            <div class="detail-item">
                <span>Petugas</span>
                <strong>{{ $wasteSorting->officer->name ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="detail-panel">
        <h3>Data Sampah Sumber</h3>
        <div class="detail-grid">
            <div class="detail-item">
                <span>Kode Sampah</span>
                <strong>{{ $wasteSorting->wasteRecord->waste_code ?? '-' }}</strong>
            </div>
            <div class="detail-item">
                <span>Nama Sampah</span>
                <strong>{{ $wasteSorting->wasteRecord->waste_name ?? '-' }}</strong>
            </div>
            <div class="detail-item">
                <span>Berat Data Sumber</span>
                <strong>{{ $wasteSorting->wasteRecord->weight ?? '-' }} kg</strong>
            </div>
            <div class="detail-item">
                <span>Asal Sampah</span>
                <strong>{{ $wasteSorting->wasteRecord->source ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="detail-panel">
        <h3>Keterangan</h3>
        <p class="detail-description">{{ $wasteSorting->description ?: 'Tidak ada keterangan tambahan.' }}</p>
    </div>
</div>
@endsection
