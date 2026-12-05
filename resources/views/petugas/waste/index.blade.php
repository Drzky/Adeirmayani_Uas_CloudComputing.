
@extends('layouts.app')

@section('title', 'Catatan Sampah Saya')
@section('page-title', 'Catatan Sampah Saya')

@section('content')

<style>
/* =========================================================
   SIPEKA ✦ CUTE GALAXY AURORA 3D
   Dreamy pastel • Floating planets • Glass UI • Responsive
========================================================= */

.petugas-waste {
    --lavender: #A78BFA;
    --purple: #8B5CF6;
    --deep-purple: #7055D8;
    --baby-blue: #B9DCFF;
    --sky-blue: #65AEF5;
    --cyan: #72E5F5;
    --pink: #F8B8E0;
    --soft-pink: #FFE4F3;
    --gold: #FFD978;
    --mint: #9AF0D4;
    --ink: #39365D;
    --muted: #9995B7;
    --border: rgba(190, 179, 245, .30);

    max-width: 1400px;
    margin: 0 auto;
    padding: 10px 0 35px;
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    position: relative;
    isolation: isolate;
    perspective: 1200px;
}

/* BACKGROUND GALAXY */

.petugas-waste::before {
    content: "";
    position: fixed;
    inset: -20%;
    z-index: -5;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 8% 12%, rgba(186,159,255,.27), transparent 32%),
        radial-gradient(ellipse at 88% 18%, rgba(117,220,255,.24), transparent 30%),
        radial-gradient(ellipse at 80% 85%, rgba(255,180,222,.22), transparent 32%),
        radial-gradient(ellipse at 30% 90%, rgba(170,244,224,.16), transparent 30%);
    animation: galaxyBg 18s ease-in-out infinite alternate;
}

