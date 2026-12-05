
@extends('layouts.app')

@section('title', 'Pemilahan Sampah')

@section('content')

<style>
/* =========================================================
   SIPEKA GALAXY WOW ULTRA
   Galaxy Purple • Sky Blue • Pink • Glass • 3D
   Lightweight CSS animations
========================================================= */

.sorting-page {
    --purple: #8061ED;
    --purple2: #A18BFF;
    --blue: #65AEF5;
    --pink: #EFA9D5;
    --mint: #55CFA7;
    --orange: #F0AD67;
    --text: #352E59;
    --muted: #85819F;

    position: relative;
    isolation: isolate;
    padding: 12px 4px 35px;
    color: var(--text);
    overflow: hidden;

    background:
        radial-gradient(ellipse at 8% 5%, rgba(153,125,255,.20), transparent 34%),
        radial-gradient(ellipse at 95% 10%, rgba(107,195,255,.22), transparent 34%),
        radial-gradient(ellipse at 55% 60%, rgba(255,168,220,.13), transparent 42%),
        radial-gradient(ellipse at 15% 90%, rgba(183,161,255,.15), transparent 40%);
}

.sorting-page *,
.sorting-page *::before,
.sorting-page *::after {
    box-sizing: border-box;
}

/* GALAXY STARFIELD */

.sorting-page::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;

    background-image:
        radial-gradient(circle, rgba(130,100,235,.25) 1px, transparent 1.8px),
        radial-gradient(circle, rgba(100,180,255,.22) 1px, transparent 2px),
        radial-gradient(circle, rgba(255,160,220,.2) 1.5px, transparent 2px);

    background-size: 70px 70px, 115px 115px, 165px 165px;
    opacity: .6;
}

/* HEADING */

.sort-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;

    margin-bottom: 28px;
    animation: galaxyEnter .7s ease both;
}

.sort-heading h1 {
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 950;
    letter-spacing: -1px;
    margin: 0 0 9px;

    background: linear-gradient(
        100deg,
        #6847DE,
        #9774FA 40%,
        #55A8ED 75%,
        #D47DC3
    );

    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;

    filter: drop-shadow(0 4px 12px rgba(130,95,230,.12));
}

.sort-heading p {
    color: #777594;
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

/* ADD BUTTON */

.sort-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    padding: 14px 22px;
    border-radius: 15px;

    background: linear-gradient(115deg, #8060F0, #65AEF5, #A18BFF);
    background-size: 200% 200%;

    color: white !important;
    font-size: 12px;
    font-weight: 900;
    text-decoration: none !important;

    border: 1px solid rgba(255,255,255,.65);

    box-shadow:
        0 10px 25px rgba(119,92,225,.28),
        inset 0 1px 0 rgba(255,255,255,.45);

    transition: transform .25s ease, box-shadow .25s ease;
}

.sort-add-btn:hover {
    transform: translateY(-5px) scale(1.02);

    box-shadow:
        0 15px 32px rgba(119,92,225,.35),
        0 0 18px rgba(132,112,244,.18);

    color: white !important;
}

.sort-add-icon {
    display: grid;
    place-items: center;

    width: 25px;
    height: 25px;

    border-radius: 9px;
    background: rgba(255,255,255,.22);

    font-size: 20px;
    line-height: 1;
}

/* =========================================================
   HERO GALAXY
========================================================= */

.sort-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;

    min-height: 260px;
    padding: 38px 40px;

    margin-bottom: 32px;

    border-radius: 30px;

    background:
        radial-gradient(circle at 70% 15%, rgba(255,255,255,.25), transparent 25%),
        radial-gradient(circle at 95% 90%, rgba(255,190,230,.3), transparent 30%),
        linear-gradient(125deg, #7561E9 0%, #829EF4 42%, #74C9E9 76%, #9BBAF8 100%);

    border: 1px solid rgba(255,255,255,.8);

    box-shadow:
        0 20px 45px rgba(112,92,208,.23),
        0 5px 15px rgba(115,160,230,.15),
        inset 0 2px 0 rgba(255,255,255,.6);

    animation: galaxyEnter .8s ease both;
}

/* HERO ORBITAL BACKGROUND */

.sort-hero::before {
    content: "";
    position: absolute;

    width: 430px;
    height: 430px;

    top: -210px;
    right: -75px;

    border-radius: 50%;

    background:
        radial-gradient(circle at center,
            rgba(255,255,255,.15) 0 25%,
            rgba(255,255,255,.08) 26% 38%,
            transparent 39% 45%,
            rgba(255,255,255,.12) 46% 48%,
            transparent 49%);

    z-index: -1;
    pointer-events: none;
}

/* LIGHT BEAM */

.sort-hero::after {
    content: "";
    position: absolute;

    width: 200%;
    height: 100%;

    top: 0;
    left: -100%;

    background: linear-gradient(
        110deg,
        transparent 35%,
        rgba(255,255,255,.1) 50%,
        transparent 65%
    );

    transform: skewX(-15deg);
    animation: galaxyBeam 8s ease-in-out infinite;

    z-index: 0;
    pointer-events: none;
}

.sort-hero-content {
    position: relative;
    z-index: 2;
    max-width: 680px;
}

.sort-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    color: #F7F5FF;

    font-size: 10px;
    font-weight: 950;
    letter-spacing: 2.5px;
}

