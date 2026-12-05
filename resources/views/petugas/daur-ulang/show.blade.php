@extends('layouts.app')

@section('title', 'Detail Daur Ulang')

@section('content')
<style>

    .recycle-detail-page {
        --neon-purple: #9b5cff;
        --neon-pink: #ff4ecd;
        --neon-cyan: #00e5ff;
        --neon-lime: #b8ff5c;
        --dark-bg: #100d26;
        --text-main: #21183c;

        position: relative;
        max-width: 1150px;
        margin: 0 auto;
        padding: 10px 0 35px;
        color: var(--text-main);
        isolation: isolate;
    }

    /* BACKGROUND AURORA */

    .recycle-detail-page::before {
        content: "";
        position: absolute;
        top: -60px;
        left: -70px;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(155,92,255,.17), transparent 70%);
        filter: blur(25px);
        animation: recycleAurora 8s ease-in-out infinite alternate;
        pointer-events: none;
        z-index: -1;
    }

    .recycle-detail-page::after {
        content: "";
        position: absolute;
        right: -50px;
        top: 250px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(0,229,255,.14), transparent 70%);
        filter: blur(30px);
        animation: recycleAurora 10s ease-in-out infinite alternate-reverse;
        pointer-events: none;
        z-index: -1;
    }

    @keyframes recycleAurora {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(35px, 25px) scale(1.2); }
    }

    /* HEADER */

    .recycle-detail-heading {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 30px;
        padding: 30px;
        border-radius: 25px;
        overflow: hidden;

        background: linear-gradient(
            125deg,
            #17102f,
            #35206b,
            #5427a5,
            #123c76
        );
        background-size: 300% 300%;
        animation: recycleGradient 9s ease infinite, recycleFadeUp .7s ease both;

        box-shadow:
            0 20px 50px rgba(73,35,145,.25),
            inset 0 1px 0 rgba(255,255,255,.2);
    }

    @keyframes recycleGradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .recycle-detail-heading::before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        right: -70px;
        top: -120px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.2);
        box-shadow:
            0 0 0 25px rgba(255,255,255,.035),
            0 0 0 50px rgba(255,255,255,.025);
        animation: recycleRotate 18s linear infinite;
        pointer-events: none;
    }

    .recycle-detail-heading::after {
        content: "♻";
        position: absolute;
        right: 40px;
        bottom: -35px;
        font-size: 130px;
        color: rgba(255,255,255,.07);
        transform: rotate(-15deg);
        pointer-events: none;
    }

    @keyframes recycleRotate {
        to { transform: rotate(360deg); }
    }

    .recycle-heading-content {
        position: relative;
        z-index: 2;
    }

    .recycle-heading-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px;
        margin-bottom: 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.2);
        color: #b5faff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        backdrop-filter: blur(10px);
    }

    .recycle-heading-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--neon-lime);
        box-shadow: 0 0 12px var(--neon-lime);
        animation: recyclePulse 1.8s infinite;
    }

    @keyframes recyclePulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: .5; transform: scale(.7); }
    }

    .recycle-detail-heading h1 {
        color: white;
        font-size: clamp(25px, 4vw, 36px);
        font-weight: 900;
        margin: 0 0 10px;
        letter-spacing: -.8px;
        text-shadow: 0 0 25px rgba(255,255,255,.15);
    }

    .recycle-detail-heading p {
        color: #d3c6ff;
        margin: 0;
        font-size: 13px;
        line-height: 1.7;
    }

    .recycle-back {
        position: relative;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 13px 20px;
        border-radius: 15px;
        color: white;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;

        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.25);
        backdrop-filter: blur(12px);

        transition: .3s ease;
    }

    .recycle-back:hover {
        color: #17102f;
        background: var(--neon-cyan);
        border-color: var(--neon-cyan);
        box-shadow: 0 0 25px rgba(0,229,255,.4);
        transform: translateY(-4px);
    }

    /* PANEL CARDS */

    .recycle-detail-panel {
        --card-glow: rgba(155,92,255,.25);
        --card-x: 50%;
        --card-y: 50%;

        position: relative;
        overflow: hidden;
        padding: 27px;
        margin-bottom: 25px;
        border-radius: 24px;

        background: rgba(255,255,255,.82);
        border: 1px solid rgba(255,255,255,.95);

        box-shadow:
            0 15px 40px rgba(34,20,80,.08),
            inset 0 1px 0 rgba(255,255,255,.9);

        backdrop-filter: blur(18px);
        transform-style: preserve-3d;
        transition:
            transform .25s ease,
            box-shadow .35s ease,
            border-color .35s ease;

        animation: recycleFadeUp .75s ease both;
    }

    .recycle-detail-panel:nth-of-type(2) {
        animation-delay: .12s;
    }

    .recycle-detail-panel:nth-of-type(3) {
        animation-delay: .24s;
    }

    .recycle-detail-panel:nth-of-type(4) {
        animation-delay: .36s;
    }

    @keyframes recycleFadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* CURSOR FOLLOWING LIGHT */

    .recycle-detail-panel::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0;
        background: radial-gradient(
            350px circle at var(--card-x) var(--card-y),
            var(--card-glow),
            transparent 70%
        );
        transition: opacity .35s ease;
        z-index: 0;
    }

    /* BORDER GLOW */

    .recycle-detail-panel::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        padding: 1px;
        background: linear-gradient(
            135deg,
            rgba(155,92,255,.6),
            rgba(0,229,255,.2),
            rgba(255,78,205,.4),
            rgba(184,255,92,.3)
        );
        background-size: 300% 300%;
        animation: recycleBorderFlow 7s linear infinite;

        -webkit-mask:
            linear-gradient(#fff 0 0) content-box,
            linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;

        pointer-events: none;
        opacity: .45;
    }

    @keyframes recycleBorderFlow {
        0% { background-position: 0% 50%; }
        100% { background-position: 300% 50%; }
    }

    .recycle-detail-panel:hover {
        border-color: rgba(155,92,255,.4);
        box-shadow:
            0 25px 55px rgba(75,42,150,.15),
            0 0 25px rgba(155,92,255,.1);
    }

    .recycle-detail-panel:hover::before {
        opacity: 1;
    }

    .recycle-panel-content {
        position: relative;
        z-index: 1;
    }

    /* PANEL TITLE */

    .recycle-panel-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .recycle-panel-icon {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 16px;
        font-size: 22px;
        color: white;

        background: linear-gradient(135deg, #8b5cf6, #d946ef);
        box-shadow: 0 8px 22px rgba(139,92,246,.3);

        animation: recycleIconFloat 4s ease-in-out infinite;
    }

    .recycle-panel-icon.cyan {
        background: linear-gradient(135deg, #06b6d4, #3b82f6);
        box-shadow: 0 8px 22px rgba(6,182,212,.3);
    }

    .recycle-panel-icon.pink {
        background: linear-gradient(135deg, #ec4899, #f97316);
        box-shadow: 0 8px 22px rgba(236,72,153,.3);
    }

    @keyframes recycleIconFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }

    .recycle-panel-heading h3 {
        font-size: 17px;
        font-weight: 900;
        margin: 0 0 5px;
        color: #21183c;
        letter-spacing: -.3px;
    }

    .recycle-panel-heading p {
        font-size: 11px;
        margin: 0;
        color: #88829e;
    }

    /* INFORMATION GRID */

    .recycle-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .recycle-detail-item {
        --item-glow: rgba(155,92,255,.1);

        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 20px;
        border-radius: 18px;

        background: linear-gradient(
            135deg,
            rgba(249,247,255,.95),
            rgba(242,247,255,.9)
        );

        border: 1px solid #ece7fa;
        transition: .3s ease;
    }

    .recycle-detail-item::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
            200px circle at var(--item-x, 50%) var(--item-y, 50%),
            var(--item-glow),
            transparent 75%
        );
        opacity: 0;
        pointer-events: none;
        transition: opacity .3s ease;
    }

    .recycle-detail-item:hover {
        transform: translateY(-5px) scale(1.015);
        border-color: rgba(155,92,255,.35);
        box-shadow: 0 12px 25px rgba(75,42,150,.1);
    }

    .recycle-detail-item:hover::before {
        opacity: 1;
    }

    .recycle-detail-item:nth-child(4n+1) {
        --item-glow: rgba(155,92,255,.18);
    }

    .recycle-detail-item:nth-child(4n+2) {
        --item-glow: rgba(0,229,255,.18);
    }

    .recycle-detail-item:nth-child(4n+3) {
        --item-glow: rgba(255,78,205,.15);
    }

    .recycle-detail-item:nth-child(4n+4) {
        --item-glow: rgba(184,255,92,.2);
    }

    .recycle-detail-item span.recycle-field-label {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 7px;
        color: #8b85a3;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 11px;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .recycle-detail-item span.recycle-field-label::before {
        content: "";
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #9b5cff;
        box-shadow: 0 0 8px rgba(155,92,255,.5);
    }

    .recycle-detail-item strong {
        position: relative;
        z-index: 1;
        display: block;
        font-size: 15px;
        font-weight: 850;
        color: #2d2152;
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

    /* STATUS */

    .recycle-detail-status {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        width: fit-content;

        padding: 8px 14px;
        border-radius: 30px;

        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #047857 !important;

        font-size: 11px !important;
        font-weight: 900 !important;
        letter-spacing: .5px;

        box-shadow: 0 0 15px rgba(16,185,129,.15);
    }

    .recycle-detail-status::before {
        content: "";
        width: 7px;
        height: 7px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 10px #10b981;
        animation: recyclePulse 2s infinite;
    }

    /* DESCRIPTION */

    .recycle-description {
        position: relative;
        padding: 23px;
        margin: 0;
        border-radius: 18px;

        background: linear-gradient(
            135deg,
            #f5edff,
            #eafaff,
            #fff0fa
        );
        background-size: 200% 200%;
        animation: recycleGradient 10s ease infinite;

        color: #57476e;
        font-size: 13px;
        line-height: 1.9;
        overflow-wrap: anywhere;

        border: 1px solid rgba(155,92,255,.12);
    }

    .recycle-description::before {
        content: "✦";
        display: block;
        color: #9b5cff;
        font-size: 20px;
        margin-bottom: 10px;
    }

    /* RESPONSIVE TABLET */

    @media (max-width: 900px) {
        .recycle-detail-page {
            padding: 8px 0 25px;
        }

        .recycle-detail-heading {
            padding: 25px;
            border-radius: 22px;
        }

        .recycle-detail-panel {
            padding: 23px;
        }

        .recycle-detail-item {
            padding: 17px;
        }
    }

    /* RESPONSIVE MOBILE */

    @media (max-width: 600px) {
        .recycle-detail-page {
            padding: 5px 0 25px;
        }

        .recycle-detail-heading {
            flex-direction: column;
            align-items: flex-start;
            padding: 23px 20px;
            gap: 20px;
            margin-bottom: 20px;
            border-radius: 21px;
        }

        .recycle-detail-heading h1 {
            font-size: 27px;
            line-height: 1.25;
        }

        .recycle-detail-heading p {
            font-size: 12px;
        }

        .recycle-back {
            width: 100%;
            box-sizing: border-box;
            padding: 13px 16px;
        }

        .recycle-detail-panel {
            padding: 20px 16px;
            margin-bottom: 19px;
            border-radius: 21px;
        }

        .recycle-panel-heading {
            gap: 12px;
            margin-bottom: 20px;
        }

        .recycle-panel-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            font-size: 20px;
        }

        .recycle-panel-heading h3 {
            font-size: 15px;
        }

        .recycle-panel-heading p {
            font-size: 10px;
            line-height: 1.5;
        }

        .recycle-detail-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .recycle-detail-item {
            padding: 17px;
            border-radius: 16px;
        }

        .recycle-detail-item strong {
            font-size: 14px;
        }

        .recycle-detail-item span.recycle-field-label {
            font-size: 10px;
            margin-bottom: 8px;
        }

        .recycle-description {
            padding: 19px;
            font-size: 12px;
        }

        .recycle-detail-heading::after {
            right: 10px;
            font-size: 100px;
        }
    }

    /* SMALL MOBILE */

    @media (max-width: 380px) {
        .recycle-detail-heading {
            padding: 20px 16px;
        }

        .recycle-detail-heading h1 {
            font-size: 24px;
        }

        .recycle-detail-panel {
            padding: 17px 13px;
        }

        .recycle-detail-item {
            padding: 15px;
        }
    }

    /* TOUCH DEVICE: NO MOUSE TILT, KEEP TOUCH EFFECT */

    @media (hover: none) {
        .recycle-detail-panel:active {
            transform: scale(.985);
            box-shadow:
                0 0 25px rgba(155,92,255,.2),
                0 10px 25px rgba(75,42,150,.1);
        }

        .recycle-detail-item:active {
            transform: scale(.98);
            border-color: rgba(155,92,255,.5);
        }

        .recycle-detail-panel::before {
            opacity: .45;
        }

        .recycle-detail-item::before {
            opacity: .3;
        }
    }

    /* ACCESSIBILITY */

    @media (prefers-reduced-motion: reduce) {
        .recycle-detail-page *,
        .recycle-detail-page *::before,
        .recycle-detail-page *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="recycle-detail-page">

    {{-- HERO HEADER --}}
    <div class="recycle-detail-heading">
        <div class="recycle-heading-content">
            <div class="recycle-heading-label">
                <span class="recycle-heading-dot"></span>
                SIPEKA • RECYCLE CENTER
            </div>

            <h1>Detail Daur Ulang ♻</h1>

            <p>
                Informasi lengkap proses, material, dan hasil daur ulang sampah.
                <br>
                Bersama kita ciptakan lingkungan yang lebih berkelanjutan.
            </p>
        </div>

        <a href="{{ route('petugas.daur-ulang.index') }}" class="recycle-back">
            <span>←</span> Kembali ke Data
        </a>
    </div>

    {{-- INFORMASI PROSES --}}
    <div class="recycle-detail-panel">
        <div class="recycle-panel-content">

            <div class="recycle-panel-heading">
                <div class="recycle-panel-icon">♻</div>
                <div>
                    <h3>Informasi Proses Daur Ulang</h3>
                    <p>Ringkasan aktivitas pengolahan material</p>
                </div>
            </div>

            <div class="recycle-detail-grid">

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Kode Daur Ulang</span>
                    <strong>{{ $wasteRecycling->recycling_code }}</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Tanggal Proses</span>
                    <strong>{{ $wasteRecycling->recycling_date?->format('d/m/Y') }}</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Material yang Diolah</span>
                    <strong>{{ $wasteRecycling->material_name }}</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Berat Bahan Masuk</span>
                    <strong>{{ number_format((float) $wasteRecycling->input_weight, 2, ',', '.') }} kg</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Nama Hasil</span>
                    <strong>{{ $wasteRecycling->output_name }}</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Berat Hasil</span>
                    <strong>{{ number_format((float) $wasteRecycling->output_weight, 2, ',', '.') }} kg</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Status Proses</span>
                    <strong>
                        <span class="recycle-detail-status">
                            {{ ucfirst($wasteRecycling->status) }}
                        </span>
                    </strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Petugas Pengolah</span>
                    <strong>{{ $wasteRecycling->officer->name ?? '-' }}</strong>
                </div>

            </div>
        </div>
    </div>

    {{-- SUMBER DATA PEMILAHAN --}}
    <div class="recycle-detail-panel">
        <div class="recycle-panel-content">

            <div class="recycle-panel-heading">
                <div class="recycle-panel-icon cyan">📦</div>
                <div>
                    <h3>Sumber Data Pemilahan</h3>
                    <p>Informasi material sebelum memasuki proses daur ulang</p>
                </div>
            </div>

            <div class="recycle-detail-grid">

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Kode Pemilahan</span>
                    <strong>{{ $wasteRecycling->wasteSorting->sorting_code ?? '-' }}</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Tanggal Pemilahan</span>
                    <strong>{{ $wasteRecycling->wasteSorting?->sorting_date?->format('d/m/Y') ?? '-' }}</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Jenis Sampah</span>
                    <strong>{{ ucfirst($wasteRecycling->wasteSorting->waste_type ?? '-') }}</strong>
                </div>

                <div class="recycle-detail-item">
                    <span class="recycle-field-label">Berat Hasil Pemilahan</span>
                    <strong>{{ $wasteRecycling->wasteSorting->weight ?? '-' }} kg</strong>
                </div>

            </div>
        </div>
    </div>

    {{-- KETERANGAN --}}
    <div class="recycle-detail-panel">
        <div class="recycle-panel-content">

            <div class="recycle-panel-heading">
                <div class="recycle-panel-icon pink">✨</div>
                <div>
                    <h3>Keterangan Proses</h3>
                    <p>Catatan tambahan aktivitas daur ulang</p>
                </div>
            </div>

            <p class="recycle-description">
                {{ $wasteRecycling->description ?: 'Tidak ada keterangan tambahan.' }}
            </p>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const panels = document.querySelectorAll('.recycle-detail-panel');
    const items = document.querySelectorAll('.recycle-detail-item');

    // Cursor-following glow + subtle 3D tilt on desktop
    panels.forEach(panel => {
        panel.addEventListener('pointermove', function (e) {
            // Ignore touch pointer movement for tilt
            if (e.pointerType !== 'mouse') return;

            const rect = panel.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const percentX = (x / rect.width) * 100;
            const percentY = (y / rect.height) * 100;

            panel.style.setProperty('--card-x', percentX + '%');
            panel.style.setProperty('--card-y', percentY + '%');

            const rotateY = ((percentX - 50) / 50) * 1.8;
            const rotateX = ((50 - percentY) / 50) * 1.8;

            panel.style.transform =
                'perspective(1000px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) translateY(-3px)';
        });

        panel.addEventListener('pointerleave', function () {
            panel.style.transform = '';
            panel.style.setProperty('--card-x', '50%');
            panel.style.setProperty('--card-y', '50%');
        });
    });

    // Individual detail cards get their own light trail
    items.forEach(item => {
        item.addEventListener('pointermove', function (e) {
            if (e.pointerType !== 'mouse') return;

            const rect = item.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;

            item.style.setProperty('--item-x', x + '%');
            item.style.setProperty('--item-y', y + '%');
        });
    });
});
</script>
@endsection
```