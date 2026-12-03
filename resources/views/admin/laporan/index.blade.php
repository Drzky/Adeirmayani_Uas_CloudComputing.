
@extends('layouts.app')

@section('title', 'Laporan Operasional Admin')
@section('page-title', 'Laporan Operasional')

@section('content')

@php
    use App\Models\WasteRecord;
    use App\Models\WasteTransport;
    use App\Models\WasteSorting;
    use App\Models\WasteRecycling;

    $startDate = request('start_date');
    $endDate = request('end_date');

    // Query data sampah
    $wasteQuery = WasteRecord::query();

    if ($startDate) {
        $wasteQuery->whereDate('received_date', '>=', $startDate);
    }

    if ($endDate) {
        $wasteQuery->whereDate('received_date', '<=', $endDate);
    }

    $totalWasteRecords = (clone $wasteQuery)->count();
    $totalWasteWeight = (clone $wasteQuery)->sum('weight');
    $wasteRecords = (clone $wasteQuery)->latest('received_date')->take(8)->get();

    // Query pengangkutan
    $transportQuery = WasteTransport::query();

    if ($startDate) {
        $transportQuery->whereDate('transport_date', '>=', $startDate);
    }

    if ($endDate) {
        $transportQuery->whereDate('transport_date', '<=', $endDate);
    }

    $totalTransports = (clone $transportQuery)->count();
    $completedTransports = (clone $transportQuery)->where('status', 'selesai')->count();
    $transportRecords = (clone $transportQuery)->latest('transport_date')->take(8)->get();

    // Query pemilahan
    $sortingQuery = WasteSorting::query();

    if ($startDate) {
        $sortingQuery->whereDate('sorting_date', '>=', $startDate);
    }

    if ($endDate) {
        $sortingQuery->whereDate('sorting_date', '<=', $endDate);
    }

    $totalSortings = (clone $sortingQuery)->count();
    $totalSortingWeight = (clone $sortingQuery)->sum('weight');
    $sortingRecords = (clone $sortingQuery)
        ->with(['wasteRecord', 'officer'])
        ->latest('sorting_date')
        ->take(8)
        ->get();

    // Query daur ulang
    $recyclingQuery = WasteRecycling::query();

    if ($startDate) {
        $recyclingQuery->whereDate('recycling_date', '>=', $startDate);
    }

    if ($endDate) {
        $recyclingQuery->whereDate('recycling_date', '<=', $endDate);
    }

    $totalRecyclings = (clone $recyclingQuery)->count();
    $totalInputWeight = (clone $recyclingQuery)->sum('input_weight');
    $totalOutputWeight = (clone $recyclingQuery)->sum('output_weight');
    $recyclingRecords = (clone $recyclingQuery)
        ->with('officer')
        ->latest('recycling_date')
        ->take(8)
        ->get();

    $totalCompleted = $completedTransports
        + (clone $sortingQuery)->where('status', 'selesai')->count()
        + (clone $recyclingQuery)->where('status', 'selesai')->count();

    $totalActivities = $totalTransports + $totalSortings + $totalRecyclings;

    $completionRate = $totalActivities > 0
        ? round(($totalCompleted / $totalActivities) * 100)
        : 0;
@endphp

