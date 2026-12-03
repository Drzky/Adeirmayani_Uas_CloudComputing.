
@extends('layouts.app')

@section('title', 'Inventaris Data Sampah')
@section('page-title', 'Manajemen Data Sampah')

@section('content')

@php
    $processingRecords = max(0, $totalRecords - $waitingRecords - $completedRecords);
    $totalSafe = max($totalRecords, 1);

    $waitingPercent = ($waitingRecords / $totalSafe) * 100;
    $processingPercent = ($processingRecords / $totalSafe) * 100;
    $completedPercent = ($completedRecords / $totalSafe) * 100;
@endphp

<style>
.waste-management {
    display: grid;
    gap: 20px;
    color: #19152F;
    font-family: 'DM Sans', sans-serif;
}

.waste-management * {
    box-sizing: border-box;
}

/* PAGE INTRO */
.wm-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 23px 25px;
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 17px;
}

.wm-intro-label {
    color: #7657F6;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.wm-intro h2 {
    font: 700 23px 'Space Grotesk';
    margin: 8px 0 5px;
}

.wm-intro p {
    color: #918BA2;
    font-size: 11px;
    margin: 0;
    line-height: 1.7;
}

.wm-add-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    background: #7657F6;
    color: white;
    padding: 12px 17px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s;
}

.wm-add-button:hover {
    background: #6242E5;
    color: white;
    transform: translateY(-2px);
}

/* ALERT */
.wm-alert {
    padding: 13px 16px;
    border-radius: 10px;
    font-size: 11px;
}

.wm-alert-success {
    background: #EAFBF4;
    border: 1px solid #BCEBD9;
    color: #208A65;
}

.wm-alert-error {
    background: #FFF0F3;
    border: 1px solid #F5C6D0;
    color: #C44D69;
}

/* STATISTICS */
.wm-stat-grid {
    display: grid;
    grid-template-columns: 1.25fr 1fr 1fr 1fr;
    gap: 12px;
}

.wm-stat {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 15px;
    padding: 17px;
    min-width: 0;
}

.wm-stat-primary {
    background: #19152F;
    color: white;
    border-color: #19152F;
    position: relative;
    overflow: hidden;
}

.wm-stat-primary::after {
    content: "♻";
    position: absolute;
    right: 13px;
    bottom: -24px;
    font-size: 85px;
    color: rgba(255,255,255,.07);
}

.wm-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.wm-stat-icon {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    font-size: 16px;
}

