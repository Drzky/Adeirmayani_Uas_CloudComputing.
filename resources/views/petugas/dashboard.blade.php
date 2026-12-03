
@extends('layouts.app')

@section('title', 'Dasbor Petugas')
@section('page-title', 'Dasbor Petugas')

@section('content')

@php
    use App\Models\WasteRecord;
    use App\Models\WasteTransport;

    $userId = auth()->id();

    // DATA SAMPAH YANG DICATAT PETUGAS
    $catatanSaya = WasteRecord::where('recorded_by', $userId);

    $totalCatatan = (clone $catatanSaya)->count();

    $beratCatatan = (clone $catatanSaya)
        ->where('unit', 'kg')
        ->sum('weight');

    $menunggu = (clone $catatanSaya)
        ->where('status', 'menunggu')
        ->count();

    $diproses = (clone $catatanSaya)
        ->where('status', 'diproses')
        ->count();

    $selesai = (clone $catatanSaya)
        ->where('status', 'selesai')
        ->count();

    // DATA PENGANGKUTAN YANG DITUGASKAN
    $tugasAngkut = WasteTransport::where('officer_id', $userId);

    $totalTugas = (clone $tugasAngkut)->count();

    $tugasBerjalan = (clone $tugasAngkut)
        ->where('status', 'dalam_perjalanan')
        ->count();

    $tugasTerjadwal = (clone $tugasAngkut)
        ->where('status', 'dijadwalkan')
        ->count();

    $tugasSelesai = (clone $tugasAngkut)
        ->where('status', 'selesai')
        ->count();

    $angkutHariIni = (clone $tugasAngkut)
        ->whereDate('transport_date', today())
        ->count();

    $sampahHariIni = (clone $catatanSaya)
        ->whereDate('received_date', today())
        ->count();

    $riwayatSampah = (clone $catatanSaya)
        ->latest()
        ->take(5)
        ->get();

    $riwayatAngkut = (clone $tugasAngkut)
        ->latest('transport_date')
        ->take(5)
        ->get();
@endphp

<style>
.petugas-dashboard {
    color: #25213F;
    font-family: 'DM Sans', sans-serif;
}

.petugas-dashboard .pd-muted {
    color: #918BA7;
}

.petugas-dashboard .pd-title {
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 700;
}

.petugas-dashboard .pd-welcome {
    background: linear-gradient(115deg, #19152F, #403174 68%, #7657F6);
    border-radius: 21px;
    padding: 27px;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 22px;
}

.petugas-dashboard .pd-welcome::before {
    content: '';
    position: absolute;
    width: 230px;
    height: 230px;
    border: 30px solid rgba(255,255,255,.06);
    border-radius: 50%;
    right: -60px;
    top: -120px;
}

.petugas-dashboard .pd-welcome::after {
    content: '';
    position: absolute;
    width: 130px;
    height: 130px;
    background: rgba(54,220,192,.12);
    border-radius: 50%;
    right: 150px;
    bottom: -100px;
}

.petugas-dashboard .pd-welcome-content {
    position: relative;
    z-index: 1;
}

.petugas-dashboard .pd-eyebrow {
    color: #B9A5FF;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.petugas-dashboard .pd-welcome h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 25px;
    font-weight: 700;
    margin: 13px 0 8px;
}

.petugas-dashboard .pd-welcome p {
    color: #D9D2F0;
    font-size: 12px;
    max-width: 530px;
    line-height: 1.7;
    margin: 0;
}

.petugas-dashboard .pd-date {
    background: rgba(255,255,255,.11);
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 12px;
    padding: 12px 15px;
    min-width: 150px;
}

.petugas-dashboard .pd-date small {
    display: block;
    color: #C5BCE8;
    font-size: 9px;
    letter-spacing: 1px;
}

.petugas-dashboard .pd-date strong {
    display: block;
    margin-top: 5px;
    font-size: 13px;
}

.petugas-dashboard .pd-section-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: #292342;
}