.petugas-waste::after {
    content: "";
    position: fixed;
    inset: 0;
    z-index: -4;
    pointer-events: none;
    opacity: .45;
    background-image:
        radial-gradient(2px 2px at 12% 20%, #AFA0FF 80%, transparent),
        radial-gradient(2px 2px at 85% 30%, #8BDFFF 80%, transparent),
        radial-gradient(3px 3px at 50% 70%, #FFBCE4 80%, transparent),
        radial-gradient(2px 2px at 70% 90%, #A6F4E0 80%, transparent),
        radial-gradient(2px 2px at 25% 55%, #B4C9FF 80%, transparent);
    animation: galaxyTwinkle 7s ease-in-out infinite alternate;
}

/* HERO */

.pw-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    padding: 35px 38px;
    border-radius: 30px;
    margin-bottom: 25px;
    color: #fff;
    background:
        radial-gradient(ellipse at 10% 100%, rgba(255,170,225,.95), transparent 42%),
        radial-gradient(ellipse at 90% 0%, rgba(120,228,255,.95), transparent 45%),
        radial-gradient(ellipse at 60% 90%, rgba(174,160,255,.9), transparent 42%),
        linear-gradient(125deg, #9A83E8, #A6B9F8 48%, #8DDDF0);
    border: 1px solid rgba(255,255,255,.8);
    box-shadow:
        0 25px 65px rgba(133,115,221,.20),
        0 8px 24px rgba(126,207,242,.16),
        inset 0 1px 1px rgba(255,255,255,.85);
    transform-style: preserve-3d;
}

.pw-hero::before {
    content: "";
    position: absolute;
    inset: -60%;
    z-index: -3;
    background: conic-gradient(
        from 0deg,
        transparent,
        rgba(255,255,255,.18),
        rgba(255,180,228,.35),
        rgba(139,225,255,.35),
        transparent
    );
    filter: blur(35px);
    animation: heroAurora 22s linear infinite;
}

.pw-hero::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -2;
    opacity: .7;
    background-image:
        radial-gradient(3px 3px at 15% 25%, white 80%, transparent),
        radial-gradient(2px 2px at 40% 75%, white 80%, transparent),
        radial-gradient(3px 3px at 60% 20%, #FFF4FB 80%, transparent),
        radial-gradient(2px 2px at 75% 65%, white 80%, transparent),
        radial-gradient(3px 3px at 90% 30%, #E7FFFF 80%, transparent),
        radial-gradient(2px 2px at 25% 85%, #FFF2C4 80%, transparent);
    animation: galaxyTwinkle 4s ease-in-out infinite alternate;
}

.pw-hero-content {
    position: relative;
    z-index: 3;
    transform: translateZ(30px);
}

.pw-hero small {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border: 1px solid rgba(255,255,255,.45);
    border-radius: 30px;
    background: rgba(255,255,255,.20);
    backdrop-filter: blur(14px);
    color: #fff;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.6px;
    text-transform: uppercase;
}

.pw-hero small::before {
    content: "✦";
    color: #FFF5B5;
    text-shadow: 0 0 12px white;
    animation: sparkle 3s infinite;
}

.pw-hero h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(27px, 4vw, 42px);
    font-weight: 900;
    letter-spacing: -1.3px;
    margin: 22px 0 12px;
    color: white;
    text-shadow: 0 4px 20px rgba(105,95,180,.14);
}

.pw-hero h1 span {
    background: linear-gradient(90deg, #fff, #FFF0FB, #E5FCFF);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.pw-hero p {
    max-width: 620px;
    color: rgba(255,255,255,.92);
    font-size: 12px;
    line-height: 1.9;
    margin: 0;
}

.pw-hero-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 25px;
}

.pw-date {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: white;
    font-size: 11px;
    padding: 10px 15px;
    border-radius: 30px;
    background: rgba(255,255,255,.17);
    border: 1px solid rgba(255,255,255,.28);
    backdrop-filter: blur(10px);
}

/* FLOATING SPACE OBJECTS */

.pw-planet {
    position: absolute;
    z-index: 1;
    right: 11%;
    top: 20%;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 28% 25%, #fff, #D8C8FF 15%, #A58BFA 42%, #7A6EDB 72%, #B4E9FF);
    box-shadow:
        inset -20px -20px 35px rgba(93,73,171,.22),
        inset 10px 10px 20px rgba(255,255,255,.7),
        0 0 40px rgba(255,255,255,.65),
        0 0 85px rgba(174,154,255,.4);
    animation: planetFloat 7s ease-in-out infinite;
}

.pw-planet::before {
    content: "";
    position: absolute;
    width: 190px;
    height: 65px;
    left: -30px;
    top: 33px;
    border: 5px solid rgba(255,255,255,.55);
    border-top-color: rgba(255,221,245,.9);
    border-bottom-color: rgba(158,225,255,.7);
    border-radius: 50%;
    transform: rotate(-25deg);
    box-shadow: 0 0 20px rgba(255,255,255,.35);
}

.pw-orbit {
    position: absolute;
    right: 7%;
    top: 12%;
    width: 230px;
    height: 190px;
    border: 1px solid rgba(255,255,255,.42);
    border-radius: 50%;
    transform: rotate(-25deg);
    animation: orbitSpin 24s linear infinite;
}

.pw-orbit::after {
    content: "";
    position: absolute;
    left: 8%;
    top: 20%;
    width: 13px;
    height: 13px;
    border-radius: 50%;
    background: #FFF1B6;
    box-shadow: 0 0 15px #FFF1B6, 0 0 28px #FFD9A0;
}

.pw-star {
    position: absolute;
    color: white;
    z-index: 1;
    font-size: 28px;
    text-shadow: 0 0 15px #fff, 0 0 30px #C5B4FF;
    animation: sparkle 4s ease-in-out infinite;
}

.pw-star.one { right: 35%; top: 23%; }
.pw-star.two { right: 20%; bottom: 20%; font-size: 20px; animation-delay: -2s; }
.pw-star.three { right: 50%; top: 70%; font-size: 16px; animation-delay: -1s; }

/* BUTTON */

.pw-add-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 19px;
    border-radius: 14px;
    background: linear-gradient(135deg, #FFF, #F8F2FF 50%, #E9FAFF);
    color: #7856D8;
    font-size: 11px;
    font-weight: 900;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,.9);
    box-shadow: 0 8px 25px rgba(105,85,180,.14), inset 0 1px 0 white;
    transition: .3s ease;
}

.pw-add-btn:hover {
    transform: translateY(-4px) scale(1.025);
    color: #6949C9;
    box-shadow: 0 14px 30px rgba(105,85,180,.25), 0 0 18px rgba(255,255,255,.35);
}

/* STATS */

.pw-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 16px;
    margin-bottom: 23px;
}

.pw-stat {
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,.78);
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 23px;
    padding: 20px;
    min-width: 0;
    backdrop-filter: blur(18px);
    box-shadow: 0 12px 30px rgba(116,101,184,.08), inset 0 1px 0 white;
    transition: transform .35s, box-shadow .35s;
    transform-style: preserve-3d;
}

.pw-stat::before {
    content: "";
    position: absolute;
    width: 130px;
    height: 130px;
    right: -60px;
    top: -60px;
    border-radius: 50%;
    background: var(--stat-glow, rgba(167,139,250,.2));
    filter: blur(5px);
    transition: .4s;
}

.pw-stat:hover {
    transform: translateY(-7px) rotateX(2deg);
    box-shadow: 0 22px 45px rgba(116,101,184,.15);
}

.pw-stat:hover::before {
    transform: scale(1.4);
}

.pw-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-bottom: 15px;
}

.pw-stat-label {
    color: #938DAF;
    font-size: 10px;
    font-weight: 800;
}

.pw-stat-icon {
    width: 39px;
    height: 39px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 5px 12px rgba(120,100,180,.08);
}

.pw-stat strong {
    display: block;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 28px;
    font-weight: 900;
    color: #40385F;
    letter-spacing: -.5px;
}

.pw-stat small {
    display: block;
    margin-top: 7px;
    color: #A19AB8;
    font-size: 9px;
}

.pw-stat.purple { --stat-glow: rgba(183,156,255,.25); }
.pw-stat.orange { --stat-glow: rgba(255,209,146,.3); }
.pw-stat.blue { --stat-glow: rgba(150,211,255,.3); }
.pw-stat.green { --stat-glow: rgba(154,240,212,.3); }

.pw-stat.purple .pw-stat-icon { background: linear-gradient(135deg,#EDE5FF,#DCD2FF); color: #8059E9; }
.pw-stat.orange .pw-stat-icon { background: linear-gradient(135deg,#FFF1D8,#FFE0B0); color: #D79635; }
.pw-stat.blue .pw-stat-icon { background: linear-gradient(135deg,#E5F4FF,#C9E7FF); color: #438ACF; }
.pw-stat.green .pw-stat-icon { background: linear-gradient(135deg,#E0FFF4,#C5F3E4); color: #259568; }

/* GLASS PANELS */

.pw-toolbar,
.pw-table-card {
    background: rgba(255,255,255,.83);
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 24px;
    backdrop-filter: blur(18px);
    box-shadow: 0 14px 35px rgba(116,101,184,.07), inset 0 1px 0 white;
}

.pw-toolbar {
    padding: 23px;
    margin-bottom: 20px;
}

.pw-toolbar-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 17px;
}

.pw-toolbar-heading h2,
.pw-table-header h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 900;
    color: #49416B;
    margin: 0;
}

.pw-toolbar-heading span,
.pw-table-header p {
    color: #A09AB8;
    font-size: 10px;
    margin: 5px 0 0;
}

.pw-filter-grid {
    display: grid;
    grid-template-columns: minmax(180px,1.6fr) repeat(3,minmax(120px,1fr)) auto;
    gap: 10px;
    align-items: center;
}

.pw-filter-grid input,
.pw-filter-grid select {
    width: 100%;
    min-width: 0;
    padding: 12px 13px;
    border: 1px solid #E7E0F7;
    border-radius: 13px;
    background: linear-gradient(135deg,#FFF,#FBF9FF);
    color: #5C557B;
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    outline: none;
    transition: .25s;
}

.pw-filter-grid input:focus,
.pw-filter-grid select:focus {
    border-color: #AA95F5;
    box-shadow: 0 0 0 4px rgba(167,139,250,.13);
    background: white;
}

.pw-filter-actions {
    display: flex;
    gap: 8px;
}

.pw-filter-btn,
.pw-reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 10px;
    font-weight: 900;
    cursor: pointer;
    text-decoration: none;
    transition: .25s;
    white-space: nowrap;
}

.pw-filter-btn {
    border: 0;
    color: white;
    background: linear-gradient(135deg,#B09AF8,#8B75E9,#86C9F5);
    box-shadow: 0 7px 17px rgba(139,117,233,.2);
}

.pw-filter-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(139,117,233,.3);
    color: white;
}

.pw-reset-btn {
    color: #8175A4;
    border: 1px solid #E6DFF5;
    background: white;
}

.pw-reset-btn:hover {
    background: #F4EFFF;
    color: #7856D8;
}

/* ALERTS */

.pw-alert {
    padding: 14px 18px;
    border-radius: 15px;
    margin-bottom: 17px;
    font-size: 11px;
    backdrop-filter: blur(12px);
    animation: fadeUp .5s ease both;
}

.pw-alert.success {
    background: rgba(226,255,245,.9);
    border: 1px solid #C7F2E2;
    color: #267D6D;
}

.pw-alert.error {
    background: rgba(255,238,244,.9);
    border: 1px solid #F5C6D7;
    color: #C44D69;
}

/* TABLE */

.pw-table-card {
    overflow: hidden;
}

.pw-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding: 23px 25px;
    border-bottom: 1px solid #F0EAF8;
}

.pw-count {
    padding: 9px 14px;
    border-radius: 30px;
    background: linear-gradient(135deg,#F0E8FF,#E4F6FF);
    color: #805CE0;
    font-size: 10px;
    font-weight: 900;
    border: 1px solid rgba(190,179,245,.25);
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
    background: linear-gradient(90deg,#FAF7FF,#F3FAFF,#FFF7FC);
}

.pw-table th {
    padding: 15px 17px;
    color: #9992B3;
    font-size: 9px;
    font-weight: 900;
    text-align: left;
    white-space: nowrap;
    letter-spacing: .7px;
    text-transform: uppercase;
}

.pw-table td {
    padding: 16px 17px;
    border-top: 1px solid #F2EDF8;
    color: #5A5277;
    font-size: 10px;
    vertical-align: middle;
}

.pw-table tbody tr {
    transition: .25s;
}

.pw-table tbody tr:hover {
    background: linear-gradient(90deg,rgba(243,237,255,.55),rgba(232,247,255,.5),rgba(255,239,249,.4));
}

.pw-code {
    color: #8B68E6;
    font-size: 10px;
    font-weight: 900;
    white-space: nowrap;
}

.pw-name {
    color: #484064;
    font-size: 11px;
    font-weight: 900;
    display: block;
    margin-bottom: 5px;
}

.pw-sub {
    color: #A19AB8;
    font-size: 9px;
}

.pw-weight {
    color: #484064;
    font-weight: 900;
    white-space: nowrap;
}

.pw-type,
.pw-status {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 900;
    white-space: nowrap;
    border: 1px solid transparent;
}

.type-organik { color: #259568; background: #E6F8EF; border-color: #C8F2DF; }
.type-anorganik { color: #7657F6; background: #EDEBFF; border-color: #DED5FF; }
.type-residu { color: #D66B6B; background: #FFF0F0; border-color: #F8D7D7; }

.status-menunggu { color: #D79536; background: #FFF5E6; border-color: #FFE3B7; }
.status-diproses { color: #5884D6; background: #EBF2FF; border-color: #D5E5FF; }
.status-selesai { color: #259568; background: #E6F8EF; border-color: #C8F2DF; }

.pw-row-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.pw-action {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    text-decoration: none;
    font-size: 14px;
    border: 1px solid rgba(255,255,255,.8);
    transition: .25s;
    box-shadow: 0 4px 12px rgba(110,90,170,.06);
}

.pw-action.view {
    background: linear-gradient(135deg,#F0E8FF,#E5EFFF);
    color: #7657F6;
}

.pw-action.edit {
    background: linear-gradient(135deg,#E5FFF5,#DFF5FF);
    color: #269A81;
}

.pw-action:hover {
    transform: translateY(-4px) rotate(-5deg) scale(1.08);
    box-shadow: 0 9px 17px rgba(110,90,170,.13);
}

/* EMPTY STATE */

.pw-empty {
    padding: 60px 20px;
    text-align: center;
}

.pw-empty-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 20px;
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg,#F0E8FF,#E0F5FF,#FFEAF6);
    color: #8B68E6;
    font-size: 32px;
    box-shadow: 0 12px 25px rgba(139,117,233,.12);
    animation: planetFloat 5s ease-in-out infinite;
}

.pw-empty h3 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 18px;
    font-weight: 900;
    color: #484064;
    margin-bottom: 9px;
}

.pw-empty p {
    color: #9992B3;
    font-size: 11px;
    margin-bottom: 20px;
    line-height: 1.8;
}

.pw-pagination {
    padding: 19px 22px;
    border-top: 1px solid #F0EAF8;
}

.pw-pagination nav {
    display: flex;
    justify-content: center;
}

.pw-pagination nav p {
    font-size: 10px;
    color: #9992B3;
}

.pw-pagination svg {
    width: 15px;
    height: 15px;
}

/* ANIMATIONS */

@keyframes galaxyBg {
    0% { transform: translate(0,0) scale(1); }
    100% { transform: translate(-3%,2%) scale(1.05); }
}

@keyframes galaxyTwinkle {
    0% { opacity: .45; }
    100% { opacity: 1; }
}

@keyframes heroAurora {
    from { transform: rotate(0deg) scale(1); }
    to { transform: rotate(360deg) scale(1.12); }
}

@keyframes planetFloat {
    0%,100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-14px) rotate(5deg); }
}

@keyframes orbitSpin {
    from { transform: rotate(-25deg); }
    to { transform: rotate(335deg); }
}

@keyframes sparkle {
    0%,100% { opacity: .65; transform: translateY(0) scale(1); }
    50% { opacity: 1; transform: translateY(-12px) scale(1.2); }
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* RESPONSIVE */

@media(max-width: 1100px) {
    .pw-filter-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .pw-filter-grid input:first-child {
        grid-column: 1 / -1;
    }

    .pw-planet {
        width: 100px;
        height: 100px;
    }

    .pw-orbit {
        width: 180px;
        height: 150px;
    }
}

@media(max-width: 750px) {
    .pw-stats {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .pw-hero {
        padding: 27px;
    }

    .pw-planet {
        opacity: .4;
        right: 5%;
    }

    .pw-orbit {
        opacity: .4;
    }
}

@media(max-width: 500px) {
    .petugas-waste {
        padding: 5px 0 25px;
    }

    .pw-hero {
        padding: 23px 19px;
        border-radius: 23px;
    }

    .pw-hero h1 {
        font-size: 25px;
    }

    .pw-hero p {
        font-size: 11px;
    }

    .pw-stats {
        gap: 10px;
    }

    .pw-stat {
        padding: 15px;
        border-radius: 18px;
    }

    .pw-stat strong {
        font-size: 23px;
    }

    .pw-toolbar {
        padding: 17px;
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

    .pw-table-header {
        padding: 18px;
    }

    .pw-planet {
        width: 65px;
        height: 65px;
        opacity: .25;
    }

    .pw-orbit {
        width: 110px;
        height: 85px;
        opacity: .2;
    }
}

@media(prefers-reduced-motion: reduce) {
    .petugas-waste *,
    .petugas-waste::before,
    .petugas-waste::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="petugas-waste">

    {{-- HERO GALAXY --}}
    <section class="pw-hero">

        <div class="pw-planet"></div>
        <div class="pw-orbit"></div>
        <div class="pw-star one">✦</div>
        <div class="pw-star two">✧</div>
        <div class="pw-star three">✦</div>

        <div class="pw-hero-content">

            <small>SIPEKA ✦ COSMIC WASTE MANAGEMENT</small>

            <h1>Catatan <span>Sampah Saya</span> ♡</h1>

            <p>
                Kelola seluruh catatan penerimaan sampah yang telah kamu input.
                Pantau status penanganan dan pastikan setiap data tercatat
                dengan benar dalam sistem SIPEKA.
            </p>

            <div class="pw-hero-bottom">

                <div class="pw-date">
                    ◷ {{ now()->translatedFormat('l, d F Y') }}
                </div>

                <a href="{{ route('petugas.waste.create') }}" class="pw-add-btn">
                    <span>＋</span> Catat Sampah Baru
                    <span>✦</span>
                </a>

            </div>
        </div>
    </section>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="pw-alert success">
            ✦ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="pw-alert error">
            ♡ {{ session('error') }}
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
            <small>✦ Seluruh data milikmu</small>
        </div>

        <div class="pw-stat orange">
            <div class="pw-stat-top">
                <span class="pw-stat-label">Menunggu</span>
                <div class="pw-stat-icon">◷</div>
            </div>
            <strong>{{ number_format($waitingRecords) }}</strong>
            <small>✦ Belum ditangani</small>
        </div>

        <div class="pw-stat blue">
            <div class="pw-stat-top">
                <span class="pw-stat-label">Dalam Proses</span>
                <div class="pw-stat-icon">↻</div>
            </div>
            <strong>{{ number_format(max(0, $totalRecords - $waitingRecords - $completedRecords)) }}</strong>
            <small>✦ Sedang ditangani</small>
        </div>

        <div class="pw-stat green">
            <div class="pw-stat-top">
                <span class="pw-stat-label">Selesai</span>
                <div class="pw-stat-icon">✓</div>
            </div>
            <strong>{{ number_format($completedRecords) }}</strong>
            <small>✦ Penanganan selesai</small>
        </div>

    </section>

    {{-- FILTER --}}
    <section class="pw-toolbar">

        <div class="pw-toolbar-heading">
            <h2>✧ Temukan Catatan</h2>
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
                        ✦ Cari Data
                    </button>

                    <a href="{{ route('petugas.waste.index') }}" class="pw-reset-btn">
                        ↻ Reset
                    </a>
                </div>

            </div>
        </form>

    </section>

    {{-- DAFTAR DATA --}}
    <section class="pw-table-card">

        <div class="pw-table-header">
            <div>
                <h2>✧ Riwayat Pencatatan Sampah</h2>
                <p>Daftar sampah yang telah kamu masukkan ke sistem.</p>
            </div>

            <span class="pw-count">
                ✦ {{ $records->total() }} Data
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
                        ↻ Reset Pencarian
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
