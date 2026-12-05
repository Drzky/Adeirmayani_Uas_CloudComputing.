
@extends('layouts.app')

@section('title', 'Detail Daur Ulang')
@section('page-title', 'Detail Daur Ulang')

@section('content')
<style>
/* =========================================================
   SIPEKA - CUTE GALAXY DREAMLAND
   Detail Daur Ulang | CSS ringan & responsive
========================================================= */

.recycle-galaxy {
    --blue: #65AEF5;
    --baby-blue: #B9DCFF;
    --pink: #F7BDE0;
    --lilac: #CDBEFF;
    --peach: #FFD5C2;
    --ink: #50456F;
    --muted: #948BAA;
    --white: #FFFFFF;

    max-width: 1100px;
    margin: 0 auto;
    padding: 8px 4px 30px;
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    position: relative;
    isolation: isolate;
}

/* Background glow */
.recycle-galaxy::before,
.recycle-galaxy::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    filter: blur(55px);
    pointer-events: none;
    opacity: .45;
}

.recycle-galaxy::before {
    width: 260px;
    height: 260px;
    background: #D7E9FF;
    top: 30px;
    right: -60px;
}

.recycle-galaxy::after {
    width: 230px;
    height: 230px;
    background: #FADCF1;
    bottom: 60px;
    left: -60px;
}

/* Hero */
.recycle-galaxy-hero {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 30px 32px;
    margin-bottom: 22px;
    background:
        radial-gradient(circle at 90% 15%, rgba(255,255,255,.85), transparent 23%),
        linear-gradient(125deg, #D9EDFF 0%, #E9E0FF 45%, #FFE1F1 100%);
    border: 1px solid rgba(255,255,255,.9);
    box-shadow:
        0 15px 40px rgba(165,151,218,.15),
        inset 0 1px 0 rgba(255,255,255,.9);
    animation: galaxyEnter .65s ease both;
}

.recycle-galaxy-hero::before {
    content: "✦  ✧       ✦       ✧   ✦";
    position: absolute;
    top: 18px;
    right: 25px;
    color: rgba(255,255,255,.95);
    font-size: 20px;
    letter-spacing: 10px;
    animation: galaxyTwinkle 4s ease-in-out infinite;
}

.recycle-galaxy-hero::after {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    right: 35px;
    bottom: -70px;
    background: linear-gradient(135deg, #B9DCFF, #D7C5FF, #FFCBE8);
    box-shadow:
        inset -12px -15px 30px rgba(255,255,255,.3),
        0 0 35px rgba(255,255,255,.6);
    opacity: .7;
    animation: galaxyFloat 7s ease-in-out infinite;
}

.recycle-hero-content {
    position: relative;
    z-index: 2;
}

.recycle-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,.65);
    border: 1px solid rgba(255,255,255,.9);
    color: #8271BA;
    border-radius: 30px;
    padding: 7px 13px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
    margin-bottom: 14px;
    box-shadow: 0 5px 15px rgba(153,130,203,.08);
}

.recycle-hero-label span {
    color: #B89DFF;
    font-size: 15px;
}

.recycle-galaxy-hero h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(24px, 4vw, 34px);
    line-height: 1.2;
    font-weight: 800;
    margin: 0 0 10px;
    color: #65558C;
    letter-spacing: -.8px;
}

.recycle-galaxy-hero p {
    font-size: 12px;
    color: #877AAB;
    margin: 0;
    max-width: 450px;
    line-height: 1.8;
}

.recycle-hero-code {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 19px;
    padding: 9px 15px;
    background: rgba(255,255,255,.72);
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 12px;
    color: #7765AC;
    font-size: 11px;
    font-weight: 700;
}

/* Status */
.recycle-status-pill {
    position: absolute;
    z-index: 3;
    right: 25px;
    top: 25px;
    padding: 10px 15px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    background: rgba(255,255,255,.8);
    border: 1px solid rgba(255,255,255,.95);
    box-shadow: 0 5px 18px rgba(145,126,190,.12);
}

.recycle-status-pill.status-selesai {
    color: #459B88;
    background: #E5FFF5;
}

.recycle-status-pill.status-diproses {
    color: #9874CE;
    background: #F0E7FF;
}

.recycle-status-pill.status-menunggu {
    color: #D49A63;
    background: #FFF3E4;
}

/* Main card */
.recycle-detail-shell {
    position: relative;
    background: rgba(255,255,255,.83);
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 26px;
    padding: 27px;
    box-shadow:
        0 18px 45px rgba(156,145,207,.12),
        inset 0 1px 0 rgba(255,255,255,.95);
    backdrop-filter: blur(12px);
    animation: galaxyEnter .8s ease both;
}

.recycle-detail-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    padding-bottom: 22px;
    margin-bottom: 23px;
    border-bottom: 1px solid #F0EAF9;
}

.recycle-detail-heading h3 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 19px;
    font-weight: 800;
    color: #6B5B96;
    margin: 0 0 6px;
}