<style>
    .admin-report { color:#19152F; }

    .report-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        flex-wrap:wrap;
        margin-bottom:23px;
    }

    .report-heading h2 {
        font-size:25px;
        font-weight:800;
        margin:0 0 6px;
    }

    .report-heading p {
        color:#89859A;
        font-size:13px;
        margin:0;
    }

    .report-actions {
        display:flex;
        gap:9px;
        flex-wrap:wrap;
    }

    .report-btn {
        border:0;
        border-radius:9px;
        padding:10px 15px;
        font-size:12px;
        font-weight:700;
        text-decoration:none;
        cursor:pointer;
    }

    .report-btn-primary {
        background:#7657F6;
        color:white;
    }

    .report-btn-light {
        background:white;
        color:#625D73;
        border:1px solid #E8E4F1;
    }

    .report-filter {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:17px;
        margin-bottom:20px;
    }

    .report-filter form {
        display:flex;
        align-items:end;
        gap:12px;
        flex-wrap:wrap;
    }

    .filter-group {
        flex:1;
        min-width:160px;
    }

    .filter-group label {
        display:block;
        font-size:11px;
        font-weight:700;
        margin-bottom:7px;
        color:#77738A;
    }

    .filter-group input {
        width:100%;
        border:1px solid #E6E2EF;
        border-radius:8px;
        padding:10px;
        font-size:12px;
        color:#19152F;
    }

    .report-stats {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:14px;
        margin-bottom:20px;
    }

    .report-stat {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:18px;
    }

    .report-stat-label {
        color:#89859A;
        font-size:11px;
    }

    .report-stat-value {
        font-size:24px;
        font-weight:800;
        margin:9px 0 4px;
        overflow-wrap:anywhere;
    }

    .report-stat-note {
        color:#9993AD;
        font-size:10px;
    }

    .report-sections {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:16px;
        margin-bottom:20px;
    }

    .report-card {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:19px;
        min-width:0;
    }

    .report-card h3 {
        font-size:15px;
        font-weight:800;
        margin:0 0 5px;
    }

    .report-card-subtitle {
        font-size:11px;
        color:#9993AD;
        margin-bottom:17px;
    }

    .report-metric {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:10px;
        padding:11px 0;
        border-bottom:1px solid #F0EEF6;
        font-size:12px;
    }

    .report-metric:last-child {
        border-bottom:0;
    }

    .report-metric span {
        color:#77738A;
    }

    .report-metric strong {
        font-weight:800;
        text-align:right;
    }

    .report-progress {
        height:8px;
        background:#F0EEF6;
        border-radius:20px;
        overflow:hidden;
        margin-top:12px;
    }

    .report-progress div {
        height:100%;
        background:#36DCC0;
        border-radius:20px;
    }

    .report-table-card {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:19px;
        margin-bottom:18px;
    }

    .report-table-card h3 {
        font-size:15px;
        font-weight:800;
        margin:0 0 15px;
    }

    .report-table-wrap {
        overflow-x:auto;
    }

    .report-table {
        width:100%;
        border-collapse:collapse;
        min-width:600px;
    }

    .report-table th {
        background:#F8F7FC;
        color:#89859A;
        font-size:10px;
        text-align:left;
        padding:12px 10px;
        text-transform:uppercase;
    }

    .report-table td {
        border-bottom:1px solid #F0EEF6;
        padding:12px 10px;
        font-size:12px;
    }

    .report-table tr:last-child td {
        border-bottom:0;
    }

    .report-badge {
        display:inline-block;
        padding:5px 9px;
        border-radius:20px;
        font-size:10px;
        font-weight:700;
    }

    .report-badge.selesai {
        background:#DDF8F1;
        color:#16866F;
    }

    .report-badge.menunggu,
    .report-badge.dijadwalkan {
        background:#FFF3D8;
        color:#A66A00;
    }

    .report-badge.diproses,
    .report-badge.dalam_perjalanan {
        background:#EEE9FF;
        color:#6848D8;
    }

    .report-empty {
        text-align:center;
        color:#9993AD;
        padding:25px !important;
    }

    .report-period {
        color:#7657F6;
        font-size:11px;
        font-weight:700;
        margin-bottom:15px;
    }

    @media(max-width:900px) {
        .report-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }

    @media(max-width:600px) {
        .report-sections { grid-template-columns:1fr; }
        .report-stats { gap:9px; }
        .report-stat { padding:13px; }
        .report-stat-value { font-size:20px; }
    }

    @media print {
        body { background:white !important; }
        .sidebar, .topbar, .report-filter, .report-actions {
            display:none !important;
        }
        .main-content { margin:0 !important; }
        .page-content { padding:0 !important; }
        .report-card, .report-stat, .report-table-card {
            break-inside:avoid;
            border:1px solid #ddd;
        }
    }
</style>

