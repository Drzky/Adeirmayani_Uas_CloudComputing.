
@extends('layouts.app')

@section('title', 'Catatan Sampah Saya')
@section('page-title', 'Catatan Sampah Saya')

@section('content')

<style>
    .petugas-waste {
        max-width: 1200px;
        margin: 0 auto;
        color: #19152F;
    }

    .pw-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 21px;
        background: linear-gradient(115deg, #19152F, #393064);
        color: white;
        margin-bottom: 22px;
    }

    .pw-hero::after {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(185,165,255,.2);
        border-radius: 50%;
        right: 45px;
        top: -100px;
        box-shadow: 0 0 0 25px rgba(185,165,255,.04),
                    0 0 0 50px rgba(185,165,255,.03);
    }

    .pw-hero-content {
        position: relative;
        z-index: 1;
    }

    .pw-hero small {
        color: #36DCC0;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.6px;
        text-transform: uppercase;
    }

    .pw-hero h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 25px;
        margin: 10px 0 7px;
    }

    .pw-hero p {
        max-width: 550px;
        color: #D0CBE4;
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    .pw-hero-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .pw-date {
        color: #D0CBE4;
        font-size: 10px;
    }

    .pw-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 10px;
        background: #36DCC0;
        color: #19152F;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .pw-add-btn:hover {
        background: #69E8D2;
        color: #19152F;
        transform: translateY(-2px);
    }

    .pw-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 21px;
    }

    .pw-stat {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 16px;
        padding: 17px;
        box-shadow: 0 5px 20px rgba(48,34,91,.025);
        min-width: 0;
    }

    .pw-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
    }

    .pw-stat-label {
        color: #9691AA;
        font-size: 10px;
        font-weight: 700;
    }

    .pw-stat-icon {
        width: 31px;
        height: 31px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .pw-stat strong {
        display: block;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 23px;
        font-weight: 700;
        color: #28243F;
    }

    .pw-stat small {
        display: block;
        margin-top: 5px;
        color: #A09AAF;
        font-size: 9px;
    }

    .pw-stat.purple .pw-stat-icon {
        background: #F0ECFF;
        color: #7657F6;
    }

    .pw-stat.orange .pw-stat-icon {
        background: #FFF5E6;
        color: #D79536;
    }

    .pw-stat.blue .pw-stat-icon {
        background: #EBF2FF;
        color: #5884D6;
    }

    .pw-stat.green .pw-stat-icon {
        background: #E6F8EF;
        color: #259568;
    }

    .pw-toolbar {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 17px;
        padding: 19px;
        margin-bottom: 17px;
        box-shadow: 0 5px 20px rgba(48,34,91,.025);
    }

    .pw-toolbar-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .pw-toolbar-heading h2 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 14px;
        margin: 0;
    }

    .pw-toolbar-heading span {
        color: #9691AA;
        font-size: 10px;
    }

    .pw-filter-grid {
        display: grid;
        grid-template-columns: minmax(180px, 1.6fr) repeat(3, minmax(120px, 1fr)) auto;
        gap: 9px;
        align-items: center;
    }

    .pw-filter-grid input,
    .pw-filter-grid select {
        width: 100%;
        min-width: 0;
        padding: 10px 11px;
        border: 1px solid #EAE6F4;
        border-radius: 9px;
        background: #FBFAFE;
        color: #514B68;
        font-family: 'DM Sans', sans-serif;
        font-size: 10px;
        outline: none;
    }

    .pw-filter-grid input:focus,
    .pw-filter-grid select:focus {
        border-color: #7657F6;
        background: white;
    }

    .pw-filter-actions {
        display: flex;
        gap: 7px;
    }

    .pw-filter-btn {
        border: none;
        border-radius: 9px;
        padding: 10px 13px;
        background: #7657F6;
        color: white;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .pw-reset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 12px;
        border-radius: 9px;
        border: 1px solid #EAE6F4;
        color: #777087;
        background: white;
        font-size: 10px;
        text-decoration: none;
    }

    .pw-alert {
        padding: 13px 16px;
        border-radius: 11px;
        margin-bottom: 16px;
        font-size: 11px;
    }

    .pw-alert.success {
        background: #E9FBF7;
        border: 1px solid #C8F2E9;
        color: #267D6D;
    }

    .pw-alert.error {
        background: #FFF0F3;
        border: 1px solid #F5C6D0;
        color: #C44D69;
    }

    .pw-table-card {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(48,34,91,.025);
    }

    .pw-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 19px 21px;
        border-bottom: 1px solid #F0EDF6;
    }

    .pw-table-header h2 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 14px;
        margin: 0 0 4px;
    }

    .pw-table-header p {
        color: #9691AA;
        font-size: 10px;
        margin: 0;
    }

    .pw-count {
        padding: 7px 11px;
        border-radius: 20px;
        background: #F0ECFF;
        color: #7657F6;
        font-size: 10px;
        font-weight: 800;
    }

    .pw-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .pw-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    .pw-table thead {
        background: #FAF9FD;
    }

    .pw-table th {
        padding: 13px 15px;
        color: #9691AA;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .pw-table td {
        padding: 14px 15px;
        border-top: 1px solid #F2EFF7;
        color: #514B68;
        font-size: 10px;
        vertical-align: middle;
    }

    .pw-table tbody tr {
        transition: .15s;
    }

    .pw-table tbody tr:hover {
        background: #FCFBFF;
    }

    .pw-code {
        color: #7657F6;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pw-name {
        color: #37304E;
        font-size: 11px;
        font-weight: 800;
        display: block;
        margin-bottom: 4px;
    }

    .pw-sub {
        color: #A09AAF;
        font-size: 9px;
    }

    .pw-weight {
        color: #37304E;
        font-weight: 800;
        white-space: nowrap;
    }

    .pw-type,
    .pw-status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .type-organik {
        color: #259568;
        background: #E6F8EF;
    }

    .type-anorganik {
        color: #7657F6;
        background: #EDEBFF;
    }

    .type-residu {
        color: #D66B6B;
        background: #FFF0F0;
    }

    .status-menunggu {
        color: #D79536;
        background: #FFF5E6;
    }

    .status-diproses {
        color: #5884D6;
        background: #EBF2FF;
    }

    .status-selesai {
        color: #259568;
        background: #E6F8EF;
    }

    .pw-row-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pw-action {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        transition: .2s;
    }

    .pw-action.view {
        background: #F0ECFF;
        color: #7657F6;
    }

    .pw-action.edit {
        background: #E9FBF7;
        color: #269A81;
    }

    .pw-action:hover {
        transform: translateY(-2px);
    }

    .pw-empty {
        padding: 48px 20px;
        text-align: center;
    }

    .pw-empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F0ECFF;
        color: #7657F6;
        font-size: 25px;
    }

    .pw-empty h3 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 15px;
        color: #37304E;
        margin-bottom: 7px;
    }

    .pw-empty p {
        color: #9691AA;
        font-size: 11px;
        margin-bottom: 17px;
    }

    .pw-pagination {
        padding: 16px 20px;
        border-top: 1px solid #F0EDF6;
    }

    .pw-pagination nav {
        display: flex;
        justify-content: center;
    }

    .pw-pagination nav p {
        font-size: 10px;
        color: #9691AA;
    }

    .pw-pagination svg {
        width: 15px;
        height: 15px;
    }

    @media(max-width: 1000px) {
        .pw-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pw-filter-grid input:first-child {
            grid-column: 1 / -1;
        }
    }

    @media(max-width: 750px) {
        .pw-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 500px) {
        .pw-hero {
            padding: 22px 19px;
        }

        .pw-hero h1 {
            font-size: 21px;
        }

        .pw-filter-grid {
            grid-template-columns: 1fr;
        }

        .pw-filter-grid input:first-child {
            grid-column: auto;
        }

        .pw-filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .pw-filter-btn,
        .pw-reset-btn {
            width: 100%;
        }

        .pw-stat {
            padding: 13px;
        }

        .pw-stat strong {
            font-size: 20px;
        }
    }
