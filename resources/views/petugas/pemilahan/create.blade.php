
@extends('layouts.app')

@section('title', 'Tambah Pemilahan')

@section('content')

<style>
/* =====================================================
   SIPEKA GALAXY 3D - CREATE SORTING
   Purple • Blue • Pink • Galaxy Glassmorphism
===================================================== */

.galaxy-form-page {
    --purple: #8061ED;
    --purple-dark: #6748D5;
    --lavender: #A18BFF;
    --blue: #65AEF5;
    --pink: #EFA9D5;
    --text: #352E59;
    --muted: #85819F;

    position: relative;
    isolation: isolate;

    max-width: 1100px;
    margin: 0 auto;
    padding: 12px 4px 40px;

    color: var(--text);

    background:
        radial-gradient(ellipse at 5% 5%, rgba(153,125,255,.19), transparent 35%),
        radial-gradient(ellipse at 95% 10%, rgba(107,195,255,.22), transparent 35%),
        radial-gradient(ellipse at 50% 70%, rgba(255,168,220,.13), transparent 45%);

    overflow: hidden;
}

.galaxy-form-page *,
.galaxy-form-page *::before,
.galaxy-form-page *::after {
    box-sizing: border-box;
}

/* GALAXY STARS */

.galaxy-form-page::before {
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

/* PAGE HEADING */

.galaxy-form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;

    margin-bottom: 25px;

    animation: galaxyFormEnter .7s ease both;
}

.galaxy-form-heading h1 {
    font-size: clamp(25px, 3vw, 35px);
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

.galaxy-form-heading p {
    color: #777594;

    font-size: 13px;
    line-height: 1.8;

    margin: 0;
}

/* BACK BUTTON */

.galaxy-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    padding: 12px 17px;

    border-radius: 13px;

    background: linear-gradient(145deg, #FFFFFF, #F0EDFF);

    border: 1px solid #E2D9FF;

    box-shadow:
        0 7px 15px rgba(117,97,207,.08),
        inset 0 1px 0 white;

    color: #7559D8 !important;

    font-size: 11px;
    font-weight: 900;

    text-decoration: none !important;

    transition: transform .25s ease, box-shadow .25s ease;
}

.galaxy-back-btn:hover {
    transform: translateY(-3px);

    box-shadow: 0 12px 20px rgba(117,97,207,.15);

    color: #6243D5 !important;
}

/* =====================================================
   HERO GALAXY
===================================================== */

.galaxy-form-hero {
    position: relative;
    isolation: isolate;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;

    min-height: 240px;

    padding: 35px 38px;

    margin-bottom: 30px;

    border-radius: 28px;

    overflow: hidden;

    background:
        radial-gradient(circle at 75% 20%, rgba(255,255,255,.25), transparent 25%),
        radial-gradient(circle at 100% 100%, rgba(255,190,230,.3), transparent 30%),
        linear-gradient(125deg, #7561E9 0%, #829EF4 42%, #74C9E9 76%, #9BBAF8 100%);

    border: 1px solid rgba(255,255,255,.8);

    box-shadow:
        0 20px 45px rgba(112,92,208,.23),
        0 5px 15px rgba(115,160,230,.15),
        inset 0 2px 0 rgba(255,255,255,.6);

    animation: galaxyFormEnter .8s ease both;
}

.galaxy-form-hero::before {
    content: "";

    position: absolute;

    width: 420px;
    height: 420px;

    top: -210px;
    right: -80px;

    border-radius: 50%;

    background:
        radial-gradient(circle at center,
            rgba(255,255,255,.15) 0 25%,
            rgba(255,255,255,.08) 26% 38%,
            transparent 39% 45%,
            rgba(255,255,255,.12) 46% 48%,
            transparent 49%);

    z-index: -1;
}

.galaxy-form-hero::after {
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

    animation: galaxyFormBeam 8s ease-in-out infinite;

    z-index: 0;
    pointer-events: none;
}

.galaxy-hero-content {
    position: relative;
    z-index: 2;

    max-width: 680px;
}

.galaxy-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    color: #F7F5FF;

    font-size: 10px;
    font-weight: 950;
    letter-spacing: 2px;
}

.galaxy-hero-label span {
    display: inline-grid;
    place-items: center;

    width: 25px;
    height: 25px;

    border-radius: 9px;

    background: rgba(255,255,255,.2);

    font-size: 14px;
}

.galaxy-form-hero h2 {
    color: white;

    font-size: clamp(25px, 3.2vw, 36px);
    font-weight: 950;
    line-height: 1.2;
    letter-spacing: -.7px;

    margin: 16px 0 13px;

    text-shadow: 0 3px 15px rgba(58,48,130,.15);
}

.galaxy-form-hero p {
    max-width: 560px;

    color: #F8F7FF;

    font-size: 12px;
    line-height: 1.9;

    margin: 0;
}

.galaxy-hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    margin-top: 20px;

    padding: 10px 15px;

    border-radius: 30px;

    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.4);

    color: white;

    font-size: 10px;
    font-weight: 900;

    box-shadow: inset 0 1px 0 rgba(255,255,255,.2);
}

