
@extends('layouts.app')

@section('title', 'Daur Ulang')

@section('content')
<style>
    .recycle-page { color:#19152F; }
    .recycle-heading { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:24px; flex-wrap:wrap; }
    .recycle-heading h1 { font-size:25px; font-weight:800; margin:0 0 6px; }
    .recycle-heading p { color:#77738A; margin:0; font-size:14px; }
    .recycle-btn { background:#36BFA9; color:white; padding:11px 17px; border-radius:10px; text-decoration:none; font-weight:700; font-size:13px; }
    .recycle-btn:hover { background:#249E8B; color:white; }
    .recycle-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; margin-bottom:22px; }
    .recycle-stat { background:white; border:1px solid #ECE9F5; border-radius:14px; padding:18px; }
    .recycle-stat span { color:#77738A; font-size:12px; }
    .recycle-stat h2 { font-size:23px; margin:8px 0 0; font-weight:800; }
    .recycle-panel { background:white; border:1px solid #ECE9F5; border-radius:14px; padding:20px; }
    .recycle-panel h3 { font-size:16px; font-weight:800; margin:0 0 17px; }
    .recycle-table { width:100%; border-collapse:collapse; }
    .recycle-table th { color:#77738A; font-size:11px; text-transform:uppercase; letter-spacing:.5px; text-align:left; padding:12px 10px; background:#F8F7FC; }
    .recycle-table td { padding:14px 10px; border-bottom:1px solid #F0EEF6; font-size:13px; }
    .recycle-table tr:last-child td { border-bottom:0; }
    .recycle-badge { display:inline-block; padding:5px 9px; border-radius:20px; font-size:11px; font-weight:700; }
    .recycle-menunggu { background:#FFF3D8; color:#A66A00; }
    .recycle-diproses { background:#EEE9FF; color:#6848D8; }
    .recycle-selesai { background:#DDF8F1; color:#16866F; }
    .recycle-detail { color:#269B88; font-weight:700; text-decoration:none; }
    .recycle-empty { text-align:center; color:#89859A; padding:35px 10px !important; }
    @media(max-width:700px) {
        .recycle-stats { grid-template-columns:1fr; }
        .recycle-panel { overflow-x:auto; }
        .recycle-table { min-width:650px; }
    }
</style>

<div class="recycle-page">
    <div class="recycle-heading">
        <div>
            <h1>Daur Ulang</h1>
            <p>Catat hasil pengolahan sampah menjadi material atau produk baru.</p>
        </div>
        <a href="{{ route('petugas.daur-ulang.create') }}" class="recycle-btn">+ Tambah Daur Ulang</a>
    </div>

    <div class="recycle-stats">
        <div class="recycle-stat">
            <span>Total Aktivitas</span>
            <h2>{{ $recyclings->count() }}</h2>
        </div>
        <div class="recycle-stat">
            <span>Total Berat Masuk</span>
            <h2>{{ number_format((float) $recyclings->sum('input_weight'), 2, ',', '.') }} kg</h2>
        </div>
        <div class="recycle-stat">
            <span>Total Hasil Daur Ulang</span>
            <h2>{{ number_format((float) $recyclings->sum('output_weight'), 2, ',', '.') }} kg</h2>
        </div>
    </div>

    <div class="recycle-panel">
        <h3>Riwayat Daur Ulang Saya</h3>

        <table class="recycle-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Material</th>
                    <th>Berat Masuk</th>
                    <th>Hasil</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recyclings as $recycling)
                    <tr>
                        <td><strong>{{ $recycling->recycling_code }}</strong></td>
                        <td>{{ $recycling->recycling_date?->format('d/m/Y') }}</td>
                        <td>{{ $recycling->material_name }}</td>
                        <td>{{ number_format((float) $recycling->input_weight, 2, ',', '.') }} kg</td>
                        <td>
                            {{ $recycling->output_name }}
                            <br>
                            <small>{{ number_format((float) $recycling->output_weight, 2, ',', '.') }} kg</small>
                        </td>
                        <td>
                            <span class="recycle-badge recycle-{{ $recycling->status }}">
                                {{ ucfirst($recycling->status) }}
                            </span>
                        </td>
                        <td>
                            <a class="recycle-detail" href="{{ route('petugas.daur-ulang.show', $recycling) }}">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="recycle-empty">
                            Belum ada aktivitas daur ulang yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
