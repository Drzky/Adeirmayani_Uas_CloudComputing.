
@extends('layouts.app')

@section('title', 'Edit Daur Ulang')
@section('page-title', 'Edit Daur Ulang')

@section('content')
<style>
/* ==========================================================
   SIPEKA | CUTE GALAXY DREAMLAND
   Edit Recycling Mission
   Pastel Galaxy - Lightweight CSS - Responsive
========================================================== */

.recycle-edit-page {
    --rg-blue: #A8DFFF;
    --rg-pink: #FFC5E5;
    --rg-purple: #D0BEFF;
    --rg-lilac: #E9DFFF;
    --rg-peach: #FFE0CB;
    --rg-mint: #C5F1E5;
    --rg-text: #51476F;
    --rg-muted: #948AA9;

    position: relative;
    isolation: isolate;
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
    padding: 14px 8px 45px;
    color: var(--rg-text);
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
}

/* DREAMY BACKGROUND */

.recycle-edit-page::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -5;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 0% 4%, rgba(255,190,226,.48), transparent 30%),
        radial-gradient(ellipse at 100% 10%, rgba(163,215,255,.52), transparent 32%),
        radial-gradient(ellipse at 80% 58%, rgba(211,191,255,.36), transparent 35%),
        radial-gradient(ellipse at 8% 92%, rgba(255,221,198,.35), transparent 32%),
        radial-gradient(ellipse at 50% 45%, rgba(255,255,255,.6), transparent 50%);
}

/* GALAXY STAR FIELD */