.galaxy-hero-pill span {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: #76FFD0;

    box-shadow: 0 0 12px #76FFD0;
}

/* 3D PLANET */

.galaxy-form-planet-area {
    position: relative;

    width: 200px;
    height: 200px;

    flex-shrink: 0;

    display: grid;
    place-items: center;

    z-index: 2;

    perspective: 600px;
}

.galaxy-form-orbit {
    position: absolute;

    width: 190px;
    height: 75px;

    border: 2px solid rgba(255,255,255,.7);

    border-radius: 50%;

    transform: rotate(-25deg);

    box-shadow:
        0 0 12px rgba(255,255,255,.1),
        inset 0 0 12px rgba(255,255,255,.08);

    animation: galaxyFormOrbit 10s linear infinite;
}

.galaxy-form-orbit.two {
    width: 175px;
    height: 100px;

    border-color: rgba(255,220,250,.6);

    transform: rotate(40deg);

    animation-direction: reverse;
    animation-duration: 13s;
}

.galaxy-form-orbit.three {
    width: 150px;
    height: 150px;

    border: 1px dashed rgba(255,255,255,.4);

    animation-duration: 20s;
}

.galaxy-form-planet {
    position: relative;

    width: 108px;
    height: 108px;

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

    animation: galaxyFormFloat 4s ease-in-out infinite;
}

.galaxy-form-planet::before {
    content: "";

    position: absolute;

    width: 135px;
    height: 42px;

    top: 34px;
    left: -13px;

    border-radius: 50%;

    border: 5px solid rgba(255,255,255,.6);

    transform: rotate(-25deg);

    box-shadow:
        0 0 12px rgba(255,255,255,.3),
        inset 0 0 8px rgba(255,255,255,.2);
}

.galaxy-form-planet::after {
    content: "✦";

    position: absolute;

    top: -18px;
    right: -30px;

    color: white;

    font-size: 24px;

    text-shadow: 0 0 15px white;

    animation: galaxyFormSparkle 2.5s ease-in-out infinite;
}

.galaxy-form-planet-core {
    position: absolute;

    width: 52px;
    height: 52px;

    top: 28px;
    left: 28px;

    display: grid;
    place-items: center;

    border-radius: 18px;

    background: rgba(255,255,255,.45);

    border: 1px solid rgba(255,255,255,.6);

    backdrop-filter: blur(5px);

    font-size: 27px;

    box-shadow: 0 4px 12px rgba(110,85,190,.12);
}

.galaxy-form-star {
    position: absolute;

    color: white;

    font-size: 18px;

    text-shadow: 0 0 12px white;

    animation: galaxyFormSparkle 3s ease-in-out infinite;
}

.galaxy-form-star.one {
    top: 15px;
    left: 12px;
}

