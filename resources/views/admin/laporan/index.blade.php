@extends('layouts.app')

@section('title', 'Laporan Operasional')
@section('page-title', 'Laporan Operasional')

@section('content')

@php
    use App\Models\WasteRecord;
    use App\Models\WasteTransport;
    use App\Models\WasteSorting;
    use App\Models\WasteRecycling;

    $startDate = request('start_date');
    $endDate = request('end_date');

    $filter = function ($query, $column) use ($startDate, $endDate) {
        if ($startDate) $query->whereDate($column, '>=', $startDate);
        if ($endDate) $query->whereDate($column, '<=', $endDate);
        return $query;
    };

    $wasteQuery = $filter(WasteRecord::query(), 'received_date');
    $transportQuery = $filter(WasteTransport::query(), 'transport_date');
    $sortingQuery = $filter(WasteSorting::query(), 'sorting_date');
    $recyclingQuery = $filter(WasteRecycling::query(), 'recycling_date');

    $totalWaste = $wasteQuery->count();
    $wasteWeight = $wasteQuery->sum('weight');

    $totalTransport = $transportQuery->count();
    $transportDone = (clone $transportQuery)->where('status', 'selesai')->count();

    $totalSorting = $sortingQuery->count();
    $sortingWeight = $sortingQuery->sum('weight');

    $totalRecycling = $recyclingQuery->count();
    $inputWeight = $recyclingQuery->sum('input_weight');
    $outputWeight = $recyclingQuery->sum('output_weight');

    $transportRecords = (clone $transportQuery)->latest('transport_date')->take(8)->get();

    $sortingRecords = (clone $sortingQuery)
        ->with(['wasteRecord', 'officer'])
        ->latest('sorting_date')->take(8)->get();

    $recyclingRecords = (clone $recyclingQuery)
        ->with('officer')
        ->latest('recycling_date')->take(8)->get();

    $wasteRecords = (clone $wasteQuery)->latest('received_date')->take(8)->get();

    $totalActivities = $totalTransport + $totalSorting + $totalRecycling;

    $totalDone = $transportDone
        + (clone $sortingQuery)->where('status', 'selesai')->count()
        + (clone $recyclingQuery)->where('status', 'selesai')->count();

    $progress = $totalActivities > 0
        ? round(($totalDone / $totalActivities) * 100)
        : 0;
@endphp

