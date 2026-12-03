
@extends('layouts.app')

@section('title', 'Detail Data Sampah')
@section('page-title', 'Detail Data Sampah')

@section('content')

<style>
    .detail-page {
        max-width: 950px;
        margin: 0 auto;
    }

    .detail-heading {
        margin-bottom: 22px;
    }

    .detail-heading h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 25px;
        color: #19152F;
        margin-bottom: 7px;
    }

    .detail-heading p {
        color: #9691AA;
        font-size: 12px;
    }

    .detail-card {
        background: white;
        border: 1px solid #EAE6F4;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 8px 30px rgba(48,34,91,.045);
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        flex-wrap: wrap;
        padding-bottom: 22px;
        border-bottom: 1px solid #F0EDF6;
        margin-bottom: 20px;
    }

    .detail-code-label {
        color: #9691AA;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .detail-code {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 22px;
        color: #7657F6;
        font-weight: 700;
    }

    .detail-header p {
        color: #9691AA;
        font-size: 11px;
        margin-top: 6px;
    }

    .detail-status {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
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

    .detail-section-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 15px;
        color: #28243F;
        margin: 22px 0 12px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 24px;
    }

    .detail-item {
        padding: 16px 0;
        border-bottom: 1px solid #F0EDF6;
        min-width: 0;
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-item span {
        display: block;
        font-size: 10px;
        color: #9691AA;
        margin-bottom: 8px;
    }

    .detail-item strong {
        display: block;
        font-size: 13px;
        color: #37304E;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .detail-type {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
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

    .detail-description {
        padding: 15px;
        border-radius: 11px;
        background: #FAF9FD;
        color: #514B68;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 27px;
        padding-top: 20px;
        border-top: 1px solid #F0EDF6;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 18px;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-back {
        color: #777087;
        background: white;
        border: 1px solid #EAE6F4;
    }

    .btn-edit {
        color: white;
        background: linear-gradient(135deg, #7657F6, #A35BEB);
        border: none;
        box-shadow: 0 5px 15px rgba(118,87,246,.2);
    }

    .detail-btn:hover {
        transform: translateY(-2px);
    }

    @media(max-width: 600px) {
        .detail-card {
            padding: 19px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }

        .detail-actions {
            flex-direction: column-reverse;
        }

        .detail-btn {
            width: 100%;
        }
    }
</style>

<div class="detail-page">

    <div class="detail-heading">
        <h1>Detail Data Sampah</h1>
        <p>Informasi lengkap catatan sampah yang tersimpan dalam sistem SIPEKA.</p>
    </div>

    <div class="detail-card">

        <div class="detail-header">

            <div>
                <div class="detail-code-label">KODE DATA SAMPAH</div>

                <div class="detail-code">
                    {{ $wasteRecord->waste_code }}
                </div>

                <p>Data tercatat pada {{ $wasteRecord->created_at?->format('d/m/Y H:i') ?? '-' }}</p>
            </div>

            <span class="detail-status status-{{ $wasteRecord->status }}">
                {{ ucfirst($wasteRecord->status) }}
            </span>

        </div>

        <h2 class="detail-section-title">Informasi Sampah</h2>

        <div class="detail-grid">

            <div class="detail-item">
                <span>Tanggal Masuk</span>
                <strong>
                    {{ $wasteRecord->received_date?->format('d/m/Y') ?? '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Nama Sampah</span>
                <strong>{{ $wasteRecord->waste_name }}</strong>
            </div>

            <div class="detail-item">
                <span>Jenis Sampah</span>
                <strong>
                    <span class="detail-type type-{{ $wasteRecord->waste_type }}">
                        {{ ucfirst($wasteRecord->waste_type) }}
                    </span>
                </strong>
            </div>

            <div class="detail-item">
                <span>Sumber Sampah</span>
                <strong>{{ $wasteRecord->source }}</strong>
            </div>

            <div class="detail-item">
                <span>Berat Sampah</span>
                <strong>
                    {{ number_format((float) $wasteRecord->weight, 2, ',', '.') }}
                    {{ $wasteRecord->unit }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Lokasi Penyimpanan</span>
                <strong>{{ $wasteRecord->storage_location ?: '-' }}</strong>
            </div>

        </div>

        <h2 class="detail-section-title">Informasi Pencatatan</h2>

        <div class="detail-grid">

            <div class="detail-item">
                <span>Dicatat Oleh</span>
                <strong>{{ $wasteRecord->recorder?->name ?? 'Tidak diketahui' }}</strong>
            </div>

            <div class="detail-item">
                <span>Terakhir Diperbarui</span>
                <strong>
                    {{ $wasteRecord->updated_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

            <div class="detail-item full">
                <span>Keterangan Tambahan</span>

                <div class="detail-description">
                    {{ $wasteRecord->description ?: 'Tidak ada keterangan tambahan.' }}
                </div>
            </div>

        </div>

        <div class="detail-actions">

            <a href="{{ route('admin.waste.index') }}" class="detail-btn btn-back">
                ← Kembali ke Data Sampah
            </a>

            <a
                href="{{ route('admin.waste.edit', $wasteRecord->id) }}"
                class="detail-btn btn-edit"
            >
                ✎ Ubah Data
            </a>

        </div>

    </div>

</div>

@endsection
