
@extends('layouts.app')

@section('title', 'Data Pengangkutan')
@section('page-title', 'Data Pengangkutan')

@section('content')

<style>
.transport-page {
    color: #19152F;
    display: grid;
    gap: 20px;
}

.transport-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.transport-header h2 {
    font: 700 23px 'Space Grotesk', sans-serif;
    margin: 0 0 6px;
}

.transport-header p {
    color: #858198;
    font-size: 12px;
    margin: 0;
}

.btn-add {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 16px;
    border-radius: 9px;
    background: #7657F6;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.btn-add:hover {
    background: #6242E5;
    color: white;
    transform: translateY(-1px);
}

/* STATISTIK */
.transport-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
}

.transport-stat {
    background: white;
    border: 1px solid #EBE7F5;
    border-radius: 13px;
    padding: 17px;
}

.transport-stat small {
    color: #858198;
    font-size: 11px;
}

.transport-stat h3 {
    font: 700 23px 'Space Grotesk', sans-serif;
    margin: 8px 0 0;
    color: #19152F;
}

.transport-stat .unit {
    font-size: 12px;
    color: #858198;
    font-weight: 500;
}

/* PANEL TABEL */
.transport-panel {
    background: white;
    border: 1px solid #EBE7F5;
    border-radius: 14px;
    padding: 20px;
}

.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
    flex-wrap: wrap;
}

.panel-heading h3 {
    font: 700 15px 'Space Grotesk', sans-serif;
    margin: 0 0 5px;
}

.panel-heading p {
    font-size: 11px;
    color: #9993AD;
    margin: 0;
}

