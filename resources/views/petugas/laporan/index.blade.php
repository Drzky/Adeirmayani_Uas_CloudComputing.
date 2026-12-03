
@extends('layouts.app')

@section('title', 'Laporan Aktivitas Petugas')
@section('page-title', 'Laporan Aktivitas Saya')

@section('content')

@php
    use App\Models\WasteRecord;
    use App\Models\WasteTransport;
    use App\Models\WasteSorting;
    use App\Models\WasteRecycling;

    $userId = auth()->id();

    $startDate = request('start_date');
    $endDate = request('end_date');

    // Data sampah yang dicatat petugas
    $wasteQuery = WasteRecord::where('recorded_by', $userId);

    if ($startDate) {
        $wasteQuery->whereDate('received_date', '>=', $startDate);
    }

    if ($endDate) {
        $wasteQuery->whereDate('received_date', '<=', $endDate);
    }

    $totalWasteRecords = (clone $wasteQuery)->count();
    $totalWasteWeight = (clone $wasteQuery)->sum('weight');
    $wasteRecords = (clone $wasteQuery)->latest('received_date')->take(8)->get();

    // Pengangkutan yang ditugaskan kepada petugas
    $transportQuery = WasteTransport::where('officer_id', $userId);

    if ($startDate) {
        $transportQuery->whereDate('transport_date', '>=', $startDate);
    }

    if ($endDate) {
        $transportQuery->whereDate('transport_date', '<=', $endDate);
    }

    $totalTransports = (clone $transportQuery)->count();
    $completedTransports = (clone $transportQuery)->where('status', 'selesai')->count();
    $pendingTransports = (clone $transportQuery)
        ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
        ->count();

    $transportRecords = (clone $transportQuery)->latest('transport_date')->take(8)->get();

    // Pemilahan yang dikerjakan petugas
    $sortingQuery = WasteSorting::where('sorted_by', $userId);

    if ($startDate) {
        $sortingQuery->whereDate('sorting_date', '>=', $startDate);
    }

    if ($endDate) {
        $sortingQuery->whereDate('sorting_date', '<=', $endDate);
    }

    $totalSortings = (clone $sortingQuery)->count();
    $completedSortings = (clone $sortingQuery)->where('status', 'selesai')->count();
    $totalSortingWeight = (clone $sortingQuery)->sum('weight');

    $sortingRecords = (clone $sortingQuery)
        ->with('wasteRecord')
        ->latest('sorting_date')
        ->take(8)
        ->get();

    // Daur ulang yang dikerjakan petugas
    $recyclingQuery = WasteRecycling::where('processed_by', $userId);

    if ($startDate) {
        $recyclingQuery->whereDate('recycling_date', '>=', $startDate);
    }

    if ($endDate) {
        $recyclingQuery->whereDate('recycling_date', '<=', $endDate);
    }

    $totalRecyclings = (clone $recyclingQuery)->count();
    $completedRecyclings = (clone $recyclingQuery)->where('status', 'selesai')->count();
    $totalInputWeight = (clone $recyclingQuery)->sum('input_weight');
    $totalOutputWeight = (clone $recyclingQuery)->sum('output_weight');

    $recyclingRecords = (clone $recyclingQuery)
        ->with('wasteSorting')
        ->latest('recycling_date')
        ->take(8)
        ->get();

    $totalActivities = $totalTransports + $totalSortings + $totalRecyclings;

    $totalCompleted = $completedTransports
        + $completedSortings
        + $completedRecyclings;

    $completionRate = $totalActivities > 0
        ? round(($totalCompleted / $totalActivities) * 100)
        : 0;
@endphp

