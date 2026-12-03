@extends('layouts.app')

@section('title', 'Pemilahan Sampah')

@section('content')
<style>
    .work-page { color:#19152F; }
    .work-heading { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:24px; flex-wrap:wrap; }
    .work-heading h1 { font-size:25px; font-weight:800; margin:0 0 6px; }
    .work-heading p { color:#77738A; margin:0; font-size:14px; }
    .work-btn { background:#7657F6; color:white; padding:11px 17px; border-radius:10px; text-decoration:none; font-weight:700; font-size:13px; }
    .work-btn:hover { background:#6243E5; color:white; }
    .work-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; margin-bottom:22px; }
    .work-stat { background:white; border:1px solid #ECE9F5; border-radius:14px; padding:18px; }
    .work-stat span { color:#77738A; font-size:12px; }
    .work-stat h2 { font-size:24px; margin:8px 0 0; font-weight:800; }
    .work-panel { background:white; border:1px solid #ECE9F5; border-radius:14px; padding:20px; }
    .work-panel h3 { font-size:16px; font-weight:800; margin:0 0 17px; }
    .work-table { width:100%; border-collapse:collapse; }
    .work-table th { color:#77738A; font-size:11px; text-transform:uppercase; letter-spacing:.5px; text-align:left; padding:12px 10px; background:#F8F7FC; }
    .work-table td { padding:14px 10px; border-bottom:1px solid #F0EEF6; font-size:13px; }
    .work-table tr:last-child td { border-bottom:0; }
    .work-badge { display:inline-block; padding:5px 9px; border-radius:20px; font-size:11px; font-weight:700; }
    .status-menunggu { background:#FFF3D8; color:#A66A00; }
    .status-diproses { background:#EEE9FF; color:#6848D8; }
    .status-selesai { background:#DDF8F1; color:#16866F; }
    .work-detail { color:#7657F6; font-weight:700; text-decoration:none; }
    .work-empty { text-align:center; color:#89859A; padding:35px 10px !important; }
    @media(max-width:700px) {
        .work-stats { grid-template-columns:1fr; }
        .work-panel { overflow-x:auto; }
        .work-table { min-width:650px; }
    }
</style>

<div class="work-page">
    <div class="work-heading">
        <div>
            <h1>Pemilahan Sampah</h1>
            <p>Catat dan pantau aktivitas pemilahan sampah yang kamu kerjakan.</p>
        </div>
        <a href="{{ route('petugas.pemilahan.create') }}" class="work-btn">+ Tambah Pemilahan</a>
    </div>

    <div class="work-stats">
        <div class="work-stat">
            <span>Total Pemilahan</span>
            <h2>{{ $totalSortings ?? $sortings->count() }}</h2>
        </div>
        <div class="work-stat">
            <span>Menunggu</span>
            <h2>{{ $waitingSortings ?? $sortings->where('status', 'menunggu')->count() }}</h2>
        </div>
        <div class="work-stat">
            <span>Total Berat Dipilah</span>
            <h2>{{ number_format((float) ($totalWeight ?? $sortings->sum('weight')), 2, ',', '.') }} kg</h2>
        </div>
    </div>

    <div class="work-panel">
        <h3>Riwayat Pemilahan Saya</h3>

        <table class="work-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Nama Sampah</th>
                    <th>Jenis</th>
                    <th>Berat</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sortings as $sorting)
                    <tr>
                        <td><strong>{{ $sorting->sorting_code }}</strong></td>
                        <td>{{ $sorting->sorting_date?->format('d/m/Y') }}</td>
                        <td>{{ $sorting->wasteRecord->waste_name ?? '-' }}</td>
                        <td>{{ ucfirst($sorting->waste_type) }}</td>
                        <td>{{ number_format((float) $sorting->weight, 2, ',', '.') }} kg</td>
                        <td>
                            <span class="work-badge status-{{ $sorting->status }}">
                                {{ ucfirst($sorting->status) }}
                            </span>
                        </td>
                        <td>
                            <a class="work-detail" href="{{ route('petugas.pemilahan.show', $sorting) }}">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="work-empty">
                            Belum ada aktivitas pemilahan. Klik Tambah Pemilahan untuk mulai mencatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
