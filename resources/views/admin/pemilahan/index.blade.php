
@extends('layouts.app')

@section('title', 'Data Pemilahan')
@section('page-title', 'Data Pemilahan')

@section('content')
<style>
.sort-page{display:grid;gap:18px;color:#19152F;font-family:'DM Sans',sans-serif}
.sort-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.sort-head h2{font:700 23px 'Space Grotesk';margin:0 0 5px}
.sort-head p{font-size:12px;color:#89849A;margin:0}
.sort-btn{display:inline-flex;align-items:center;padding:10px 15px;background:#7657F6;color:#fff;border-radius:9px;text-decoration:none;font-size:11px;font-weight:700;border:0;cursor:pointer}
.sort-btn:hover{background:#6242E5;color:white}
.sort-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.sort-stat,.sort-panel{background:#fff;border:1px solid #EBE7F5;border-radius:13px;padding:17px}
.sort-stat small{font-size:10px;color:#89849A}
.sort-stat strong{display:block;font:700 23px 'Space Grotesk';margin-top:7px}
.sort-panel{padding:20px}
.sort-panel h3{font:700 15px 'Space Grotesk';margin:0 0 5px}
.sort-muted{font-size:11px;color:#9993AD;margin:0}
.sort-filter{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:9px;margin:17px 0}
.sort-filter input,.sort-filter select{height:38px;width:100%;border:1px solid #E8E5F0;border-radius:8px;padding:0 10px;font:11px 'DM Sans';background:white}
.sort-reset{height:38px;padding:0 12px;display:inline-flex;align-items:center;background:#F1EFF7;color:#625D75;border-radius:8px;text-decoration:none;font-size:11px}
.sort-table-wrap{overflow-x:auto}
.sort-table{width:100%;border-collapse:collapse;min-width:780px}
.sort-table th{background:#F8F7FB;color:#77738D;text-align:left;font-size:10px;padding:12px 10px}
.sort-table td{padding:13px 10px;border-bottom:1px solid #F0EDF5;font-size:11px;color:#55516A}
.sort-table tr:last-child td{border-bottom:0}
.sort-code{color:#7657F6;font-weight:700}
.sort-badge{display:inline-block;padding:5px 9px;border-radius:20px;font-size:10px;font-weight:700;white-space:nowrap}
.sort-organik{background:#E0F8F1;color:#239D80}
.sort-anorganik{background:#EDEBFF;color:#7657F6}
.sort-residu{background:#FFF2DE;color:#B77D20}
.sort-menunggu{background:#FFF2DE;color:#B77D20}
.sort-diproses{background:#E8F2FF;color:#477DCE}
.sort-selesai{background:#E0F8F1;color:#239D80}
.sort-actions{display:flex;gap:5px;align-items:center}
.sort-actions a,.sort-actions button{border:0;border-radius:6px;padding:7px 9px;text-decoration:none;font:600 10px 'DM Sans';cursor:pointer}
.sort-detail{background:#F0EBFF;color:#7657F6}
.sort-edit{background:#E8F6FF;color:#2876A5}
.sort-delete{background:#FFE9ED;color:#D64B65}
.sort-empty{text-align:center;padding:35px!important;color:#9993AD!important}
.sort-pagination{margin-top:16px}
@media(max-width:850px){.sort-stats{grid-template-columns:repeat(2,1fr)}.sort-filter{grid-template-columns:1fr 1fr}}
@media(max-width:500px){.sort-head{align-items:flex-start;flex-direction:column}.sort-filter{grid-template-columns:1fr}.sort-panel{padding:13px}}
</style>

<div class="sort-page">
    <div class="sort-head">
        <div>
            <h2>Data Pemilahan Sampah</h2>
            <p>Kelola dan pantau seluruh aktivitas pemilahan sampah.</p>
        </div>
        <a href="{{ route('admin.pemilahan.create') }}" class="sort-btn">+ Tambah Pemilahan</a>
    </div>

    <section class="sort-stats">
        <div class="sort-stat"><small>Total Aktivitas Pemilahan</small><strong>{{ number_format($totalSortings) }}</strong></div>
        <div class="sort-stat"><small>Total Berat Dipilah</small><strong>{{ number_format((float)$totalWeight,2,',','.') }} <small>kg</small></strong></div>
        <div class="sort-stat"><small>Menunggu</small><strong>{{ number_format($waitingSortings) }}</strong></div>
        <div class="sort-stat"><small>Selesai</small><strong>{{ number_format($completedSortings) }}</strong></div>
    </section>

    <section class="sort-panel">
        <h3>Daftar Aktivitas Pemilahan</h3>
        <p class="sort-muted">Data pemilahan yang tercatat dari seluruh petugas.</p>

        <form method="GET" action="{{ route('admin.pemilahan.index') }}" class="sort-filter">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau petugas...">
            <select name="type">
                <option value="">Semua Jenis</option>
                @foreach(['organik','anorganik','residu'] as $type)
                    <option value="{{ $type }}" @selected(request('type') == $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['menunggu','diproses','selesai'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <div style="display:flex;gap:6px">
                <button class="sort-btn" type="submit">Cari</button>
                <a class="sort-reset" href="{{ route('admin.pemilahan.index') }}">Reset</a>
            </div>
        </form>

        <div class="sort-table-wrap">
            <table class="sort-table">
                <thead>
                    <tr>
                        <th>KODE / TANGGAL</th>
                        <th>DATA SAMPAH</th>
                        <th>JENIS</th>
                        <th>BERAT</th>
                        <th>PETUGAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sortings as $sorting)
                    <tr>
                        <td>
                            <span class="sort-code">{{ $sorting->sorting_code }}</span><br>
                            {{ $sorting->sorting_date?->format('d M Y') }}
                        </td>
                        <td>{{ $sorting->wasteRecord?->waste_name ?? '-' }}</td>
                        <td><span class="sort-badge sort-{{ $sorting->waste_type }}">{{ ucfirst($sorting->waste_type) }}</span></td>
                        <td>{{ number_format((float)$sorting->weight,2,',','.') }} kg</td>
                        <td>{{ $sorting->officer?->name ?? 'Belum ditentukan' }}</td>
                        <td><span class="sort-badge sort-{{ $sorting->status }}">{{ ucfirst($sorting->status) }}</span></td>
                        <td>
                            <div class="sort-actions">
                                <a class="sort-detail" href="{{ route('admin.pemilahan.show',$sorting->id) }}">Detail</a>
                                <a class="sort-edit" href="{{ route('admin.pemilahan.edit',$sorting->id) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.pemilahan.destroy',$sorting->id) }}" onsubmit="return confirm('Hapus data pemilahan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="sort-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="sort-empty">Belum ada data pemilahan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="sort-pagination">{{ $sortings->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