.wm-purple { background: #F0EBFF; color: #7657F6; }
.wm-orange { background: #FFF2DE; color: #C18A32; }
.wm-green { background: #E0F8F1; color: #239D80; }
.wm-blue { background: #E8F2FF; color: #477DCE; }

.wm-stat-label {
    font-size: 9px;
    color: #A09AAF;
    font-weight: 700;
}

.wm-stat-primary .wm-stat-label {
    color: #B9A5FF;
}

.wm-stat h3 {
    font: 700 25px 'Space Grotesk';
    margin: 14px 0 4px;
    position: relative;
    z-index: 1;
}

.wm-stat small {
    display: block;
    color: #9691A6;
    font-size: 9px;
    margin-top: 5px;
}

.wm-stat-primary small {
    color: #C8C1DF;
}

/* STATUS OVERVIEW */
.wm-status-panel {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 16px;
    padding: 19px 21px;
}

.wm-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 17px;
}

.wm-section-heading h3 {
    font: 700 14px 'Space Grotesk';
    margin: 0;
}

.wm-section-heading p {
    font-size: 10px;
    color: #9993AD;
    margin: 5px 0 0;
}

.wm-status-bar {
    display: flex;
    gap: 3px;
    width: 100%;
    height: 11px;
    background: #F1EEF6;
    border-radius: 20px;
    overflow: hidden;
}

.wm-status-segment {
    height: 100%;
    min-width: 0;
}

.wm-segment-waiting { background: #E5A43E; }
.wm-segment-processing { background: #648CE0; }
.wm-segment-completed { background: #35B994; }

.wm-status-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 14px;
}

.wm-legend {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 10px;
    color: #777187;
}

.wm-legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

/* INVENTORY CONTAINER */
.wm-inventory {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 17px;
    overflow: hidden;
}

.wm-inventory-header {
    padding: 20px 21px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.wm-inventory-header h3 {
    font: 700 15px 'Space Grotesk';
    margin: 0;
}

.wm-inventory-header p {
    font-size: 10px;
    color: #9993AD;
    margin: 5px 0 0;
}

.wm-count {
    background: #F0EBFF;
    color: #7657F6;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

/* FILTER TOOLBAR */
.wm-filter-toolbar {
    display: grid;
    grid-template-columns: minmax(180px, 1.5fr) repeat(3, minmax(120px, 1fr)) auto auto;
    gap: 8px;
    padding: 0 21px 17px;
    border-bottom: 1px solid #F0EDF5;
}

.wm-filter-toolbar input,
.wm-filter-toolbar select {
    width: 100%;
    height: 38px;
    padding: 0 10px;
    border: 1px solid #E8E5F0;
    border-radius: 8px;
    background: #FBFAFE;
    color: #514B68;
    font: 10px 'DM Sans';
    min-width: 0;
}

.wm-filter-toolbar input:focus,
.wm-filter-toolbar select:focus {
    outline: none;
    border-color: #7657F6;
}

.wm-filter-button {
    height: 38px;
    padding: 0 14px;
    border: none;
    border-radius: 8px;
    background: #7657F6;
    color: white;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.wm-reset-button {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 38px;
    padding: 0 12px;
    border-radius: 8px;
    background: #F2F0F8;
    color: #777087;
    text-decoration: none;
    font-size: 10px;
}

/* TABLE */
.wm-table-scroll {
    width: 100%;
    overflow-x: auto;
}

.wm-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

.wm-table th {
    padding: 13px 15px;
    background: #FAF9FD;
    color: #9691AA;
    font-size: 9px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
}

.wm-table td {
    padding: 14px 15px;
    border-bottom: 1px solid #F0EDF5;
    color: #57516B;
    font-size: 10px;
    vertical-align: middle;
}

.wm-table tbody tr:hover {
    background: #FCFBFF;
}

.wm-table tbody tr:last-child td {
    border-bottom: none;
}

.wm-code {
    color: #7657F6;
    font-weight: 800;
    white-space: nowrap;
}

.wm-name {
    display: block;
    color: #28243F;
    font-weight: 700;
    margin-bottom: 4px;
}

.wm-source {
    display: block;
    color: #9993AD;
    font-size: 9px;
}

.wm-type,
.wm-status {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.wm-type-organik {
    background: #E6F8EF;
    color: #259568;
}

.wm-type-anorganik {
    background: #EDEBFF;
    color: #7657F6;
}

.wm-type-residu {
    background: #FFF0F0;
    color: #D66B6B;
}

.wm-status-menunggu {
    background: #FFF5E6;
    color: #D79536;
}

.wm-status-diproses {
    background: #EBF2FF;
    color: #5884D6;
}

.wm-status-selesai {
    background: #E6F8EF;
    color: #259568;
}

.wm-actions {
    display: flex;
    align-items: center;
    gap: 5px;
}

.wm-actions a,
.wm-actions button {
    width: 29px;
    height: 29px;
    display: grid;
    place-items: center;
    border: 1px solid #EAE6F4;
    border-radius: 7px;
    background: white;
    color: #7657F6;
    text-decoration: none;
    cursor: pointer;
    font-size: 12px;
}

.wm-actions a:hover {
    background: #F0EBFF;
}

.wm-actions .wm-delete {
    color: #E36B85;
}

.wm-actions .wm-delete:hover {
    background: #FFF0F4;
}

.wm-empty {
    padding: 48px 20px !important;
    text-align: center;
    color: #9691AA !important;
}

.wm-empty strong {
    display: block;
    color: #514B68;
    margin-bottom: 7px;
    font-size: 13px;
}

.wm-pagination {
    padding: 15px 20px;
    border-top: 1px solid #F0EDF5;
}

.wm-pagination nav {
    font-size: 11px;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .wm-stat-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .wm-filter-toolbar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .wm-intro {
        align-items: flex-start;
        flex-direction: column;
    }

    .wm-intro h2 {
        font-size: 21px;
    }

    .wm-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .wm-stat {
        padding: 13px;
    }

    .wm-stat h3 {
        font-size: 21px;
    }

    .wm-filter-toolbar {
        grid-template-columns: 1fr 1fr;
        padding-left: 14px;
        padding-right: 14px;
    }

    .wm-status-legend {
        gap: 10px;
    }

    .wm-inventory-header {
        padding: 17px 14px;
    }
}

@media(max-width: 380px) {
    .wm-stat-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="waste-management">

    {{-- PAGE INTRO --}}
    <section class="wm-intro">
        <div>
            <div class="wm-intro-label">SIPEKA / INVENTORY MANAGEMENT</div>
            <h2>Manajemen Data Sampah</h2>
            <p>
                Kelola pencatatan, klasifikasi, dan pemantauan seluruh data sampah
                yang masuk ke sistem.
            </p>
        </div>

        <a href="{{ route('admin.waste.create') }}" class="wm-add-button">
            ＋ Tambah Sampah Masuk
        </a>
    </section>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="wm-alert wm-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="wm-alert wm-alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- STATISTICS --}}
    <section class="wm-stat-grid">

        <div class="wm-stat wm-stat-primary">
            <div class="wm-stat-top">
                <span class="wm-stat-label">TOTAL INVENTARIS</span>
                <span class="wm-stat-icon wm-purple">♻</span>
            </div>
            <h3>{{ number_format($totalRecords) }}</h3>
            <small>Seluruh catatan sampah tersimpan</small>
        </div>

        <div class="wm-stat">
            <div class="wm-stat-top">
                <span class="wm-stat-label">AKUMULASI BERAT</span>
                <span class="wm-stat-icon wm-green">⚖</span>
            </div>
            <h3>{{ number_format((float) $totalWeight, 2, ',', '.') }}</h3>
            <small>Total berat sesuai satuan input</small>
        </div>

        <div class="wm-stat">
            <div class="wm-stat-top">
                <span class="wm-stat-label">MENUNGGU</span>
                <span class="wm-stat-icon wm-orange">◷</span>
            </div>
            <h3>{{ number_format($waitingRecords) }}</h3>
            <small>Belum ditangani</small>
        </div>

        <div class="wm-stat">
            <div class="wm-stat-top">
                <span class="wm-stat-label">SELESAI</span>
                <span class="wm-stat-icon wm-blue">✓</span>
            </div>
            <h3>{{ number_format($completedRecords) }}</h3>
            <small>Telah selesai ditangani</small>
        </div>

    </section>

    {{-- STATUS OVERVIEW --}}
    <section class="wm-status-panel">

        <div class="wm-section-heading">
            <div>
                <h3>Distribusi Status Penanganan</h3>
                <p>Perbandingan kondisi seluruh data sampah.</p>
            </div>
            <span class="wm-count">{{ number_format($totalRecords) }} Data</span>
        </div>

        <div class="wm-status-bar">
            @if($totalRecords > 0)
                <div class="wm-status-segment wm-segment-waiting"
                     style="width: {{ $waitingPercent }}%"></div>
                <div class="wm-status-segment wm-segment-processing"
                     style="width: {{ $processingPercent }}%"></div>
                <div class="wm-status-segment wm-segment-completed"
                     style="width: {{ $completedPercent }}%"></div>
            @endif
        </div>

        <div class="wm-status-legend">
            <div class="wm-legend">
                <span class="wm-legend-dot wm-segment-waiting"></span>
                Menunggu: <strong>{{ number_format($waitingRecords) }}</strong>
            </div>

            <div class="wm-legend">
                <span class="wm-legend-dot wm-segment-processing"></span>
                Diproses: <strong>{{ number_format($processingRecords) }}</strong>
            </div>

            <div class="wm-legend">
                <span class="wm-legend-dot wm-segment-completed"></span>
                Selesai: <strong>{{ number_format($completedRecords) }}</strong>
            </div>
        </div>

    </section>

    {{-- INVENTORY --}}
    <section class="wm-inventory">

        <div class="wm-inventory-header">
            <div>
                <h3>Daftar Inventaris Sampah</h3>
                <p>Seluruh data penerimaan sampah yang tercatat dalam SIPEKA.</p>
            </div>

            <span class="wm-count">
                {{ $records->total() }} Data
            </span>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.waste.index') }}" method="GET"
              class="wm-filter-toolbar">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="⌕ Cari kode, nama, sumber..."
            >

            <select name="type">
                <option value="">Semua Kategori</option>
                <option value="organik" {{ request('type') == 'organik' ? 'selected' : '' }}>Organik</option>
                <option value="anorganik" {{ request('type') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                <option value="residu" {{ request('type') == 'residu' ? 'selected' : '' }}>Residu</option>
            </select>

            <select name="status">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <input
                type="date"
                name="date"
                value="{{ request('date') }}"
                title="Tanggal penerimaan"
            >

            <button type="submit" class="wm-filter-button">
                Cari Data
            </button>

            <a href="{{ route('admin.waste.index') }}" class="wm-reset-button">
                ↻ Reset
            </a>

        </form>

        {{-- DATA TABLE --}}
        <div class="wm-table-scroll">

            <table class="wm-table">

                <thead>
                    <tr>
                        <th>KODE</th>
                        <th>INFORMASI SAMPAH</th>
                        <th>TANGGAL</th>
                        <th>KATEGORI</th>
                        <th>BERAT</th>
                        <th>LOKASI SIMPAN</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($records as $record)

                        <tr>
                            <td>
                                <span class="wm-code">
                                    {{ $record->waste_code }}
                                </span>
                            </td>

                            <td>
                                <span class="wm-name">
                                    {{ $record->waste_name }}
                                </span>
                                <span class="wm-source">
                                    Sumber: {{ $record->source }}
                                </span>
                            </td>

                            <td>
                                {{ $record->received_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="wm-type wm-type-{{ $record->waste_type }}">
                                    {{ ucfirst($record->waste_type) }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ number_format((float) $record->weight, 2, ',', '.') }}
                                </strong>
                                {{ $record->unit }}
                            </td>

                            <td>
                                {{ $record->storage_location ?: '-' }}
                            </td>

                            <td>
                                <span class="wm-status wm-status-{{ $record->status }}">
                                    {{ ucfirst($record->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="wm-actions">

                                    <a
                                        href="{{ route('admin.waste.show', $record->id) }}"
                                        title="Detail"
                                    >⌕</a>

                                    <a
                                        href="{{ route('admin.waste.edit', $record->id) }}"
                                        title="Edit"
                                    >✎</a>

                                    <form
                                        action="{{ route('admin.waste.destroy', $record->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data sampah ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="wm-delete"
                                            title="Hapus"
                                        >✕</button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="wm-empty">
                                <strong>Belum Ada Data Sampah</strong>
                                Data penerimaan sampah belum tersedia.
                                Silakan tambahkan data sampah pertama.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($records->hasPages())
            <div class="wm-pagination">
                {{ $records->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
