
@extends('layouts.app')

@section('title', 'Detail Pemilahan')
@section('page-title', 'Detail Pemilahan')

@section('content')
<style>
.sort-detail-page{max-width:900px;display:grid;gap:16px;color:#19152F}
.sort-detail-card{background:white;border:1px solid #EBE7F5;border-radius:14px;padding:21px}
.sort-detail-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding-bottom:15px;border-bottom:1px solid #F0EDF5}
.sort-detail-top h2{font:700 19px 'Space Grotesk';margin:0 0 5px}
.sort-detail-top p{font-size:11px;color:#9993AD;margin:0}
.sort-detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px 15px;margin-top:20px}
.sort-detail-item small{display:block;color:#9993AD;font-size:10px;margin-bottom:6px}
.sort-detail-item strong{font-size:12px;color:#39354E}
.sort-detail-badge{display:inline-block;padding:6px 10px;border-radius:20px;font-size:10px;font-weight:700}
.sort-detail-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:20px}
.sort-detail-actions a,.sort-detail-actions button{padding:10px 14px;border:0;border-radius:8px;text-decoration:none;font:600 11px 'DM Sans';cursor:pointer}
.sort-primary{background:#7657F6;color:white}
.sort-secondary{background:#F1EFF7;color:#625D75}
.sort-danger{background:#FFE9ED;color:#D64B65}
@media(max-width:550px){.sort-detail-grid{grid-template-columns:1fr}.sort-detail-card{padding:15px}}
</style>

<div class="sort-detail-page">
    <section class="sort-detail-card">
        <div class="sort-detail-top">
            <div>
                <h2>Detail Aktivitas Pemilahan</h2>
                <p>Kode: {{ $wasteSorting->sorting_code }}</p>
            </div>
            <span class="sort-detail-badge" style="background:#EDEBFF;color:#7657F6">
                {{ ucfirst($wasteSorting->status) }}
            </span>
        </div>

        <div class="sort-detail-grid">
            <div class="sort-detail-item"><small>Kode Pemilahan</small><strong>{{ $wasteSorting->sorting_code }}</strong></div>
            <div class="sort-detail-item"><small>Tanggal Pemilahan</small><strong>{{ $wasteSorting->sorting_date?->format('d F Y') }}</strong></div>
            <div class="sort-detail-item"><small>Data Sampah Asal</small><strong>{{ $wasteSorting->wasteRecord?->waste_name ?? '-' }}</strong></div>
            <div class="sort-detail-item"><small>Kode Sampah Asal</small><strong>{{ $wasteSorting->wasteRecord?->waste_code ?? '-' }}</strong></div>
            <div class="sort-detail-item"><small>Jenis Sampah</small><strong>{{ ucfirst($wasteSorting->waste_type) }}</strong></div>
            <div class="sort-detail-item"><small>Berat Dipilah</small><strong>{{ number_format((float)$wasteSorting->weight,2,',','.') }} kg</strong></div>
            <div class="sort-detail-item"><small>Petugas</small><strong>{{ $wasteSorting->officer?->name ?? 'Belum ditentukan' }}</strong></div>
            <div class="sort-detail-item"><small>Status</small><strong>{{ ucfirst($wasteSorting->status) }}</strong></div>
            <div class="sort-detail-item" style="grid-column:1/-1"><small>Keterangan</small><strong>{{ $wasteSorting->description ?: 'Tidak ada keterangan.' }}</strong></div>
        </div>

        <div class="sort-detail-actions">
            <a href="{{ route('admin.pemilahan.index') }}" class="sort-secondary">Kembali</a>
            <a href="{{ route('admin.pemilahan.edit',$wasteSorting->id) }}" class="sort-primary">Edit Data</a>
            <form method="POST" action="{{ route('admin.pemilahan.destroy',$wasteSorting->id) }}" onsubmit="return confirm('Hapus data pemilahan ini?')">
                @csrf
                @method('DELETE')
                <button class="sort-danger" type="submit">Hapus</button>
            </form>
        </div>
    </section>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Detail Pemilahan')
@section('page-title', 'Detail Pemilahan')

@section('content')
<style>
.sort-detail-page{max-width:900px;display:grid;gap:16px;color:#19152F}
.sort-detail-card{background:white;border:1px solid #EBE7F5;border-radius:14px;padding:21px}
.sort-detail-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding-bottom:15px;border-bottom:1px solid #F0EDF5}
.sort-detail-top h2{font:700 19px 'Space Grotesk';margin:0 0 5px}
.sort-detail-top p{font-size:11px;color:#9993AD;margin:0}
.sort-detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px 15px;margin-top:20px}
.sort-detail-item small{display:block;color:#9993AD;font-size:10px;margin-bottom:6px}
.sort-detail-item strong{font-size:12px;color:#39354E}
.sort-detail-badge{display:inline-block;padding:6px 10px;border-radius:20px;font-size:10px;font-weight:700}
.sort-detail-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:20px}
.sort-detail-actions a,.sort-detail-actions button{padding:10px 14px;border:0;border-radius:8px;text-decoration:none;font:600 11px 'DM Sans';cursor:pointer}
.sort-primary{background:#7657F6;color:white}
.sort-secondary{background:#F1EFF7;color:#625D75}
.sort-danger{background:#FFE9ED;color:#D64B65}
@media(max-width:550px){.sort-detail-grid{grid-template-columns:1fr}.sort-detail-card{padding:15px}}
</style>

<div class="sort-detail-page">
    <section class="sort-detail-card">
        <div class="sort-detail-top">
            <div>
                <h2>Detail Aktivitas Pemilahan</h2>
                <p>Kode: {{ $wasteSorting->sorting_code }}</p>
            </div>
            <span class="sort-detail-badge" style="background:#EDEBFF;color:#7657F6">
                {{ ucfirst($wasteSorting->status) }}
            </span>
        </div>

        <div class="sort-detail-grid">
            <div class="sort-detail-item"><small>Kode Pemilahan</small><strong>{{ $wasteSorting->sorting_code }}</strong></div>
            <div class="sort-detail-item"><small>Tanggal Pemilahan</small><strong>{{ $wasteSorting->sorting_date?->format('d F Y') }}</strong></div>
            <div class="sort-detail-item"><small>Data Sampah Asal</small><strong>{{ $wasteSorting->wasteRecord?->waste_name ?? '-' }}</strong></div>
            <div class="sort-detail-item"><small>Kode Sampah Asal</small><strong>{{ $wasteSorting->wasteRecord?->waste_code ?? '-' }}</strong></div>
            <div class="sort-detail-item"><small>Jenis Sampah</small><strong>{{ ucfirst($wasteSorting->waste_type) }}</strong></div>
            <div class="sort-detail-item"><small>Berat Dipilah</small><strong>{{ number_format((float)$wasteSorting->weight,2,',','.') }} kg</strong></div>
            <div class="sort-detail-item"><small>Petugas</small><strong>{{ $wasteSorting->officer?->name ?? 'Belum ditentukan' }}</strong></div>
            <div class="sort-detail-item"><small>Status</small><strong>{{ ucfirst($wasteSorting->status) }}</strong></div>
            <div class="sort-detail-item" style="grid-column:1/-1"><small>Keterangan</small><strong>{{ $wasteSorting->description ?: 'Tidak ada keterangan.' }}</strong></div>
        </div>

        <div class="sort-detail-actions">
            <a href="{{ route('admin.pemilahan.index') }}" class="sort-secondary">Kembali</a>
            <a href="{{ route('admin.pemilahan.edit',$wasteSorting->id) }}" class="sort-primary">Edit Data</a>
            <form method="POST" action="{{ route('admin.pemilahan.destroy',$wasteSorting->id) }}" onsubmit="return confirm('Hapus data pemilahan ini?')">
                @csrf
                @method('DELETE')
                <button class="sort-danger" type="submit">Hapus</button>
            </form>
        </div>
    </section>
</div>
@endsection