<style>
    .officer-report {
        color:#19152F;
    }

    .officer-heading {
        margin-bottom:23px;
    }

    .officer-heading h2 {
        font-size:25px;
        font-weight:800;
        margin:0 0 6px;
    }

    .officer-heading p {
        color:#89859A;
        font-size:13px;
        margin:0;
    }

    .officer-welcome {
        background:#19152F;
        color:white;
        border-radius:15px;
        padding:23px;
        margin-bottom:20px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        flex-wrap:wrap;
    }

    .officer-welcome small {
        color:#B9A5FF;
        font-size:11px;
    }

    .officer-welcome h3 {
        font-size:21px;
        font-weight:800;
        margin:7px 0;
    }

    .officer-welcome p {
        color:#D0CBE0;
        font-size:12px;
        margin:0;
    }

    .officer-welcome-icon {
        width:55px;
        height:55px;
        border-radius:15px;
        background:#7657F6;
        display:grid;
        place-items:center;
        font-size:25px;
    }

    .officer-filter {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:17px;
        margin-bottom:20px;
    }

    .officer-filter form {
        display:flex;
        align-items:end;
        gap:12px;
        flex-wrap:wrap;
    }

    .officer-filter-group {
        flex:1;
        min-width:150px;
    }

    .officer-filter-group label {
        display:block;
        font-size:11px;
        font-weight:700;
        color:#77738A;
        margin-bottom:7px;
    }

    .officer-filter-group input {
        width:100%;
        border:1px solid #E6E2EF;
        border-radius:8px;
        padding:10px;
        font-size:12px;
    }

    .officer-btn {
        border:0;
        border-radius:9px;
        padding:10px 15px;
        font-size:12px;
        font-weight:700;
        cursor:pointer;
        text-decoration:none;
        display:inline-block;
    }

    .officer-btn-primary {
        background:#7657F6;
        color:white;
    }

    .officer-btn-light {
        background:#F0EEF6;
        color:#625D73;
    }

    .officer-stats {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:13px;
        margin-bottom:20px;
    }

    .officer-stat {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:17px;
    }

    .officer-stat span {
        font-size:11px;
        color:#89859A;
    }

    .officer-stat h3 {
        font-size:23px;
        font-weight:800;
        margin:9px 0 4px;
    }

    .officer-stat small {
        color:#9993AD;
        font-size:10px;
    }

    .officer-progress-card {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:19px;
        margin-bottom:20px;
    }

    .officer-progress-card h3 {
        font-size:15px;
        font-weight:800;
        margin:0 0 7px;
    }

    .officer-progress-card p {
        font-size:11px;
        color:#9993AD;
        margin-bottom:17px;
    }

    .officer-progress-track {
        height:10px;
        background:#F0EEF6;
        border-radius:20px;
        overflow:hidden;
    }

    .officer-progress-fill {
        height:100%;
        background:#36DCC0;
        border-radius:20px;
    }

    .officer-progress-info {
        display:flex;
        justify-content:space-between;
        gap:10px;
        margin-top:10px;
        font-size:11px;
        color:#77738A;
    }

    .officer-section-title {
        font-size:16px;
        font-weight:800;
        margin:25px 0 13px;
    }

    .officer-activity {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:13px;
        margin-bottom:20px;
    }

    .officer-activity-card {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:17px;
    }

    .officer-activity-card .activity-icon {
        width:37px;
        height:37px;
        display:grid;
        place-items:center;
        border-radius:10px;
        background:#EEE9FF;
        font-size:18px;
        margin-bottom:13px;
    }

    .officer-activity-card h4 {
        font-size:13px;
        font-weight:800;
        margin:0 0 8px;
    }

    .officer-activity-card strong {
        font-size:22px;
    }

    .officer-activity-card p {
        color:#9993AD;
        font-size:10px;
        margin:5px 0 0;
    }

    .officer-table-card {
        background:white;
        border:1px solid #ECE9F5;
        border-radius:13px;
        padding:18px;
        margin-bottom:17px;
    }

    .officer-table-card h3 {
        font-size:14px;
        font-weight:800;
        margin:0 0 15px;
    }

    .officer-table-wrap {
        overflow-x:auto;
    }

    .officer-table {
        width:100%;
        border-collapse:collapse;
        min-width:570px;
    }

    .officer-table th {
        background:#F8F7FC;
        color:#89859A;
        font-size:10px;
        text-align:left;
        padding:12px 10px;
        text-transform:uppercase;
    }

    .officer-table td {
        padding:12px 10px;
        border-bottom:1px solid #F0EEF6;
        font-size:12px;
    }

    .officer-table tr:last-child td {
        border-bottom:0;
    }

    .officer-badge {
        display:inline-block;
        padding:5px 9px;
        border-radius:20px;
        font-size:10px;
        font-weight:700;
    }

    .officer-badge.selesai {
        background:#DDF8F1;
        color:#16866F;
    }

    .officer-badge.menunggu,
    .officer-badge.dijadwalkan {
        background:#FFF3D8;
        color:#A66A00;
    }

    .officer-badge.diproses,
    .officer-badge.dalam_perjalanan {
        background:#EEE9FF;
        color:#6848D8;
    }

    .officer-empty {
        text-align:center;
        color:#9993AD;
        padding:24px !important;
    }

    .officer-period {
        color:#7657F6;
        font-size:11px;
        font-weight:700;
        margin-bottom:15px;
    }

    @media(max-width:900px) {
        .officer-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .officer-activity { grid-template-columns:1fr; }
    }

    @media(max-width:600px) {
        .officer-stats { gap:9px; }
        .officer-stat { padding:13px; }
        .officer-stat h3 { font-size:19px; }
    }

    @media print {
        body { background:white !important; }
        .sidebar, .topbar, .officer-filter {
            display:none !important;
        }
        .main-content { margin:0 !important; }
        .page-content { padding:0 !important; }
        .officer-table-card, .officer-stat, .officer-progress-card {
            break-inside:avoid;
            border:1px solid #ddd;
        }
    }