.sort-hero-label .label-star {
    display: inline-grid;
    place-items: center;

    width: 24px;
    height: 24px;

    border-radius: 9px;
    background: rgba(255,255,255,.2);

    font-size: 14px;
}

.sort-hero h2 {
    color: #FFFFFF;

    font-size: clamp(25px, 3.2vw, 37px);
    font-weight: 950;
    line-height: 1.2;
    letter-spacing: -.7px;

    margin: 17px 0 14px;

    text-shadow:
        0 3px 15px rgba(58,48,130,.15),
        0 0 25px rgba(255,255,255,.1);
}

.sort-hero p {
    max-width: 600px;

    color: #F8F7FF;
    font-size: 13px;
    line-height: 1.9;

    margin: 0;
}

.sort-hero-status {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    margin-top: 22px;
    padding: 10px 15px;

    border-radius: 30px;

    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.4);

    box-shadow: inset 0 1px 0 rgba(255,255,255,.2);

    color: white;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .4px;
}

.sort-hero-status span {
    width: 8px;
    height: 8px;

    border-radius: 50%;
    background: #76FFD0;

    box-shadow: 0 0 12px #76FFD0;

    animation: galaxyPulse 1.5s ease infinite;
}

/* =========================================================
   3D GALAXY PLANET
========================================================= */

.sort-galaxy {
    position: relative;

    width: 205px;
    height: 205px;

    flex-shrink: 0;

    display: grid;
    place-items: center;

    z-index: 2;

    perspective: 600px;
}

.sort-galaxy-orbit {
    position: absolute;

    width: 195px;
    height: 75px;

    border: 2px solid rgba(255,255,255,.7);
    border-radius: 50%;

    transform: rotate(-25deg);

    box-shadow:
        0 0 12px rgba(255,255,255,.1),
        inset 0 0 12px rgba(255,255,255,.08);

    animation: galaxyOrbit 10s linear infinite;
}

.sort-galaxy-orbit-two {
    width: 180px;
    height: 100px;

    border-color: rgba(255,220,250,.6);

    transform: rotate(40deg);
    animation-direction: reverse;
    animation-duration: 13s;
}

.sort-galaxy-orbit-three {
    width: 155px;
    height: 155px;

    border: 1px dashed rgba(255,255,255,.4);

    animation-duration: 20s;
}

