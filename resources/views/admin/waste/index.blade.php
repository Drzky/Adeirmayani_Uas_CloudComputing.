
@extends('layouts.app')

@section('title', 'Inventaris Data Sampah')
@section('page-title', 'Manajemen Data Sampah')

@section('content')

@php
    $processingRecords = max(0, $totalRecords - $waitingRecords - $completedRecords);
    $totalSafe = max($totalRecords, 1);

    $waitingPercent = ($waitingRecords / $totalSafe) * 100;
    $processingPercent = ($processingRecords / $totalSafe) * 100;
    $completedPercent = ($completedRecords / $totalSafe) * 100;
@endphp

<style>
/* =====================================================
   SIPEKA - CUTE GALAXY DREAMLAND
   Pastel galaxy | Lightweight CSS | Responsive
===================================================== */

.waste-management {
    --wm-blue: #8CCBFF;
    --wm-blue-deep: #5BA8F4;
    --wm-lilac: #B9A2FF;
    --wm-purple: #9276F5;
    --wm-pink: #FFBCE1;
    --wm-peach: #FFD9C7;
    --wm-mint: #BCEFE0;
    --wm-text: #51456F;
    --wm-muted: #968CA9;
    --wm-border: rgba(190, 177, 235, .28);

    display: grid;
    gap: 22px;
    color: var(--wm-text);
    font-family: 'DM Sans', sans-serif;
    position: relative;
    isolation: isolate;
}

.waste-management *,
.waste-management *::before,
.waste-management *::after {
    box-sizing: border-box;
}

.waste-management a {
    text-decoration: none;
}

.waste-management button,
.waste-management input,
.waste-management select {
    font-family: inherit;
}

/* =====================================================
   DREAMY BACKGROUND ACCENTS
===================================================== */

.wm-page-glow {
    position: absolute;
    top: -35px;
    right: 5%;
    width: 250px;
    height: 250px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(195, 174, 255, .20), transparent 70%);
    pointer-events: none;
    z-index: -1;
}

.wm-page-glow-two {
    position: absolute;
    top: 420px;
    left: -70px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(151, 212, 255, .17), transparent 70%);
    pointer-events: none;
    z-index: -1;
}

/* =====================================================
   GALAXY HERO BANNER
===================================================== */

.wm-hero {
    position: relative;
    min-height: 205px;
    padding: 31px 34px;
    border-radius: 25px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    background:
        radial-gradient(ellipse at 90% 20%, rgba(255,255,255,.85), transparent 24%),
        radial-gradient(ellipse at 72% 110%, rgba(255,190,226,.65), transparent 38%),
        linear-gradient(115deg, #D9EDFF 0%, #E5DFFF 48%, #F9DFF0 100%);
    border: 1px solid rgba(255,255,255,.85);
    box-shadow:
        0 12px 35px rgba(164, 157, 225, .13),
        inset 0 1px 0 rgba(255,255,255,.9);
}

.wm-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 18% 18%, rgba(255,255,255,.9) 0 2px, transparent 3px),
        radial-gradient(circle at 36% 80%, rgba(255,255,255,.8) 0 2px, transparent 3px),
        radial-gradient(circle at 58% 22%, rgba(255,255,255,.9) 0 2px, transparent 3px),
        radial-gradient(circle at 81% 71%, rgba(255,255,255,.8) 0 2px, transparent 3px),
        radial-gradient(circle at 92% 35%, rgba(255,255,255,.9) 0 2px, transparent 3px);
    pointer-events: none;
}

.wm-hero-content {
    position: relative;
    z-index: 3;
    max-width: 580px;
}

.wm-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    border-radius: 30px;
    color: #7965BD;
    background: rgba(255,255,255,.58);
    border: 1px solid rgba(255,255,255,.75);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.8px;
    backdrop-filter: blur(8px);
}

.wm-hero-eyebrow span {
    color: #B48AEF;
    animation: wm-twinkle 2.4s ease-in-out infinite;
}

.wm-hero h2 {
    margin: 17px 0 9px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(25px, 3vw, 35px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.8px;
    color: #514478;
}

.wm-hero h2 em {
    color: #8B76DB;
    font-style: normal;
}

.wm-hero p {
    max-width: 480px;
    margin: 0;
    color: #7D739C;
    font-size: 12px;
    line-height: 1.8;
}

.wm-hero-bottom {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 19px;
    color: #8D7CB9;
    font-size: 10px;
    font-weight: 700;
}

.wm-hero-bottom span {
    color: #BD91EA;
}

.wm-hero-art {
    position: absolute;
    right: 25px;
    top: 50%;
    width: 215px;
    height: 175px;
    transform: translateY(-50%);
    pointer-events: none;
}

.wm-hero-planet {
    position: absolute;
    width: 105px;
    height: 105px;
    right: 47px;
    top: 28px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 24%, #FFFFFF 0%, #E8DEFF 22%, #B9B5F8 60%, #A4C9F8 100%);
    box-shadow:
        0 0 35px rgba(181, 174, 255, .38),
        inset -10px -12px 25px rgba(136, 127, 206, .15),
        inset 8px 7px 18px rgba(255,255,255,.9);
    animation: wm-planet-float 5s ease-in-out infinite;
}

.wm-hero-planet::after {
    content: "";
    position: absolute;
    width: 33px;
    height: 22px;
    top: 30px;
    left: 24px;
    border-radius: 50%;
    background: rgba(255,255,255,.42);
    transform: rotate(-30deg);
}

.wm-hero-orbit {
    position: absolute;
    width: 180px;
    height: 65px;
    right: 8px;
    top: 48px;
    border: 2px solid rgba(255,255,255,.75);
    border-radius: 50%;
    transform: rotate(-29deg);
}

.wm-hero-orbit-two {
    position: absolute;
    width: 175px;
    height: 72px;
    right: 9px;
    top: 46px;
    border: 1px solid rgba(182, 155, 241, .45);
    border-radius: 50%;
    transform: rotate(36deg);
}

.wm-hero-satellite {
    position: absolute;
    right: 14px;
    top: 36px;
    width: 21px;
    height: 21px;
    border-radius: 50%;
    background: linear-gradient(135deg, #FFF9FF, #FFBFE3);
    box-shadow: 0 0 18px rgba(255, 190, 228, .85);
}

.wm-hero-star {
    position: absolute;
    color: white;
    text-shadow: 0 0 12px #A995F9;
    animation: wm-twinkle 3s ease-in-out infinite;
}

.wm-star-one {
    top: 14px;
    left: 27px;
    font-size: 23px;
}

.wm-star-two {
    bottom: 12px;
    right: 27px;
    font-size: 20px;
    animation-delay: .8s;
}

.wm-star-three {
    top: 25px;
    right: 3px;
    font-size: 12px;
    animation-delay: 1.4s;
}

.wm-hero-add {
    position: relative;
    z-index: 3;
    flex-shrink: 0;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    padding: 13px 18px;
    color: white;
    background: linear-gradient(120deg, #9A83F4, #83B9F8);
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 13px;
    box-shadow: 0 8px 20px rgba(142, 135, 221, .27);
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    transition: transform .25s ease, box-shadow .25s ease;
}

.wm-hero-add:hover {
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(142, 135, 221, .35);
}

.wm-hero-add span {
    font-size: 17px;
    font-weight: 400;
}

/* =====================================================
   ALERTS
===================================================== */

.wm-alert {
    padding: 14px 18px;
    border-radius: 13px;
    font-size: 11px;
    animation: wm-fade-up .35s ease both;
}

.wm-alert-success {
    color: #328D78;
    background: linear-gradient(110deg, #E4FBF3, #F5FFFC);
    border: 1px solid #C4F0E0;
}

.wm-alert-error {
    color: #C45D83;
    background: linear-gradient(110deg, #FFF0F6, #FFF9FC);
    border: 1px solid #F5D0E2;
}

/* =====================================================
   STATISTICS CARDS
===================================================== */

.wm-stat-grid {
    display: grid;
    grid-template-columns: 1.25fr 1fr 1fr 1fr;
    gap: 15px;
}

.wm-stat {
    position: relative;
    overflow: hidden;
    padding: 20px;
    min-width: 0;
    border-radius: 20px;
    background: rgba(255,255,255,.83);
    border: 1px solid rgba(220, 211, 247, .72);
    box-shadow: 0 7px 23px rgba(168, 155, 219, .08);
    transition: transform .25s ease, box-shadow .25s ease;
}

.wm-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(168, 155, 219, .15);
}

.wm-stat-primary {
    background:
        radial-gradient(circle at 95% 5%, rgba(255,255,255,.65), transparent 34%),
        linear-gradient(135deg, #C5DFFF, #DCD5FF 57%, #F7DDF0);
    border-color: rgba(255,255,255,.9);
}

.wm-stat-primary::after {
    content: "✦";
    position: absolute;
    right: 14px;
    bottom: -17px;
    color: rgba(255,255,255,.7);
    font-size: 75px;
    transform: rotate(12deg);
}

.wm-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.wm-stat-label {
    color: #9387AD;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .8px;
}

.wm-stat-primary .wm-stat-label {
    color: #75669F;
}

.wm-stat-icon {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    font-size: 17px;
    background: rgba(255,255,255,.68);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
}

.wm-purple {
    color: #9276E8;
    background: #F0EAFF;
}

.wm-orange {
    color: #C99B53;
    background: #FFF1DD;
}

.wm-green {
    color: #4CA995;
    background: #E2F8F0;
}

.wm-blue {
    color: #6099DD;
    background: #E5F2FF;
}

.wm-stat h3 {
    position: relative;
    z-index: 1;
    margin: 17px 0 5px;
    color: #594B79;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.wm-stat-primary h3 {
    color: #55477D;
}

.wm-stat small {
    display: block;
    color: #9A91AC;
    font-size: 9px;
    line-height: 1.6;
}

/* =====================================================
   STATUS DISTRIBUTION
===================================================== */

.wm-status-panel {
    padding: 23px 25px;
    border-radius: 21px;
    background: rgba(255,255,255,.86);
    border: 1px solid rgba(220, 211, 247, .72);
    box-shadow: 0 7px 23px rgba(168, 155, 219, .08);
}

.wm-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.wm-section-heading h3 {
    margin: 0;
    color: #5D507A;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.wm-section-heading p {
    margin: 6px 0 0;
    color: #A098B3;
    font-size: 10px;
}

.wm-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    border-radius: 25px;
    color: #8973CF;
    background: linear-gradient(120deg, #F0EBFF, #EAF4FF);
    border: 1px solid #E4DDF9;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.wm-status-bar {
    display: flex;
    gap: 4px;
    width: 100%;
    height: 13px;
    overflow: hidden;
    border-radius: 30px;
    background: #F2EEF9;
}

.wm-status-segment {
    height: 100%;
    min-width: 0;
    border-radius: 30px;
    transition: width .6s ease;
}

.wm-segment-waiting {
    background: linear-gradient(90deg, #FFD6A3, #F7B9D5);
}

.wm-segment-processing {
    background: linear-gradient(90deg, #9DCBFF, #A8B9FA);
}

.wm-segment-completed {
    background: linear-gradient(90deg, #A4E8D7, #B4DDFB);
}

.wm-status-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 23px;
    margin-top: 17px;
}

.wm-legend {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #9187A5;
    font-size: 10px;
}

.wm-legend strong {
    color: #625477;
}

.wm-legend-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
}

/* =====================================================
   INVENTORY TABLE PANEL
===================================================== */

.wm-inventory {
    overflow: hidden;
    border-radius: 22px;
    background: rgba(255,255,255,.9);
    border: 1px solid rgba(220, 211, 247, .75);
    box-shadow: 0 8px 28px rgba(168, 155, 219, .09);
}

.wm-inventory-header {
    padding: 23px 25px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 13px;
}

.wm-inventory-header h3 {
    margin: 0;
    color: #5D507A;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.wm-inventory-header p {
    margin: 6px 0 0;
    color: #A098B3;
    font-size: 10px;
    line-height: 1.6;
}

/* =====================================================
   SEARCH & FILTERS
===================================================== */

.wm-filter-toolbar {
    display: grid;
    grid-template-columns: minmax(180px, 1.5fr) repeat(3, minmax(120px, 1fr)) auto auto;
    gap: 9px;
    padding: 0 25px 19px;
    border-bottom: 1px solid #F0EBF8;
}

.wm-filter-toolbar input,
.wm-filter-toolbar select {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border: 1px solid #E8E0F4;
    border-radius: 11px;
    background: #FCFAFF;
    color: #65587F;
    font-size: 10px;
    min-width: 0;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.wm-filter-toolbar input::placeholder {
    color: #B1A8C0;
}

.wm-filter-toolbar input:focus,
.wm-filter-toolbar select:focus {
    outline: none;
    border-color: #B3A1F5;
    box-shadow: 0 0 0 3px rgba(179, 161, 245, .14);
}

.wm-filter-button {
    height: 40px;
    padding: 0 16px;
    border: 1px solid rgba(255,255,255,.75);
    border-radius: 11px;
    color: white;
    background: linear-gradient(120deg, #9B83F1, #83B9F8);
    box-shadow: 0 5px 12px rgba(145, 130, 221, .17);
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
    transition: transform .2s ease, box-shadow .2s ease;
}

.wm-filter-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 17px rgba(145, 130, 221, .24);
}

.wm-reset-button {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    height: 40px;
    padding: 0 13px;
    border: 1px solid #E8E1F3;
    border-radius: 11px;
    color: #8D81A5;
    background: #F7F4FC;
    font-size: 10px;
    font-weight: 700;
    transition: background .2s ease;
}

.wm-reset-button:hover {
    color: #7C69BD;
    background: #F0EAFF;
}

/* =====================================================
   TABLE
===================================================== */

.wm-table-scroll {
    width: 100%;
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #D7C8F2 #F9F6FD;
}

.wm-table {
    width: 100%;
    min-width: 850px;
    border-collapse: separate;
    border-spacing: 0;
}

.wm-table th {
    padding: 15px 16px;
    background: linear-gradient(90deg, #F9F6FF, #F3F8FF);
    color: #9A91AD;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .6px;
    text-align: left;
    white-space: nowrap;
}

.wm-table td {
    padding: 16px;
    border-bottom: 1px solid #F1EDF7;
    color: #716681;
    font-size: 10px;
    vertical-align: middle;
}

.wm-table tbody tr {
    transition: background .2s ease;
}

.wm-table tbody tr:hover {
    background: #FBF9FF;
}

.wm-table tbody tr:last-child td {
    border-bottom: none;
}

.wm-code {
    display: inline-block;
    padding: 7px 9px;
    border-radius: 8px;
    color: #8873D4;
    background: #F1ECFF;
    font-weight: 800;
    white-space: nowrap;
}

.wm-name {
    display: block;
    margin-bottom: 5px;
    color: #5A4D76;
    font-weight: 800;
}

.wm-source {
    display: block;
    color: #A39AAF;
    font-size: 9px;
}

.wm-type,
.wm-status {
    display: inline-block;
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.wm-type-organik {
    color: #4A9A7B;
    background: #E3F8EE;
    border: 1px solid #D1F0E1;
}

.wm-type-anorganik {
    color: #8872CF;
    background: #F0EBFF;
    border: 1px solid #E2D9FC;
}

.wm-type-residu {
    color: #C47791;
    background: #FFF0F5;
    border: 1px solid #F9DCE8;
}

.wm-status-menunggu {
    color: #BF9452;
    background: #FFF4E3;
    border: 1px solid #F7E4C7;
}

.wm-status-diproses {
    color: #668BC9;
    background: #EAF3FF;
    border: 1px solid #D8E8FC;
}

.wm-status-selesai {
    color: #4B9B83;
    background: #E3F8F0;
    border: 1px solid #D0F0E3;
}

/* =====================================================
   ACTION BUTTONS
===================================================== */

.wm-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.wm-actions a,
.wm-actions button {
    width: 31px;
    height: 31px;
    display: grid;
    place-items: center;
    border: 1px solid #E8E1F3;
    border-radius: 9px;
    background: white;
    color: #8D78D5;
    cursor: pointer;
    font-size: 12px;
    transition: transform .2s ease, background .2s ease;
}

.wm-actions a:hover,
.wm-actions button:hover {
    transform: translateY(-2px);
    background: #F1ECFF;
}

.wm-actions form {
    margin: 0;
}

.wm-actions .wm-delete {
    color: #D8799B;
}

.wm-actions .wm-delete:hover {
    background: #FFF0F5;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.wm-empty {
    padding: 55px 20px !important;
    text-align: center;
    color: #A39AAF !important;
}

.wm-empty strong {
    display: block;
    margin-bottom: 9px;
    color: #71618E;
    font-size: 14px;
}

.wm-empty-star {
    display: block;
    margin-bottom: 10px;
    color: #B7A2F1;
    font-size: 24px;
}

/* =====================================================
   PAGINATION
===================================================== */

.wm-pagination {
    padding: 18px 23px;
    border-top: 1px solid #F0EBF8;
    background: linear-gradient(90deg, #FFFFFF, #FCFAFF);
}

.wm-pagination nav {
    font-size: 11px;
}

.wm-pagination nav p {
    color: #9D93AE;
}

/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes wm-twinkle {
    0%, 100% {
        opacity: .7;
        transform: scale(.9);
    }
    50% {
        opacity: 1;
        transform: scale(1.13);
    }
}

@keyframes wm-planet-float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-7px);
    }
}

@keyframes wm-fade-up {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1100px) {
    .wm-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .wm-filter-toolbar {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .wm-filter-toolbar input:first-child {
        grid-column: span 2;
    }

    .wm-hero-art {
        right: 10px;
        opacity: .75;
    }

    .wm-hero-content {
        max-width: 60%;
    }
}

@media (max-width: 700px) {
    .waste-management {
        gap: 17px;
    }

    .wm-hero {
        min-height: 245px;
        align-items: flex-start;
        flex-direction: column;
        padding: 25px 23px;
        gap: 17px;
    }

    .wm-hero-content {
        max-width: 100%;
    }

    .wm-hero h2 {
        font-size: 25px;
        max-width: 330px;
    }

    .wm-hero p {
        max-width: 300px;
    }

    .wm-hero-art {
        right: -40px;
        top: 48%;
        opacity: .27;
        transform: translateY(-50%) scale(.85);
    }

    .wm-hero-add {
        padding: 12px 15px;
    }

    .wm-stat-grid {
        gap: 11px;
    }

    .wm-stat {
        padding: 16px;
        border-radius: 17px;
    }

    .wm-stat h3 {
        font-size: 23px;
    }

    .wm-stat-label {
        font-size: 8px;
    }

    .wm-status-panel {
        padding: 19px;
    }

    .wm-status-legend {
        gap: 12px 18px;
    }

    .wm-inventory-header {
        padding: 20px 17px;
    }

    .wm-filter-toolbar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        padding: 0 17px 17px;
    }

    .wm-filter-toolbar input:first-child {
        grid-column: span 2;
    }

    .wm-filter-toolbar button,
    .wm-filter-toolbar a {
        width: 100%;
    }
}

@media (max-width: 400px) {
    .wm-stat-grid {
        grid-template-columns: 1fr;
    }

    .wm-stat {
        padding: 17px;
    }

    .wm-stat h3 {
        font-size: 25px;
    }

    .wm-section-heading {
        align-items: flex-start;
    }

    .wm-count {
        font-size: 9px;
        padding: 7px 9px;
    }

    .wm-hero h2 {
        font-size: 23px;
    }
}

/* Respect user motion preferences */
@media (prefers-reduced-motion: reduce) {
    .waste-management *,
    .waste-management *::before,
    .waste-management *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="waste-management">

    <div class="wm-page-glow"></div>
    <div class="wm-page-glow-two"></div>

    {{-- GALAXY HERO BANNER --}}
    <section class="wm-hero">

        <div class="wm-hero-content">

            <div class="wm-hero-eyebrow">
                <span>✦</span>
                SIPEKA / WASTE INVENTORY
                <span>✧</span>
            </div>

            <h2>
                Manajemen Data<br>
                <em>Sampah & Inventaris</em>
            </h2>

            <p>
                Kelola pencatatan, klasifikasi, dan pemantauan seluruh data
                sampah dalam satu ruang pengelolaan yang terorganisir.
            </p>

            <div class="wm-hero-bottom">
                <span>✦</span>
                Waste Management System
                <span>✧</span>
                Smart & Sustainable
            </div>

        </div>

        <div class="wm-hero-art">
            <div class="wm-hero-orbit"></div>
            <div class="wm-hero-orbit-two"></div>
            <div class="wm-hero-planet"></div>
            <div class="wm-hero-satellite"></div>
            <span class="wm-hero-star wm-star-one">✦</span>
            <span class="wm-hero-star wm-star-two">✧</span>
            <span class="wm-hero-star wm-star-three">✦</span>
        </div>

        <a href="{{ route('admin.waste.create') }}" class="wm-hero-add">
            <span>＋</span>
            Tambah Sampah Masuk
        </a>

    </section>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="wm-alert wm-alert-success">
            ✦ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="wm-alert wm-alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- STATISTICS --}}
    <section class="wm-stat-grid">

        <div class="wm-stat wm-stat-primary">
            <div class="wm-stat-top">
                <span class="wm-stat-label">TOTAL INVENTARIS</span>
                <span class="wm-stat-icon wm-purple">✦</span>
            </div>
            <h3>{{ number_format($totalRecords) }}</h3>
            <small>Seluruh catatan sampah tersimpan</small>
        </div>

        <div class="wm-stat">
            <div class="wm-stat-top">
                <span class="wm-stat-label">AKUMULASI BERAT</span>
                <span class="wm-stat-icon wm-green">↗</span>
            </div>
            <h3>{{ number_format((float) $totalWeight, 2, ',', '.') }}</h3>
            <small>Total berat sesuai satuan input</small>
        </div>

        <div class="wm-stat">
            <div class="wm-stat-top">
                <span class="wm-stat-label">MENUNGGU</span>
                <span class="wm-stat-icon wm-orange">◷</span>
            </div>
            <h3>{{ number_format($waitingRecords) }}</h3>
            <small>Belum ditangani</small>
        </div>

        <div class="wm-stat">
            <div class="wm-stat-top">
                <span class="wm-stat-label">SELESAI</span>
                <span class="wm-stat-icon wm-blue">✓</span>
            </div>
            <h3>{{ number_format($completedRecords) }}</h3>
            <small>Telah selesai ditangani</small>
        </div>

    </section>

    {{-- STATUS OVERVIEW --}}
    <section class="wm-status-panel">

        <div class="wm-section-heading">
            <div>
                <h3>Distribusi Status Penanganan</h3>
                <p>Perbandingan kondisi seluruh data sampah.</p>
            </div>

            <span class="wm-count">
                {{ number_format($totalRecords) }} Data
            </span>
        </div>

        <div class="wm-status-bar">

            @if($totalRecords > 0)

                <div class="wm-status-segment wm-segment-waiting"
                     style="width: {{ $waitingPercent }}%"></div>

                <div class="wm-status-segment wm-segment-processing"
                     style="width: {{ $processingPercent }}%"></div>

                <div class="wm-status-segment wm-segment-completed"
                     style="width: {{ $completedPercent }}%"></div>

            @endif

        </div>

        <div class="wm-status-legend">

            <div class="wm-legend">
                <span class="wm-legend-dot wm-segment-waiting"></span>
                Menunggu:
                <strong>{{ number_format($waitingRecords) }}</strong>
            </div>

            <div class="wm-legend">
                <span class="wm-legend-dot wm-segment-processing"></span>
                Diproses:
                <strong>{{ number_format($processingRecords) }}</strong>
            </div>

            <div class="wm-legend">
                <span class="wm-legend-dot wm-segment-completed"></span>
                Selesai:
                <strong>{{ number_format($completedRecords) }}</strong>
            </div>

        </div>

    </section>

    {{-- INVENTORY --}}
    <section class="wm-inventory">

        <div class="wm-inventory-header">

            <div>
                <h3>Daftar Inventaris Sampah</h3>
                <p>Seluruh data penerimaan sampah yang tercatat dalam SIPEKA.</p>
            </div>

            <span class="wm-count">
                {{ $records->total() }} Data
            </span>

        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.waste.index') }}"
              method="GET"
              class="wm-filter-toolbar">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="⌕ Cari kode, nama, sumber..."
            >

            <select name="type">
                <option value="">Semua Kategori</option>
                <option value="organik" {{ request('type') == 'organik' ? 'selected' : '' }}>Organik</option>
                <option value="anorganik" {{ request('type') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                <option value="residu" {{ request('type') == 'residu' ? 'selected' : '' }}>Residu</option>
            </select>

            <select name="status">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <input
                type="date"
                name="date"
                value="{{ request('date') }}"
                title="Tanggal penerimaan"
            >

            <button type="submit" class="wm-filter-button">
                Cari Data
            </button>

            <a href="{{ route('admin.waste.index') }}" class="wm-reset-button">
                ↻ Reset
            </a>

        </form>

        {{-- DATA TABLE --}}
        <div class="wm-table-scroll">

            <table class="wm-table">

                <thead>
                    <tr>
                        <th>KODE</th>
                        <th>INFORMASI SAMPAH</th>
                        <th>TANGGAL</th>
                        <th>KATEGORI</th>
                        <th>BERAT</th>
                        <th>LOKASI SIMPAN</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($records as $record)

                        <tr>

                            <td>
                                <span class="wm-code">
                                    {{ $record->waste_code }}
                                </span>
                            </td>

                            <td>
                                <span class="wm-name">
                                    {{ $record->waste_name }}
                                </span>

                                <span class="wm-source">
                                    Sumber: {{ $record->source }}
                                </span>
                            </td>

                            <td>
                                {{ $record->received_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="wm-type wm-type-{{ $record->waste_type }}">
                                    {{ ucfirst($record->waste_type) }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ number_format((float) $record->weight, 2, ',', '.') }}
                                </strong>
                                {{ $record->unit }}
                            </td>

                            <td>
                                {{ $record->storage_location ?: '-' }}
                            </td>

                            <td>
                                <span class="wm-status wm-status-{{ $record->status }}">
                                    {{ ucfirst($record->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="wm-actions">

                                    <a
                                        href="{{ route('admin.waste.show', $record->id) }}"
                                        title="Detail"
                                    >⌕</a>

                                    <a
                                        href="{{ route('admin.waste.edit', $record->id) }}"
                                        title="Edit"
                                    >✎</a>

                                    <form
                                        action="{{ route('admin.waste.destroy', $record->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data sampah ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="wm-delete"
                                            title="Hapus"
                                        >✕</button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="wm-empty">
                                <span class="wm-empty-star">✧</span>
                                <strong>Belum Ada Data Sampah</strong>
                                Data penerimaan sampah belum tersedia.
                                Silakan tambahkan data sampah pertama.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($records->hasPages())
            <div class="wm-pagination">
                {{ $records->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
