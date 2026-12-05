
@extends('layouts.app')

@section('title', 'Laporan Aktivitas Petugas')
@section('page-title', 'Laporan Aktivitas Saya')

@section('content')

@php
    use App\Models\WasteTransport;
    use App\Models\WasteSorting;
    use App\Models\WasteRecycling;

    $userId = auth()->id();
    $startDate = request('start_date');
    $endDate = request('end_date');

    // ============================
    // DATA PENGANGKUTAN
    // ============================

    $transportQuery = WasteTransport::where('officer_id', $userId);

    if ($startDate) {
        $transportQuery->whereDate('transport_date', '>=', $startDate);
    }

    if ($endDate) {
        $transportQuery->whereDate('transport_date', '<=', $endDate);
    }

    $totalTransports = (clone $transportQuery)->count();

    $completedTransports = (clone $transportQuery)
        ->where('status', 'selesai')
        ->count();

    $pendingTransports = (clone $transportQuery)
        ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
        ->count();

    $transportRecords = (clone $transportQuery)
        ->latest('transport_date')
        ->take(100)
        ->get();

    // ============================
    // DATA PEMILAHAN
    // ============================

    $sortingQuery = WasteSorting::where('sorted_by', $userId);

    if ($startDate) {
        $sortingQuery->whereDate('sorting_date', '>=', $startDate);
    }

    if ($endDate) {
        $sortingQuery->whereDate('sorting_date', '<=', $endDate);
    }

    $totalSortings = (clone $sortingQuery)->count();

    $completedSortings = (clone $sortingQuery)
        ->where('status', 'selesai')
        ->count();

    $totalSortingWeight = (clone $sortingQuery)->sum('weight');

    $sortingRecords = (clone $sortingQuery)
        ->with('wasteRecord')
        ->latest('sorting_date')
        ->take(100)
        ->get();

    // ============================
    // DATA DAUR ULANG
    // ============================

    $recyclingQuery = WasteRecycling::where('processed_by', $userId);

    if ($startDate) {
        $recyclingQuery->whereDate('recycling_date', '>=', $startDate);
    }

    if ($endDate) {
        $recyclingQuery->whereDate('recycling_date', '<=', $endDate);
    }

    $totalRecyclings = (clone $recyclingQuery)->count();

    $completedRecyclings = (clone $recyclingQuery)
        ->where('status', 'selesai')
        ->count();

    $totalInputWeight = (clone $recyclingQuery)->sum('input_weight');

    $totalOutputWeight = (clone $recyclingQuery)->sum('output_weight');

    $recyclingRecords = (clone $recyclingQuery)
        ->with('wasteSorting')
        ->latest('recycling_date')
        ->take(100)
        ->get();

    // ============================
    // STATISTIK
    // ============================

    $totalActivities = $totalTransports
        + $totalSortings
        + $totalRecyclings;

    $totalCompleted = $completedTransports
        + $completedSortings
        + $completedRecyclings;

    $completionRate = $totalActivities > 0
        ? round(($totalCompleted / $totalActivities) * 100)
        : 0;

    // ============================
    // RIWAYAT AKTIVITAS
    // ============================

    $activityRecords = collect();

    foreach ($transportRecords as $item) {
        $activityRecords->push([
            'code' => $item->transport_code,
            'date' => $item->transport_date,
            'type' => 'Pengangkutan',
            'detail' => ($item->origin ?? '-') . ' → ' . ($item->destination ?? '-'),
            'weight' => $item->weight,
            'status' => $item->status,
        ]);
    }

    foreach ($sortingRecords as $item) {
        $activityRecords->push([
            'code' => $item->sorting_code,
            'date' => $item->sorting_date,
            'type' => 'Pemilahan',
            'detail' => ($item->wasteRecord->waste_name ?? '-') . ' / ' . ucfirst($item->waste_type ?? '-'),
            'weight' => $item->weight,
            'status' => $item->status,
        ]);
    }

    foreach ($recyclingRecords as $item) {
        $activityRecords->push([
            'code' => $item->recycling_code,
            'date' => $item->recycling_date,
            'type' => 'Daur Ulang',
            'detail' => ($item->material_name ?? '-') . ' → ' . ($item->output_name ?? '-'),
            'weight' => $item->input_weight,
            'status' => $item->status,
        ]);
    }

    $activityRecords = $activityRecords
        ->sortByDesc(function ($item) {
            return $item['date'] ? $item['date']->timestamp : 0;
        })
        ->take(20)
        ->values();