<style>
.report{
    --blue:#B9DCFF;
    --pink:#F9C9E7;
    --lilac:#D6C8FF;
    --peach:#FFE0CF;
    --ink:#6C5D91;
    --muted:#A49AB8;
    color:var(--ink);
    max-width:1400px;
    margin:auto;
    font-family:'DM Sans',sans-serif;
}
.report-hero{
    padding:30px;
    border-radius:25px;
    background:linear-gradient(120deg,#D6EDFF,#E7E0FF,#FFE2F2);
    border:1px solid white;
    box-shadow:0 12px 30px #B9A9E522;
    margin-bottom:22px;
    position:relative;
    overflow:hidden;
    animation:enter .5s ease;
}
.report-hero:after{
    content:"✦ ✧ ✦";
    position:absolute;
    right:25px;
    top:22px;
    color:white;
    font-size:23px;
    animation:twinkle 3s infinite;
}
.report-hero h2{
    font-family:'Space Grotesk',sans-serif;
    font-size:30px;
    font-weight:800;
    margin:0 0 10px;
    color:#66558D;
}
.report-hero p{
    font-size:12px;
    color:#8A7CAB;
    line-height:1.8;
    max-width:550px;
    margin:0;
}
.report-tag{
    display:inline-block;
    padding:7px 13px;
    border-radius:30px;
    background:#FFFFFFAA;
    color:#907DB8;
    font-size:10px;
    font-weight:800;
    margin-bottom:14px;
}
.report-heading{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
    margin:20px 0 15px;
}
.report-heading h3{
    font-size:16px;
    font-weight:800;
    margin:0 0 5px;
    color:#71618F;
}
.report-heading p{
    font-size:11px;
    color:var(--muted);
    margin:0;
}
.report-btn{
    border:0;
    border-radius:12px;
    padding:11px 16px;
    font-size:11px;
    font-weight:800;
    text-decoration:none;
    cursor:pointer;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    gap:6px;
    transition:transform .2s,box-shadow .2s;
}
.report-btn:hover{transform:translateY(-2px)}
.primary{
    color:white;
    background:linear-gradient(120deg,#72BDF9,#A6A5FF,#D1A9F6);
    box-shadow:0 6px 15px #A99AE633;
}
.light{
    color:#82769F;
    background:#F7F3FF;
    border:1px solid #E9E1F7;
}
.report-filter,.report-card,.report-table-card{
    background:#FFFFFFE8;
    border:1px solid white;
    border-radius:21px;
    padding:20px;
    margin-bottom:18px;
    box-shadow:0 10px 25px #A397D21A;
}
.report-filter form{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    align-items:end;
}
.filter-group{flex:1;min-width:150px}
.filter-group label{
    display:block;
    font-size:10px;
    font-weight:800;
    color:#8980A3;
    margin-bottom:7px;
}
.filter-group input{
    width:100%;
    box-sizing:border-box;
    padding:11px;
    border:1px solid #E8E0F5;
    border-radius:11px;
    background:#FBF9FF;
    color:#62577E;
    outline:none;
}
.filter-group input:focus{
    border-color:#B8A4F1;
    box-shadow:0 0 0 3px #BEADF326;
}
.report-period{
    display:inline-block;
    padding:9px 14px;
    border-radius:30px;
    background:linear-gradient(120deg,#F0F7FF,#F7F0FF,#FFF3FA);
    color:#8676AA;
    border:1px solid #EAE2F8;
    font-size:10px;
    font-weight:800;
    margin-bottom:18px;
}
.report-stats{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px;
}
.report-stat{
    padding:20px;
    border-radius:20px;
    background:white;
    border:1px solid #EEE8F8;
    box-shadow:0 8px 22px #A397D215;
    animation:enter .5s ease both;
    transition:transform .2s;
}
.report-stat:hover{transform:translateY(-4px)}
.report-stat:nth-child(1){background:linear-gradient(145deg,#FFF,#EAF5FF)}
.report-stat:nth-child(2){background:linear-gradient(145deg,#FFF,#FFF0F8)}
.report-stat:nth-child(3){background:linear-gradient(145deg,#FFF,#F0E9FF)}
.report-stat:nth-child(4){background:linear-gradient(145deg,#FFF,#FFF3E9)}
.report-stat small{
    color:#958BAB;
    font-size:10px;
    font-weight:700;
}
.report-stat h2{
    font-family:'Space Grotesk',sans-serif;
    font-size:26px;
    color:#6C5D93;
    margin:12px 0 7px;
    overflow-wrap:anywhere;
}
.report-stat p{
    font-size:10px;
    color:#AAA1BE;
    margin:0;
}
.report-sections{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
}
.report-card h3{
    font-size:14px;
    color:#71618F;
    margin:0 0 15px;
    font-weight:800;
}
.report-metric{
    display:flex;
    justify-content:space-between;
    gap:10px;
    padding:12px 0;
    border-bottom:1px solid #F1EDF8;
    font-size:11px;
}
.report-metric:last-child{border:0}
.report-metric span{color:#9288AA}
.report-metric strong{color:#6B5D91;text-align:right}
.report-progress{
    height:9px;
    border-radius:20px;
    background:#F0EDFA;
    overflow:hidden;
    margin-top:10px;
}
.report-progress div{
    height:100%;
    border-radius:20px;
    background:linear-gradient(90deg,#9DDAFF,#AFA8FF,#F1B9DE);
    transition:width .6s ease;
}
.report-table-wrap{
    overflow-x:auto;
    border:1px solid #F0EBF8;
    border-radius:13px;
}
.report-table{
    width:100%;
    min-width:600px;
    border-collapse:collapse;
}
.report-table th{
    background:linear-gradient(120deg,#EAF5FF,#F1EBFF,#FFF0F8);
    color:#8577A5;
    padding:13px;
    text-align:left;
    font-size:10px;
    white-space:nowrap;
}
.report-table td{
    padding:13px;
    font-size:11px;
    color:#72668D;
    border-bottom:1px solid #F2EDF8;
}
.report-table tbody tr:hover td{background:#F8F6FF}
.report-table tbody tr:last-child td{border:0}
.report-table td:first-child{font-weight:800;color:#8272AD}
.report-badge{
    display:inline-block;
    padding:6px 10px;
    border-radius:20px;
    font-size:10px;
    font-weight:800;
    white-space:nowrap;
}
.selesai{background:#E2FFF4;color:#429A82}
.menunggu{background:#FFF4E3;color:#C28B4D}
.diproses{background:#F0E9FF;color:#8C70C8}
.default-status{background:#EAF4FF;color:#7198C5}
.report-empty{
    text-align:center;
    padding:25px!important;
    color:#A59AB8!important;
}
.report-footer{
    text-align:center;
    color:#B1A6C8;
    font-size:10px;
    padding:15px;
}
@keyframes enter{
    from{opacity:0;transform:translateY(10px)}
    to{opacity:1;transform:translateY(0)}
}
@keyframes twinkle{
    0%,100%{opacity:.5}
    50%{opacity:1}
}
@media(max-width:900px){
    .report-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:600px){
    .report-hero{padding:23px 18px}
    .report-hero h2{font-size:25px}
    .report-sections{grid-template-columns:1fr}
    .report-filter form{display:grid;grid-template-columns:1fr}
    .filter-group{min-width:0}
    .report-filter form .report-btn{width:100%}
    .report-stats{gap:10px}
    .report-stat{padding:15px}
    .report-stat h2{font-size:21px}
}
@media(prefers-reduced-motion:reduce){
    .report-hero,.report-stat,.report-hero:after{animation:none}
    .report-stat,.report-btn,.report-progress div{transition:none}
}
@media print{
    .report-filter,.report-actions{display:none!important}
    .report-hero,.report-stat,.report-card,.report-table-card{
        box-shadow:none!important;
        break-inside:avoid;
    }
    .report-table-wrap{overflow:visible}
    .report-table{min-width:0}
}
</style>

<div class="report">

    <section class="report-hero">
        <div class="report-tag">SIPEKA · ADMIN</div>
        <h2>Laporan Operasional</h2>
        <p>
            Pantau seluruh aktivitas pengelolaan sampah mulai dari data masuk,
            pengangkutan, pemilahan, hingga proses daur ulang.
        </p>
    </section>

    <div class="report-heading">
        <div>
            <h3>Ringkasan Dashboard</h3>
            <p>Statistik utama operasional SIPEKA.</p>
        </div>

        <button onclick="window.print()" class="report-btn primary">
            ✦ Cetak Laporan
        </button>
    </div>

    <div class="report-filter">
        <div class="report-heading">
            <div>
                <h3>Filter Periode</h3>
                <p>Pilih tanggal untuk menampilkan data laporan.</p>
            </div>
        </div>

        <form action="{{ route('admin.laporan') }}" method="GET">
            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}">
            </div>

            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}">
            </div>

            <button class="report-btn primary">✦ Filter</button>

            <a href="{{ route('admin.laporan') }}" class="report-btn light">
                Reset
            </a>
        </form>
    </div>

    <div class="report-period">
        ✦ Periode:
        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal Data' }}
        -
        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
    </div>

    <div class="report-stats">
        <div class="report-stat">
            <small>Total Data Sampah</small>
            <h2>{{ number_format($totalWaste) }}</h2>
            <p>Catatan sampah masuk</p>
        </div>

        <div class="report-stat">
            <small>Berat Sampah Masuk</small>
            <h2>{{ number_format((float)$wasteWeight,2,',','.') }}</h2>
            <p>Kilogram</p>
        </div>

        <div class="report-stat">
            <small>Total Pengangkutan</small>
            <h2>{{ number_format($totalTransport) }}</h2>
            <p>{{ $transportDone }} selesai</p>
        </div>

        <div class="report-stat">
            <small>Total Aktivitas</small>
            <h2>{{ number_format($totalActivities) }}</h2>
            <p>Pengangkutan, pemilahan, daur ulang</p>
        </div>
    </div>

    <div class="report-heading">
        <div>
            <h3>Rekapitulasi Aktivitas</h3>
            <p>Ringkasan proses operasional.</p>
        </div>
    </div>

    <div class="report-sections">

        <div class="report-card">
            <h3>✧ Rekap Pemilahan</h3>

            <div class="report-metric">
                <span>Total Aktivitas</span>
                <strong>{{ $totalSorting }}</strong>
            </div>

            <div class="report-metric">
                <span>Berat Dipilah</span>
                <strong>{{ number_format((float)$sortingWeight,2,',','.') }} kg</strong>
            </div>

            <div class="report-metric">
                <span>Selesai</span>
                <strong>{{ (clone $sortingQuery)->where('status','selesai')->count() }}</strong>
            </div>
        </div>

        <div class="report-card">
            <h3>✦ Rekap Daur Ulang</h3>

            <div class="report-metric">
                <span>Total Aktivitas</span>
                <strong>{{ $totalRecycling }}</strong>
            </div>

            <div class="report-metric">
                <span>Berat Bahan Masuk</span>
                <strong>{{ number_format((float)$inputWeight,2,',','.') }} kg</strong>
            </div>

            <div class="report-metric">
                <span>Berat Hasil</span>
                <strong>{{ number_format((float)$outputWeight,2,',','.') }} kg</strong>
            </div>

            <div class="report-metric">
                <span>Selesai</span>
                <strong>{{ (clone $recyclingQuery)->where('status','selesai')->count() }}</strong>
            </div>
        </div>

        <div class="report-card">
            <h3>✧ Pengangkutan</h3>

            <div class="report-metric">
                <span>Total Pengangkutan</span>
                <strong>{{ $totalTransport }}</strong>
            </div>

            <div class="report-metric">
                <span>Selesai</span>
                <strong>{{ $transportDone }}</strong>
            </div>

            <div class="report-metric">
                <span>Belum Selesai</span>
                <strong>{{ $totalTransport - $transportDone }}</strong>
            </div>

            <div class="report-progress">
                <div style="width:{{ $totalTransport > 0 ? round(($transportDone / $totalTransport) * 100) : 0 }}%"></div>
            </div>
        </div>

        <div class="report-card">
            <h3>✦ Progress Operasional</h3>

            <div class="report-metric">
                <span>Total Aktivitas</span>
                <strong>{{ $totalActivities }}</strong>
            </div>

            <div class="report-metric">
                <span>Aktivitas Selesai</span>
                <strong>{{ $totalDone }}</strong>
            </div>

            <div class="report-metric">
                <span>Tingkat Penyelesaian</span>
                <strong>{{ $progress }}%</strong>
            </div>

            <div class="report-progress">
                <div style="width:{{ $progress }}%"></div>
            </div>
        </div>

    </div>

    @php
        $tables = [
            [
                'title' => 'Riwayat Pengangkutan',
                'records' => $transportRecords,
                'headers' => ['Kode','Tanggal','Asal','Tujuan','Petugas','Status'],
                'fields' => ['transport_code','transport_date','origin','destination','driver_name','status'],
            ],
        ];
    @endphp

    <div class="report-table-card">
        <div class="report-heading">
            <div>
                <h3>Riwayat Pengangkutan</h3>
                <p>Aktivitas pengangkutan terbaru.</p>
            </div>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transportRecords as $item)
                        <tr>
                            <td>{{ $item->transport_code }}</td>
                            <td>{{ $item->transport_date?->format('d/m/Y') }}</td>
                            <td>{{ $item->origin }}</td>
                            <td>{{ $item->destination }}</td>
                            <td>{{ $item->driver_name }}</td>
                            <td>
                                <span class="report-badge {{ in_array($item->status,['selesai','menunggu','diproses']) ? $item->status : 'default-status' }}">
                                    {{ ucfirst(str_replace('_',' ',$item->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="report-empty">✧ Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="report-table-card">
        <div class="report-heading">
            <div>
                <h3>Riwayat Pemilahan</h3>
                <p>Aktivitas pemilahan terbaru.</p>
            </div>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Nama Sampah</th>
                        <th>Jenis</th>
                        <th>Berat</th>
                        <th>Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sortingRecords as $item)
                        <tr>
                            <td>{{ $item->sorting_code }}</td>
                            <td>{{ $item->sorting_date?->format('d/m/Y') }}</td>
                            <td>{{ $item->wasteRecord->waste_name ?? '-' }}</td>
                            <td>{{ ucfirst($item->waste_type) }}</td>
                            <td>{{ number_format((float)$item->weight,2,',','.') }} kg</td>
                            <td>{{ $item->officer->name ?? '-' }}</td>
                            <td>
                                <span class="report-badge {{ in_array($item->status,['selesai','menunggu','diproses']) ? $item->status : 'default-status' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="report-empty">✧ Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="report-table-card">
        <div class="report-heading">
            <div>
                <h3>Riwayat Daur Ulang</h3>
                <p>Aktivitas pengolahan material terbaru.</p>
            </div>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Material</th>
                        <th>Berat Masuk</th>
                        <th>Hasil</th>
                        <th>Berat Hasil</th>
                        <th>Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recyclingRecords as $item)
                        <tr>
                            <td>{{ $item->recycling_code }}</td>
                            <td>{{ $item->recycling_date?->format('d/m/Y') }}</td>
                            <td>{{ $item->material_name }}</td>
                            <td>{{ number_format((float)$item->input_weight,2,',','.') }} kg</td>
                            <td>{{ $item->output_name }}</td>
                            <td>{{ number_format((float)$item->output_weight,2,',','.') }} kg</td>
                            <td>{{ $item->officer->name ?? '-' }}</td>
                            <td>
                                <span class="report-badge {{ in_array($item->status,['selesai','menunggu','diproses']) ? $item->status : 'default-status' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="report-empty">✧ Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="report-table-card">
        <div class="report-heading">
            <div>
                <h3>Data Sampah Masuk</h3>
                <p>Catatan sampah terbaru.</p>
            </div>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Nama Sampah</th>
                        <th>Jenis</th>
                        <th>Sumber</th>
                        <th>Berat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wasteRecords as $item)
                        <tr>
                            <td>{{ $item->waste_code }}</td>
                            <td>{{ $item->received_date?->format('d/m/Y') }}</td>
                            <td>{{ $item->waste_name }}</td>
                            <td>{{ ucfirst($item->waste_type) }}</td>
                            <td>{{ $item->source }}</td>
                            <td>{{ number_format((float)$item->weight,2,',','.') }} kg</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="report-empty">✧ Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="report-footer">
        SIPEKA GALAXY DREAMLAND ✦ Laporan Operasional Admin
    </div>

</div>

@endsection