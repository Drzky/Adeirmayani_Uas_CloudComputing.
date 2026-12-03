
@extends('layouts.app')

@section('title', 'Tugas Pengangkutan')
@section('page-title', 'Tugas Pengangkutan')

@section('content')

<style>
.petugas-dispatch {
    color: #19152F;
    display: grid;
    gap: 20px;
}

/* HEADER */
.pd-header {
    background: #F5F3FC;
    border: 1px solid #E8E2FA;
    border-radius: 20px;
    padding: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    position: relative;
    overflow: hidden;
}

.pd-header::after {
    content: "↗";
    position: absolute;
    right: 30px;
    top: -35px;
    font-size: 150px;
    font-weight: 800;
    color: rgba(118,87,246,.07);
}

.pd-header-content {
    position: relative;
    z-index: 1;
}

.pd-eyebrow {
    color: #7657F6;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.pd-header h2 {
    font: 700 24px 'Space Grotesk';
    margin: 9px 0 7px;
}

.pd-header p {
    color: #77718E;
    font-size: 12px;
    line-height: 1.7;
    margin: 0;
    max-width: 470px;
}

.pd-date {
    margin-top: 14px;
    font-size: 11px;
    color: #7657F6;
    font-weight: 700;
}

.pd-header-icon {
    position: relative;
    z-index: 1;
    width: 76px;
    height: 76px;
    border-radius: 22px;
    background: #7657F6;
    color: white;
    display: grid;
    place-items: center;
    font-size: 34px;
    box-shadow: 0 10px 25px rgba(118,87,246,.2);
    flex-shrink: 0;
}

/* RINGKASAN */
.pd-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
}

.pd-summary-card {
    background: white;
    border: 1px solid #EBE7F5;
    border-radius: 15px;
    padding: 17px;
}

.pd-summary-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pd-summary-icon {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    font-size: 17px;
}

