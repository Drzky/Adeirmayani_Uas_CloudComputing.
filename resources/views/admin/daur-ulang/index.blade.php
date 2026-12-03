
@extends('layouts.app')

@section('title', 'Data Daur Ulang')
@section('page-title', 'Data Daur Ulang')

@section('content')
<style>
.recycle-page{display:grid;gap:18px;color:#19152F;font-family:'DM Sans',sans-serif}
.recycle-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.recycle-head h2{font:700 23px 'Space Grotesk';margin:0 0 5px}
.recycle-head p{font-size:12px;color:#89849A;margin:0}
.recycle-btn{display:inline-flex;align-items:center;padding:10px 15px;background:#239D80;color:white;border-radius:9px;text-decoration:none;font-size:11px;font-weight:700;border:0;cursor:pointer}
.recycle-btn:hover{background:#16866D;color:white}
.recycle-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.recycle-stat,.recycle-panel{background:white;border:1px solid #EBE7F5;border-radius:13px;padding:17px}
.recycle-stat small{font-size:10px;color:#89849A}
.recycle-stat strong{display:block;font:700 22px 'Space Grotesk';margin-top:7px}
.recycle-panel{padding:20px}
.recycle-panel h3{font:700 15px 'Space Grotesk';margin:0 0 5px}
.recycle-muted{font-size:11px;color:#9993AD;margin:0}
.recycle-filter{display:grid;grid-template-columns:2fr 1fr auto;gap:9px;margin:17px 0}
.recycle-filter input,.recycle-filter select{height:38px;width:100%;border:1px solid #E8E5F0;border-radius:8px;padding:0 10px;font:11px 'DM Sans';background:white}
.recycle-reset{height:38px;padding:0 12px;display:inline-flex;align-items:center;background:#F1EFF7;color:#625D75;border-radius:8px;text-decoration:none;font-size:11px}
.recycle-table-wrap{overflow-x:auto}
.recycle-table{width:100%;border-collapse:collapse;min-width:800px}
.recycle-table th{background:#F8F7FB;color:#77738D;text-align:left;font-size:10px;padding:12px 10px}
.recycle-table td{padding:13px 10px;border-bottom:1px solid #F0EDF5;font-size:11px;color:#55516A}
.recycle-table tr:last-child td{border-bottom:0}
.recycle-code{color:#239D80;font-weight:700}
.recycle-badge{display:inline-block;padding:5px 9px;border-radius:20px;font-size:10px;font-weight:700;white-space:nowrap}
.recycle-menunggu{background:#FFF2DE;color:#B77D20}
.recycle-diproses{background:#E8F2FF;color:#477DCE}
.recycle-selesai{background:#E0F8F1;color:#239D80}
.recycle-actions{display:flex;gap:5px;align-items:center}
.recycle-actions a,.recycle-actions button{border:0;border-radius:6px;padding:7px 9px;text-decoration:none;font:600 10px 'DM Sans';cursor:pointer}
.recycle-detail{background:#E0F8F1;color:#16866D}
.recycle-edit{background:#E8F6FF;color:#2876A5}
.recycle-delete{background:#FFE9ED;color:#D64B65}
.recycle-empty{text-align:center;padding:35px!important;color:#9993AD!important}
.recycle-pagination{margin-top:16px}
@media(max-width:850px){.recycle-stats{grid-template-columns:repeat(2,1fr)}.recycle-filter{grid-template-columns:1fr 1fr}}
@media(max-width:500px){.recycle-head{align-items:flex-start;flex-direction:column}.recycle-filter{grid-template-columns:1fr}.recycle-panel{padding:13px}}
</style>

<div class="recycle-page">
    <div class="recycle-head">
        <div>
            <h2>Data Daur Ulang</h2>
            <p>Pantau proses pengolahan dan hasil daur ulang sampah.</p>
        </div>
        <a href="{{ route('admin.daur-ulang.create') }}" class="recycle-btn">+ Tambah Daur Ulang</a>
    </div>

    <section class="recycle-stats">
        <div class="recycle-stat"><small>Total Aktivitas</small><strong>{{ number_format($totalRecyclings) }}</strong></div>
        <div class="recycle-stat"><small>Total Bahan Diolah</small><strong>{{ number_format((float)$totalInputWeight,2,',','.') }} <small>kg</small></strong></div>
        <div class="recycle-stat"><small>Total Hasil Daur Ulang</small><strong>{{ number_format((float)$totalOutputWeight,2,',','.') }} <small>kg</small></strong></div>
        <div class="recycle-stat"><small>Proses Selesai</small><strong>{{ number_format($completedRecyclings) }}</strong></div>
    </section>

    <section class="recycle-panel">
        <h3>Daftar Aktivitas Daur Ulang</h3>
        <p class="recycle-muted">Catatan bahan yang diproses dan hasil pengolahannya.</p>

        <form method="GET" action="{{ route('admin.daur-ulang.index') }}" class="recycle-filter">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, bahan, hasil, atau petugas...">
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['menunggu','diproses','selesai'] as $status)
                    <option value="{{ $status }}" @selected(request('status')==$status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <div style="display:flex;gap:6px">
                <button type="submit" class="recycle-btn">Cari</button>
                <a href="{{ route('admin.daur-ulang.index') }}" class="recycle-reset">Reset</a>
            </div>
        </form>

        <div class="recycle-table-wrap">
            <table class="recycle-table">
                <thead>
                    <tr>
                        <th>KODE / TANGGAL</th>
                        <th>BAHAN DIOLAH</th>
                        <th>BERAT MASUK</th>
                        <th>HASIL PENGOLAHAN</th>
                        <th>BERAT HASIL</th>
                        <th>PETUGAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($recyclings as $recycling)
                    <tr>
                        <td>
                            <span class="recycle-code">{{ $recycling->recycling_code }}</span><br>
                            {{ $recycling->recycling_date?->format('d M Y') }}
                        </td>
                        <td>{{ $recycling->material_name }}</td>
                        <td>{{ number_format((float)$recycling->input_weight,2,',','.') }} kg</td>
                        <td>{{ $recycling->output_name }}</td>
                        <td>{{ number_format((float)$recycling->output_weight,2,',','.') }} kg</td>
                        <td>{{ $recycling->officer?->name ?? 'Belum ditentukan' }}</td>
                        <td><span class="recycle-badge recycle-{{ $recycling->status }}">{{ ucfirst($recycling->status) }}</span></td>
                        <td>
                            <div class="recycle-actions">
                                <a class="recycle-detail" href="{{ route('admin.daur-ulang.show',$recycling->id) }}">Detail</a>
                                <a class="recycle-edit" href="{{ route('admin.daur-ulang.edit',$recycling->id) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.daur-ulang.destroy',$recycling->id) }}" onsubmit="return confirm('Hapus data daur ulang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="recycle-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="recycle-empty">Belum ada aktivitas daur ulang.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="recycle-pagination">{{ $recyclings->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