@endphp

<style>
/* =====================================================
   SIPEKA GALAXY CUTE REPORT
   Purple - Sky Blue - Pink - White
   Lightweight animation + glass + subtle 3D
===================================================== */

.officer-report {
    --purple: #8061ED;
    --purple-dark: #6246CE;
    --blue: #65AEF5;
    --pink: #F0A7D5;
    --mint: #55CFA7;
    --orange: #EBA965;
    --text: #352E59;
    --muted: #85819F;
    --border: #E8E1FA;

    position: relative;
    isolation: isolate;
    padding: 10px 3px 30px;
    color: var(--text);
    overflow: hidden;

    background:
        radial-gradient(ellipse at 5% 0%, rgba(174,155,255,.20), transparent 35%),
        radial-gradient(ellipse at 95% 10%, rgba(137,208,255,.22), transparent 35%),
        radial-gradient(ellipse at 50% 75%, rgba(255,190,225,.14), transparent 40%);
}

.officer-report * {
    box-sizing: border-box;
}

/* GALAXY BACKGROUND */

.officer-report::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -2;
    pointer-events: none;

    background:
        radial-gradient(circle at 15% 20%, rgba(255,255,255,.8) 1px, transparent 2px),
        radial-gradient(circle at 85% 15%, rgba(255,255,255,.7) 1px, transparent 2px),
        radial-gradient(circle at 55% 40%, rgba(172,154,255,.5) 1px, transparent 2px),
        radial-gradient(circle at 75% 65%, rgba(117,192,255,.5) 1px, transparent 2px);

    background-size: 120px 120px, 180px 180px, 150px 150px, 200px 200px;
    opacity: .7;
}

/* HEADER */

.or-heading {
    margin-bottom: 24px;
    animation: galaxyFade .6s ease both;
}

.or-heading h2 {
    margin: 0 0 8px;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 900;
    letter-spacing: -.8px;

    background: linear-gradient(
        100deg,
        #6847DE 0%,
        #8A65F4 45%,
        #399BE8 80%,
        #D77EC1 100%
    );

    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.or-heading p {
    margin: 0;
    color: #777594;
    font-size: 13px;
}

/* HERO GALAXY */

.or-hero {
    position: relative;
    overflow: hidden;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;

    padding: 32px;
    margin-bottom: 26px;

    border-radius: 25px;

    background:
        radial-gradient(circle at 90% 5%, rgba(255,255,255,.38), transparent 30%),
        linear-gradient(120deg, #8468F0 0%, #78A8F8 55%, #83D5E9 100%);

    border: 1px solid rgba(255,255,255,.65);

    box-shadow:
        0 14px 35px rgba(117,97,207,.20),
        inset 0 1px 0 rgba(255,255,255,.5);

    transform-style: preserve-3d;
    animation: galaxyFade .7s ease both;
}

.or-hero::before {
    content: "";
    position: absolute;
    width: 320px;
    height: 320px;
    top: -180px;
    right: -50px;

    background: radial-gradient(circle, rgba(255,255,255,.30), transparent 70%);
    animation: galaxyGlow 5s ease-in-out infinite alternate;
}

.or-hero::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 3px;

    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.8),
        #E5D8FF,
        #BDEAFF,
        transparent
    );
}

.or-hero-content {
    position: relative;
    z-index: 2;
}

.or-hero small {
    color: #F8F7FF;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 2px;
}

.or-hero h3 {
    color: #FFFFFF;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 900;
    margin: 12px 0;
    text-shadow: 0 2px 12px rgba(58,48,130,.15);
}