.data-count {
    background: #F0EBFF;
    color: #7657F6;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

/* FILTER */
.transport-filter {
    display: grid;
    grid-template-columns: minmax(180px, 2fr) 1fr 1fr auto;
    gap: 9px;
    margin-bottom: 18px;
}

.transport-filter input,
.transport-filter select {
    width: 100%;
    height: 39px;
    border: 1px solid #E8E5F0;
    border-radius: 8px;
    padding: 0 11px;
    background: white;
    color: #39354E;
    font-family: inherit;
    font-size: 11px;
}

.transport-filter input:focus,
.transport-filter select:focus {
    outline: none;
    border-color: #7657F6;
}

.filter-actions {
    display: flex;
    gap: 6px;
}

.btn-filter,
.btn-reset {
    height: 39px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 0 13px;
    border: none;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
}

.btn-filter {
    background: #19152F;
    color: white;
}

.btn-reset {
    background: #F1EFF7;
    color: #625D75;
}

/* TABEL */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.transport-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.transport-table th {
    background: #F8F7FB;
    color: #77738D;
    font-size: 10px;
    font-weight: 700;
    text-align: left;
    padding: 12px 11px;
    white-space: nowrap;
    border-bottom: 1px solid #EEEAF5;
}

.transport-table td {
    padding: 13px 11px;
    border-bottom: 1px solid #F0EDF5;
    font-size: 11px;
    color: #55516A;
    vertical-align: middle;
}

.transport-table tbody tr:hover {
    background: #FCFBFF;
}

.transport-code {
    color: #7657F6;
    font-weight: 700;
    display: block;
    margin-bottom: 4px;
}

.transport-date {
    font-size: 10px;
    color: #9993AD;
}

.route-info strong {
    display: block;
    color: #39354E;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 4px;
}

.route-info small {
    color: #9993AD;
    font-size: 10px;
}

.type-badge {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
}

.type-organik {
    background: #DDF8F0;
    color: #16866D;
}

.type-anorganik {
    background: #F0EBFF;
    color: #7657F6;
}

.type-residu {
    background: #FFE9ED;
    color: #D64B65;
}

.status-badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-dijadwalkan {
    background: #FFF3D9;
    color: #A66B00;
}

.status-dalam_perjalanan {
    background: #EAE5FF;
    color: #6650D9;
}

.status-selesai {
    background: #DDF8F0;
    color: #16866D;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 5px;
}

.action-buttons a,
.action-buttons button {
    border: none;
    border-radius: 6px;
    padding: 7px 9px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}

.btn-detail {
    background: #F0EBFF;
    color: #7657F6;
}

.btn-edit {
    background: #E8F6FF;
    color: #2876A5;
}

.btn-delete {
    background: #FFE9ED;
    color: #D64B65;
}

.empty-state {
    text-align: center;
    padding: 40px 15px;
    color: #9993AD;
    font-size: 12px;
}

.empty-state strong {
    display: block;
    color: #39354E;
    font-size: 14px;
    margin-bottom: 6px;
}

.transport-pagination {
    margin-top: 17px;
}

/* RESPONSIVE */
@media(max-width: 900px) {
    .transport-stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .transport-filter {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width: 550px) {
    .transport-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .transport-stats {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .transport-stat {
        padding: 13px;
    }

    .transport-stat h3 {
        font-size: 20px;
    }

    .transport-filter {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        width: 100%;
    }

    .filter-actions > * {
        flex: 1;
    }

    .transport-panel {
        padding: 14px;
    }
}
</style>

<div class="transport-page">

    {{-- HEADER --}}
    <div class="transport-header">
        <div>
            <h2>Data Pengangkutan</h2>
            <p>Kelola jadwal dan pantau seluruh aktivitas pengangkutan sampah.</p>
        </div>

        <a href="{{ route('admin.transport.create') }}" class="btn-add">
            + Tambah Pengangkutan
        </a>
    </div>

    {{-- STATISTIK --}}
    <section class="transport-stats">

        <div class="transport-stat">
            <small>Total Pengangkutan</small>
            <h3>{{ number_format($totalTransports) }}</h3>
        </div>

        <div class="transport-stat">
            <small>Total Berat Diangkut</small>
            <h3>
                {{ number_format((float) $totalWeight, 2, ',', '.') }}
                <span class="unit">kg</span>
            </h3>
        </div>

        <div class="transport-stat">
            <small>Menunggu Jadwal</small>
            <h3>{{ number_format($waitingTransports) }}</h3>
        </div>

        <div class="transport-stat">
            <small>Pengangkutan Selesai</small>
            <h3>{{ number_format($completedTransports) }}</h3>
        </div>

    </section>

    {{-- DAFTAR DATA --}}
    <section class="transport-panel">

        <div class="panel-heading">
            <div>
                <h3>Daftar Pengangkutan</h3>
                <p>Informasi jadwal, rute, kendaraan, dan status pengangkutan.</p>
            </div>

            <span class="data-count">
                {{ $transports->total() }} Data
            </span>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.transport.index') }}" method="GET">
            <div class="transport-filter">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, asal, tujuan, sopir, kendaraan..."
                >

                <select name="type">
                    <option value="">Semua Jenis Sampah</option>
                    <option value="organik" {{ request('type') == 'organik' ? 'selected' : '' }}>Organik</option>
                    <option value="anorganik" {{ request('type') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                    <option value="residu" {{ request('type') == 'residu' ? 'selected' : '' }}>Residu</option>
                </select>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="dijadwalkan" {{ request('status') == 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                    <option value="dalam_perjalanan" {{ request('status') == 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">Cari</button>
                    <a href="{{ route('admin.transport.index') }}" class="btn-reset">Reset</a>
                </div>

            </div>
        </form>

        {{-- TABEL --}}
        <div class="table-wrapper">
            <table class="transport-table">

                <thead>
                    <tr>
                        <th>KODE / TANGGAL</th>
                        <th>RUTE PENGANGKUTAN</th>
                        <th>JENIS SAMPAH</th>
                        <th>BERAT</th>
                        <th>KENDARAAN / SOPIR</th>
                        <th>PETUGAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transports as $transport)

                        <tr>
                            <td>
                                <span class="transport-code">
                                    {{ $transport->transport_code }}
                                </span>

                                <span class="transport-date">
                                    {{ $transport->transport_date->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <div class="route-info">
                                    <strong>{{ $transport->origin }}</strong>
                                    <small>Tujuan: {{ $transport->destination }}</small>
                                </div>
                            </td>

                            <td>
                                <span class="type-badge type-{{ $transport->waste_type }}">
                                    {{ ucfirst($transport->waste_type) }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ number_format((float) $transport->weight, 2, ',', '.') }}
                                </strong>
                                kg
                            </td>

                            <td>
                                <div class="route-info">
                                    <strong>{{ $transport->vehicle_number }}</strong>
                                    <small>{{ $transport->driver_name }}</small>
                                </div>
                            </td>

                            <td>
                                {{ $transport->officer?->name ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $transport->status }}">
                                    {{ ucwords(str_replace('_', ' ', $transport->status)) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.transport.show', $transport->id) }}"
                                        class="btn-detail"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.transport.edit', $transport->id) }}"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.transport.destroy', $transport->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pengangkutan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <strong>Belum Ada Data Pengangkutan</strong>
                                    Data pengangkutan belum tersedia.
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="transport-pagination">
            {{ $transports->withQueryString()->links() }}
        </div>

    </section>

</div>

@endsection