.petugas-dashboard .pd-stat {
    background: white;
    border: 1px solid #EBE7F5;
    border-radius: 16px;
    padding: 18px;
    height: 100%;
    transition: .2s;
}

.petugas-dashboard .pd-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 23px rgba(25,21,47,.07);
}

.petugas-dashboard .pd-stat-icon {
    width: 37px;
    height: 37px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 17px;
}

.petugas-dashboard .pd-stat-label {
    color: #918BA7;
    font-size: 10px;
    font-weight: 700;
    margin-top: 15px;
}

.petugas-dashboard .pd-stat-value {
    font: 700 26px 'Space Grotesk';
    color: #292342;
    margin-top: 5px;
}

.petugas-dashboard .pd-stat-note {
    font-size: 10px;
    color: #A19BAF;
    margin-top: 4px;
}

.petugas-dashboard .pd-panel {
    background: white;
    border: 1px solid #EBE7F5;
    border-radius: 17px;
    padding: 20px;
    height: 100%;
}

.petugas-dashboard .pd-task {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid #F0EDF5;
}

.petugas-dashboard .pd-task:last-child {
    border-bottom: 0;
}

.petugas-dashboard .pd-task-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 16px;
}

.petugas-dashboard .pd-task-info {
    flex: 1;
    min-width: 0;
}

.petugas-dashboard .pd-task-info strong {
    font-size: 11px;
    display: block;
    color: #39334F;
}

.petugas-dashboard .pd-task-info small {
    font-size: 10px;
    color: #9993A9;
}

.petugas-dashboard .pd-task-number {
    font: 700 18px 'Space Grotesk';
    color: #292342;
}

.petugas-dashboard .pd-progress {
    height: 8px;
    background: #F0EDF6;
    border-radius: 20px;
    overflow: hidden;
    margin-top: 12px;
}

.petugas-dashboard .pd-progress-fill {
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(90deg, #7657F6, #36DCC0);
}

.petugas-dashboard .pd-shortcut {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #F8F7FC;
    border: 1px solid #EFECF6;
    border-radius: 13px;
    padding: 14px;
    color: #39334F;
    text-decoration: none;
    transition: .2s;
    height: 100%;
}

.petugas-dashboard .pd-shortcut:hover {
    background: #F0EBFF;
    border-color: #D8CCFF;
    color: #7657F6;
    transform: translateY(-2px);
}

.petugas-dashboard .pd-shortcut-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    flex-shrink: 0;
    font-size: 17px;
}

.petugas-dashboard .pd-shortcut strong {
    display: block;
    font-size: 11px;
}

.petugas-dashboard .pd-shortcut small {
    display: block;
    color: #9690A7;
    font-size: 9px;
    margin-top: 3px;
}

.petugas-dashboard .pd-table {
    width: 100%;
    border-collapse: collapse;
}

.petugas-dashboard .pd-table th {
    padding: 12px;
    background: #F8F7FC;
    color: #938DA5;
    text-align: left;
    font-size: 9px;
    letter-spacing: .6px;
    white-space: nowrap;
}

.petugas-dashboard .pd-table td {
    padding: 13px 12px;
    font-size: 11px;
    border-bottom: 1px solid #F0EDF5;
    color: #57516B;
    white-space: nowrap;
}

.petugas-dashboard .pd-table tr:last-child td {
    border-bottom: 0;
}

.petugas-dashboard .pd-chip {
    padding: 5px 9px;
    border-radius: 7px;
    font-size: 9px;
    font-weight: 700;
    display: inline-block;
}

.petugas-dashboard .pd-empty {
    text-align: center;
    padding: 23px !important;
    color: #A19BAF !important;
}

.petugas-dashboard .pd-action-link {
    font-size: 10px;
    font-weight: 700;
    color: #7657F6;
    text-decoration: none;
}

.petugas-dashboard .pd-action-link:hover {
    color: #5036BD;
}

@media(max-width:768px) {
    .petugas-dashboard .pd-welcome {
        padding: 21px;
    }

    .petugas-dashboard .pd-welcome h2 {
        font-size: 21px;
    }

    .petugas-dashboard .pd-stat {
        padding: 14px;
    }

    .petugas-dashboard .pd-stat-value {
        font-size: 22px;
    }
}
</style>

<div class="petugas-dashboard">

    {{-- WELCOME --}}
    <section class="pd-welcome">
        <div class="pd-welcome-content">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="pd-eyebrow">
                        SIPEKA · PETUGAS OPERASIONAL
                    </div>

                    <h2>
                        Halo, {{ auth()->user()->name }}! 👋
                    </h2>

                    <p>
                        Selamat datang di ruang kerja SIPEKA.
                        Pantau pencatatan sampah dan tugas pengangkutan
                        yang menjadi tanggung jawabmu.
                    </p>
                </div>

                <div class="pd-date">
                    <small>HARI INI</small>
                    <strong>{{ now()->translatedFormat('l, d F Y') }}</strong>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">
                <div class="d-flex align-items-center gap-2"
                    style="font-size:10px;color:#D9D2F0;">
                    <span style="width:7px;height:7px;border-radius:50%;background:#36DCC0;"></span>
                    Akun petugas aktif
                </div>

                <div style="font-size:10px;color:#D9D2F0;">
                    PT Sirkula Hijau Nusantara
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pd-section-title">Ringkasan Pekerjaan Saya</div>
            <div class="pd-muted" style="font-size:10px;">
                Rekap aktivitas berdasarkan akun yang sedang login.
            </div>
        </div>
        <span class="pd-muted" style="font-size:10px;">Data aktual</span>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6 col-6">
            <div class="pd-stat">
                <div class="d-flex justify-content-between">
                    <div class="pd-stat-icon" style="background:#F0EBFF;color:#7657F6;">♻</div>
                </div>
                <div class="pd-stat-label">SAMPAH DICATAT</div>
                <div class="pd-stat-value">{{ number_format($totalCatatan) }}</div>
                <div class="pd-stat-note">Total catatan milik saya</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-6">
            <div class="pd-stat">
                <div class="pd-stat-icon" style="background:#E5FBF5;color:#18A88F;">⚖</div>
                <div class="pd-stat-label">BERAT TERCATAT</div>
                <div class="pd-stat-value">
                    {{ number_format($beratCatatan,1,',','.') }}
                </div>
                <div class="pd-stat-note">Kilogram sampah</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-6">
            <div class="pd-stat">
                <div class="pd-stat-icon" style="background:#FFF0F7;color:#DE69A2;">🚛</div>
                <div class="pd-stat-label">TUGAS PENGANGKUTAN</div>
                <div class="pd-stat-value">{{ number_format($totalTugas) }}</div>
                <div class="pd-stat-note">Total tugas ditugaskan</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-6">
            <div class="pd-stat">
                <div class="pd-stat-icon" style="background:#FFF5E9;color:#C88A45;">◷</div>
                <div class="pd-stat-label">MENUNGGU PENANGANAN</div>
                <div class="pd-stat-value">{{ number_format($menunggu) }}</div>
                <div class="pd-stat-note">Catatan sampah berstatus menunggu</div>
            </div>
        </div>

    </div>

    {{-- AKTIVITAS HARI INI DAN STATUS --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-7">
            <div class="pd-panel">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="pd-section-title">Aktivitas Hari Ini</div>
                        <div class="pd-muted" style="font-size:10px;">
                            Ringkasan pekerjaan pada tanggal {{ now()->format('d/m/Y') }}
                        </div>
                    </div>
                    <span style="font-size:20px;">📋</span>
                </div>

                <div class="pd-task">
                    <div class="pd-task-icon" style="background:#F0EBFF;color:#7657F6;">
                        ♻
                    </div>
                    <div class="pd-task-info">
                        <strong>Pencatatan Sampah</strong>
                        <small>Data yang dicatat hari ini</small>
                    </div>
                    <div class="pd-task-number">{{ $sampahHariIni }}</div>
                </div>

                <div class="pd-task">
                    <div class="pd-task-icon" style="background:#E5FBF5;color:#18A88F;">
                        🚛
                    </div>
                    <div class="pd-task-info">
                        <strong>Pengangkutan</strong>
                        <small>Jadwal pengangkutan hari ini</small>
                    </div>
                    <div class="pd-task-number">{{ $angkutHariIni }}</div>
                </div>

                <div class="pd-task">
                    <div class="pd-task-icon" style="background:#FFF5E9;color:#C88A45;">
                        ◷
                    </div>
                    <div class="pd-task-info">
                        <strong>Pengangkutan Berjalan</strong>
                        <small>Tugas dalam perjalanan</small>
                    </div>
                    <div class="pd-task-number">{{ $tugasBerjalan }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="pd-panel">
                <div class="pd-section-title">Progres Pengelolaan</div>
                <div class="pd-muted" style="font-size:10px;">
                    Status catatan sampah yang saya buat.
                </div>

                @php
                    $totalStatus = $menunggu + $diproses + $selesai;

                    $progresSelesai = $totalStatus > 0
                        ? round(($selesai / $totalStatus) * 100)
                        : 0;
                @endphp

                <div class="d-flex justify-content-between align-items-end mt-4">
                    <div>
                        <div class="pd-muted" style="font-size:10px;">Penyelesaian catatan</div>
                        <div class="pd-title" style="font-size:29px;color:#7657F6;">
                            {{ $progresSelesai }}%
                        </div>
                    </div>
                    <div class="pd-muted" style="font-size:10px;">
                        {{ $selesai }} dari {{ $totalStatus }} catatan
                    </div>
                </div>

                <div class="pd-progress">
                    <div class="pd-progress-fill" style="width:{{ $progresSelesai }}%;"></div>
                </div>

                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-3">
                        <span style="font-size:11px;color:#8C86A1;">Menunggu</span>
                        <strong style="font-size:11px;">{{ $menunggu }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span style="font-size:11px;color:#8C86A1;">Sedang diproses</span>
                        <strong style="font-size:11px;">{{ $diproses }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span style="font-size:11px;color:#8C86A1;">Selesai</span>
                        <strong style="font-size:11px;color:#18A88F;">{{ $selesai }}</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- AKSES CEPAT --}}
    <div class="mb-4">
        <div class="pd-section-title mb-1">Akses Cepat</div>
        <div class="pd-muted mb-3" style="font-size:10px;">
            Langsung menuju modul pekerjaan.
        </div>

        <div class="row g-3">

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('petugas.waste.create') }}" class="pd-shortcut">
                    <div class="pd-shortcut-icon" style="background:#F0EBFF;color:#7657F6;">
                        +
                    </div>
                    <div>
                        <strong>Catat Sampah</strong>
                        <small>Tambah data sampah baru</small>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('petugas.waste.index') }}" class="pd-shortcut">
                    <div class="pd-shortcut-icon" style="background:#E5FBF5;color:#18A88F;">
                        ▤
                    </div>
                    <div>
                        <strong>Data Sampah</strong>
                        <small>Lihat catatan sampah</small>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('petugas.transport.index') }}" class="pd-shortcut">
                    <div class="pd-shortcut-icon" style="background:#FFF0F7;color:#DE69A2;">
                        🚛
                    </div>
                    <div>
                        <strong>Pengangkutan</strong>
                        <small>Lihat tugas pengangkutan</small>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('petugas.pemilahan.index') }}" class="pd-shortcut">
                    <div class="pd-shortcut-icon" style="background:#FFF5E9;color:#C88A45;">
                        ⟳
                    </div>
                    <div>
                        <strong>Pemilahan</strong>
                        <small>Pantau proses pemilahan</small>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('petugas.daur-ulang.index') }}" class="pd-shortcut">
                    <div class="pd-shortcut-icon" style="background:#E5FBF5;color:#18A88F;">
                        ♻
                    </div>
                    <div>
                        <strong>Daur Ulang</strong>
                        <small>Pantau proses daur ulang</small>
                    </div>
                </a>
            </div>

        </div>
    </div>

    {{-- RIWAYAT PENCATATAN --}}
    <div class="pd-panel mb-4 p-0 overflow-hidden">
        <div class="p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="pd-section-title">Riwayat Pencatatan Sampah</div>
                <div class="pd-muted" style="font-size:10px;">
                    Lima data terbaru yang dicatat oleh akun ini.
                </div>
            </div>

            <a href="{{ route('petugas.waste.index') }}" class="pd-action-link">
                Lihat Semua →
            </a>
        </div>

        <div class="table-responsive">
            <table class="pd-table">
                <thead>
                    <tr>
                        <th>KODE</th>
                        <th>NAMA SAMPAH</th>
                        <th>JENIS</th>
                        <th>BERAT</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatSampah as $item)
                        @php
                            $statusWarna = [
                                'menunggu' => ['#FFF5E9','#C88A45'],
                                'diproses' => ['#F0EBFF','#7657F6'],
                                'selesai' => ['#E5FBF5','#18A88F'],
                            ];

                            $warna = $statusWarna[$item->status] ?? ['#F0EDF5','#777'];
                        @endphp

                        <tr>
                            <td>{{ $item->waste_code }}</td>
                            <td>{{ $item->waste_name }}</td>
                            <td>{{ ucfirst($item->waste_type) }}</td>
                            <td>{{ number_format($item->weight,2,',','.') }} {{ $item->unit }}</td>
                            <td>{{ $item->received_date?->format('d/m/Y') }}</td>
                            <td>
                                <span class="pd-chip"
                                    style="background:{{ $warna[0] }};color:{{ $warna[1] }};">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="pd-empty">
                                Belum ada pencatatan sampah dari akun ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIWAYAT PENGANGKUTAN --}}
    <div class="pd-panel p-0 overflow-hidden">
        <div class="p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="pd-section-title">Tugas Pengangkutan Saya</div>
                <div class="pd-muted" style="font-size:10px;">
                    Riwayat pengangkutan yang ditugaskan kepada akun ini.
                </div>
            </div>

            <a href="{{ route('petugas.transport.index') }}" class="pd-action-link">
                Lihat Pengangkutan →
            </a>
        </div>

        <div class="table-responsive">
            <table class="pd-table">
                <thead>
                    <tr>
                        <th>KODE</th>
                        <th>TANGGAL</th>
                        <th>ASAL</th>
                        <th>TUJUAN</th>
                        <th>KENDARAAN</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatAngkut as $item)
                        @php
                            $statusAngkut = [
                                'dijadwalkan' => ['#FFF5E9','#C88A45'],
                                'dalam_perjalanan' => ['#F0EBFF','#7657F6'],
                                'selesai' => ['#E5FBF5','#18A88F'],
                            ];

                            $warna = $statusAngkut[$item->status] ?? ['#F0EDF5','#777'];
                        @endphp

                        <tr>
                            <td>{{ $item->transport_code }}</td>
                            <td>{{ $item->transport_date?->format('d/m/Y') }}</td>
                            <td>{{ $item->origin }}</td>
                            <td>{{ $item->destination }}</td>
                            <td>{{ $item->vehicle_number }}</td>
                            <td>
                                <span class="pd-chip"
                                    style="background:{{ $warna[0] }};color:{{ $warna[1] }};">
                                    {{ ucfirst(str_replace('_',' ',$item->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="pd-empty">
                                Belum ada tugas pengangkutan yang ditugaskan kepada akun ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
