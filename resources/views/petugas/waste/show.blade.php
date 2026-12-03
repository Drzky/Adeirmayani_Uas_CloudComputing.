
@extends('layouts.app')

@section('title', 'Detail Catatan Sampah')
@section('page-title', 'Detail Catatan Sampah')

@section('content')

<style>
    .petugas-detail {
        max-width: 1050px;
        margin: 0 auto;
        color: #19152F;
    }

    .pd-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .pd-heading small {
        color: #7657F6;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .pd-heading h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 25px;
        margin: 7px 0;
    }

    .pd-heading p {
        color: #9691AA;
        font-size: 12px;
        margin: 0;
    }

    .pd-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border: 1px solid #EAE6F4;
        border-radius: 10px;
        color: #777087;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        background: white;
        transition: .2s;
    }

    .pd-back:hover {
        background: #F5F3FC;
        color: #7657F6;
    }

    .pd-overview {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 220px;
        gap: 18px;
        margin-bottom: 19px;
    }

    .pd-main-card {
        background: linear-gradient(120deg, #19152F, #393064);
        border-radius: 20px;
        padding: 26px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .pd-main-card::after {
        content: '';
        position: absolute;
        width: 170px;
        height: 170px;
        border: 1px solid rgba(185,165,255,.2);
        border-radius: 50%;
        right: -35px;
        top: -85px;
        box-shadow: 0 0 0 25px rgba(185,165,255,.04),
                    0 0 0 50px rgba(185,165,255,.03);
    }

    .pd-main-label {
        color: #B9A5FF;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .pd-code {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 25px;
        font-weight: 700;
        margin: 12px 0 8px;
        position: relative;
        z-index: 1;
        overflow-wrap: anywhere;
    }

    .pd-date {
        color: #D0CBE4;
        font-size: 11px;
    }

    .pd-status-card {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 20px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .pd-status-card span:first-child {
        font-size: 10px;
        color: #9691AA;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .pd-status {
        display: inline-flex;
        width: fit-content;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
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

    .pd-content-card {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 19px;
        padding: 25px;
        margin-bottom: 18px;
        box-shadow: 0 8px 25px rgba(48,34,91,.035);
    }

    .pd-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 20px;
    }

    .pd-section-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F0ECFF;
        color: #7657F6;
        font-size: 17px;
    }

    .pd-section-heading h2 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 15px;
        margin: 0 0 4px;
    }

    .pd-section-heading p {
        color: #9691AA;
        font-size: 10px;
        margin: 0;
    }

    .pd-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 25px;
    }

    .pd-item {
        padding: 15px 0;
        border-bottom: 1px solid #F0EDF6;
        min-width: 0;
    }

    .pd-item.full {
        grid-column: 1 / -1;
    }

    .pd-item label {
        display: block;
        color: #9691AA;
        font-size: 10px;
        margin-bottom: 8px;
    }

    .pd-item strong {
        display: block;
        color: #37304E;
        font-size: 12px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .pd-type {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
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

    .pd-weight {
        color: #7657F6 !important;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 18px !important;
    }

    .pd-description {
        background: #FAF9FD;
        border: 1px solid #F0EDF6;
        border-radius: 12px;
        padding: 15px;
        color: #514B68;
        font-size: 11px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .pd-timeline {
        position: relative;
        padding-left: 18px;
        border-left: 2px solid #EAE6F4;
        margin-left: 7px;
    }

    .pd-timeline-item {
        position: relative;
        padding: 0 0 19px 12px;
    }

    .pd-timeline-item:last-child {
        padding-bottom: 0;
    }

    .pd-timeline-item::before {
        content: '';
        position: absolute;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #36DCC0;
        border: 3px solid #E9FBF7;
        left: -24px;
        top: 2px;
    }

    .pd-timeline-item strong {
        display: block;
        color: #39334F;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .pd-timeline-item span {
        color: #9691AA;
        font-size: 10px;
    }

    .pd-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .pd-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .pd-btn:hover {
        transform: translateY(-2px);
    }

    .pd-btn-edit {
        background: linear-gradient(135deg, #7657F6, #A35BEB);
        color: white;
        box-shadow: 0 5px 15px rgba(118,87,246,.2);
    }

    .pd-btn-back {
        background: white;
        border: 1px solid #EAE6F4;
        color: #777087;
    }

    @media(max-width: 700px) {
        .pd-overview {
            grid-template-columns: 1fr;
        }

        .pd-grid {
            grid-template-columns: 1fr;
        }

        .pd-item.full {
            grid-column: auto;
        }

        .pd-content-card {
            padding: 19px;
        }
    }

    @media(max-width: 500px) {
        .pd-actions {
            flex-direction: column-reverse;
        }

        .pd-btn {
            width: 100%;
        }
    }
</style>

<div class="petugas-detail">

    <div class="pd-top">
        <div class="pd-heading">
            <small>SIPEKA / Riwayat Pencatatan</small>
            <h1>Detail Catatan Sampah</h1>
            <p>Periksa informasi lengkap sampah yang telah kamu catat.</p>
        </div>

        <a href="{{ route('petugas.waste.index') }}" class="pd-back">
            ← Kembali ke daftar
        </a>
    </div>

    <div class="pd-overview">

        <div class="pd-main-card">
            <div class="pd-main-label">IDENTITAS PENCATATAN</div>

            <div class="pd-code">
                {{ $wasteRecord->waste_code }}
            </div>

            <div class="pd-date">
                Dicatat pada
                {{ $wasteRecord->created_at?->format('d F Y, H:i') ?? '-' }}
            </div>
        </div>

        <div class="pd-status-card">
            <span>STATUS PENANGANAN</span>

            <div>
                <span class="pd-status status-{{ $wasteRecord->status }}">
                    {{ ucfirst($wasteRecord->status) }}
                </span>
            </div>
        </div>

    </div>

    <div class="pd-content-card">

        <div class="pd-section-heading">
            <div class="pd-section-icon">♻</div>
            <div>
                <h2>Informasi Sampah</h2>
                <p>Data utama hasil penerimaan dan pemeriksaan sampah.</p>
            </div>
        </div>

        <div class="pd-grid">

            <div class="pd-item">
                <label>Tanggal Masuk</label>
                <strong>
                    {{ $wasteRecord->received_date?->format('d F Y') ?? '-' }}
                </strong>
            </div>

            <div class="pd-item">
                <label>Nama Sampah</label>
                <strong>{{ $wasteRecord->waste_name }}</strong>
            </div>

            <div class="pd-item">
                <label>Kategori Sampah</label>
                <strong>
                    <span class="pd-type type-{{ $wasteRecord->waste_type }}">
                        {{ ucfirst($wasteRecord->waste_type) }}
                    </span>
                </strong>
            </div>

            <div class="pd-item">
                <label>Asal atau Sumber Sampah</label>
                <strong>{{ $wasteRecord->source }}</strong>
            </div>

            <div class="pd-item">
                <label>Berat Sampah</label>
                <strong class="pd-weight">
                    {{ number_format((float) $wasteRecord->weight, 2, ',', '.') }}
                    {{ $wasteRecord->unit }}
                </strong>
            </div>

            <div class="pd-item">
                <label>Lokasi Penyimpanan</label>
                <strong>{{ $wasteRecord->storage_location ?: '-' }}</strong>
            </div>

        </div>

    </div>

    <div class="pd-content-card">

        <div class="pd-section-heading">
            <div class="pd-section-icon">▤</div>
            <div>
                <h2>Riwayat Pencatatan</h2>
                <p>Informasi petugas dan waktu perubahan data.</p>
            </div>
        </div>

        <div class="pd-grid">

            <div class="pd-item">
                <label>Dicatat Oleh</label>
                <strong>
                    {{ $wasteRecord->recorder?->name ?? 'Tidak diketahui' }}
                </strong>
            </div>

            <div class="pd-item">
                <label>Terakhir Diperbarui</label>
                <strong>
                    {{ $wasteRecord->updated_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

        </div>

        <div class="pd-timeline" style="margin-top: 20px;">
            <div class="pd-timeline-item">
                <strong>Data dibuat</strong>
                <span>
                    {{ $wasteRecord->created_at?->format('d F Y, H:i') ?? '-' }}
                </span>
            </div>

            <div class="pd-timeline-item">
                <strong>Pembaruan terakhir</strong>
                <span>
                    {{ $wasteRecord->updated_at?->format('d F Y, H:i') ?? '-' }}
                </span>
            </div>
        </div>

    </div>

    <div class="pd-content-card">

        <div class="pd-section-heading">
            <div class="pd-section-icon">✎</div>
            <div>
                <h2>Keterangan Tambahan</h2>
                <p>Catatan kondisi atau informasi pendukung.</p>
            </div>
        </div>

        <div class="pd-description">
            {{ $wasteRecord->description ?: 'Tidak ada keterangan tambahan.' }}
        </div>

    </div>

    <div class="pd-actions">

        <a href="{{ route('petugas.waste.index') }}" class="pd-btn pd-btn-back">
            ← Kembali ke Daftar
        </a>

        <a
            href="{{ route('petugas.waste.edit', $wasteRecord->id) }}"
            class="pd-btn pd-btn-edit"
        >
            ✎ Edit Catatan
        </a>

    </div>

</div>

@endsection