</style>

<div class="officer-report">

    {{-- IDENTITAS PETUGAS --}}

    <div class="officer-welcome">
        <div>
            <small>LAPORAN AKTIVITAS PETUGAS</small>

            <h3>{{ auth()->user()->name }}</h3>

            <p>
                Berikut adalah rekap pekerjaan yang tercatat pada akun SIPEKA kamu.
            </p>
        </div>

        <div class="officer-welcome-icon">
            ♻
        </div>
    </div>

    <div class="officer-heading">
        <h2>Laporan Aktivitas Saya</h2>
        <p>Pantau riwayat dan penyelesaian pekerjaan operasional kamu.</p>
    </div>

    {{-- FILTER TANGGAL --}}

    <div class="officer-filter">
        <form action="{{ route('petugas.laporan') }}" method="GET">

            <div class="officer-filter-group">
                <label for="start_date">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date"
                       value="{{ $startDate }}">
            </div>

            <div class="officer-filter-group">
                <label for="end_date">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date"
                       value="{{ $endDate }}">
            </div>

            <button type="submit" class="officer-btn officer-btn-primary">
                Terapkan
            </button>

            <a href="{{ route('petugas.laporan') }}" class="officer-btn officer-btn-light">
                Reset
            </a>

            <button type="button" onclick="window.print()"
                    class="officer-btn officer-btn-primary">
                Cetak Laporan
            </button>

        </form>
    </div>

    <div class="officer-period">
        Periode:
        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal data' }}
        -
        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
    </div>

    {{-- RINGKASAN AKTIVITAS --}}

    <div class="officer-stats">

        <div class="officer-stat">
            <span>Total Aktivitas</span>
            <h3>{{ number_format($totalActivities) }}</h3>
            <small>Seluruh kegiatan operasional</small>
        </div>

        <div class="officer-stat">
            <span>Aktivitas Selesai</span>
            <h3>{{ number_format($totalCompleted) }}</h3>
            <small>Pengangkutan, pemilahan, daur ulang</small>
        </div>

        <div class="officer-stat">
            <span>Pengangkutan</span>
            <h3>{{ number_format($totalTransports) }}</h3>
            <small>{{ $completedTransports }} selesai</small>
        </div>

        <div class="officer-stat">
            <span>Pemilahan dan Daur Ulang</span>
            <h3>{{ number_format($totalSortings + $totalRecyclings) }}</h3>
            <small>Total aktivitas pengolahan</small>
        </div>

    </div>

    {{-- PROGRES PEKERJAAN --}}

    <div class="officer-progress-card">
        <h3>Progres Penyelesaian Pekerjaan</h3>
        <p>Persentase aktivitas yang telah mencapai status selesai.</p>

        <div class="officer-progress-track">
            <div class="officer-progress-fill"
                 style="width:{{ $completionRate }}%">
            </div>
        </div>

        <div class="officer-progress-info">
            <span>{{ $totalCompleted }} dari {{ $totalActivities }} aktivitas selesai</span>
            <strong>{{ $completionRate }}%</strong>
        </div>
    </div>

    {{-- RINGKASAN PER KEGIATAN --}}

    <h3 class="officer-section-title">Ringkasan Kegiatan Saya</h3>

    <div class="officer-activity">

        <div class="officer-activity-card">
            <div class="activity-icon">🚛</div>
            <h4>Pengangkutan</h4>
            <strong>{{ $totalTransports }}</strong>
            <p>{{ $completedTransports }} selesai · {{ $pendingTransports }} belum selesai</p>
        </div>

        <div class="officer-activity-card">
            <div class="activity-icon">⟳</div>
            <h4>Pemilahan</h4>
            <strong>{{ $totalSortings }}</strong>
            <p>
                {{ number_format((float)$totalSortingWeight, 2, ',', '.') }} kg
                hasil pemilahan · {{ $completedSortings }} selesai
            </p>
        </div>

        <div class="officer-activity-card">
            <div class="activity-icon">♻</div>
            <h4>Daur Ulang</h4>
            <strong>{{ $totalRecyclings }}</strong>
            <p>
                {{ number_format((float)$totalInputWeight, 2, ',', '.') }} kg
                bahan masuk · {{ $completedRecyclings }} selesai
            </p>
        </div>

    </div>

    {{-- RIWAYAT PENGANGKUTAN --}}

    <div class="officer-table-card">
        <h3>Riwayat Pengangkutan Saya</h3>

        <div class="officer-table-wrap">
            <table class="officer-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Berat</th>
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
                            <td>{{ number_format((float)$transport->weight, 2, ',', '.') }} kg</td>
                            <td>
                                <span class="officer-badge {{ $transport->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $transport->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="officer-empty">
                                Belum ada riwayat pengangkutan pada akun kamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIWAYAT PEMILAHAN --}}

    <div class="officer-table-card">
        <h3>Riwayat Pemilahan Saya</h3>

        <div class="officer-table-wrap">
            <table class="officer-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Nama Sampah</th>
                        <th>Jenis</th>
                        <th>Berat</th>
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
                            <td>
                                <span class="officer-badge {{ $sorting->status }}">
                                    {{ ucfirst($sorting->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="officer-empty">
                                Belum ada riwayat pemilahan pada akun kamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIWAYAT DAUR ULANG --}}

    <div class="officer-table-card">
        <h3>Riwayat Daur Ulang Saya</h3>

        <div class="officer-table-wrap">
            <table class="officer-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Material</th>
                        <th>Berat Masuk</th>
                        <th>Hasil</th>
                        <th>Berat Hasil</th>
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
                            <td>
                                <span class="officer-badge {{ $recycling->status }}">
                                    {{ ucfirst($recycling->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="officer-empty">
                                Belum ada riwayat daur ulang pada akun kamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- DATA SAMPAH YANG DICATAT --}}

    <div class="officer-table-card">
        <h3>Data Sampah yang Saya Catat</h3>

        <div class="officer-table-wrap">
            <table class="officer-table">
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
                            <td colspan="6" class="officer-empty">
                                Belum ada data sampah yang kamu catat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