</style>

<div class="petugas-waste">

    {{-- HERO --}}
    <section class="pw-hero">
        <div class="pw-hero-content">

            <small>SIPEKA / Area Petugas</small>

            <h1>Catatan Sampah Saya</h1>

            <p>
                Kelola seluruh catatan penerimaan sampah yang telah kamu
                input. Pantau status penanganan dan pastikan setiap data
                tercatat dengan benar.
            </p>

            <div class="pw-hero-bottom">
                <div class="pw-date">
                    ◷ {{ now()->translatedFormat('l, d F Y') }}
                </div>

                <a href="{{ route('petugas.waste.create') }}" class="pw-add-btn">
                    <span>＋</span> Catat Sampah Baru
                </a>
            </div>

        </div>
    </section>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="pw-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="pw-alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="pw-stats">

        <div class="pw-stat purple">
            <div class="pw-stat-top">
                <span class="pw-stat-label">Total Catatan</span>
                <div class="pw-stat-icon">▤</div>
            </div>
            <strong>{{ number_format($totalRecords) }}</strong>
            <small>Seluruh data milikmu</small>
        </div>

        <div class="pw-stat orange">
            <div class="pw-stat-top">
                <span class="pw-stat-label">Menunggu</span>
                <div class="pw-stat-icon">◷</div>
            </div>
            <strong>{{ number_format($waitingRecords) }}</strong>
            <small>Belum ditangani</small>
        </div>

        <div class="pw-stat blue">
            <div class="pw-stat-top">
                <span class="pw-stat-label">Dalam Proses</span>
                <div class="pw-stat-icon">↻</div>
            </div>
            <strong>{{ number_format(max(0, $totalRecords - $waitingRecords - $completedRecords)) }}</strong>
            <small>Sedang ditangani</small>
        </div>

        <div class="pw-stat green">
            <div class="pw-stat-top">
                <span class="pw-stat-label">Selesai</span>
                <div class="pw-stat-icon">✓</div>
            </div>
            <strong>{{ number_format($completedRecords) }}</strong>
            <small>Penanganan selesai</small>
        </div>

    </section>

    {{-- FILTER --}}
    <section class="pw-toolbar">

        <div class="pw-toolbar-heading">
            <h2>Temukan Catatan</h2>
            <span>Gunakan filter untuk mencari data tertentu.</span>
        </div>

        <form method="GET" action="{{ route('petugas.waste.index') }}">

            <div class="pw-filter-grid">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, nama, atau sumber sampah..."
                >

                <select name="type">
                    <option value="">Semua Jenis</option>
                    <option value="organik" @selected(request('type') == 'organik')>Organik</option>
                    <option value="anorganik" @selected(request('type') == 'anorganik')>Anorganik</option>
                    <option value="residu" @selected(request('type') == 'residu')>Residu</option>
                </select>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected(request('status') == 'menunggu')>Menunggu</option>
                    <option value="diproses" @selected(request('status') == 'diproses')>Diproses</option>
                    <option value="selesai" @selected(request('status') == 'selesai')>Selesai</option>
                </select>

                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                    title="Filter tanggal masuk"
                >

                <div class="pw-filter-actions">
                    <button type="submit" class="pw-filter-btn">
                        Cari Data
                    </button>

                    <a href="{{ route('petugas.waste.index') }}" class="pw-reset-btn">
                        Reset
                    </a>
                </div>

            </div>

        </form>

    </section>

    {{-- DAFTAR DATA --}}
    <section class="pw-table-card">

        <div class="pw-table-header">
            <div>
                <h2>Riwayat Pencatatan Sampah</h2>
                <p>Daftar sampah yang telah kamu masukkan ke sistem.</p>
            </div>

            <span class="pw-count">
                {{ $records->total() }} Data
            </span>
        </div>

        @if($records->count() > 0)

            <div class="pw-table-wrap">

                <table class="pw-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode / Tanggal</th>
                            <th>Nama Sampah</th>
                            <th>Kategori</th>
                            <th>Berat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($records as $index => $record)

                            <tr>

                                <td>
                                    {{ $records->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="pw-code">
                                        {{ $record->waste_code }}
                                    </span>
                                    <br>
                                    <span class="pw-sub">
                                        {{ $record->received_date?->format('d/m/Y') ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="pw-name">
                                        {{ $record->waste_name }}
                                    </span>
                                    <span class="pw-sub">
                                        Sumber: {{ $record->source }}
                                    </span>
                                </td>

                                <td>
                                    <span class="pw-type type-{{ $record->waste_type }}">
                                        {{ ucfirst($record->waste_type) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="pw-weight">
                                        {{ number_format((float) $record->weight, 2, ',', '.') }}
                                        {{ $record->unit }}
                                    </span>
                                </td>

                                <td>
                                    <span class="pw-status status-{{ $record->status }}">
                                        {{ ucfirst($record->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="pw-row-actions">

                                        <a
                                            href="{{ route('petugas.waste.show', $record->id) }}"
                                            class="pw-action view"
                                            title="Lihat detail"
                                        >
                                            ◉
                                        </a>

                                        <a
                                            href="{{ route('petugas.waste.edit', $record->id) }}"
                                            class="pw-action edit"
                                            title="Edit catatan"
                                        >
                                            ✎
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="pw-pagination">
                {{ $records->links() }}
            </div>

        @else

            <div class="pw-empty">

                <div class="pw-empty-icon">♻</div>

                <h3>Belum Ada Catatan Sampah</h3>

                <p>
                    @if(request()->hasAny(['search', 'type', 'status', 'date']))
                        Data yang kamu cari tidak ditemukan. Coba ubah filter pencarian.
                    @else
                        Kamu belum mencatat sampah. Mulai dengan menambahkan catatan pertama.
                    @endif
                </p>

                @if(request()->hasAny(['search', 'type', 'status', 'date']))

                    <a href="{{ route('petugas.waste.index') }}" class="pw-add-btn">
                        Reset Pencarian
                    </a>

                @else

                    <a href="{{ route('petugas.waste.create') }}" class="pw-add-btn">
                        ＋ Catat Sampah Pertama
                    </a>

                @endif

            </div>

        @endif

    </section>

</div>

@endsection