.galaxy-form-star.two {
    bottom: 15px;
    right: 8px;

    font-size: 22px;

    animation-delay: .8s;
}

.galaxy-form-star.three {
    bottom: 38px;
    left: 2px;

    font-size: 12px;

    animation-delay: 1.5s;
}

/* =====================================================
   FORM PANEL
===================================================== */

.galaxy-form-panel {
    position: relative;
    isolation: isolate;

    overflow: hidden;

    padding: 30px;

    border-radius: 27px;

    background:
        linear-gradient(145deg, rgba(255,255,255,.98), rgba(249,247,255,.95));

    border: 1px solid #E3DAFF;

    box-shadow:
        0 15px 35px rgba(117,97,207,.1),
        inset 0 1px 0 white;

    animation: galaxyFormEnter .9s ease both;
}

.galaxy-form-panel::before {
    content: "";

    position: absolute;

    width: 300px;
    height: 300px;

    top: -160px;
    right: -100px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(165,145,255,.17), transparent 70%);

    z-index: -1;
}

.galaxy-form-panel::after {
    content: "";

    position: absolute;

    width: 240px;
    height: 240px;

    bottom: -180px;
    left: -100px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(125,202,255,.15), transparent 70%);

    z-index: -1;
}

/* FORM HEADER */

.galaxy-form-panel-head {
    position: relative;
    z-index: 1;

    display: flex;
    align-items: center;
    gap: 15px;

    padding-bottom: 24px;
    margin-bottom: 25px;

    border-bottom: 1px solid #ECE6FA;
}

.galaxy-form-panel-icon {
    display: grid;
    place-items: center;

    width: 60px;
    height: 60px;

    flex-shrink: 0;

    border-radius: 20px;

    background: linear-gradient(145deg, #EDE6FF, #E4F4FF);

    border: 1px solid #E2D9FF;

    box-shadow:
        0 8px 18px rgba(117,97,207,.1),
        inset 0 1px 0 white;

    font-size: 27px;
}

.galaxy-form-panel-head h3 {
    color: #44366F;

    font-size: 18px;
    font-weight: 950;

    margin: 0 0 7px;
}

.galaxy-form-panel-head p {
    color: #8583A1;

    font-size: 11px;
    line-height: 1.7;

    margin: 0;
}

/* INFO NOTE */

.galaxy-form-note {
    position: relative;
    z-index: 1;

    display: flex;
    align-items: flex-start;
    gap: 14px;

    padding: 17px 19px;

    margin-bottom: 27px;

    border-radius: 17px;

    background:
        linear-gradient(110deg, #F1EDFF, #EAF5FF);

    border: 1px solid #DED5FF;

    box-shadow:
        0 7px 16px rgba(117,97,207,.05),
        inset 0 1px 0 white;
}

.galaxy-note-icon {
    display: grid;
    place-items: center;

    width: 38px;
    height: 38px;

    flex-shrink: 0;

    border-radius: 13px;

    background: rgba(255,255,255,.75);

    border: 1px solid rgba(255,255,255,.9);

    font-size: 19px;

    box-shadow: 0 4px 10px rgba(117,97,207,.07);
}

.galaxy-form-note strong {
    display: block;

    color: #7458D8;

    font-size: 12px;
    font-weight: 950;

    margin-bottom: 5px;
}

.galaxy-form-note p {
    color: #777594;

    font-size: 11px;
    line-height: 1.8;

    margin: 0;
}

/* FORM GRID */

.galaxy-form-grid {
    position: relative;
    z-index: 1;

    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));

    gap: 23px;
}

.galaxy-form-group {
    min-width: 0;
    margin-bottom: 3px;
}

.galaxy-form-group.full {
    grid-column: 1 / -1;
}

/* LABEL */

.galaxy-form-label {
    display: flex;
    align-items: center;
    gap: 9px;

    color: #4A3C78;

    font-size: 12px;
    font-weight: 950;

    margin-bottom: 11px;
}