.recycle-edit-stars {
    position: absolute;
    inset: 0;
    z-index: -4;
    pointer-events: none;
    background-image:
        radial-gradient(circle, #BBAAFF 1.2px, transparent 1.8px),
        radial-gradient(circle, #FFB7DB 1.3px, transparent 2px),
        radial-gradient(circle, #9BD7FF 1px, transparent 1.8px),
        radial-gradient(circle, #FFFFFF 1.5px, transparent 2.3px);
    background-size:
        91px 97px,
        137px 129px,
        173px 161px,
        63px 73px;
    background-position:
        10px 15px,
        42px 55px,
        20px 90px,
        30px 18px;
    opacity: .75;
}

/* FLOATING GALAXY DECOR */

.recycle-edit-decoration {
    position: absolute;
    z-index: -1;
    pointer-events: none;
}

.recycle-edit-decoration.planet-small {
    width: 100px;
    height: 100px;
    right: -28px;
    top: 310px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 30% 25%,
            #FFFFFF 0%,
            #DDEEFF 18%,
            #B9CFFF 65%,
            #A6B9ED 100%);
    box-shadow:
        inset -10px -12px 20px rgba(116,99,174,.13),
        0 0 30px rgba(190,205,255,.32);
    opacity: .48;
    animation: rgFloat 7s ease-in-out infinite;
}

.recycle-edit-decoration.planet-small::after {
    content: "";
    position: absolute;
    width: 140px;
    height: 32px;
    left: -20px;
    top: 34px;
    border: 6px solid rgba(255,190,222,.75);
    border-top-color: rgba(255,255,255,.95);
    border-bottom-color: rgba(160,211,255,.85);
    border-radius: 50%;
    transform: rotate(-25deg);
}

.recycle-edit-decoration.star {
    top: 475px;
    left: 20px;
    color: #C3AEFF;
    font-size: 30px;
    text-shadow: 0 0 14px rgba(204,181,255,.65);
    animation: rgTwinkle 3.5s ease-in-out infinite;
}

.recycle-edit-decoration.star.second {
    top: 190px;
    left: auto;
    right: 25px;
    color: #FFB9DF;
    font-size: 23px;
    animation-delay: .8s;
}

.recycle-edit-decoration.star.third {
    top: 730px;
    left: auto;
    right: 7%;
    color: #A1D8FF;
    font-size: 25px;
    animation-delay: 1.4s;
}

/* ==========================================================
   HERO BANNER
========================================================== */

.recycle-edit-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    padding: 35px 36px;
    margin-bottom: 25px;
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 30px;
    overflow: hidden;
    background:
        linear-gradient(115deg,
            rgba(255,226,243,.97),
            rgba(224,243,255,.97) 50%,
            rgba(241,230,255,.97));
    box-shadow:
        0 18px 45px rgba(160,145,207,.14),
        inset 0 1px 0 rgba(255,255,255,.95);
}

.recycle-edit-hero::before {
    content: "";
    position: absolute;
    width: 310px;
    height: 310px;
    right: 70px;
    top: -220px;
    border-radius: 50%;
    background: rgba(255,255,255,.62);
    box-shadow: 0 0 90px rgba(255,255,255,.8);
}

.recycle-edit-hero::after {
    content: "";
    position: absolute;
    width: 170px;
    height: 170px;
    right: 30%;
    bottom: -120px;
    border-radius: 50%;
    background: rgba(185,216,255,.45);
}

.recycle-edit-hero-copy {
    position: relative;
    z-index: 2;
}

.recycle-edit-tag {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 15px;
    margin-bottom: 16px;
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 30px;
    background: rgba(255,255,255,.78);
    color: #927DBE;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    box-shadow: 0 5px 18px rgba(174,158,218,.10);
}

.recycle-edit-tag span {
    color: #D59EDB;
    animation: rgTwinkle 2.5s ease-in-out infinite;
}

.recycle-edit-hero h1 {
    margin: 0;
    color: #51476F;
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(28px, 3.7vw, 40px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1.3px;
}

.recycle-edit-hero h1 .gradient-text {
    background: linear-gradient(90deg, #8BA9F4, #C18CE0, #E6A1CE);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.recycle-edit-hero p {
    max-width: 520px;
    margin: 14px 0 0;
    color: #847A9E;
    font-size: 12px;
    line-height: 1.9;
}

/* HERO PLANET */

.recycle-edit-planet-wrap {
    position: relative;
    z-index: 2;
    width: 165px;
    height: 165px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
}

.recycle-edit-planet {
    position: relative;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background:
        radial-gradient(circle at 28% 22%,
            #FFFFFF 0%,
            #E8E3FF 18%,
            #C7B6F4 55%,
            #A9B7F0 100%);
    box-shadow:
        inset -12px -14px 24px rgba(116,99,174,.16),
        0 0 32px rgba(193,176,255,.45),
        0 12px 30px rgba(151,145,211,.17);
    animation: rgPlanetFloat 5s ease-in-out infinite;
}

.recycle-edit-planet::before {
    content: "";
    position: absolute;
    width: 145px;
    height: 45px;
    top: 27px;
    left: -23px;
    border: 7px solid rgba(255,190,223,.82);
    border-top-color: rgba(255,255,255,.95);
    border-bottom-color: rgba(160,211,255,.85);
    border-radius: 50%;
    transform: rotate(-25deg);
    box-shadow: 0 0 12px rgba(215,178,255,.22);
}

.recycle-edit-planet::after {
    content: "✦";
    position: absolute;
    top: -20px;
    right: -25px;
    color: #ECA8D8;
    font-size: 25px;
    text-shadow: 0 0 12px #FFB9DE;
}

.recycle-edit-planet-star {
    position: absolute;
    top: 3px;
    right: 8px;
    color: #FFB8DA;
    font-size: 25px;
    animation: rgTwinkle 3s ease-in-out infinite;
}

.recycle-edit-planet-star.second {
    top: auto;
    right: auto;
    bottom: 12px;
    left: 4px;
    color: #91CAFF;
    font-size: 21px;
    animation-delay: .8s;
}

.recycle-edit-planet-star.third {
    top: 17px;
    right: auto;
    left: 8px;
    color: #D2B7FF;
    font-size: 15px;
    animation-delay: 1.3s;
}

/* ==========================================================
   INFO CARDS
========================================================== */

.recycle-edit-info {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.recycle-edit-info-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px;
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 20px;
    background: rgba(255,255,255,.77);
    box-shadow: 0 9px 25px rgba(161,147,204,.09);
    transition: transform .25s ease, box-shadow .25s ease;
}

.recycle-edit-info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 30px rgba(161,147,204,.15);
}

.recycle-edit-info-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 15px;
    font-size: 22px;
    color: #8D85B7;
    background: linear-gradient(135deg, #DDF2FF, #C4E4FF);
}

.recycle-edit-info-card:nth-child(2) .recycle-edit-info-icon {
    color: #B77DB2;
    background: linear-gradient(135deg, #FFE5F4, #FFD0E9);
}

.recycle-edit-info-card:nth-child(3) .recycle-edit-info-icon {
    color: #8C7DB9;
    background: linear-gradient(135deg, #E9E0FF, #D9CCFF);
}

.recycle-edit-info-card strong {
    display: block;
    color: #64587F;
    font-size: 11px;
    font-weight: 800;
}

.recycle-edit-info-card small {
    display: block;
    margin-top: 5px;
    color: #9D95B2;
    font-size: 10px;
    line-height: 1.6;
}

/* ==========================================================
   MAIN GLASS CARD
========================================================== */

.recycle-edit-card {
    position: relative;
    overflow: hidden;
    padding: 0;
    border: 1px solid rgba(255,255,255,.96);
    border-radius: 30px;
    background: rgba(255,255,255,.89);
    box-shadow:
        0 20px 60px rgba(143,130,192,.14),
        0 5px 15px rgba(172,161,211,.07),
        inset 0 1px 0 rgba(255,255,255,.98);
    backdrop-filter: blur(10px);
}

.recycle-edit-card-header {
    position: relative;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 28px 32px;
    border-bottom: 1px solid #F1ECFA;
    background:
        linear-gradient(110deg,
            rgba(255,235,246,.75),
            rgba(239,247,255,.80),
            rgba(247,239,255,.75));
}

.recycle-edit-card-icon {
    width: 57px;
    height: 57px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 19px;
    color: #8B79B8;
    font-size: 25px;
    background: linear-gradient(135deg, #FFD7EA, #DCCFFF 55%, #BEE5FF);
    box-shadow: 0 8px 20px rgba(193,168,235,.20);
}

.recycle-edit-card-header h2 {
    margin: 0;
    color: #51476E;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 19px;
    font-weight: 800;
}

.recycle-edit-card-header p {
    margin: 6px 0 0;
    color: #9289AB;
    font-size: 11px;
    line-height: 1.7;
}

.recycle-edit-content {
    padding: 31px 32px 33px;
}

/* FORM SECTION */

.recycle-edit-section-title {
    display: flex;
    align-items: center;
    gap: 11px;
    margin: 0 0 21px;
    color: #7D6BA8;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 13px;
    font-weight: 800;
}

.recycle-edit-section-title:not(:first-child) {
    margin-top: 31px;
}

.recycle-edit-section-title .section-symbol {
    width: 30px;
    height: 30px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 10px;
    color: #987EC7;
    background: linear-gradient(135deg, #FDE1F1, #E5DEFF);
    font-size: 15px;
}

.recycle-edit-section-title::after {
    content: "";
    height: 1px;
    flex: 1;
    background: linear-gradient(90deg, #E8DDF9, transparent);
}

/* FORM GRID */

.recycle-edit-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: 22px 24px;
}

.recycle-edit-field {
    display: grid;
    align-content: start;
    gap: 9px;
    min-width: 0;
}

.recycle-edit-field.full {
    grid-column: 1 / -1;
}

.recycle-edit-field label {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #675D82;
    font-size: 11px;
    font-weight: 800;
}

.recycle-edit-field label .label-symbol {
    color: #B19DDF;
    font-size: 14px;
}

/* INPUTS */

.recycle-edit-field input,
.recycle-edit-field select,
.recycle-edit-field textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #E9E3F4;
    border-radius: 14px;
    padding: 13px 15px;
    font: 12px 'DM Sans', sans-serif;
    color: #51476E;
    background: linear-gradient(180deg, #FFFFFF, #FCFAFF);
    box-shadow: inset 0 2px 4px rgba(165,151,201,.025);
    transition:
        border-color .22s ease,
        box-shadow .22s ease,
        background .22s ease;
}

.recycle-edit-field input,
.recycle-edit-field select {
    min-height: 48px;
}

.recycle-edit-field textarea {
    min-height: 120px;
    line-height: 1.8;
    resize: vertical;
}

.recycle-edit-field input::placeholder,
.recycle-edit-field textarea::placeholder {
    color: #B9B1CA;
}

.recycle-edit-field input:hover,
.recycle-edit-field select:hover,
.recycle-edit-field textarea:hover {
    border-color: #D7C9F1;
    background: #FFFFFF;
}

.recycle-edit-field input:focus,
.recycle-edit-field select:focus,
.recycle-edit-field textarea:focus {
    outline: none;
    border-color: #B9A5F2;
    background: #FFFFFF;
    box-shadow:
        0 0 0 4px rgba(197,179,255,.17),
        0 5px 18px rgba(190,171,236,.10);
}

.recycle-edit-field select {
    cursor: pointer;
}

.recycle-edit-field select option {
    color: #51476E;
    background: #FFFFFF;
}

.recycle-edit-field input[type="date"] {
    color-scheme: light;
}

/* VALIDATION */

.recycle-edit-error {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #E16B98;
    font-size: 10px;
    font-weight: 700;
}

.recycle-edit-error::before {
    content: "✦";
    font-size: 10px;
}

/* EDIT REMINDER */

.recycle-edit-note {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 17px 19px;
    margin-top: 30px;
    border: 1px solid #E8DEFF;
    border-radius: 17px;
    background:
        linear-gradient(110deg, #FDF0FA, #F1F5FF);
    color: #8B7BAA;
    font-size: 11px;
    line-height: 1.8;
}

.recycle-edit-note::before {
    content: "✧";
    position: absolute;
    right: 15px;
    top: 10px;
    color: #C7B4F4;
    font-size: 18px;
    opacity: .75;
}

.recycle-edit-note-symbol {
    flex-shrink: 0;
    color: #A493D5;
    font-size: 19px;
}

.recycle-edit-note strong {
    color: #796A9D;
}

/* ==========================================================
   BUTTONS
========================================================== */

.recycle-edit-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 31px;
    padding-top: 25px;
    border-top: 1px solid #F0EAF8;
}

.recycle-edit-actions a,
.recycle-edit-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 48px;
    padding: 13px 24px;
    border: 0;
    border-radius: 15px;
    text-decoration: none;
    font: 800 12px 'DM Sans', sans-serif;
    cursor: pointer;
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        filter .22s ease;
}

.recycle-edit-save {
    position: relative;
    overflow: hidden;
    color: #FFFFFF;
    background: linear-gradient(100deg, #999FF1, #C39BE9 50%, #E7A6D0);
    box-shadow:
        0 8px 20px rgba(186,153,225,.28),
        inset 0 1px 0 rgba(255,255,255,.35);
}

.recycle-edit-save::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 45%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
    transform: skewX(-20deg);
    transition: left .5s ease;
}

.recycle-edit-save:hover::before {
    left: 130%;
}

.recycle-edit-save:hover {
    transform: translateY(-3px);
    filter: brightness(1.04);
    box-shadow:
        0 12px 25px rgba(186,153,225,.35),
        0 0 18px rgba(225,182,239,.25);
}

.recycle-edit-cancel {
    color: #817695;
    border: 1px solid #E9E2F4 !important;
    background: linear-gradient(135deg, #FFFFFF, #F8F5FF);
}

.recycle-edit-cancel:hover {
    transform: translateY(-2px);
    background: #F0EAFF;
    box-shadow: 0 7px 16px rgba(183,166,219,.12);
}

.recycle-edit-actions a:active,
.recycle-edit-actions button:active {
    transform: scale(.98);
}

/* ==========================================================
   LIGHTWEIGHT ANIMATIONS
========================================================== */

@keyframes rgFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-12px);
    }
}

@keyframes rgPlanetFloat {
    0%, 100% {
        transform: translateY(0) rotate(-4deg);
    }
    50% {
        transform: translateY(-9px) rotate(4deg);
    }
}

@keyframes rgTwinkle {
    0%, 100% {
        opacity: .55;
        transform: scale(.90);
    }
    50% {
        opacity: 1;
        transform: scale(1.12);
    }
}

/* ACCESSIBILITY */

@media (prefers-reduced-motion: reduce) {
    .recycle-edit-page *,
    .recycle-edit-page *::before,
    .recycle-edit-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}

/* TABLET */

@media (max-width: 900px) {
    .recycle-edit-page {
        padding: 8px 4px 30px;
    }

    .recycle-edit-hero {
        padding: 27px;
        border-radius: 25px;
    }

    .recycle-edit-info {
        gap: 10px;
    }

    .recycle-edit-info-card {
        padding: 14px;
    }

    .recycle-edit-info-icon {
        width: 39px;
        height: 39px;
        font-size: 19px;
    }

    .recycle-edit-content {
        padding: 26px;
    }
}

/* MOBILE */

@media (max-width: 600px) {
    .recycle-edit-hero {
        padding: 24px 20px;
        border-radius: 22px;
    }

    .recycle-edit-hero h1 {
        font-size: 25px;
    }

    .recycle-edit-hero p {
        font-size: 11px;
    }

    .recycle-edit-planet-wrap {
        width: 90px;
        height: 100px;
        transform: scale(.75);
        transform-origin: center;
        margin-right: -10px;
    }

    .recycle-edit-info {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .recycle-edit-info-card {
        padding: 12px 15px;
        border-radius: 16px;
    }

    .recycle-edit-card {
        border-radius: 22px;
    }

    .recycle-edit-card-header {
        padding: 21px 18px;
        gap: 12px;
    }

    .recycle-edit-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 15px;
        font-size: 22px;
    }

    .recycle-edit-card-header h2 {
        font-size: 16px;
    }

    .recycle-edit-card-header p {
        font-size: 10px;
    }

    .recycle-edit-content {
        padding: 22px 18px;
    }

    .recycle-edit-grid {
        grid-template-columns: 1fr;
        gap: 19px;
    }

    .recycle-edit-field.full {
        grid-column: auto;
    }

    .recycle-edit-section-title {
        font-size: 12px;
    }

    .recycle-edit-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .recycle-edit-actions a,
    .recycle-edit-actions button {
        width: 100%;
        box-sizing: border-box;
    }

    .recycle-edit-decoration.planet-small {
        width: 75px;
        height: 75px;
        right: -35px;
    }

    .recycle-edit-decoration.planet-small::after {
        width: 100px;
        height: 25px;
        top: 25px;
        left: -13px;
        border-width: 5px;
    }
}

/* EXTRA SMALL */

@media (max-width: 380px) {
    .recycle-edit-hero {
        padding: 20px 15px;
    }

    .recycle-edit-planet-wrap {
        width: 65px;
        margin-right: -15px;
    }

    .recycle-edit-hero h1 {
        font-size: 22px;
    }

    .recycle-edit-content {
        padding: 18px 14px;
    }

    .recycle-edit-card-header {
        padding: 18px 14px;
    }
}
</style>

<div class="recycle-edit-page">

    <div class="recycle-edit-stars"></div>

    {{-- GALAXY DECOR --}}
    <div class="recycle-edit-decoration planet-small"></div>
    <div class="recycle-edit-decoration star">✦</div>
    <div class="recycle-edit-decoration star second">✧</div>
    <div class="recycle-edit-decoration star third">✦</div>

    {{-- HERO --}}
    <div class="recycle-edit-hero">

        <div class="recycle-edit-hero-copy">

            <div class="recycle-edit-tag">
                <span>✦</span>
                SIPEKA GALAXY • ECO UNIVERSE
            </div>

            <h1>
                Edit Recycle<br>
                <span class="gradient-text">Mission Data</span> ✨
            </h1>

            <p>
                Perbarui perjalanan transformasi sampah menjadi sesuatu
                yang lebih bernilai. Setiap perubahan data adalah langkah
                menuju bumi yang lebih bersih.
            </p>

        </div>

        <div class="recycle-edit-planet-wrap">
            <div class="recycle-edit-planet"></div>
            <div class="recycle-edit-planet-star">✦</div>
            <div class="recycle-edit-planet-star second">✧</div>
            <div class="recycle-edit-planet-star third">✦</div>
        </div>

    </div>

    {{-- INFO CARDS --}}
    <div class="recycle-edit-info">

        <div class="recycle-edit-info-card">
            <div class="recycle-edit-info-icon">✦</div>
            <div>
                <strong>Eco Transformation</strong>
                <small>Kelola proses daur ulang lebih teratur</small>
            </div>
        </div>

        <div class="recycle-edit-info-card">
            <div class="recycle-edit-info-icon">✧</div>
            <div>
                <strong>Mission Update</strong>
                <small>Perbarui informasi aktivitas pengolahan</small>
            </div>
        </div>

        <div class="recycle-edit-info-card">
            <div class="recycle-edit-info-icon">✨</div>
            <div>
                <strong>Save Our Planet</strong>
                <small>Catatan kecil untuk perubahan besar</small>
            </div>
        </div>

    </div>

    {{-- MAIN FORM --}}
    <div class="recycle-edit-card">

        <div class="recycle-edit-card-header">

            <div class="recycle-edit-card-icon">✦</div>

            <div>
                <h2>Recycle Mission Editor</h2>
                <p>Perbarui informasi bahan, hasil pengolahan, dan petugas.</p>
            </div>

        </div>

        <div class="recycle-edit-content">

            <form method="POST" action="{{ route('admin.daur-ulang.update',$wasteRecycling->id) }}">
                @csrf
                @method('PUT')

                {{-- SOURCE --}}
                <div class="recycle-edit-section-title">
                    <span class="section-symbol">✦</span>
                    Asal Data & Material
                </div>

                <div class="recycle-edit-grid">

                    <div class="recycle-edit-field full">
                        <label>
                            <span class="label-symbol">✧</span>
                            Asal Data Pemilahan *
                        </label>

                        <select name="waste_sorting_id" required>
                            @foreach($sortings as $sorting)
                                <option value="{{ $sorting->id }}" @selected(old('waste_sorting_id',$wasteRecycling->waste_sorting_id)==$sorting->id)>
                                    {{ $sorting->sorting_code }} - {{ $sorting->wasteRecord?->waste_name ?? $sorting->waste_type }}
                                </option>
                            @endforeach
                        </select>

                        @error('waste_sorting_id')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-edit-field">
                        <label>
                            <span class="label-symbol">✧</span>
                            Tanggal Pengolahan *
                        </label>

                        <input
                            type="date"
                            name="recycling_date"
                            value="{{ old('recycling_date',$wasteRecycling->recycling_date?->format('Y-m-d')) }}"
                            required
                        >

                        @error('recycling_date')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-edit-field">
                        <label>
                            <span class="label-symbol">✧</span>
                            Nama Bahan yang Diolah *
                        </label>

                        <input
                            type="text"
                            name="material_name"
                            value="{{ old('material_name',$wasteRecycling->material_name) }}"
                            required
                        >

                        @error('material_name')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- TRANSFORMATION --}}
                <div class="recycle-edit-section-title">
                    <span class="section-symbol">✦</span>
                    Berat & Hasil Transformasi
                </div>

                <div class="recycle-edit-grid">

                    <div class="recycle-edit-field">
                        <label>
                            <span class="label-symbol">✧</span>
                            Berat Bahan Masuk (kg) *
                        </label>

                        <input
                            type="number"
                            name="input_weight"
                            min="0.01"
                            step="0.01"
                            value="{{ old('input_weight',$wasteRecycling->input_weight) }}"
                            required
                        >

                        @error('input_weight')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-edit-field">
                        <label>
                            <span class="label-symbol">✧</span>
                            Nama Hasil Pengolahan *
                        </label>

                        <input
                            type="text"
                            name="output_name"
                            value="{{ old('output_name',$wasteRecycling->output_name) }}"
                            required
                        >

                        @error('output_name')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-edit-field">
                        <label>
                            <span class="label-symbol">✧</span>
                            Berat Hasil (kg) *
                        </label>

                        <input
                            type="number"
                            name="output_weight"
                            min="0"
                            step="0.01"
                            value="{{ old('output_weight',$wasteRecycling->output_weight) }}"
                            required
                        >

                        @error('output_weight')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-edit-field">
                        <label>
                            <span class="label-symbol">✧</span>
                            Status *
                        </label>

                        <select name="status" required>
                            @foreach(['menunggu','diproses','selesai'] as $status)
                                <option value="{{ $status }}" @selected(old('status',$wasteRecycling->status)==$status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>

                        @error('status')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- OFFICER & NOTES --}}
                <div class="recycle-edit-section-title">
                    <span class="section-symbol">✦</span>
                    Tim & Catatan Misi
                </div>

                <div class="recycle-edit-grid">

                    <div class="recycle-edit-field full">
                        <label>
                            <span class="label-symbol">✧</span>
                            Petugas Penanggung Jawab
                        </label>

                        <select name="processed_by">
                            <option value="">Belum ditentukan</option>

                            @foreach($officers as $officer)
                                <option value="{{ $officer->id }}" @selected(old('processed_by',$wasteRecycling->processed_by)==$officer->id)>
                                    {{ $officer->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('processed_by')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="recycle-edit-field full">
                        <label>
                            <span class="label-symbol">✧</span>
                            Keterangan
                        </label>

                        <textarea
                            name="description"
                            placeholder="Tambahkan catatan proses pengolahan jika diperlukan"
                        >{{ old('description',$wasteRecycling->description) }}</textarea>

                        @error('description')
                            <span class="recycle-edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- REMINDER --}}
                <div class="recycle-edit-note">

                    <div class="recycle-edit-note-symbol">✧</div>

                    <div>
                        <strong>Eco Mission Reminder!</strong><br>
                        Pastikan data berat bahan, hasil pengolahan, dan status aktivitas
                        sudah sesuai sebelum menyimpan perubahan.
                        Setiap data yang akurat membantu SIPEKA memantau proses daur ulang.
                    </div>

                </div>

                {{-- ACTIONS --}}
                <div class="recycle-edit-actions">

                    <a href="{{ route('admin.daur-ulang.show',$wasteRecycling->id) }}" class="recycle-edit-cancel">
                        <span>✧</span>
                        Batal
                    </a>

                    <button type="submit" class="recycle-edit-save">
                        <span>✦</span>
                        Simpan Perubahan
                        <span>✨</span>
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