.pd-purple { background: #F0EBFF; color: #7657F6; }
.pd-orange { background: #FFF3DF; color: #B77916; }
.pd-blue { background: #E8F2FF; color: #3978C7; }
.pd-green { background: #DDF8F0; color: #16866D; }

.pd-summary-card small {
    display: block;
    color: #858198;
    font-size: 10px;
    margin-top: 13px;
}

.pd-summary-card h3 {
    font: 700 24px 'Space Grotesk';
    margin: 4px 0 0;
}

/* KONTEN UTAMA */
.pd-main {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 245px;
    gap: 16px;
    align-items: start;
}

.pd-task-section,
.pd-side-panel {
    background: white;
    border: 1px solid #EBE7F5;
    border-radius: 16px;
    padding: 19px;
}

.pd-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.pd-section-heading h3 {
    font: 700 15px 'Space Grotesk';
    margin: 0 0 5px;
}

.pd-section-heading p {
    font-size: 10px;
    color: #9993AD;
    margin: 0;
}

.pd-count {
    padding: 7px 10px;
    background: #F0EBFF;
    color: #7657F6;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

/* FILTER */
.pd-filter {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr auto;
    gap: 8px;
    margin-bottom: 16px;
}

.pd-filter input,
.pd-filter select {
    width: 100%;
    height: 37px;
    border: 1px solid #E8E5F0;
    border-radius: 8px;
    padding: 0 10px;
    color: #39354E;
    background: white;
    font-family: inherit;
    font-size: 10px;
    min-width: 0;
}

.pd-filter input:focus,
.pd-filter select:focus {
    outline: none;
    border-color: #7657F6;
}

.pd-filter button {
    border: 0;
    border-radius: 8px;
    padding: 0 13px;
    background: #19152F;
    color: white;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.pd-reset {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 10px;
    border-radius: 8px;
    background: #F1EFF7;
    color: #625D75;
    text-decoration: none;
    font-size: 10px;
}

/* KARTU TUGAS */
.pd-task-list {
    display: grid;
    gap: 12px;
}

.pd-task {
    border: 1px solid #EDEAF5;
    border-radius: 13px;
    overflow: hidden;
    transition: .2s;
}

.pd-task:hover {
    border-color: #B9A5FF;
    box-shadow: 0 5px 18px rgba(40,27,85,.05);
}

.pd-task-accent {
    height: 4px;
    background: #7657F6;
}

.pd-task[data-status="dijadwalkan"] .pd-task-accent {
    background: #E8AC42;
}

.pd-task[data-status="dalam_perjalanan"] .pd-task-accent {
    background: #7657F6;
}

.pd-task[data-status="selesai"] .pd-task-accent {
    background: #36B99B;
}

.pd-task-body {
    padding: 15px;
}

.pd-task-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.pd-code {
    color: #7657F6;
    font-size: 11px;
    font-weight: 800;
}

.pd-task-date {
    color: #9993AD;
    font-size: 10px;
    margin-left: 7px;
}

.pd-status {
    display: inline-flex;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

.pd-status-dijadwalkan {
    background: #FFF3D9;
    color: #A66B00;
}

.pd-status-dalam_perjalanan {
    background: #EAE5FF;
    color: #6650D9;
}

.pd-status-selesai {
    background: #DDF8F0;
    color: #16866D;
}

/* RUTE */
.pd-route {
    display: grid;
    grid-template-columns: minmax(0,1fr) 50px minmax(0,1fr);
    align-items: center;
    gap: 8px;
    padding: 19px 4px;
}

.pd-route-label {
    display: block;
    font-size: 9px;
    color: #9993AD;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: .7px;
}

.pd-route-place {
    font-size: 12px;
    font-weight: 700;
    color: #39354E;
    overflow-wrap: anywhere;
}

.pd-route-arrow {
    display: grid;
    place-items: center;
    color: #7657F6;
    font-size: 20px;
    position: relative;
}

.pd-route-arrow::before {
    content: "";
    position: absolute;
    width: 100%;
    border-top: 1px dashed #B9A5FF;
}

.pd-route-arrow span {
    position: relative;
    background: white;
    padding: 0 6px;
}

/* DETAIL TUGAS */
.pd-task-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 9px;
    background: #F9F8FC;
    border-radius: 10px;
    padding: 12px;
}

.pd-info-item small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    margin-bottom: 5px;
}

.pd-info-item strong {
    display: block;
    color: #39354E;
    font-size: 10px;
    overflow-wrap: anywhere;
}

/* FOOTER TUGAS */
.pd-task-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 13px;
}

.pd-waste-type {
    font-size: 10px;
    color: #77738D;
}

.pd-task-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.pd-detail-btn,
.pd-update-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 32px;
    padding: 7px 11px;
    border-radius: 7px;
    text-decoration: none;
    border: 0;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.pd-detail-btn {
    color: #7657F6;
    background: #F0EBFF;
}

.pd-update-btn {
    color: white;
    background: #7657F6;
}

.pd-update-btn:hover {
    background: #6242E5;
    color: white;
}

/* PANEL SAMPING */
.pd-side-panel {
    display: grid;
    gap: 17px;
}

.pd-side-heading {
    font: 700 14px 'Space Grotesk';
    margin: 0;
}

.pd-progress-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.pd-progress-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    font-size: 15px;
}

.pd-progress-info {
    flex: 1;
}

.pd-progress-info strong {
    display: block;
    font-size: 11px;
}

.pd-progress-info small {
    display: block;
    font-size: 9px;
    color: #9993AD;
    margin-top: 3px;
}

.pd-side-divider {
    height: 1px;
    background: #F0EDF5;
}

.pd-tip {
    background: #F5F3FC;
    border-radius: 11px;
    padding: 13px;
}

.pd-tip strong {
    display: block;
    color: #7657F6;
    font-size: 11px;
    margin-bottom: 7px;
}

.pd-tip p {
    color: #77718E;
    font-size: 10px;
    line-height: 1.7;
    margin: 0;
}

/* KOSONG */
.pd-empty {
    padding: 38px 15px;
    text-align: center;
    border: 1px dashed #DCD6EC;
    border-radius: 12px;
    background: #FCFBFE;
}

.pd-empty-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 12px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: #F0EBFF;
    color: #7657F6;
    font-size: 23px;
}

.pd-empty h4 {
    margin: 0 0 6px;
    font: 700 13px 'Space Grotesk';
}

.pd-empty p {
    color: #9993AD;
    font-size: 10px;
    margin: 0;
    line-height: 1.6;
}

.pd-pagination {
    margin-top: 16px;
}

/* RESPONSIVE */
@media(max-width: 1050px) {
    .pd-main {
        grid-template-columns: 1fr;
    }

    .pd-side-panel {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 750px) {
    .pd-summary {
        grid-template-columns: repeat(2, 1fr);
    }

    .pd-filter {
        grid-template-columns: 1fr 1fr;
    }

    .pd-header {
        padding: 20px;
    }

    .pd-header-icon {
        width: 58px;
        height: 58px;
        font-size: 26px;
    }
}

@media(max-width: 480px) {
    .pd-header-icon {
        display: none;
    }

    .pd-task-info {
        grid-template-columns: 1fr 1fr;
    }

    .pd-side-panel {
        grid-template-columns: 1fr;
    }

    .pd-filter {
        grid-template-columns: 1fr;
    }

    .pd-route {
        grid-template-columns: minmax(0,1fr) 30px minmax(0,1fr);
        gap: 4px;
    }

    .pd-route-place {
        font-size: 10px;
    }

    .pd-task-actions {
        width: 100%;
    }
}
</style>

<div class="petugas-dispatch">

    {{-- HEADER --}}
    <section class="pd-header">
        <div class="pd-header-content">
            <div class="pd-eyebrow">SIPEKA • FIELD OPERATIONS</div>

            <h2>Papan Tugas Pengangkutan</h2>

            <p>
                Semua jadwal pengangkutan yang ditugaskan kepadamu
                tersedia di sini. Pantau rute dan perbarui progres
                perjalanan sesuai aktivitas lapangan.
            </p>

            <div class="pd-date">
                ◷ {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="pd-header-icon">➜</div>
    </section>

    {{-- RINGKASAN TUGAS --}}
    <section class="pd-summary">

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-purple">▰</span>
            </div>
            <small>Total Tugas</small>
            <h3>{{ number_format($totalTransports) }}</h3>
        </div>

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-orange">◷</span>
            </div>
            <small>Menunggu Jadwal</small>
            <h3>{{ number_format($scheduledTransports) }}</h3>
        </div>

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-blue">➜</span>
            </div>
            <small>Dalam Perjalanan</small>
            <h3>{{ number_format($ongoingTransports) }}</h3>
        </div>

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-green">✓</span>
            </div>
            <small>Tugas Selesai</small>
            <h3>{{ number_format($completedTransports) }}</h3>
        </div>

    </section>

    {{-- KONTEN --}}
    <div class="pd-main">

        {{-- DAFTAR TUGAS --}}
        <section class="pd-task-section">

            <div class="pd-section-heading">
                <div>
                    <h3>Daftar Tugas Lapangan</h3>
                    <p>Jadwal pengangkutan yang ditugaskan kepadamu.</p>
                </div>

                <span class="pd-count">
                    {{ $transports->total() }} Tugas
                </span>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('petugas.transport.index') }}" method="GET">
                <div class="pd-filter">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode, lokasi, kendaraan..."
                    >

                    <select name="type">
                        <option value="">Semua Jenis</option>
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

                    <div style="display:flex;gap:5px;">
                        <button type="submit">Cari</button>
                        <a href="{{ route('petugas.transport.index') }}" class="pd-reset">Reset</a>
                    </div>

                </div>
            </form>

            {{-- KARTU TUGAS --}}
            <div class="pd-task-list">

                @forelse($transports as $transport)

                    <article class="pd-task" data-status="{{ $transport->status }}">

                        <div class="pd-task-accent"></div>

                        <div class="pd-task-body">

                            <div class="pd-task-top">
                                <div>
                                    <span class="pd-code">
                                        {{ $transport->transport_code }}
                                    </span>

                                    <span class="pd-task-date">
                                        {{ $transport->transport_date->format('d M Y') }}
                                    </span>
                                </div>

                                <span class="pd-status pd-status-{{ $transport->status }}">
                                    {{ ucwords(str_replace('_', ' ', $transport->status)) }}
                                </span>
                            </div>

                            {{-- RUTE --}}
                            <div class="pd-route">

                                <div>
                                    <span class="pd-route-label">Lokasi Asal</span>
                                    <div class="pd-route-place">
                                        {{ $transport->origin }}
                                    </div>
                                </div>

                                <div class="pd-route-arrow">
                                    <span>➜</span>
                                </div>

                                <div>
                                    <span class="pd-route-label">Lokasi Tujuan</span>
                                    <div class="pd-route-place">
                                        {{ $transport->destination }}
                                    </div>
                                </div>

                            </div>

                            {{-- INFORMASI --}}
                            <div class="pd-task-info">

                                <div class="pd-info-item">
                                    <small>Kendaraan</small>
                                    <strong>{{ $transport->vehicle_number }}</strong>
                                </div>

                                <div class="pd-info-item">
                                    <small>Nama Sopir</small>
                                    <strong>{{ $transport->driver_name }}</strong>
                                </div>

                                <div class="pd-info-item">
                                    <small>Berat Sampah</small>
                                    <strong>{{ number_format((float) $transport->weight, 2, ',', '.') }} kg</strong>
                                </div>

                            </div>

                            <div class="pd-task-footer">

                                <div class="pd-waste-type">
                                    Jenis sampah:
                                    <strong>{{ ucfirst($transport->waste_type) }}</strong>
                                </div>

                                <div class="pd-task-actions">

                                    <a
                                        href="{{ route('petugas.transport.show', $transport->id) }}"
                                        class="pd-detail-btn"
                                    >
                                        Lihat Detail
                                    </a>

                                    @if($transport->status !== 'selesai')
                                        <form
                                            action="{{ route('petugas.transport.status', $transport->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Perbarui status pengangkutan ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="{{ $transport->status === 'dijadwalkan' ? 'dalam_perjalanan' : 'selesai' }}"
                                            >

                                            <button type="submit" class="pd-update-btn">
                                                {{ $transport->status === 'dijadwalkan' ? 'Mulai Perjalanan' : 'Selesaikan Tugas' }}
                                            </button>
                                        </form>
                                    @endif

                                </div>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="pd-empty">
                        <div class="pd-empty-icon">▰</div>

                        <h4>Belum Ada Tugas Pengangkutan</h4>

                        <p>
                            Belum ada jadwal pengangkutan yang ditugaskan
                            kepadamu. Tugas baru akan muncul setelah Admin
                            memberikan penugasan.
                        </p>
                    </div>

                @endforelse

            </div>

            <div class="pd-pagination">
                {{ $transports->withQueryString()->links() }}
            </div>

        </section>

        {{-- PANEL SAMPING --}}
        <aside class="pd-side-panel">

            <h3 class="pd-side-heading">Progres Pekerjaan</h3>

            <div class="pd-progress-item">
                <div class="pd-progress-icon pd-orange">◷</div>
                <div class="pd-progress-info">
                    <strong>Menunggu Jadwal</strong>
                    <small>{{ $scheduledTransports }} tugas belum dimulai</small>
                </div>
            </div>

            <div class="pd-side-divider"></div>

            <div class="pd-progress-item">
                <div class="pd-progress-icon pd-blue">➜</div>
                <div class="pd-progress-info">
                    <strong>Dalam Perjalanan</strong>
                    <small>{{ $ongoingTransports }} tugas sedang berjalan</small>
                </div>
            </div>

            <div class="pd-side-divider"></div>

            <div class="pd-progress-item">
                <div class="pd-progress-icon pd-green">✓</div>
                <div class="pd-progress-info">
                    <strong>Selesai</strong>
                    <small>{{ $completedTransports }} tugas telah diselesaikan</small>
                </div>
            </div>

            <div class="pd-side-divider"></div>

            <div class="pd-tip">
                <strong>✦ Informasi Petugas</strong>
                <p>
                    Periksa kembali lokasi asal, tujuan, kendaraan,
                    dan jenis sampah sebelum memulai perjalanan.
                    Pastikan status diperbarui setelah pekerjaan selesai.
                </p>
            </div>

            <div class="pd-tip">
                <strong>⚖ Total Berat Tugas</strong>
                <p>
                    Akumulasi berat pengangkutan yang ditugaskan:
                    <b>{{ number_format((float) $totalWeight, 2, ',', '.') }} kg</b>.
                </p>
            </div>

        </aside>

    </div>

</div>

@endsection