.galaxy-label-icon {
    display: grid;
    place-items: center;

    width: 29px;
    height: 29px;

    border-radius: 10px;

    background: linear-gradient(145deg, #EDE6FF, #E4F4FF);

    border: 1px solid #E2D9FF;

    font-size: 14px;

    box-shadow: 0 3px 8px rgba(117,97,207,.06);
}

.galaxy-required {
    color: #D27CB7;

    font-size: 11px;
}

/* INPUT */

.galaxy-form-control {
    display: block;

    width: 100%;
    min-height: 49px;

    padding: 13px 15px;

    border-radius: 14px;

    border: 1px solid #E2D9F5;

    background:
        linear-gradient(145deg, #FFFFFF, #FBFAFF);

    color: #44366F;

    font-family: inherit;
    font-size: 12px;
    font-weight: 650;

    box-shadow:
        0 4px 10px rgba(117,97,207,.035),
        inset 0 1px 0 white;

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        transform .25s ease,
        background .25s ease;
}

.galaxy-form-control:hover {
    border-color: #C9B9FA;

    background: #FFFFFF;
}

.galaxy-form-control:focus {
    outline: none;

    border-color: #8D70F2;

    background: #FFFFFF;

    box-shadow:
        0 0 0 4px rgba(128,97,237,.11),
        0 8px 18px rgba(117,97,207,.09),
        inset 0 1px 0 white;

    transform: translateY(-2px);
}

.galaxy-form-control::placeholder {
    color: #AAA6C1;

    font-size: 11px;
    font-weight: 500;
}

/* SELECT */

.galaxy-form-control option {
    color: #44366F;
    background: #FFFFFF;
}

/* HELPER TEXT */

.galaxy-form-helper {
    display: block;

    margin-top: 8px;

    color: #9691AD;

    font-size: 10px;
    line-height: 1.7;
}

/* ERROR */

.galaxy-form-error {
    display: flex;
    align-items: flex-start;
    gap: 7px;

    color: #D64070;

    font-size: 11px;
    font-weight: 700;

    margin-top: 9px;

    padding: 9px 12px;

    border-radius: 10px;

    background: #FFF0F5;

    border: 1px solid #FFD7E5;
}

.galaxy-form-error::before {
    content: "!";
    display: grid;
    place-items: center;

    width: 17px;
    height: 17px;

    flex-shrink: 0;

    border-radius: 50%;

    background: #FAD0E0;

    color: #C62F61;

    font-size: 11px;
    font-weight: 950;
}

/* FORM FOOTER */

.galaxy-form-footer {
    position: relative;
    z-index: 1;

    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;

    margin-top: 32px;
    padding-top: 25px;

    border-top: 1px solid #ECE6FA;
}

.galaxy-footer-info {
    display: flex;
    align-items: center;
    gap: 10px;

    color: #8583A1;

    font-size: 10px;
    line-height: 1.7;
}

.galaxy-footer-info span {
    display: grid;
    place-items: center;

    width: 33px;
    height: 33px;

    border-radius: 12px;

    background: linear-gradient(145deg, #EDE6FF, #E4F4FF);

    border: 1px solid #E2D9FF;

    font-size: 16px;
}

/* ACTIONS */

.galaxy-form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;

    gap: 12px;
}

.galaxy-btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 13px 19px;

    border-radius: 13px;

    background: linear-gradient(145deg, #FFFFFF, #F0EDFF);

    border: 1px solid #E2D9FF;

    color: #777094 !important;

    font-size: 11px;
    font-weight: 900;

    text-decoration: none !important;

    box-shadow:
        0 6px 12px rgba(117,97,207,.05),
        inset 0 1px 0 white;

    transition: transform .25s ease, box-shadow .25s ease;
}

.galaxy-btn-cancel:hover {
    transform: translateY(-3px);

    box-shadow: 0 10px 18px rgba(117,97,207,.1);

    color: #6243D5 !important;
}

.galaxy-btn-save {
    position: relative;
    overflow: hidden;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    padding: 14px 23px;

    border: 1px solid rgba(255,255,255,.6);

    border-radius: 14px;

    background:
        linear-gradient(115deg, #8060F0, #65AEF5, #A18BFF);

    background-size: 200% 200%;

    color: white;

    font-family: inherit;
    font-size: 11px;
    font-weight: 950;

    cursor: pointer;

    box-shadow:
        0 10px 22px rgba(119,92,225,.25),
        inset 0 1px 0 rgba(255,255,255,.45);

    transition:
        transform .25s ease,
        box-shadow .25s ease;
}

.galaxy-btn-save::before {
    content: "";

    position: absolute;

    width: 150%;
    height: 100%;

    top: 0;
    left: -150%;

    background: linear-gradient(
        110deg,
        transparent 35%,
        rgba(255,255,255,.25) 50%,
        transparent 65%
    );

    transform: skewX(-15deg);

    transition: left .5s ease;
}

.galaxy-btn-save:hover {
    transform: translateY(-4px) scale(1.02);

    box-shadow:
        0 15px 30px rgba(119,92,225,.32),
        0 0 18px rgba(132,112,244,.15);

    color: white;
}

.galaxy-btn-save:hover::before {
    left: 150%;
}

.galaxy-btn-save span {
    position: relative;
    z-index: 1;

    font-size: 15px;
}

/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes galaxyFormEnter {
    from {
        opacity: 0;
        transform: translateY(18px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes galaxyFormFloat {
    0%, 100% {
        transform: translateY(0) rotate(-3deg);
    }

    50% {
        transform: translateY(-9px) rotate(3deg);
    }
}

@keyframes galaxyFormOrbit {
    from {
        transform: rotate(-25deg);
    }

    to {
        transform: rotate(335deg);
    }
}

@keyframes galaxyFormSparkle {
    0%, 100% {
        opacity: .65;
        transform: scale(.8);
    }

    50% {
        opacity: 1;
        transform: scale(1.2);
    }
}

@keyframes galaxyFormBeam {
    0%, 15% {
        left: -100%;
    }

    65%, 100% {
        left: 100%;
    }
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 850px) {
    .galaxy-form-hero {
        padding: 30px;
    }

    .galaxy-form-planet-area {
        transform: scale(.8);
        margin: -15px;
    }
}

@media(max-width: 650px) {
    .galaxy-form-grid {
        grid-template-columns: 1fr;
        gap: 19px;
    }

    .galaxy-form-group.full {
        grid-column: auto;
    }

    .galaxy-form-planet-area {
        display: none;
    }

    .galaxy-form-hero {
        min-height: unset;
        padding: 28px;
    }

    .galaxy-form-hero h2 {
        font-size: 26px;
    }

    .galaxy-form-panel {
        padding: 21px;
        border-radius: 22px;
    }

    .galaxy-form-panel-head {
        align-items: flex-start;
    }

    .galaxy-form-footer {
        align-items: stretch;
    }

    .galaxy-footer-info {
        width: 100%;
    }

    .galaxy-form-actions {
        width: 100%;
    }

    .galaxy-btn-cancel,
    .galaxy-btn-save {
        flex: 1;
    }
}

@media(max-width: 400px) {
    .galaxy-form-heading h1 {
        font-size: 25px;
    }

    .galaxy-form-heading p {
        font-size: 11px;
    }

    .galaxy-form-hero {
        padding: 23px;
        border-radius: 22px;
    }

    .galaxy-form-hero h2 {
        font-size: 24px;
    }

    .galaxy-form-panel {
        padding: 16px;
    }

    .galaxy-form-panel-head h3 {
        font-size: 15px;
    }

    .galaxy-form-actions {
        flex-direction: column-reverse;
    }

    .galaxy-btn-cancel,
    .galaxy-btn-save {
        width: 100%;
        flex: unset;
    }
}

/* ACCESSIBILITY */

@media(prefers-reduced-motion: reduce) {
    .galaxy-form-page *,
    .galaxy-form-page *::before,
    .galaxy-form-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="galaxy-form-page">

    {{-- PAGE HEADING --}}

    <div class="galaxy-form-heading">

        <div>
            <h1>Tambah Pemilahan </h1>

            <p>
                Tambahkan aktivitas pemilahan sampah dengan tampilan
                yang lebih mudah dan nyaman.
            </p>
        </div>

        <a
            href="{{ route('petugas.pemilahan.index') }}"
            class="galaxy-back-btn"
        >
            <span></span>
            Kembali ke Pemilahan
        </a>

    </div>

    {{-- GALAXY HERO --}}

    <div class="galaxy-form-hero">

        <div class="galaxy-hero-content">

            <div class="galaxy-hero-label">
               
                SIPEKA - WASTE SORTING SYSTEM
            </div>

            <h2>
                Let's Sort the Waste!<br>
                Bumi Lebih Baik ♻️
            </h2>

            <p>
                Setiap proses pemilahan membantu mengurangi sampah
                dan menciptakan lingkungan yang lebih berkelanjutan.
                Yuk, catat aktivitasmu sekarang!
            </p>

            <div class="galaxy-hero-pill">
                <span></span>
                CREATE NEW SORTING ACTIVITY
            </div>

        </div>

        {{-- 3D GALAXY PLANET --}}

        <div class="galaxy-form-planet-area">

            <div class="galaxy-form-orbit"></div>
            <div class="galaxy-form-orbit two"></div>
            <div class="galaxy-form-orbit three"></div>

            <div class="galaxy-form-planet">
                <div class="galaxy-form-planet-core">
                    ♻️
                </div>
            </div>

            <div class="galaxy-form-star one">✦</div>
            <div class="galaxy-form-star two">✧</div>
            <div class="galaxy-form-star three">✦</div>

        </div>

    </div>

    {{-- FORM PANEL --}}

    <div class="galaxy-form-panel">

        {{-- FORM HEADER --}}

        <div class="galaxy-form-panel-head">

            <div class="galaxy-form-panel-icon">
                🪐
            </div>

            <div>
                <h3>Formulir Pemilahan Sampah</h3>

                <p>
                    Lengkapi informasi berikut untuk mencatat aktivitas
                    pemilahan sampah yang kamu kerjakan.
                </p>
            </div>

        </div>

        {{-- INFORMATION NOTE --}}

        <div class="galaxy-form-note">

            <div class="galaxy-note-icon">
                💡
            </div>

            <div>
                <strong>Informasi Penting</strong>

                <p>
                    Pastikan data sampah sumber sudah tercatat
                    sebelum membuat aktivitas pemilahan.
                    Isi seluruh kolom wajib dengan data yang sesuai.
                </p>
            </div>

        </div>

        {{-- FORM --}}

        <form
            action="{{ route('petugas.pemilahan.store') }}"
            method="POST"
        >

            @csrf

            <div class="galaxy-form-grid">

                {{-- WASTE SOURCE --}}

                <div class="galaxy-form-group full">

                    <label
                        for="waste_record_id"
                        class="galaxy-form-label"
                    >
                        <span class="galaxy-label-icon">♻️</span>
                        Data Sampah Sumber
                        <span class="galaxy-required">*</span>
                    </label>

                    <select
                        name="waste_record_id"
                        id="waste_record_id"
                        class="galaxy-form-control"
                        required
                    >
                        <option value="">Pilih data sampah sumber...</option>

                        @foreach($wasteRecords as $record)

                            <option
                                value="{{ $record->id }}"
                                {{ old('waste_record_id') == $record->id ? 'selected' : '' }}
                            >
                                {{ $record->waste_code }} -
                                {{ $record->waste_name }}
                                ({{ $record->weight }} kg)
                            </option>

                        @endforeach

                    </select>

                    <small class="galaxy-form-helper">
                        Pilih data sampah sumber yang akan dilakukan pemilahan.
                    </small>

                    @error('waste_record_id')
                        <div class="galaxy-form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- SORTING DATE --}}

                <div class="galaxy-form-group">

                    <label
                        for="sorting_date"
                        class="galaxy-form-label"
                    >
                        <span class="galaxy-label-icon">📅</span>
                        Tanggal Pemilahan
                        <span class="galaxy-required">*</span>
                    </label>

                    <input
                        type="date"
                        name="sorting_date"
                        id="sorting_date"
                        class="galaxy-form-control"
                        value="{{ old('sorting_date', date('Y-m-d')) }}"
                        required
                    >

                    <small class="galaxy-form-helper">
                        Tanggal aktivitas pemilahan dilakukan.
                    </small>

                    @error('sorting_date')
                        <div class="galaxy-form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- WASTE TYPE --}}

                <div class="galaxy-form-group">

                    <label
                        for="waste_type"
                        class="galaxy-form-label"
                    >
                        <span class="galaxy-label-icon">🧩</span>
                        Jenis Sampah
                        <span class="galaxy-required">*</span>
                    </label>

                    <select
                        name="waste_type"
                        id="waste_type"
                        class="galaxy-form-control"
                        required
                    >
                        <option value="">Pilih jenis sampah...</option>

                        <option
                            value="organik"
                            {{ old('waste_type') == 'organik' ? 'selected' : '' }}
                        >
                            🌿 Organik
                        </option>

                        <option
                            value="anorganik"
                            {{ old('waste_type') == 'anorganik' ? 'selected' : '' }}
                        >
                            ♻️ Anorganik
                        </option>

                        <option
                            value="residu"
                            {{ old('waste_type') == 'residu' ? 'selected' : '' }}
                        >
                            🗑️ Residu
                        </option>

                    </select>

                    <small class="galaxy-form-helper">
                        Tentukan kategori hasil pemilahan sampah.
                    </small>

                    @error('waste_type')
                        <div class="galaxy-form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- WEIGHT --}}

                <div class="galaxy-form-group">

                    <label
                        for="weight"
                        class="galaxy-form-label"
                    >
                        <span class="galaxy-label-icon">⚖️</span>
                        Berat Hasil Pemilahan (kg)
                        <span class="galaxy-required">*</span>
                    </label>

                    <input
                        type="number"
                        name="weight"
                        id="weight"
                        class="galaxy-form-control"
                        value="{{ old('weight') }}"
                        min="0.01"
                        step="0.01"
                        placeholder="Contoh: 25.50"
                        required
                    >

                    <small class="galaxy-form-helper">
                        Masukkan berat hasil pemilahan dalam kilogram.
                    </small>

                    @error('weight')
                        <div class="galaxy-form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- DESCRIPTION --}}

                <div class="galaxy-form-group">

                    <label
                        for="description"
                        class="galaxy-form-label"
                    >
                        <span class="galaxy-label-icon">📝</span>
                        Keterangan
                    </label>

                    <input
                        type="text"
                        name="description"
                        id="description"
                        class="galaxy-form-control"
                        value="{{ old('description') }}"
                        placeholder="Keterangan tambahan (opsional)"
                    >

                    <small class="galaxy-form-helper">
                        Tambahkan informasi lain jika diperlukan.
                    </small>

                    @error('description')
                        <div class="galaxy-form-error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            {{-- FORM FOOTER --}}

            <div class="galaxy-form-footer">

                <div class="galaxy-footer-info">

                    <span>🔒</span>

                    <div>
                        Data akan dicatat ke dalam sistem SIPEKA.<br>
                        Pastikan informasi yang dimasukkan sudah benar.
                    </div>

                </div>

                <div class="galaxy-form-actions">

                    <a
                        href="{{ route('petugas.pemilahan.index') }}"
                        class="galaxy-btn-cancel"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="galaxy-btn-save"
                    >
                        <span></span>
                        Simpan Pemilahan
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection
