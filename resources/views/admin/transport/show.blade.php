
@extends('layouts.app')

@section('title', 'Detail Pengangkutan')
@section('page-title', 'Detail Pengangkutan')

@section('content')

@php
    $statusLabels = [
        'dijadwalkan' => 'Dijadwalkan',
        'dalam_perjalanan' => 'Dalam Perjalanan',
        'selesai' => 'Selesai',
    ];

    $statusColors = [
        'dijadwalkan' => 'waiting',
        'dalam_perjalanan' => 'moving',
        'selesai' => 'done',
    ];

    $status = $wasteTransport->status;
@endphp

<style>
.transport-detail {
    max-width: 1100px;
    margin: 0 auto;
    color: #19152F;
    padding-bottom: 35px;
}

.transport-detail .detail-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 23px;
}

.transport-detail .eyebrow {
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: 800;
    color: #7657F6;
}

.transport-detail .detail-heading h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 25px;
    margin: 8px 0;
}

.transport-detail .detail-heading p {
    color: #88849A;
    font-size: 12px;
    margin: 0;
}

.transport-detail .back-link {
    padding: 11px 16px;
    border: 1px solid #E7E3EF;
    border-radius: 11px;
    text-decoration: none;
    color: #514B69;
    font-size: 12px;
    font-weight: 700;
    background: white;
}

.transport-detail .notice {
    padding: 13px 16px;
    border-radius: 11px;
    margin-bottom: 18px;
    font-size: 12px;
}

.transport-detail .success {
    background: #E4F8EF;
    color: #16866B;
    border: 1px solid #C7EFDF;
}

.transport-detail .trip-hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 28px 30px;
    border-radius: 19px;
    background: #19152F;
    color: white;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}

.transport-detail .trip-hero::after {
    content: '↗';
    position: absolute;
    right: 35px;
    bottom: -30px;
    font-size: 120px;
    font-weight: 800;
    color: rgba(185,165,255,.08);
}

.transport-detail .trip-label {
    font-size: 10px;
    letter-spacing: 2px;
    color: #B9A5FF;
    font-weight: 800;
}

.transport-detail .trip-hero h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 25px;
    margin: 9px 0;
}

.transport-detail .trip-hero p {
    font-size: 12px;
    color: #C5BFD8;
    margin: 0;
}

.transport-detail .status-pill {
    position: relative;
    z-index: 1;
    padding: 10px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.transport-detail .waiting {
    background: #FFF0D7;
    color: #A66B12;
}

.transport-detail .moving {
    background: #E5F1FF;
    color: #3678BB;
}

.transport-detail .done {
    background: #DFF8EF;
    color: #16866B;
}

.transport-detail .route-card,
.transport-detail .info-card {
    background: white;
    border: 1px solid #EBE8F2;
    border-radius: 17px;
    padding: 24px;
    margin-bottom: 18px;
    box-shadow: 0 6px 22px rgba(48,34,91,.035);
}

.transport-detail .route-heading {
    font-size: 15px;
    font-weight: 800;
    margin-bottom: 23px;
}

.transport-detail .route-point {
    display: flex;
    align-items: center;
    gap: 15px;
}

.transport-detail .route-point small {
    display: block;
    font-size: 10px;
    letter-spacing: 1.5px;
    color: #9690A5;
    font-weight: 800;
}

.transport-detail .route-point h3 {
    font-size: 16px;
    margin: 5px 0 0;
}

.transport-detail .point-dot {
    width: 13px;
    height: 13px;
    border-radius: 50%;
    flex-shrink: 0;
}

.transport-detail .origin {
    background: #7657F6;
    box-shadow: 0 0 0 5px #7657F620;
}

.transport-detail .destination {
    background: #36DCC0;
    box-shadow: 0 0 0 5px #36DCC020;
}

.transport-detail .route-line {
    padding: 12px 0 12px 2px;
    margin-left: 4px;
    color: #AAA2BF;
    font-size: 19px;
    border-left: 1px dashed #D8D2E7;
    height: 24px;
}

.transport-detail .detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.transport-detail .info-card h3 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px;
    margin: 0 0 17px;
}

.transport-detail .info-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #F0EDF5;
    font-size: 12px;
}

.transport-detail .info-row:last-child {
    border-bottom: 0;
}

.transport-detail .info-row span {
    color: #89849A;
}

.transport-detail .info-row strong {
    text-align: right;
    color: #302B48;
    font-weight: 700;
}

.transport-detail .notes-card {
    grid-column: 1 / -1;
}

.transport-detail .notes-card p {
    font-size: 12px;
    line-height: 1.8;
    color: #777187;
    margin: 0;
}

.transport-detail .detail-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 5px;
}

.transport-detail .edit-button,
.transport-detail .delete-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 18px;
    border: 0;
    border-radius: 10px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
}

.transport-detail .edit-button {
    background: linear-gradient(135deg, #7657F6, #A35BEB);
    color: white;
}

.transport-detail .delete-button {
    background: #FFF0F2;
    color: #D94B6A;
}

@media(max-width:650px) {
    .transport-detail .detail-grid {
        grid-template-columns: 1fr;
    }

    .transport-detail .notes-card {
        grid-column: auto;
    }

    .transport-detail .detail-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .transport-detail .trip-hero {
        align-items: flex-start;
        flex-direction: column;
    }

    .transport-detail .detail-actions {
        flex-direction: column;
    }

    .transport-detail .edit-button,
    .transport-detail .delete-button {
        width: 100%;
        box-sizing: border-box;
    }
}
</style>

<div class="transport-detail">

    <div class="detail-heading">
        <div>
            <span class="eyebrow">SIPEKA / DETAIL OPERASIONAL</span>
            <h1>Detail Pengangkutan</h1>
            <p>
                Informasi lengkap perjalanan, muatan, armada,
                dan penugasan pengangkutan sampah.
            </p>
        </div>

        <a href="{{ route('admin.transport.index') }}" class="back-link">
            ← Kembali ke Daftar
        </a>
    </div>

    @if(session('success'))
        <div class="notice success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <section class="trip-hero">
        <div>
            <span class="trip-label">KODE PENGANGKUTAN</span>
            <h2>{{ $wasteTransport->transport_code }}</h2>
            <p>
                Tanggal:
                {{ $wasteTransport->transport_date?->format('d F Y') ?? '-' }}
            </p>
        </div>

        <span class="status-pill {{ $statusColors[$status] ?? 'waiting' }}">
            {{ $statusLabels[$status] ?? ucfirst($status) }}
        </span>
    </section>

    <section class="route-card">
        <h3 class="route-heading">Rute Perjalanan Pengangkutan</h3>

        <div class="route-point">
            <span class="point-dot origin"></span>
            <div>
                <small>LOKASI ASAL</small>
                <h3>{{ $wasteTransport->origin }}</h3>
            </div>
        </div>

        <div class="route-line"></div>

        <div class="route-point">
            <span class="point-dot destination"></span>
            <div>
                <small>LOKASI TUJUAN</small>
                <h3>{{ $wasteTransport->destination }}</h3>
            </div>
        </div>
    </section>

    <div class="detail-grid">

        <section class="info-card">
            <h3>♻ Informasi Muatan</h3>

            <div class="info-row">
                <span>Jenis Sampah</span>
                <strong>{{ ucfirst($wasteTransport->waste_type) }}</strong>
            </div>

            <div class="info-row">
                <span>Total Berat</span>
                <strong>
                    {{ number_format($wasteTransport->weight, 2, ',', '.') }} kg
                </strong>
            </div>

            <div class="info-row">
                <span>Tanggal Pengangkutan</span>
                <strong>
                    {{ $wasteTransport->transport_date?->format('d/m/Y') ?? '-' }}
                </strong>
            </div>
        </section>

        <section class="info-card">
            <h3>🚛 Informasi Armada dan Petugas</h3>

            <div class="info-row">
                <span>Nomor Kendaraan</span>
                <strong>{{ $wasteTransport->vehicle_number }}</strong>
            </div>

            <div class="info-row">
                <span>Nama Pengemudi</span>
                <strong>{{ $wasteTransport->driver_name }}</strong>
            </div>

            <div class="info-row">
                <span>Petugas Penanggung Jawab</span>
                <strong>
                    {{ $wasteTransport->officer?->name ?? 'Belum ditentukan' }}
                </strong>
            </div>
        </section>

        <section class="info-card notes-card">
            <h3>Catatan Pengangkutan</h3>
            <p>
                {{ $wasteTransport->description ?: 'Tidak ada catatan tambahan untuk pengangkutan ini.' }}
            </p>
        </section>

    </div>

    <div class="detail-actions">

        <a
            href="{{ route('admin.transport.edit', $wasteTransport->id) }}"
            class="edit-button"
        >
            ✎ Edit Jadwal Pengangkutan
        </a>

        <form
            action="{{ route('admin.transport.destroy', $wasteTransport->id) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus jadwal pengangkutan ini? Data yang dihapus tidak dapat dikembalikan.')"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="delete-button">
                Hapus Pengangkutan
            </button>
        </form>

    </div>

</div>

@endsection
