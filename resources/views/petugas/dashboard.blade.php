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
/* =========================================================
   SIPEKA PETUGAS — EXTRA WOW 3D CUTE MOTION
   CSS only: query, route, markup, and Laravel logic preserved.
========================================================= */
.petugas-dashboard{
    --ink:#343052;--muted:#8985A4;--purple:#8067F5;--mint:#43D9BB;
    --pink:#FF83B8;--blue:#69B9FF;--yellow:#FFC96E;
    color:var(--ink);font-family:'DM Sans',sans-serif;position:relative;
    isolation:isolate;padding:8px 3px 30px;perspective:1400px;
    background:
      radial-gradient(ellipse at 4% 8%,rgba(255,188,220,.25),transparent 28%),
      radial-gradient(ellipse at 95% 20%,rgba(145,201,255,.25),transparent 30%),
      radial-gradient(ellipse at 50% 95%,rgba(170,151,255,.20),transparent 34%);
}
.petugas-dashboard:before,.petugas-dashboard:after{
    content:"";position:absolute;z-index:-1;pointer-events:none;border-radius:50%;
    filter:blur(.3px);mix-blend-mode:multiply;
}
.petugas-dashboard:before{
    width:150px;height:150px;top:3%;right:3%;
    background:radial-gradient(circle at 28% 25%,#fff 0 4%,#FFD5EB 8%,#FF9DCE 42%,#D977B8 75%);
    opacity:.42;animation:pd-orbit 8s ease-in-out infinite,pd-spin 18s linear infinite;
}
.petugas-dashboard:after{
    width:105px;height:105px;left:1%;bottom:10%;
    background:radial-gradient(circle at 30% 25%,#fff 0 5%,#C7F8EC 8%,#70E4CE 45%,#6BB8E9 75%);
    opacity:.38;animation:pd-orbit 6s ease-in-out infinite reverse,pd-spin 22s linear infinite reverse;
}
.petugas-dashboard .pd-muted{color:var(--muted)}
.petugas-dashboard .pd-title,.petugas-dashboard .pd-section-title{font-family:'Space Grotesk',sans-serif;font-weight:800}
.petugas-dashboard .pd-section-title{font-size:15px;color:#393452;letter-spacing:-.25px}

/* Banner: bob, pulse, shine, rotating halo */
.petugas-dashboard .pd-welcome{
    background:linear-gradient(125deg,#6751D8 0%,#8871F7 38%,#6DCFE0 72%,#FF91C4 115%);
    background-size:220% 220%;border:1px solid rgba(255,255,255,.65);border-radius:30px;
    padding:32px;color:#fff;position:relative;overflow:hidden;margin-bottom:27px;isolation:isolate;
    box-shadow:0 12px 0 rgba(107,86,205,.13),0 27px 50px rgba(104,83,208,.24),inset 0 2px 0 rgba(255,255,255,.45);
    transform-style:preserve-3d;animation:pd-banner-bounce 4.2s ease-in-out infinite,pd-gradient 9s ease infinite;
}
.petugas-dashboard .pd-welcome:before{
    content:"";position:absolute;width:270px;height:270px;border-radius:50%;right:-55px;top:-125px;
    border:25px solid rgba(255,255,255,.2);box-shadow:0 0 0 18px rgba(255,255,255,.07),0 0 0 42px rgba(255,255,255,.045);
    animation:pd-ring 12s linear infinite,pd-halo 4s ease-in-out infinite;
}
.petugas-dashboard .pd-welcome:after{
    content:"✦  ✧  ✨  •  ✦";white-space:pre;position:absolute;right:7%;bottom:8%;
    font-size:32px;letter-spacing:11px;color:rgba(255,255,255,.42);
    text-shadow:0 7px 22px rgba(255,255,255,.35);animation:pd-sparkle 2.7s ease-in-out infinite;
}
.petugas-dashboard .pd-welcome-content{position:relative;z-index:1;transform:translateZ(35px)}
.petugas-dashboard .pd-eyebrow{color:#E7DDFF;font-size:10px;font-weight:900;letter-spacing:2px;animation:pd-text-glow 3s ease-in-out infinite}
.petugas-dashboard .pd-welcome h2{font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:900;margin:13px 0 8px;text-shadow:0 5px 15px rgba(48,35,119,.28);animation:pd-title-pop 5s ease-in-out infinite}
.petugas-dashboard .pd-welcome p{color:#F1EDFF;font-size:12px;max-width:530px;line-height:1.8;margin:0}
.petugas-dashboard .pd-date{
    background:linear-gradient(145deg,rgba(255,255,255,.31),rgba(255,255,255,.1));border:1px solid rgba(255,255,255,.4);
    border-radius:19px;padding:15px 18px;min-width:150px;box-shadow:0 10px 23px rgba(51,38,126,.2),inset 0 1px 0 rgba(255,255,255,.5);
    backdrop-filter:blur(12px);animation:pd-date-bob 3s ease-in-out infinite;transform:translateZ(45px);
}
.petugas-dashboard .pd-date small{display:block;color:#E6DCFF;font-size:9px;letter-spacing:1.3px}
.petugas-dashboard .pd-date strong{display:block;margin-top:5px;font-size:13px}

/* Stat cards: staggered float, rocking and pop */
.petugas-dashboard .pd-stat{
    background:linear-gradient(150deg,#fff 0%,#FFFAFF 55%,#F3F7FF 100%);border:1px solid rgba(220,215,249,.85);
    border-radius:23px;padding:20px;height:100%;position:relative;overflow:hidden;transform-style:preserve-3d;
    box-shadow:0 8px 0 #E9E4FA,0 16px 28px rgba(81,67,148,.11),inset 0 1px 0 #fff;
    animation:pd-card-dance 4.7s ease-in-out infinite;transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s;
}
.petugas-dashboard .pd-stat:before{
    content:"✧";position:absolute;right:17px;top:10px;font-size:22px;color:#DCD3FF;
    animation:pd-star-twinkle 2s ease-in-out infinite;
}
.petugas-dashboard .pd-stat:after{
    content:"";position:absolute;width:110px;height:110px;border-radius:50%;right:-30px;bottom:-40px;
    background:linear-gradient(135deg,rgba(255,184,220,.3),rgba(133,190,255,.22));animation:pd-orbit 5s ease-in-out infinite;
}
.petugas-dashboard .pd-stat:nth-child(1){animation-delay:-.5s}
.petugas-dashboard .pd-stat:nth-child(2){animation-delay:-1.6s}
.petugas-dashboard .pd-stat:nth-child(3){animation-delay:-2.7s}
.petugas-dashboard .pd-stat:nth-child(4){animation-delay:-.9s}
.petugas-dashboard .pd-stat:hover{transform:translateY(-13px) rotateX(8deg) rotateY(-7deg) scale(1.045);box-shadow:0 12px 0 #E4DEF8,0 28px 42px rgba(81,67,148,.23)}
.petugas-dashboard .pd-stat-icon{
    width:46px;height:46px;border-radius:16px;display:grid;place-items:center;font-size:20px;
    box-shadow:0 6px 0 rgba(70,55,130,.1),inset 0 1px 0 rgba(255,255,255,.7);
    transform:translateZ(30px);animation:pd-icon-rock 2.8s ease-in-out infinite;
}
.petugas-dashboard .pd-stat-label{color:#85809F;font-size:10px;font-weight:800;margin-top:16px;letter-spacing:.7px}
.petugas-dashboard .pd-stat-value{font:900 29px 'Space Grotesk';color:#373151;margin-top:5px;position:relative;z-index:1;text-shadow:0 2px 0 #fff;animation:pd-number-bounce 3s ease-in-out infinite}
.petugas-dashboard .pd-stat-note{font-size:10px;color:#9B96B0;margin-top:4px;position:relative;z-index:1}

/* Panels gently tilt and breathe */
.petugas-dashboard .pd-panel{
    background:linear-gradient(145deg,#fff 0%,#FFFAFF 60%,#F7F9FF 100%);border:1px solid rgba(222,218,247,.9);
    border-radius:23px;padding:22px;height:100%;box-shadow:0 8px 0 #EAE5F8,0 17px 30px rgba(79,65,143,.09),inset 0 1px 0 #fff;
    transform-style:preserve-3d;animation:pd-panel-bob 6s ease-in-out infinite;
}
.petugas-dashboard .pd-task{display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px dashed #E9E4F5}
.petugas-dashboard .pd-task:last-child{border-bottom:0}
.petugas-dashboard .pd-task-icon{width:43px;height:43px;flex-shrink:0;border-radius:16px;display:grid;place-items:center;font-size:18px;box-shadow:0 6px 0 rgba(80,65,145,.09);animation:pd-icon-hop 3.2s ease-in-out infinite}
.petugas-dashboard .pd-task-info{flex:1;min-width:0}
.petugas-dashboard .pd-task-info strong{font-size:11px;display:block;color:#39334F}
.petugas-dashboard .pd-task-info small{font-size:10px;color:#9993A9}
.petugas-dashboard .pd-task-number{font:900 20px 'Space Grotesk';color:#39334F;animation:pd-number-bounce 2.8s ease-in-out infinite}
.petugas-dashboard .pd-progress{height:12px;background:#EEEAF9;border-radius:20px;overflow:hidden;margin-top:12px;box-shadow:inset 0 2px 4px rgba(65,50,120,.1)}
.petugas-dashboard .pd-progress-fill{height:100%;border-radius:20px;background:linear-gradient(90deg,#8A6DF8,#FF8DC1,#45DDC0,#72BAFF,#8A6DF8);background-size:300% 100%;animation:pd-progress-rainbow 3s linear infinite,pd-progress-pulse 1.8s ease-in-out infinite;box-shadow:0 0 15px rgba(130,106,245,.4)}

/* Quick links become bouncy toy-like buttons */
.petugas-dashboard .pd-shortcut{display:flex;align-items:center;gap:12px;background:linear-gradient(145deg,#fff,#F7F5FF);border:1px solid #E9E3F8;border-radius:19px;padding:16px;color:#39334F;text-decoration:none;height:100%;box-shadow:0 6px 0 #E9E3F6,0 12px 20px rgba(80,65,145,.08);transition:transform .3s,box-shadow .3s,background .3s;animation:pd-shortcut-hop 4.8s ease-in-out infinite}
.petugas-dashboard .pd-shortcut:nth-child(2n){animation-delay:-1.8s}
.petugas-dashboard .pd-shortcut:hover{background:linear-gradient(145deg,#FFF0FA,#EEE AFF);border-color:#D6C9FF;color:#7657F6;transform:translateY(-11px) rotate(-2deg) scale(1.04);box-shadow:0 11px 0 #DED5F8,0 23px 30px rgba(80,65,145,.18)}
.petugas-dashboard .pd-shortcut-icon{width:45px;height:45px;display:grid;place-items:center;border-radius:16px;flex-shrink:0;font-size:19px;box-shadow:0 6px 0 rgba(80,65,145,.1);animation:pd-icon-rock 3s ease-in-out infinite}
.petugas-dashboard .pd-shortcut strong{display:block;font-size:11px}
.petugas-dashboard .pd-shortcut small{display:block;color:#9690A7;font-size:9px;margin-top:3px}

/* Table shine and hover */
.petugas-dashboard .pd-table{width:100%;border-collapse:separate;border-spacing:0}
.petugas-dashboard .pd-table th{padding:13px;background:linear-gradient(100deg,#F0EDFF,#F0FAFF,#FFF0F8);color:#827B9D;text-align:left;font-size:9px;letter-spacing:.7px;white-space:nowrap}
.petugas-dashboard .pd-table td{padding:14px 12px;font-size:11px;border-bottom:1px solid #F0EDF7;color:#57516B;white-space:nowrap}
.petugas-dashboard .pd-table tbody tr{transition:background .25s,transform .25s}
.petugas-dashboard .pd-table tbody tr:hover{background:#FFF5FC;transform:translateX(5px);box-shadow:inset 4px 0 #FF83B8}
.petugas-dashboard .pd-table tr:last-child td{border-bottom:0}
.petugas-dashboard .pd-chip{padding:6px 10px;border-radius:11px;font-size:9px;font-weight:800;display:inline-block;box-shadow:inset 0 1px 0 rgba(255,255,255,.65);animation:pd-chip-pulse 2.6s ease-in-out infinite}
.petugas-dashboard .pd-empty{text-align:center;padding:25px!important;color:#A19BAF!important}
.petugas-dashboard .pd-action-link{font-size:10px;font-weight:800;color:#8067F5;text-decoration:none;background:#F1EDFF;border-radius:10px;padding:9px 12px;transition:.25s;display:inline-block}
.petugas-dashboard .pd-action-link:hover{color:#fff;background:linear-gradient(90deg,#8067F5,#BA79EE);transform:translateY(-4px) scale(1.04);box-shadow:0 6px 0 #DED5F8}
.petugas-dashboard .row.g-3>[class*="col-"]{perspective:1000px}

/* More noticeable but smooth motion */
@keyframes pd-banner-bounce{0%,100%{transform:translateY(0) rotateX(0) rotateZ(0)}50%{transform:translateY(-8px) rotateX(2deg) rotateZ(-.35deg)}}
@keyframes pd-gradient{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
@keyframes pd-card-dance{0%,100%{transform:translateY(0) rotateZ(0)}25%{transform:translateY(-7px) rotateZ(.45deg)}75%{transform:translateY(-2px) rotateZ(-.35deg)}}
@keyframes pd-panel-bob{0%,100%{transform:translateY(0) rotateX(0)}50%{transform:translateY(-4px) rotateX(.7deg)}}
@keyframes pd-shortcut-hop{0%,100%{transform:translateY(0) rotateZ(0)}45%{transform:translateY(-6px) rotateZ(.7deg)}70%{transform:translateY(-2px) rotateZ(-.5deg)}}
@keyframes pd-date-bob{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-9px) rotate(1.5deg)}}
@keyframes pd-icon-rock{0%,100%{transform:translateY(0) rotate(0) scale(1)}30%{transform:translateY(-5px) rotate(-10deg) scale(1.07)}65%{transform:translateY(2px) rotate(8deg) scale(.98)}}
@keyframes pd-icon-hop{0%,100%{transform:translateY(0) rotate(0)}40%{transform:translateY(-7px) rotate(-7deg)}70%{transform:translateY(1px) rotate(5deg)}}
@keyframes pd-number-bounce{0%,100%{transform:scale(1)}50%{transform:scale(1.07)}}
@keyframes pd-progress-rainbow{0%{background-position:0 0}100%{background-position:300% 0}}
@keyframes pd-progress-pulse{0%,100%{filter:brightness(1)}50%{filter:brightness(1.16)}}
@keyframes pd-chip-pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.055)}}
@keyframes pd-ring{to{transform:rotate(360deg)}}
@keyframes pd-spin{to{transform:rotate(360deg)}}
@keyframes pd-orbit{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-18px,20px) scale(1.12)}}
@keyframes pd-sparkle{0%,100%{opacity:.45;transform:translateY(0) rotate(0) scale(.9)}50%{opacity:1;transform:translateY(-13px) rotate(12deg) scale(1.15)}}
@keyframes pd-halo{0%,100%{opacity:.7}50%{opacity:1}}
@keyframes pd-star-twinkle{0%,100%{transform:rotate(0) scale(.8);opacity:.55}50%{transform:rotate(90deg) scale(1.25);opacity:1}}
@keyframes pd-title-pop{0%,100%{transform:translateY(0)}50%{transform:translateY(-2px)}}
@keyframes pd-text-glow{0%,100%{text-shadow:0 0 0 rgba(255,255,255,0)}50%{text-shadow:0 0 12px rgba(255,255,255,.7)}}
@media(max-width:768px){.petugas-dashboard .pd-welcome{padding:22px;border-radius:23px}.petugas-dashboard .pd-welcome h2{font-size:22px}.petugas-dashboard .pd-stat{padding:15px;border-radius:19px}.petugas-dashboard .pd-stat-value{font-size:23px}.petugas-dashboard .pd-panel{padding:16px;border-radius:20px}}
@media(prefers-reduced-motion:reduce){.petugas-dashboard *,.petugas-dashboard:before,.petugas-dashboard:after{animation:none!important;transition:none!important}}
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
                        Halo, {{ auth()->user()->name }}! 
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
                Lihat Semua 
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
                Lihat Pengangkutan 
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