.sort-planet {
    position: relative;

    width: 112px;
    height: 112px;

    border-radius: 50%;

    background:
        radial-gradient(circle at 30% 25%, #FFFFFF 0%, #F0E9FF 10%, transparent 30%),
        radial-gradient(circle at 70% 75%, #C4B0FF 0%, transparent 35%),
        linear-gradient(145deg, #A7DFFF 0%, #BCA9FF 40%, #F4C4E6 75%, #8CCBF9 100%);

    box-shadow:
        0 0 30px rgba(255,255,255,.3),
        0 0 55px rgba(195,160,255,.35),
        inset -15px -18px 25px rgba(94,82,185,.2),
        inset 10px 10px 20px rgba(255,255,255,.7);

    animation: galaxyFloat 4s ease-in-out infinite;
}

.sort-planet::before {
    content: "";

    position: absolute;

    width: 140px;
    height: 42px;

    top: 36px;
    left: -14px;

    border-radius: 50%;

    border: 5px solid rgba(255,255,255,.6);

    transform: rotate(-25deg);

    box-shadow:
        0 0 12px rgba(255,255,255,.3),
        inset 0 0 8px rgba(255,255,255,.2);
}

.sort-planet::after {
    content: "✦";

    position: absolute;

    top: -20px;
    right: -35px;

    color: white;

    font-size: 25px;

    text-shadow: 0 0 15px white;

    animation: galaxySparkle 2.5s ease-in-out infinite;
}

.sort-planet-core {
    position: absolute;

    width: 54px;
    height: 54px;

    top: 29px;
    left: 29px;

    display: grid;
    place-items: center;

    border-radius: 19px;

    background: rgba(255,255,255,.45);
    border: 1px solid rgba(255,255,255,.6);

    backdrop-filter: blur(5px);

    font-size: 28px;

    box-shadow: 0 4px 12px rgba(110,85,190,.12);
}

.sort-star {
    position: absolute;

    color: white;

    font-size: 18px;

    text-shadow: 0 0 12px white;

    animation: galaxySparkle 3s ease-in-out infinite;
}

.sort-star-one {
    top: 15px;
    left: 12px;
}

.sort-star-two {
    bottom: 15px;
    right: 8px;

    font-size: 22px;
    animation-delay: .8s;
}

.sort-star-three {
    bottom: 38px;
    left: 2px;

    font-size: 12px;
    animation-delay: 1.5s;
}

/* =========================================================
   SECTION HEAD
========================================================= */

.sort-section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;

    margin-bottom: 20px;
}

.sort-section-head h3 {
    color: #44366F;

    font-size: 19px;
    font-weight: 950;

    margin: 0 0 7px;
}

.sort-section-head p {
    color: #8583A1;

    font-size: 11px;
    margin: 0;
}

.sort-section-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 10px 15px;

    border-radius: 30px;

    background: linear-gradient(110deg, #F1EDFF, #EAF5FF);

    border: 1px solid #DED5FF;

    color: #7857D9;

    font-size: 10px;
    font-weight: 950;

    box-shadow: 0 5px 12px rgba(117,97,207,.06);
}

/* =========================================================
   FLOATING STAT CARDS
========================================================= */

.sort-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 20px;

    margin-bottom: 32px;
}

.sort-stat {
    position: relative;
    isolation: isolate;

    overflow: hidden;

    min-height: 185px;

    padding: 25px;

    border-radius: 24px;

    background:
        linear-gradient(145deg, rgba(255,255,255,.98), rgba(247,244,255,.92));

    border: 1px solid rgba(225,216,255,.9);

    box-shadow:
        0 12px 25px rgba(117,97,207,.1),
        0 3px 8px rgba(117,97,207,.04),
        inset 0 1px 0 white;

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        border-color .3s ease;

    animation: galaxyEnter .8s ease both;
}

.sort-stat:nth-child(2) {
    animation-delay: .1s;
}

.sort-stat:nth-child(3) {
    animation-delay: .2s;
}

.sort-stat::before {
    content: "";

    position: absolute;

    width: 180px;
    height: 180px;

    right: -55px;
    bottom: -85px;

    border-radius: 50%;

    background: var(--stat-glow);

    filter: blur(15px);

    z-index: -1;
}

.sort-stat::after {
    content: "";

    position: absolute;

    width: 140px;
    height: 140px;

    right: -25px;
    bottom: -70px;

    border-radius: 50%;

    border: 1px solid var(--stat-ring);
    box-shadow: 0 0 25px var(--stat-glow);

    z-index: -1;
}

.sort-stat:nth-child(1) {
    --stat-accent: #8061ED;
    --stat-glow: rgba(128,97,237,.2);
    --stat-ring: rgba(128,97,237,.25);
}

.sort-stat:nth-child(2) {
    --stat-accent: #D99A50;
    --stat-glow: rgba(240,173,103,.2);
    --stat-ring: rgba(240,173,103,.3);
}

.sort-stat:nth-child(3) {
    --stat-accent: #36B99A;
    --stat-glow: rgba(85,207,167,.22);
    --stat-ring: rgba(85,207,167,.3);
}

.sort-stat:hover {
    transform: translateY(-8px) perspective(800px) rotateX(3deg);

    border-color: var(--stat-accent);

    box-shadow:
        0 20px 35px rgba(117,97,207,.17),
        0 0 20px var(--stat-glow),
        inset 0 1px 0 white;
}

.sort-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.sort-stat-label {
    color: #777594;

    font-size: 11px;
    font-weight: 900;
    letter-spacing: .5px;
}

.sort-stat-icon {
    position: relative;

    display: grid;
    place-items: center;

    width: 54px;
    height: 54px;

    border-radius: 18px;

    background:
        linear-gradient(145deg, #FFFFFF, #E9E1FF);

    border: 1px solid #E5DFFF;

    box-shadow:
        0 7px 15px rgba(117,97,207,.12),
        inset 0 1px 0 white;

    font-size: 25px;

    transition: transform .3s ease;
}

.sort-stat:hover .sort-stat-icon {
    transform: translateY(-4px) rotate(-8deg);
}

.sort-stat h2 {
    color: var(--stat-accent);

    font-size: clamp(30px, 3.5vw, 40px);
    font-weight: 950;

    margin: 20px 0 7px;

    line-height: 1;

    text-shadow: 0 5px 15px var(--stat-glow);
}

.sort-stat small {
    display: block;

    color: #8583A1;

    font-size: 10px;
    line-height: 1.8;
}

/* =========================================================
   HISTORY PANEL
========================================================= */

.sort-panel {
    position: relative;
    isolation: isolate;

    overflow: hidden;

    padding: 28px;

    border-radius: 26px;

    background:
        linear-gradient(145deg, rgba(255,255,255,.98), rgba(249,247,255,.95));

    border: 1px solid #E3DAFF;

    box-shadow:
        0 15px 35px rgba(117,97,207,.1),
        inset 0 1px 0 white;

    animation: galaxyEnter .8s ease both;
}

.sort-panel::before {
    content: "";

    position: absolute;

    width: 300px;
    height: 300px;

    top: -170px;
    right: -120px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(165,145,255,.16), transparent 70%);

    z-index: -1;
}

.sort-panel::after {
    content: "";

    position: absolute;

    width: 240px;
    height: 240px;

    bottom: -180px;
    left: -100px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(125,202,255,.13), transparent 70%);

    z-index: -1;
}