.or-hero p {
    max-width: 580px;
    font-size: 13px;
    line-height: 1.8;
    color: #F6F4FF;
    margin: 0;
}

.or-live {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    margin-top: 18px;
    padding: 9px 14px;

    background: rgba(255,255,255,.20);
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 30px;

    color: #FFFFFF;
    font-size: 10px;
    font-weight: 800;
}

.or-live span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #70FFD0;
    box-shadow: 0 0 10px rgba(112,255,208,.7);
    animation: galaxyPulse 1.5s infinite;
}

/* ORBIT DECORATION */

.or-visual {
    width: 115px;
    height: 115px;
    flex-shrink: 0;

    display: grid;
    place-items: center;

    position: relative;
    z-index: 2;
}

.or-orbit {
    position: absolute;
    inset: 3px;

    border: 1px solid rgba(255,255,255,.75);
    border-radius: 50%;

    animation: galaxyRotate 12s linear infinite;
}

.or-orbit::after {
    content: "";
    position: absolute;
    top: 10px;
    left: 20px;

    width: 9px;
    height: 9px;
    border-radius: 50%;

    background: #FFFFFF;
    box-shadow: 0 0 14px #FFFFFF;
}

.or-orbit-two {
    inset: 15px;
    border-color: rgba(255,255,255,.55);
    animation-direction: reverse;
    animation-duration: 8s;
}

.or-icon {
    width: 65px;
    height: 65px;

    display: grid;
    place-items: center;

    font-size: 32px;
    border-radius: 22px;

    background: linear-gradient(145deg, #FFFFFF, #E8E0FF);
    border: 1px solid rgba(255,255,255,.8);

    box-shadow: 0 8px 25px rgba(70,50,150,.18);
    transform: translateZ(20px);
}

/* FILTER */

.or-filter {
    background: rgba(255,255,255,.88);
    border: 1px solid #E6DFFF;
    border-radius: 20px;

    padding: 22px;
    margin-bottom: 22px;

    box-shadow: 0 8px 22px rgba(117,97,207,.08);
    backdrop-filter: blur(8px);
}

.or-filter-title {
    color: #7456E8;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 1.5px;
    margin-bottom: 17px;
}

.or-filter form {
    display: flex;
    align-items: end;
    gap: 12px;
    flex-wrap: wrap;
}

.or-filter-group {
    flex: 1;
    min-width: 150px;
}

.or-filter-group label {
    display: block;
    color: #777594;
    font-size: 10px;
    font-weight: 800;
    margin-bottom: 8px;
}

.or-filter-group input {
    width: 100%;
    padding: 12px;

    background: #F8F7FF;
    border: 1px solid #DDD6F8;
    border-radius: 11px;

    color: #38315F;
    color-scheme: light;
    font-size: 12px;

    transition: .25s ease;
}

.or-filter-group input:focus {
    outline: none;
    border-color: #8B70F5;
    box-shadow: 0 0 0 3px rgba(139,112,245,.12);
}

/* BUTTONS */

.or-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    padding: 12px 17px;
    border-radius: 11px;
    border: 1px solid transparent;

    font-size: 11px;
    font-weight: 900;
    cursor: pointer;
    text-decoration: none;

    transition: transform .25s ease, box-shadow .25s ease;
}

.or-btn-primary {
    background: linear-gradient(110deg, #8060F0, #65AEF5);
    color: #FFFFFF;

    box-shadow: 0 5px 15px rgba(119,92,225,.20);
}

.or-btn-light {
    background: #F1EDFF;
    border-color: #DCD3FF;
    color: #7156D9;
}

.or-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(119,92,225,.18);
}

/* PERIOD */

.or-period {
    display: flex;
    align-items: center;
    gap: 8px;

    color: #777D9B;
    font-size: 11px;

    margin: 0 2px 20px;
}

.or-period span {
    color: #7658E7;
    font-weight: 800;
}

/* STATS */