.recycle-detail-heading p {
    color: #A29AB7;
    font-size: 11px;
    margin: 0;
}

.recycle-heading-decoration {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: linear-gradient(135deg, #D7EBFF, #E9DFFF, #FFE1F0);
    color: #9984CB;
    font-size: 22px;
    box-shadow: 0 6px 15px rgba(184,162,222,.15);
}

/* Detail grid */
.recycle-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.recycle-detail-item {
    position: relative;
    min-width: 0;
    padding: 18px 19px;
    border: 1px solid #F0EBF9;
    border-radius: 18px;
    background: linear-gradient(145deg, #FFFFFF, #FBF9FF);
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        border-color .22s ease;
}

.recycle-detail-item:hover {
    transform: translateY(-3px);
    border-color: #DDD1FF;
    box-shadow: 0 10px 24px rgba(168,151,217,.12);
}

.recycle-detail-item:nth-child(4n+1) {
    background: linear-gradient(145deg, #FFFFFF, #F1F8FF);
}

.recycle-detail-item:nth-child(4n+2) {
    background: linear-gradient(145deg, #FFFFFF, #FFF5FB);
}

.recycle-detail-item:nth-child(4n+3) {
    background: linear-gradient(145deg, #FFFFFF, #F7F3FF);
}

.recycle-detail-item:nth-child(4n) {
    background: linear-gradient(145deg, #FFFFFF, #FFF8F0);
}

.recycle-detail-item small {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #A19AB7;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .35px;
    margin-bottom: 10px;
}

.recycle-detail-item small::before {
    content: "";
    width: 6px;
    height: 6px;
    flex-shrink: 0;
    border-radius: 50%;
    background: linear-gradient(135deg, #A8D9FF, #CDBEFF);
    box-shadow: 0 0 8px rgba(183,176,255,.4);
}

.recycle-detail-item strong {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #5B507C;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.recycle-detail-item.full-width {
    grid-column: 1 / -1;
    background: linear-gradient(120deg, #F1F8FF, #F9F1FF, #FFF4F9);
    border-color: #E8DFFA;
}

.recycle-detail-item.full-width strong {
    font-weight: 500;
    line-height: 1.9;
}

/* Actions */
.recycle-detail-actions {
    display: flex;
    gap: 11px;
    flex-wrap: wrap;
    align-items: center;
    padding-top: 25px;
    margin-top: 24px;
    border-top: 1px solid #F0EAF9;
}

.recycle-detail-actions form {
    margin: 0;
}

.recycle-detail-actions a,
.recycle-detail-actions button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    min-height: 43px;
    padding: 12px 20px;
    border: 0;
    border-radius: 13px;
    text-decoration: none;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition:
        transform .2s ease,
        box-shadow .2s ease,
        filter .2s ease;
}

.recycle-detail-actions a:hover,
.recycle-detail-actions button:hover {
    transform: translateY(-3px);
    filter: brightness(1.03);
}

.recycle-detail-actions a:active,
.recycle-detail-actions button:active {
    transform: translateY(0);
}

.recycle-btn-back {
    color: #82769F;
    background: linear-gradient(135deg, #F5F1FF, #FFFFFF);
    border: 1px solid #E8E0F7 !important;
}

.recycle-btn-edit {
    color: #FFFFFF;
    background: linear-gradient(120deg, #79BDFB, #A4A5FF, #D4A9F8);
    box-shadow: 0 8px 18px rgba(161,151,236,.23);
}

.recycle-btn-delete {
    color: #C65C85;
    background: linear-gradient(120deg, #FFE4EF, #FFF0F5);
    border: 1px solid #FFD8E8 !important;
}

.recycle-detail-footer {
    text-align: center;
    margin-top: 20px;
    color: #B1A6C9;
    font-size: 10px;
    letter-spacing: .5px;
}

.recycle-detail-footer span {
    color: #C5A8FF;
}

/* Lightweight CSS animations */
@keyframes galaxyEnter {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes galaxyFloat {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(-9px) rotate(5deg);
    }
}

@keyframes galaxyTwinkle {
    0%, 100% {
        opacity: .55;
    }
    50% {
        opacity: 1;
    }
}

/* Responsive */
@media(max-width: 700px) {
    .recycle-galaxy-hero {
        padding: 27px 23px;
    }

    .recycle-galaxy-hero::after {
        right: -30px;
        width: 120px;
        height: 120px;
    }

    .recycle-status-pill {
        position: relative;
        top: auto;
        right: auto;
        display: inline-flex;
        margin-top: 15px;
    }

    .recycle-detail-shell {
        padding: 21px;
    }

    .recycle-detail-grid {
        gap: 12px;
    }

    .recycle-detail-item {
        padding: 16px;
    }
}

@media(max-width: 520px) {
    .recycle-galaxy {
        padding: 0 0 20px;
    }

    .recycle-galaxy-hero {
        padding: 23px 19px;
        border-radius: 22px;
    }

    .recycle-galaxy-hero h2 {
        font-size: 25px;
        max-width: 230px;
    }

    .recycle-galaxy-hero p {
        font-size: 11px;
    }

    .recycle-galaxy-hero::before {
        right: 10px;
        font-size: 14px;
        letter-spacing: 5px;
    }

    .recycle-detail-shell {
        padding: 17px;
        border-radius: 22px;
    }

    .recycle-detail-grid {
        grid-template-columns: 1fr;
    }

    .recycle-detail-item.full-width {
        grid-column: auto;
    }

    .recycle-detail-heading h3 {
        font-size: 17px;
    }

    .recycle-detail-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .recycle-detail-actions a,
    .recycle-detail-actions button {
        width: 100%;
        padding: 12px 10px;
        box-sizing: border-box;
    }

    .recycle-detail-actions form {
        width: 100%;
    }

    .recycle-detail-actions form button {
        grid-column: 1 / -1;
    }
}

/* Accessibility */
@media(prefers-reduced-motion: reduce) {
    .recycle-galaxy-hero,
    .recycle-detail-shell,
    .recycle-galaxy-hero::after,
    .recycle-galaxy-hero::before {
        animation: none !important;
    }

    .recycle-detail-item,
    .recycle-detail-actions a,
    .recycle-detail-actions button {
        transition: none !important;
    }
}
</style>

<div class="recycle-galaxy">

    {{-- HERO GALAXY --}}
    <section class="recycle-galaxy-hero">
        <div class="recycle-hero-content">
            <div class="recycle-hero-label">
                <span>✦</span>
                SIPEKA GALAXY · RECYCLE SPACE
            </div>

            <h2>Detail Aktivitas<br>Daur Ulang</h2>

            <p>
                Jelajahi informasi pengolahan sampah dan hasil daur ulang
                dalam satu ruang yang lebih teratur.
            </p>

            <div class="recycle-hero-code">
                ✧ {{ $wasteRecycling->recycling_code }}
            </div>

            <div class="recycle-status-pill status-{{ strtolower($wasteRecycling->status) }}">
                ✦ {{ ucfirst($wasteRecycling->status) }}
            </div>
        </div>
    </section>

    {{-- DETAIL CARD --}}
    <section class="recycle-detail-shell">

        <div class="recycle-detail-heading">
            <div>
                <h3>Informasi Pengolahan</h3>
                <p>Ringkasan data aktivitas daur ulang</p>
            </div>

            <div class="recycle-heading-decoration">
                ✧
            </div>
        </div>

        <div class="recycle-detail-grid">

            <div class="recycle-detail-item">
                <small>Kode Daur Ulang</small>
                <strong>{{ $wasteRecycling->recycling_code }}</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Tanggal Pengolahan</small>
                <strong>{{ $wasteRecycling->recycling_date?->format('d F Y') ?? '-' }}</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Kode Pemilahan Asal</small>
                <strong>{{ $wasteRecycling->wasteSorting?->sorting_code ?? '-' }}</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Jenis Sampah Asal</small>
                <strong>{{ ucfirst($wasteRecycling->wasteSorting?->waste_type ?? '-') }}</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Bahan yang Diolah</small>
                <strong>{{ $wasteRecycling->material_name }}</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Berat Bahan Masuk</small>
                <strong>{{ number_format((float)$wasteRecycling->input_weight,2,',','.') }} kg</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Hasil Pengolahan</small>
                <strong>{{ $wasteRecycling->output_name }}</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Berat Hasil</small>
                <strong>{{ number_format((float)$wasteRecycling->output_weight,2,',','.') }} kg</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Petugas</small>
                <strong>{{ $wasteRecycling->officer?->name ?? 'Belum ditentukan' }}</strong>
            </div>

            <div class="recycle-detail-item">
                <small>Status Pengolahan</small>
                <strong>{{ ucfirst($wasteRecycling->status) }}</strong>
            </div>

            <div class="recycle-detail-item full-width">
                <small>Keterangan Aktivitas</small>
                <strong>{{ $wasteRecycling->description ?: 'Tidak ada keterangan.' }}</strong>
            </div>

        </div>

        {{-- ACTION BUTTONS --}}
        <div class="recycle-detail-actions">

            <a href="{{ route('admin.daur-ulang.index') }}"
               class="recycle-btn-back">
                ✧ Kembali
            </a>

            <a href="{{ route('admin.daur-ulang.edit',$wasteRecycling->id) }}"
               class="recycle-btn-edit">
                ✦ Edit Data
            </a>

            <form method="POST"
                  action="{{ route('admin.daur-ulang.destroy',$wasteRecycling->id) }}"
                  onsubmit="return confirm('Hapus data daur ulang ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="recycle-btn-delete">
                    ✧ Hapus Data
                </button>
            </form>

        </div>

        <div class="recycle-detail-footer">
            Made with <span>✦</span> SIPEKA Galaxy Dreamland
        </div>

    </section>
</div>
@endsection