.sort-panel-head {
    position: relative;
    z-index: 1;

    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;

    margin-bottom: 25px;
}

.sort-panel-title {
    display: flex;
    align-items: center;
    gap: 14px;
}

.sort-panel-title-icon {
    display: grid;
    place-items: center;

    width: 55px;
    height: 55px;

    border-radius: 18px;

    background: linear-gradient(145deg, #EDE6FF, #E4F4FF);

    border: 1px solid #E2D9FF;

    box-shadow:
        0 8px 18px rgba(117,97,207,.1),
        inset 0 1px 0 white;

    font-size: 25px;
}

.sort-panel-title h3 {
    color: #44366F;

    font-size: 17px;
    font-weight: 950;

    margin: 0 0 6px;
}

.sort-panel-title p {
    color: #8583A1;

    font-size: 11px;
    line-height: 1.6;

    margin: 0;
}

.sort-panel-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 10px 15px;

    border-radius: 30px;

    background: linear-gradient(110deg, #F1EDFF, #EAF5FF);

    border: 1px solid #DED5FF;

    color: #7156D9;

    font-size: 10px;
    font-weight: 950;
}

/* TABLE WRAPPER */

.sort-table-wrap {
    position: relative;
    z-index: 1;

    overflow-x: auto;

    border-radius: 16px;

    border: 1px solid #E8E2F8;

    background: rgba(255,255,255,.8);
}

.sort-table {
    width: 100%;
    min-width: 760px;

    border-collapse: separate;
    border-spacing: 0;
}

/* TABLE HEADER */

.sort-table thead th {
    padding: 17px 15px;

    background:
        linear-gradient(110deg, #EAE3FF 0%, #E6EEFF 50%, #E4F5FF 100%);

    color: #6E55C7;

    font-size: 10px;
    font-weight: 950;

    text-transform: uppercase;
    letter-spacing: .8px;

    text-align: left;

    border-bottom: 1px solid #DED5F8;
    white-space: nowrap;
}

.sort-table thead th:first-child {
    border-radius: 15px 0 0 0;
}

.sort-table thead th:last-child {
    border-radius: 0 15px 0 0;
}

/* TABLE BODY */

.sort-table tbody td {
    padding: 17px 15px;

    color: #514B70;

    font-size: 12px;

    border-bottom: 1px solid #F0ECFA;

    background: rgba(255,255,255,.75);

    transition:
        background .2s ease,
        box-shadow .2s ease;
}

.sort-table tbody tr:last-child td {
    border-bottom: 0;
}

.sort-table tbody tr:hover td {
    background: linear-gradient(100deg, #F9F6FF, #F2FAFF);

    box-shadow: inset 0 1px 0 rgba(255,255,255,.9);
}

/* CODE */

.sort-code {
    display: inline-block;

    padding: 8px 11px;

    border-radius: 10px;

    background: linear-gradient(110deg, #F1EDFF, #EAF5FF);

    border: 1px solid #DED5FF;

    color: #7458E8;

    font-size: 11px;
    font-weight: 950;

    white-space: nowrap;
}

.sort-date {
    color: #777594;

    font-size: 11px;
    font-weight: 700;

    white-space: nowrap;
}

.sort-waste-name {
    color: #44366F;
    font-weight: 900;
}

.sort-type {
    display: inline-block;

    padding: 8px 12px;

    border-radius: 30px;

    font-size: 10px;
    font-weight: 900;

    background: #EAF5FF;
    color: #438FD7;

    border: 1px solid #D1E8FF;
}

.sort-weight {
    color: #7458E8;

    font-size: 12px;
    font-weight: 950;

    white-space: nowrap;
}

/* STATUS */

.sort-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 8px 12px;

    border-radius: 30px;

    font-size: 10px;
    font-weight: 900;

    border: 1px solid transparent;

    white-space: nowrap;
}

.sort-status::before {
    content: "";

    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: currentColor;
}

.sort-status.status-menunggu {
    background: #FFF3D8;
    color: #A66A00;
    border-color: #F9E4B9;
}

.sort-status.status-diproses {
    background: #EEE9FF;
    color: #6848D8;
    border-color: #DCD2FF;
}

.sort-status.status-selesai {
    background: #DDF8F1;
    color: #16866F;
    border-color: #BCEBDD;
}

.sort-status.status-default {
    background: #F2F2F9;
    color: #777D9B;
    border-color: #E5E5F0;
}

/* DETAIL */

.sort-detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 9px 13px;

    border-radius: 10px;

    background: linear-gradient(110deg, #F1EDFF, #EAF5FF);

    border: 1px solid #DED5FF;

    color: #7458E8 !important;

    font-size: 10px;
    font-weight: 950;

    text-decoration: none !important;

    box-shadow: 0 4px 9px rgba(117,97,207,.06);

    transition: transform .2s ease, box-shadow .2s ease;
}

.sort-detail-btn:hover {
    transform: translateY(-3px);

    box-shadow: 0 8px 16px rgba(117,97,207,.16);

    color: #6243D5 !important;
}

.sort-detail-btn span {
    font-size: 14px;
}

/* EMPTY STATE */

.sort-empty {
    text-align: center;

    padding: 55px 20px !important;

    color: #8583A1 !important;
}

.sort-empty-icon {
    width: 75px;
    height: 75px;

    display: grid;
    place-items: center;

    margin: 0 auto 18px;

    border-radius: 25px;

    background: linear-gradient(145deg, #F1EDFF, #EAF5FF);

    border: 1px solid #DED5FF;

    box-shadow:
        0 12px 25px rgba(117,97,207,.1),
        inset 0 1px 0 white;

    font-size: 32px;
}

.sort-empty h4 {
    color: #44366F;

    font-size: 16px;
    font-weight: 950;

    margin: 0 0 10px;
}

.sort-empty p {
    color: #8583A1;

    font-size: 11px;
    line-height: 1.8;

    margin: 0;
}

/* =========================================================
   ANIMATION
========================================================= */

@keyframes galaxyEnter {
    from {
        opacity: 0;
        transform: translateY(18px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes galaxyFloat {
    0%, 100% {
        transform: translateY(0) rotate(-3deg);
    }

    50% {
        transform: translateY(-9px) rotate(3deg);
    }
}

@keyframes galaxyOrbit {
    from {
        transform: rotate(-25deg);
    }

    to {
        transform: rotate(335deg);
    }
}

@keyframes galaxySparkle {
    0%, 100% {
        opacity: .65;
        transform: scale(.8);
    }

    50% {
        opacity: 1;
        transform: scale(1.2);
    }
}

@keyframes galaxyPulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }

    50% {
        opacity: .4;
        transform: scale(.75);
    }
}

@keyframes galaxyBeam {
    0%, 15% {
        left: -100%;
    }

    65%, 100% {
        left: 100%;
    }
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 1000px) {
    .sort-hero {
        padding: 30px;
    }

    .sort-galaxy {
        transform: scale(.85);
        margin: -10px;
    }

    .sort-stats {
        gap: 14px;
    }

    .sort-stat {
        padding: 20px;
    }
}

@media(max-width: 750px) {
    .sort-stats {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }

    .sort-hero {
        min-height: unset;
    }

    .sort-galaxy {
        transform: scale(.7);
        margin: -25px;
    }

    .sort-panel {
        padding: 20px;
    }
}

@media(max-width: 550px) {
    .sort-heading {
        align-items: flex-start;
    }

    .sort-add-btn {
        width: 100%;
    }

    .sort-hero {
        padding: 25px;
        border-radius: 22px;
    }

    .sort-hero h2 {
        font-size: 25px;
    }

    .sort-hero p {
        font-size: 12px;
    }

    .sort-galaxy {
        display: none;
    }

    .sort-stats {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .sort-stat {
        min-height: unset;
        padding: 21px;
        border-radius: 19px;
    }

    .sort-stat h2 {
        font-size: 32px;
    }

    .sort-section-head h3 {
        font-size: 16px;
    }

    .sort-panel {
        padding: 15px;
        border-radius: 19px;
    }

    .sort-panel-title-icon {
        width: 45px;
        height: 45px;
        border-radius: 15px;
    }

    .sort-panel-title h3 {
        font-size: 14px;
    }
}

/* REDUCE MOTION */

@media(prefers-reduced-motion: reduce) {
    .sorting-page *,
    .sorting-page *::before,
    .sorting-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="sorting-page">

    {{-- PAGE HEADING --}}

    <div class="sort-heading">

        <div>
            <h1>Pemilahan Sampah</h1>

            <p>
                Catat, kelola, dan pantau aktivitas pemilahan sampah
                untuk lingkungan yang lebih bersih.
            </p>
        </div>

        <a
            href="{{ route('petugas.pemilahan.create') }}"
            class="sort-add-btn"
        >
            <span class="sort-add-icon">+</span>
            Tambah Pemilahan
        </a>

    </div>

    {{-- GALAXY HERO --}}

    <div class="sort-hero">

        <div class="sort-hero-content">

            <div class="sort-hero-label">
                SIPEKA • WASTE SORTING SYSTEM
            </div>

            <h2>
                Sortir Hari Ini,<br>
                Selamatkan Bumi! ♻️
            </h2>

            <p>
                Setiap sampah yang dipilah adalah langkah kecil
                menuju lingkungan yang lebih sehat.
                Pantau semua aktivitas pemilahanmu dalam satu ruang
                kerja yang lebih nyaman.
            </p>

            <div class="sort-hero-status">
                <span></span>
                PETUGAS SIPEKA - AKTIVITAS PEMILAHAN
            </div>

        </div>

        {{-- GALAXY PLANET --}}

        <div class="sort-galaxy">

            <div class="sort-galaxy-orbit"></div>
            <div class="sort-galaxy-orbit sort-galaxy-orbit-two"></div>
            <div class="sort-galaxy-orbit sort-galaxy-orbit-three"></div>

            <div class="sort-planet">
                <div class="sort-planet-core">
                    ♻️
                </div>
            </div>

            <div class="sort-star sort-star-one">✦</div>
            <div class="sort-star sort-star-two">✧</div>
            <div class="sort-star sort-star-three">✦</div>

        </div>

    </div>

    {{-- STATISTICS HEADER --}}

    <div class="sort-section-head">

        <div>
            <h3>Ringkasan Aktivitas Saya</h3>

            <p>
                Statistik pemilahan sampah berdasarkan aktivitas akunmu.
            </p>
        </div>

        <div class="sort-section-tag">
            DATA AKTUAL
        </div>

    </div>

    {{-- STAT CARDS --}}

    <div class="sort-stats">

        {{-- TOTAL --}}

        <div class="sort-stat">

            <div class="sort-stat-top">

                <span class="sort-stat-label">
                    TOTAL PEMILAHAN
                </span>

                <div class="sort-stat-icon">
                    ♻️
                </div>

            </div>

            <h2>
                {{ number_format($totalSortings ?? $sortings->count()) }}
            </h2>

            <small>
                Total aktivitas pemilahan yang tercatat
            </small>

        </div>

        {{-- WAITING --}}

        <div class="sort-stat">

            <div class="sort-stat-top">

                <span class="sort-stat-label">
                    MENUNGGU
                </span>

                <div class="sort-stat-icon">
                    ⏳
                </div>

            </div>

            <h2>
                {{ number_format($waitingSortings ?? $sortings->where('status', 'menunggu')->count()) }}
            </h2>

            <small>
                Aktivitas yang menunggu penanganan
            </small>

        </div>

        {{-- TOTAL WEIGHT --}}

        <div class="sort-stat">

            <div class="sort-stat-top">

                <span class="sort-stat-label">
                    TOTAL BERAT DIPILAH
                </span>

                <div class="sort-stat-icon">
                    ⚖️
                </div>

            </div>

            <h2>
                {{ number_format((float) ($totalWeight ?? $sortings->sum('weight')), 2, ',', '.') }}
            </h2>

            <small>
                Kilogram sampah yang telah tercatat
            </small>

        </div>

    </div>

    {{-- HISTORY TABLE --}}

    <div class="sort-panel">

        <div class="sort-panel-head">

            <div class="sort-panel-title">

                <div class="sort-panel-title-icon">
                    📋
                </div>

                <div>
                    <h3>Riwayat Pemilahan Saya</h3>

                    <p>
                        Pantau seluruh aktivitas pemilahan yang telah dicatat
                    </p>
                </div>

            </div>

            <div class="sort-panel-count">
                 {{ $sortings->count() }} DATA
            </div>

        </div>

        <div class="sort-table-wrap">

            <table class="sort-table">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Nama Sampah</th>
                        <th>Jenis</th>
                        <th>Berat</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($sortings as $sorting)

                        @php
                            $statusClass = in_array($sorting->status, [
                                'menunggu',
                                'diproses',
                                'selesai'
                            ]) ? 'status-' . $sorting->status : 'status-default';
                        @endphp

                        <tr>

                            <td>
                                <span class="sort-code">
                                    {{ $sorting->sorting_code }}
                                </span>
                            </td>

                            <td>
                                <span class="sort-date">
                                    {{ $sorting->sorting_date?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="sort-waste-name">
                                    {{ $sorting->wasteRecord->waste_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="sort-type">
                                    {{ ucfirst($sorting->waste_type ?? '-') }}
                                </span>
                            </td>

                            <td>
                                <span class="sort-weight">
                                    {{ number_format((float) $sorting->weight, 2, ',', '.') }} kg
                                </span>
                            </td>

                            <td>
                                <span class="sort-status {{ $statusClass }}">
                                    {{ ucfirst($sorting->status ?? '-') }}
                                </span>
                            </td>

                            <td>
                                <a
                                    class="sort-detail-btn"
                                    href="{{ route('petugas.pemilahan.show', $sorting) }}"
                                >
                                    Detail
                                    <span></span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="sort-empty">

                                <div class="sort-empty-icon">
                                    ♻️
                                </div>

                                <h4>Belum Ada Aktivitas Pemilahan</h4>

                                <p>
                                    Data pemilahanmu masih kosong.<br>
                                    Klik tombol Tambah Pemilahan untuk mulai mencatat aktivitas.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