.or-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.or-stat {
    position: relative;
    overflow: hidden;

    background: linear-gradient(145deg, #FFFFFF, #F7F5FF);
    border: 1px solid #E6DFFF;
    border-radius: 20px;

    padding: 22px;

    box-shadow: 0 9px 24px rgba(117,97,207,.09);

    transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
    animation: galaxyFade .7s ease both;
}

.or-stat::before {
    content: "";
    position: absolute;

    width: 110px;
    height: 110px;
    right: -35px;
    top: -40px;

    border-radius: 50%;
    background: var(--glow);
    filter: blur(30px);
}

.or-stat::after {
    content: "";
    position: absolute;
    top: 0;
    left: 20px;
    right: 20px;
    height: 3px;

    background: linear-gradient(90deg, transparent, var(--accent), transparent);
}

.or-stat:nth-child(1) {
    --accent: #7458E8;
    --glow: rgba(116,88,232,.15);
}

.or-stat:nth-child(2) {
    --accent: #34B99B;
    --glow: rgba(52,185,155,.15);
}

.or-stat:nth-child(3) {
    --accent: #559DEB;
    --glow: rgba(85,157,235,.15);
}

.or-stat:nth-child(4) {
    --accent: #E89B59;
    --glow: rgba(232,155,89,.15);
}

.or-stat:hover {
    transform: translateY(-6px) perspective(700px) rotateX(2deg);
    border-color: var(--accent);
    box-shadow: 0 15px 28px rgba(117,97,207,.15);
}

.or-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.or-stat-top span {
    color: #777594;
    font-size: 11px;
    font-weight: 800;
}

.or-stat-icon {
    width: 40px;
    height: 40px;

    display: grid;
    place-items: center;

    border-radius: 13px;

    background: linear-gradient(145deg, #F2EDFF, #E7F3FF);
    border: 1px solid #E6DFFF;

    font-size: 18px;
    transition: transform .3s ease;
}

.or-stat:hover .or-stat-icon {
    transform: translateZ(20px) rotate(-6deg);
}

.or-stat h3 {
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 900;
    color: var(--accent);

    margin: 15px 0 7px;
    text-shadow: none;
}

.or-stat small {
    color: #8583A1;
    font-size: 10px;
    line-height: 1.6;
}

/* PROGRESS */

.or-progress {
    position: relative;
    overflow: hidden;

    background:
        radial-gradient(circle at 100% 0%, rgba(173,155,255,.25), transparent 35%),
        linear-gradient(120deg, #FFFFFF, #F0EDFF);

    border: 1px solid #E3DBFF;
    border-radius: 22px;

    padding: 25px;
    margin-bottom: 27px;

    box-shadow: 0 10px 25px rgba(117,97,207,.10);
}

.or-progress h3 {
    font-size: 16px;
    font-weight: 900;
    color: #44366F;
    margin: 0 0 8px;
}

.or-progress p {
    font-size: 12px;
    color: #777D9B;
    margin: 0 0 19px;
}

.or-progress-track {
    height: 13px;

    background: #E6E1F6;
    border-radius: 30px;
    overflow: hidden;

    border: 1px solid #DCD5F1;
}

.or-progress-fill {
    position: relative;
    height: 100%;
    border-radius: 30px;

    background: linear-gradient(90deg, #8A6AF3, #65AEF5, #F0A8D4);
    background-size: 200% 100%;

    box-shadow: 0 0 12px rgba(138,106,243,.2);

    animation: galaxyProgress 1.3s ease, galaxyGradient 5s linear infinite;
}

.or-progress-fill::after {
    content: "";
    position: absolute;
    inset: 0;

    background: linear-gradient(90deg, transparent, rgba(255,255,255,.6), transparent);
    animation: galaxyShimmer 3s linear infinite;
}

.or-progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;

    margin-top: 13px;

    font-size: 11px;
    color: #777D9B;
}

.or-progress-info strong {
    color: #7458E8;
    font-size: 16px;
}

/* TABLE */

.or-table-card {
    background: rgba(255,255,255,.92);
    border: 1px solid #E6DFFF;
    border-radius: 22px;

    padding: 23px;

    box-shadow: 0 10px 25px rgba(117,97,207,.08);
    animation: galaxyFade .7s ease both;
}

.or-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;

    margin-bottom: 20px;
}

.or-table-heading h3 {
    display: flex;
    align-items: center;
    gap: 10px;

    color: #44366F;
    font-size: 15px;
    font-weight: 900;
    margin: 0;
}

.or-table-heading h3::before {
    content: "";
    width: 8px;
    height: 8px;

    border-radius: 50%;
    background: #8A6AF3;
    box-shadow: 0 0 10px rgba(138,106,243,.35);
}

.or-table-heading span {
    color: #8583A1;
    font-size: 10px;
    font-weight: 700;
}

.or-table-wrap {
    overflow-x: auto;
    border-radius: 13px;
}

.or-table {
    width: 100%;
    min-width: 650px;

    border-collapse: separate;
    border-spacing: 0;
}

.or-table th {
    background: linear-gradient(100deg, #F0ECFF, #EAF5FF);

    color: #7156D9;
    font-size: 10px;
    text-align: left;

    padding: 15px 13px;

    text-transform: uppercase;
    letter-spacing: .6px;

    border-bottom: 1px solid #DDD6F8;
}

.or-table td {
    padding: 15px 13px;

    border-bottom: 1px solid #F0ECFA;

    font-size: 12px;
    color: #514B70;

    transition: background .2s ease;
}

.or-table tbody tr:hover td {
    background: rgba(137,112,245,.06);
    color: #39305F;
}

.or-table tr:last-child td {
    border-bottom: 0;
}

.or-table td:first-child {
    color: #7458E8;
    font-weight: 800;
}

/* ACTIVITY TYPE */

.or-type {
    display: inline-block;

    padding: 7px 10px;
    border-radius: 9px;

    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.or-type.pengangkutan {
    color: #438FD7;
    background: #EAF5FF;
    border: 1px solid #D1E8FF;
}

.or-type.pemilahan {
    color: #7857D9;
    background: #F1ECFF;
    border: 1px solid #E0D6FF;
}

.or-type.daur-ulang {
    color: #299C7C;
    background: #E8FBF3;
    border: 1px solid #C9F1E1;
}

/* STATUS */

.or-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    padding: 7px 11px;
    border-radius: 30px;

    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;

    border: 1px solid transparent;
}

.or-badge::before {
    content: "";
    width: 5px;
    height: 5px;

    border-radius: 50%;
    background: currentColor;
}

.or-badge.selesai {
    color: #299C7C;
    background: #E8FBF3;
    border-color: #C9F1E1;
}

.or-badge.dijadwalkan,
.or-badge.menunggu {
    color: #C08036;
    background: #FFF5E8;
    border-color: #F9E2C5;
}

.or-badge.dalam_perjalanan,
.or-badge.diproses {
    color: #7857D9;
    background: #F1ECFF;
    border-color: #E0D6FF;
}

.or-badge.default {
    color: #777D9B;
    background: #F2F2F9;
    border-color: #E5E5F0;
}

/* EMPTY STATE */

.or-empty {
    text-align: center;
    color: #8583A1 !important;
    padding: 35px !important;
}

.or-empty-icon {
    display: block;
    font-size: 30px;
    color: #8A6AF3;
    margin-bottom: 10px;
}

/* ANIMATIONS */

@keyframes galaxyFade {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes galaxyGlow {
    from {
        transform: translate(0,0) scale(1);
    }
    to {
        transform: translate(-20px,25px) scale(1.15);
    }
}

@keyframes galaxyRotate {
    to {
        transform: rotate(360deg);
    }
}

@keyframes galaxyPulse {
    50% {
        opacity: .4;
    }
}

@keyframes galaxyProgress {
    from {
        width: 0;
    }
}

@keyframes galaxyGradient {
    to {
        background-position: 200% 0;
    }
}

@keyframes galaxyShimmer {
    from {
        transform: translateX(-100%);
    }
    to {
        transform: translateX(100%);
    }
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .or-stats {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }
}

@media(max-width: 650px) {
    .or-hero {
        padding: 22px;
        border-radius: 18px;
    }

    .or-visual {
        width: 75px;
        height: 75px;
    }

    .or-icon {
        width: 48px;
        height: 48px;
        font-size: 24px;
        border-radius: 15px;
    }

    .or-filter {
        padding: 16px;
    }

    .or-filter form {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .or-filter-group {
        min-width: 0;
    }

    .or-btn {
        width: 100%;
    }

    .or-stats {
        gap: 11px;
    }

    .or-stat {
        padding: 16px;
        border-radius: 15px;
    }

    .or-stat h3 {
        font-size: 24px;
    }

    .or-progress {
        padding: 19px;
    }

    .or-table-card {
        padding: 16px;
        border-radius: 16px;
    }
}

@media(max-width: 380px) {
    .or-filter form {
        grid-template-columns: 1fr;
    }

    .or-stat-top {
        flex-direction: column-reverse;
        align-items: flex-start;
    }

    .or-stat h3 {
        font-size: 21px;
    }
}

/* REDUCE MOTION */

@media(prefers-reduced-motion: reduce) {
    .officer-report *,
    .officer-report *::before,
    .officer-report *::after {
        animation: none !important;
        transition: none !important;
    }
}

/* PRINT */

@media print {
    .officer-report {
        color: #222 !important;
        background: white !important;
    }

    .officer-report::before,
    .officer-report::after {
        display: none !important;
    }

    .or-hero,
    .or-stat,
    .or-progress,
    .or-table-card {
        background: white !important;
        color: #222 !important;
        box-shadow: none !important;
        border: 1px solid #DDD !important;
        break-inside: avoid;
    }

    .or-hero h3,
    .or-heading h2,
    .or-stat h3,
    .or-table-heading h3,
    .or-table td,
    .or-table th {
        color: #222 !important;
        text-shadow: none !important;
    }

    .or-hero p,
    .or-hero small,
    .or-stat-top span,
    .or-stat small,
    .or-progress p {
        color: #555 !important;
    }

    .or-visual,
    .or-filter,
    .or-period,
    .or-heading p {
        display: none !important;
    }

    .or-table th {
        background: #EEE !important;
    }

    .or-table td {
        border-color: #DDD !important;
    }

    .or-badge,
    .or-type {
        background: white !important;
        color: #222 !important;
        border-color: #CCC !important;
    }
}
</style>

<div class="officer-report">

    {{-- HERO GALAXY --}}

    <div class="or-hero">
        <div class="or-hero-content">

            <small>✦ SIPEKA // ECO OPERATION SYSTEM </small>

            <h3>Halo, {{ auth()->user()->name }}! </h3>

            <p>
                Pantau performa dan aktivitas operasional lingkungan kamu.
                Terus semangat menjaga lingkungan tetap bersih dan sehat!
            </p>

            <div class="or-live">
                <span></span>
                PETUGAS ACTIVE SESSION
            </div>

        </div>

        <div class="or-visual">
            <div class="or-orbit"></div>
            <div class="or-orbit or-orbit-two"></div>
            <div class="or-icon">♻️</div>
        </div>
    </div>

    {{-- TITLE --}}

    <div class="or-heading">
        <h2>Laporan Aktivitas Saya </h2>
        <p>Ringkasan pekerjaan dan progres aktivitas operasional.</p>
    </div>

    {{-- FILTER --}}

    <div class="or-filter">

        <div class="or-filter-title">
            FILTER PERIODE LAPORAN
        </div>

        <form action="{{ route('petugas.laporan') }}" method="GET">

            <div class="or-filter-group">
                <label for="start_date">DARI TANGGAL</label>

                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    value="{{ $startDate }}"
                >
            </div>

            <div class="or-filter-group">
                <label for="end_date">SAMPAI TANGGAL</label>

                <input
                    type="date"
                    name="end_date"
                    id="end_date"
                    value="{{ $endDate }}"
                >
            </div>

            <button type="submit" class="or-btn or-btn-primary">
                 Terapkan
            </button>

            <a href="{{ route('petugas.laporan') }}" class="or-btn or-btn-light">
                 Reset
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="or-btn or-btn-light"
            >
                 Cetak
            </button>

        </form>
    </div>

    {{-- PERIODE --}}

    <div class="or-period">
        Periode:

        <span>
            {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal data' }}
            -
            {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
        </span>
    </div>

    {{-- STATISTIK --}}

    <div class="or-stats">

        <div class="or-stat">
            <div class="or-stat-top">
                <span>Total Aktivitas</span>
                <div class="or-stat-icon">⚡</div>
            </div>

            <h3>{{ number_format($totalActivities) }}</h3>
            <small>Seluruh kegiatan operasional</small>
        </div>

        <div class="or-stat">
            <div class="or-stat-top">
                <span>Aktivitas Selesai</span>
                <div class="or-stat-icon">✓</div>
            </div>

            <h3>{{ number_format($totalCompleted) }}</h3>
            <small>Aktivitas berstatus selesai</small>
        </div>

        <div class="or-stat">
            <div class="or-stat-top">
                <span>Pengangkutan</span>
                <div class="or-stat-icon">🚛</div>
            </div>

            <h3>{{ number_format($totalTransports) }}</h3>
            <small>
                {{ $completedTransports }} selesai ·
                {{ $pendingTransports }} belum selesai
            </small>
        </div>

        <div class="or-stat">
            <div class="or-stat-top">
                <span>Pemilahan & Daur Ulang</span>
                <div class="or-stat-icon">♻</div>
            </div>

            <h3>{{ number_format($totalSortings + $totalRecyclings) }}</h3>

            <small>
                {{ number_format((float)$totalSortingWeight + (float)$totalInputWeight, 2, ',', '.') }}
                kg diproses
            </small>
        </div>

    </div>

    {{-- PROGRESS --}}

    <div class="or-progress">

        <h3> Progres Penyelesaian Pekerjaan</h3>

        <p>
            {{ $totalCompleted }} dari {{ $totalActivities }}
            aktivitas berhasil diselesaikan.
        </p>

        <div class="or-progress-track">
            <div
                class="or-progress-fill"
                style="width: {{ min(100, max(0, $completionRate)) }}%"
            ></div>
        </div>

        <div class="or-progress-info">
            <span>Completion Rate</span>
            <strong>{{ $completionRate }}%</strong>
        </div>

    </div>

    {{-- RIWAYAT AKTIVITAS --}}

    <div class="or-table-card">

        <div class="or-table-heading">
            <h3>Riwayat Aktivitas</h3>

            <span>
                MENAMPILKAN {{ $activityRecords->count() }} DATA TERBARU
            </span>
        </div>

        <div class="or-table-wrap">

            <table class="or-table">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Aktivitas</th>
                        <th>Detail</th>
                        <th>Berat</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($activityRecords as $activity)

                        @php
                            $statusClass = in_array($activity['status'], [
                                'selesai',
                                'dijadwalkan',
                                'menunggu',
                                'dalam_perjalanan',
                                'diproses'
                            ]) ? $activity['status'] : 'default';

                            $typeClass = strtolower(str_replace(' ', '-', $activity['type']));
                        @endphp

                        <tr>
                            <td>{{ $activity['code'] }}</td>

                            <td>
                                {{ $activity['date']?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="or-type {{ $typeClass }}">
                                    {{ $activity['type'] }}
                                </span>
                            </td>

                            <td>{{ $activity['detail'] }}</td>

                            <td>
                                {{ number_format((float)$activity['weight'], 2, ',', '.') }} kg
                            </td>

                            <td>
                                <span class="or-badge {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $activity['status'])) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="or-empty">
                                <span class="or-empty-icon">✦</span>
                                Belum ada aktivitas pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