<div class="admin-report">

    <div class="report-heading">
        <div>
            <h2>Laporan Operasional</h2>
            <p>Rekapitulasi seluruh aktivitas pengelolaan sampah SIPEKA.</p>
        </div>

        <div class="report-actions">
            <button type="button" onclick="window.print()" class="report-btn report-btn-primary">
                Cetak Laporan
            </button>
        </div>
    </div>

    <div class="report-filter">
        <form action="{{ route('admin.laporan') }}" method="GET">

            <div class="filter-group">
                <label for="start_date">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date"
                       value="{{ $startDate }}">
            </div>

            <div class="filter-group">
                <label for="end_date">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date"
                       value="{{ $endDate }}">
            </div>

            <button type="submit" class="report-btn report-btn-primary">
                Terapkan Filter
            </button>

            <a href="{{ route('admin.laporan') }}" class="report-btn report-btn-light">
                Reset
            </a>
        </form>
    </div>

    <div class="report-period">
        Periode:
        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal data' }}
        -
        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
    </div>

    {{-- RINGKASAN UTAMA --}}

    <div class="report-stats">

        <div class="report-stat">
            <div class="report-stat-label">Total Data Sampah</div>
            <div class="report-stat-value">{{ number_format($totalWasteRecords) }}</div>
            <div class="report-stat-note">Catatan sampah masuk</div>
        </div>

        <div class="report-stat">
            <div class="report-stat-label">Berat Sampah Masuk</div>
            <div class="report-stat-value">
                {{ number_format((float)$totalWasteWeight, 2, ',', '.') }}
            </div>
            <div class="report-stat-note">Kilogram</div>
        </div>

        <div class="report-stat">
            <div class="report-stat-label">Total Pengangkutan</div>
            <div class="report-stat-value">{{ number_format($totalTransports) }}</div>
            <div class="report-stat-note">{{ $completedTransports }} selesai</div>
        </div>

        <div class="report-stat">
            <div class="report-stat-label">Total Aktivitas Operasional</div>
            <div class="report-stat-value">{{ number_format($totalActivities) }}</div>
            <div class="report-stat-note">Pengangkutan, pemilahan, dan daur ulang</div>
        </div>

    </div>

    {{-- REKAP SETIAP KEGIATAN --}}

    <div class="report-sections">

        <div class="report-card">
            <h3>Rekap Pemilahan</h3>
            <div class="report-card-subtitle">Ringkasan aktivitas pemilahan sampah</div>

            <div class="report-metric">
                <span>Total aktivitas</span>
                <strong>{{ number_format($totalSortings) }}</strong>
            </div>

            <div class="report-metric">
                <span>Total berat dipilah</span>
                <strong>{{ number_format((float)$totalSortingWeight, 2, ',', '.') }} kg</strong>
            </div>

            <div class="report-metric">
                <span>Selesai</span>
                <strong>{{ (clone $sortingQuery)->where('status', 'selesai')->count() }}</strong>
            </div>

            <div class="report-metric">
                <span>Menunggu</span>
                <strong>{{ (clone $sortingQuery)->where('status', 'menunggu')->count() }}</strong>
            </div>
        </div>

        <div class="report-card">
            <h3>Rekap Daur Ulang</h3>
            <div class="report-card-subtitle">Ringkasan hasil pengolahan sampah</div>

            <div class="report-metric">
                <span>Total aktivitas</span>
                <strong>{{ number_format($totalRecyclings) }}</strong>
            </div>

            <div class="report-metric">
                <span>Berat bahan masuk</span>
                <strong>{{ number_format((float)$totalInputWeight, 2, ',', '.') }} kg</strong>
            </div>

            <div class="report-metric">
                <span>Berat hasil daur ulang</span>
                <strong>{{ number_format((float)$totalOutputWeight, 2, ',', '.') }} kg</strong>
            </div>

            <div class="report-metric">
                <span>Selesai</span>
                <strong>{{ (clone $recyclingQuery)->where('status', 'selesai')->count() }}</strong>
            </div>
        </div>

        <div class="report-card">
            <h3>Status Pengangkutan</h3>
            <div class="report-card-subtitle">Persentase penyelesaian pengangkutan</div>

            <div class="report-metric">
                <span>Total pengangkutan</span>
                <strong>{{ $totalTransports }}</strong>
            </div>

            <div class="report-metric">
                <span>Pengangkutan selesai</span>
                <strong>{{ $completedTransports }}</strong>
            </div>

            <div class="report-metric">
                <span>Belum selesai</span>
                <strong>{{ $totalTransports - $completedTransports }}</strong>
            </div>

            <div class="report-progress">
                <div style="width:{{ $totalTransports > 0 ? round(($completedTransports / $totalTransports) * 100) : 0 }}%"></div>
            </div>
        </div>

        <div class="report-card">
            <h3>Penyelesaian Operasional</h3>
            <div class="report-card-subtitle">Persentase aktivitas yang sudah selesai</div>

            <div class="report-metric">
                <span>Total aktivitas</span>
                <strong>{{ $totalActivities }}</strong>
            </div>

            <div class="report-metric">
                <span>Aktivitas selesai</span>
                <strong>{{ $totalCompleted }}</strong>
            </div>

            <div class="report-metric">
                <span>Tingkat penyelesaian</span>
                <strong>{{ $completionRate }}%</strong>
            </div>

            <div class="report-progress">
                <div style="width:{{ $completionRate }}%"></div>
            </div>
        </div>

    </div>

    {{-- TABEL PENGANGKUTAN --}}

    <div class="report-table-card">
        <h3>Riwayat Pengangkutan Terbaru</h3>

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
                    @forelse($transportRecords as $transport)
                        <tr>
                            <td>{{ $transport->transport_code }}</td>
                            <td>{{ $transport->transport_date?->format('d/m/Y') }}</td>
                            <td>{{ $transport->origin }}</td>
                            <td>{{ $transport->destination }}</td>
                            <td>{{ $transport->driver_name }}</td>
                            <td>
                                <span class="report-badge {{ $transport->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $transport->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="report-empty">Belum ada data pengangkutan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TABEL PEMILAHAN --}}

    <div class="report-table-card">
        <h3>Riwayat Pemilahan Terbaru</h3>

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
                    @forelse($sortingRecords as $sorting)
                        <tr>
                            <td>{{ $sorting->sorting_code }}</td>
                            <td>{{ $sorting->sorting_date?->format('d/m/Y') }}</td>
                            <td>{{ $sorting->wasteRecord->waste_name ?? '-' }}</td>
                            <td>{{ ucfirst($sorting->waste_type) }}</td>
                            <td>{{ number_format((float)$sorting->weight, 2, ',', '.') }} kg</td>
                            <td>{{ $sorting->officer->name ?? '-' }}</td>
                            <td>
                                <span class="report-badge {{ $sorting->status }}">
                                    {{ ucfirst($sorting->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="report-empty">Belum ada data pemilahan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TABEL DAUR ULANG --}}

    <div class="report-table-card">
        <h3>Riwayat Daur Ulang Terbaru</h3>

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
                    @forelse($recyclingRecords as $recycling)
                        <tr>
                            <td>{{ $recycling->recycling_code }}</td>
                            <td>{{ $recycling->recycling_date?->format('d/m/Y') }}</td>
                            <td>{{ $recycling->material_name }}</td>
                            <td>{{ number_format((float)$recycling->input_weight, 2, ',', '.') }} kg</td>
                            <td>{{ $recycling->output_name }}</td>
                            <td>{{ number_format((float)$recycling->output_weight, 2, ',', '.') }} kg</td>
                            <td>{{ $recycling->officer->name ?? '-' }}</td>
                            <td>
                                <span class="report-badge {{ $recycling->status }}">
                                    {{ ucfirst($recycling->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="report-empty">Belum ada data daur ulang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- DATA SAMPAH TERBARU --}}

    <div class="report-table-card">
        <h3>Data Sampah Masuk Terbaru</h3>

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
                    @forelse($wasteRecords as $record)
                        <tr>
                            <td>{{ $record->waste_code }}</td>
                            <td>{{ $record->received_date?->format('d/m/Y') }}</td>
                            <td>{{ $record->waste_name }}</td>
                            <td>{{ ucfirst($record->waste_type) }}</td>
                            <td>{{ $record->source }}</td>
                            <td>{{ number_format((float)$record->weight, 2, ',', '.') }} kg</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="report-empty">Belum ada data sampah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
