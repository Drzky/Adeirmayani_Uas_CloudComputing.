@extends('layouts.app')

@section('title', 'Data Daur Ulang')
@section('page-title', 'Data Daur Ulang')

@section('content')

<style>
/* =========================================================
   SIPEKA CUTE GALAXY DREAMLAND
   LIGHTWEIGHT CSS ANIMATION
========================================================= */

.recycle-page {
    --blue: #8BD5FF;
    --blue-deep: #55B7F2;
    --pink: #FFBCE5;
    --pink-deep: #F18BCB;
    --purple: #C7B5FF;
    --purple-deep: #9680F3;
    --mint: #A9EBDD;
    --yellow: #FFE5A9;

    position: relative;
    isolation: isolate;
    display: grid;
    gap: 25px;
    padding: 8px 5px 35px;
    color: #5B507F;
    font-family: 'DM Sans', sans-serif;
}

/* DREAMY BACKGROUND */

.recycle-page::before {
    content: "";
    position: absolute;
    inset: -25px -15px;
    z-index: -4;
    pointer-events: none;
    border-radius: 35px;
    background:
        radial-gradient(ellipse at 5% 5%, rgba(255,190,230,.35), transparent 35%),
        radial-gradient(ellipse at 95% 10%, rgba(145,213,255,.38), transparent 35%),
        radial-gradient(ellipse at 75% 60%, rgba(205,180,255,.28), transparent 40%),
        radial-gradient(ellipse at 10% 90%, rgba(174,244,230,.25), transparent 35%);
}

/* GALAXY STAR FIELD */

.recycle-stars,
.recycle-stars::before,
.recycle-stars::after {
    position: absolute;
    inset: 0;
    content: "";
    pointer-events: none;
    z-index: -2;
}

.recycle-stars {
    background-image:
        radial-gradient(circle, #FFFFFF 1.5px, transparent 2px),
        radial-gradient(circle, #C7B5FF 1.5px, transparent 2px),
        radial-gradient(circle, #FFBCE5 1.5px, transparent 2px),
        radial-gradient(circle, #8BD5FF 1.5px, transparent 2px);
    background-size: 100px 120px, 140px 160px, 180px 150px, 220px 190px;
    background-position: 5px 10px, 45px 30px, 85px 75px, 110px 20px;
    opacity: .55;
    animation: recycle-star-drift 40s linear infinite;
}

.recycle-stars::before {
    background-image:
        radial-gradient(circle, rgba(255,255,255,.95) 2px, transparent 3px),
        radial-gradient(circle, rgba(255,190,230,.9) 2px, transparent 3px),
        radial-gradient(circle, rgba(180,213,255,.9) 2px, transparent 3px);
    background-size: 250px 240px, 310px 270px, 350px 320px;
    background-position: 70px 90px, 150px 60px, 210px 130px;
    opacity: .65;
    animation: recycle-twinkle 5s ease-in-out infinite alternate;
}

.recycle-stars::after {
    background:
        radial-gradient(circle at 10% 20%, rgba(255,255,255,.9) 0 2px, transparent 3px),
        radial-gradient(circle at 75% 10%, rgba(255,255,255,.8) 0 2px, transparent 3px),
        radial-gradient(circle at 90% 60%, rgba(255,255,255,.9) 0 2px, transparent 3px),
        radial-gradient(circle at 25% 85%, rgba(255,255,255,.9) 0 2px, transparent 3px);
    animation: recycle-twinkle 4s ease-in-out infinite alternate-reverse;
}

/* FLOATING PLANETS */

.recycle-planet {
    position: absolute;
    z-index: -1;
    pointer-events: none;
    border-radius: 50%;
    animation: recycle-planet-float 9s ease-in-out infinite;
}

/* PINK SATURN */

.recycle-planet-saturn {
    width: 105px;
    height: 105px;
    top: 90px;
    right: 25px;

    background:
        radial-gradient(circle at 30% 25%,
        #FFF8FF 0%,
        #FFD8F0 22%,
        #FFB8E4 52%,
        #DFA5E9 100%);

    box-shadow:
        inset -14px -15px 25px rgba(177,103,194,.15),
        inset 8px 8px 20px rgba(255,255,255,.8),
        0 0 35px rgba(255,184,231,.3);
}

.recycle-planet-saturn::before {
    content: "";
    position: absolute;
    width: 150px;
    height: 35px;
    top: 35px;
    left: -23px;
    border-radius: 50%;
    border: 7px solid rgba(225,167,237,.8);
    transform: rotate(-22deg);
    box-shadow: inset 0 0 8px rgba(255,255,255,.8);
}

.recycle-planet-saturn::after {
    content: "";
    position: absolute;
    width: 150px;
    height: 35px;
    top: 35px;
    left: -23px;
    border-radius: 50%;
    border: 4px solid rgba(255,238,255,.85);
    transform: rotate(-22deg);
}

/* BLUE PLANET */

.recycle-planet-blue {
    width: 65px;
    height: 65px;
    top: 490px;
    left: 10px;

    background:
        radial-gradient(circle at 28% 22%,
        #FFFFFF 0%,
        #BFEAFF 25%,
        #8DD5FF 55%,
        #79B7FF 100%);

    box-shadow:
        inset -10px -12px 20px rgba(93,133,218,.18),
        inset 7px 8px 16px rgba(255,255,255,.8),
        0 0 30px rgba(136,209,255,.3);

    animation-delay: -3s;
}

/* LILAC MOON */

.recycle-planet-moon {
    width: 45px;
    height: 45px;
    top: 850px;
    right: 20px;

    background:
        radial-gradient(circle at 30% 25%,
        #FFFFFF 0%,
        #E6DCFF 35%,
        #BDAAFF 100%);

    box-shadow:
        inset -8px -7px 14px rgba(143,114,221,.2),
        0 0 25px rgba(201,180,255,.4);

    animation-delay: -5s;
}

/* =========================================================
   HERO HEADER
========================================================= */

.recycle-head {
    position: relative;
    overflow: hidden;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;

    padding: 35px;
    border-radius: 28px;
    border: 1px solid rgba(255,255,255,.95);

    background:
        linear-gradient(125deg,
        rgba(255,255,255,.97),
        rgba(240,248,255,.92) 45%,
        rgba(255,238,249,.94));

    box-shadow:
        0 15px 40px rgba(157,146,215,.12),
        inset 0 1px 0 #FFFFFF;

    backdrop-filter: blur(12px);
    animation: recycle-fade-up .7s ease both;
}

.recycle-head::before {
    content: "";
    position: absolute;
    width: 270px;
    height: 270px;
    top: -150px;
    right: 100px;
    border-radius: 50%;
    background: rgba(188,220,255,.35);
}

.recycle-head::after {
    content: "✦  ✧  ✦  ♡";
    position: absolute;
    right: 30px;
    bottom: 17px;
    color: #D2B7FF;
    font-size: 19px;
    letter-spacing: 9px;
    animation: recycle-twinkle 3s ease-in-out infinite alternate;
}

.recycle-head-content {
    position: relative;
    z-index: 1;
}

.recycle-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    margin-bottom: 15px;
    border-radius: 30px;

    background: linear-gradient(100deg, #EAF7FF, #FFF0FA);
    color: #8A83BD;

    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.recycle-kicker span {
    color: #F5A4D5;
    animation: recycle-star-spin 5s linear infinite;
}

.recycle-head h2 {
    font: 800 28px 'Space Grotesk', sans-serif;
    line-height: 1.3;
    margin: 0 0 10px;
    color: #62558C;
    letter-spacing: -.7px;
}

.recycle-head p {
    font-size: 12px;
    color: #A09AB9;
    margin: 0;
    line-height: 1.8;
}

.recycle-head-planet {
    position: relative;
    z-index: 1;
    width: 90px;
    height: 90px;
    flex-shrink: 0;
    margin-right: 30px;
    border-radius: 50%;

    background:
        radial-gradient(circle at 30% 25%,
        #FFFFFF 0%,
        #E2D6FF 24%,
        #B9A5FF 58%,
        #A5A1FF 100%);

    box-shadow:
        inset -10px -12px 20px rgba(132,110,211,.16),
        inset 7px 7px 17px rgba(255,255,255,.8),
        0 0 35px rgba(185,165,255,.4);

    animation: recycle-planet-float 6s ease-in-out infinite;
}

.recycle-head-planet::before {
    content: "";
    position: absolute;
    width: 125px;
    height: 30px;
    left: -18px;
    top: 30px;
    border: 5px solid #D7C5FF;
    border-radius: 50%;
    transform: rotate(-25deg);
}

.recycle-head-planet::after {
    content: "✦";
    position: absolute;
    top: -15px;
    right: -18px;
    color: #FFB9E6;
    font-size: 23px;
    animation: recycle-twinkle 2s ease-in-out infinite alternate;
}

/* ADD BUTTON */

.recycle-btn {
    position: relative;
    overflow: hidden;
    z-index: 2;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 13px 19px;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 15px;

    background: linear-gradient(120deg, #8DD9FF, #B9AEFF 55%, #F5A9D9);
    color: #FFFFFF;

    text-decoration: none;
    font-size: 11px;
    font-weight: 800;

    box-shadow:
        0 8px 22px rgba(166,167,238,.25),
        inset 0 1px 0 rgba(255,255,255,.4);

    transition: transform .25s ease, box-shadow .25s ease;
}

.recycle-btn:hover {
    transform: translateY(-4px);
    color: #FFFFFF;
    box-shadow: 0 13px 28px rgba(166,167,238,.35);
}

.recycle-btn::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -100%;
    width: 45%;
    height: 200%;
    background: rgba(255,255,255,.3);
    transform: rotate(25deg);
    transition: left .5s ease;
}

.recycle-btn:hover::after {
    left: 140%;
}

/* =========================================================
   STAT CARDS
========================================================= */

.recycle-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 15px;
}

.recycle-stat {
    position: relative;
    overflow: hidden;

    padding: 22px 20px;
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 23px;

    background:
        linear-gradient(140deg,
        rgba(255,255,255,.96),
        rgba(248,249,255,.9));

    box-shadow:
        0 12px 30px rgba(157,146,215,.10),
        inset 0 1px 0 #FFFFFF;

    backdrop-filter: blur(10px);

    animation: recycle-fade-up .7s ease both;
    transition: transform .3s ease, box-shadow .3s ease;
}

.recycle-stat:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 35px rgba(157,146,215,.18);
}

.recycle-stat:nth-child(2) {
    animation-delay: .08s;
}

.recycle-stat:nth-child(3) {
    animation-delay: .16s;
}

.recycle-stat:nth-child(4) {
    animation-delay: .24s;
}

.recycle-stat::before {
    content: "";
    position: absolute;
    width: 100px;
    height: 100px;
    top: -45px;
    right: -35px;
    border-radius: 50%;
    background: var(--stat-color, rgba(193,180,255,.2));
    opacity: .7;
}

.recycle-stat::after {
    content: "✦";
    position: absolute;
    right: 20px;
    top: 22px;
    font-size: 17px;
    color: var(--stat-star, #D6C6FF);
    animation: recycle-twinkle 3s ease-in-out infinite alternate;
}

.recycle-stat.stat-pink {
    --stat-color: rgba(255,190,230,.45);
    --stat-star: #F4A9D9;
}

.recycle-stat.stat-blue {
    --stat-color: rgba(143,213,255,.45);
    --stat-star: #88CFFF;
}

.recycle-stat.stat-purple {
    --stat-color: rgba(201,180,255,.45);
    --stat-star: #B7A2FF;
}

.recycle-stat.stat-mint {
    --stat-color: rgba(168,240,224,.45);
    --stat-star: #87DCC8;
}

.recycle-stat small {
    position: relative;
    z-index: 1;
    font-size: 10px;
    color: #9891B2;
    font-weight: 700;
}

.recycle-stat strong {
    position: relative;
    z-index: 1;
    display: block;
    font: 800 25px 'Space Grotesk', sans-serif;
    margin-top: 12px;
    color: #655A91;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.recycle-stat strong small {
    font: 700 11px 'DM Sans', sans-serif;
    color: #A29ABB;
}

/* =========================================================
   MAIN PANEL
========================================================= */

.recycle-panel {
    position: relative;
    overflow: hidden;
    padding: 27px;

    border: 1px solid rgba(255,255,255,.95);
    border-radius: 26px;

    background:
        linear-gradient(140deg,
        rgba(255,255,255,.97),
        rgba(248,249,255,.92));

    box-shadow:
        0 12px 32px rgba(157,146,215,.10),
        inset 0 1px 0 #FFFFFF;

    backdrop-filter: blur(10px);
    animation: recycle-fade-up .8s ease both;
}

.recycle-panel::before {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    top: -90px;
    right: -50px;
    border-radius: 50%;
    background: rgba(214,202,255,.16);
    pointer-events: none;
}

.recycle-panel-heading {
    position: relative;
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 7px;
}

.recycle-panel-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    border-radius: 15px;

    background: linear-gradient(135deg, #E2F5FF, #F1E9FF);
    box-shadow: inset 0 1px 0 #FFFFFF;

    color: #8C83D4;
    font-size: 20px;
}

.recycle-panel h3 {
    font: 800 16px 'Space Grotesk', sans-serif;
    color: #685A93;
    margin: 0 0 5px;
}

.recycle-muted {
    font-size: 11px;
    color: #A19AB9;
    margin: 0;
    line-height: 1.7;
}

/* =========================================================
   FILTER FORM
========================================================= */

.recycle-filter {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0,2fr) minmax(140px,1fr) auto;
    gap: 11px;
    margin: 24px 0;
    padding: 17px;

    border: 1px solid rgba(255,255,255,.95);
    border-radius: 19px;

    background:
        linear-gradient(115deg,
        rgba(237,248,255,.75),
        rgba(250,241,255,.7));
}

.recycle-filter input,
.recycle-filter select {
    height: 43px;
    width: 100%;
    min-width: 0;

    border: 1px solid #E6E3F3;
    border-radius: 12px;
    padding: 0 13px;

    font: 11px 'DM Sans', sans-serif;
    color: #62577F;

    background: rgba(255,255,255,.9);
    outline: none;

    transition: border-color .25s ease, box-shadow .25s ease;
}

.recycle-filter input::placeholder {
    color: #B3ADC7;
}

.recycle-filter input:focus,
.recycle-filter select:focus {
    border-color: #B9B0FF;
    box-shadow: 0 0 0 4px rgba(193,180,255,.16);
}

.recycle-filter-buttons {
    display: flex;
    gap: 8px;
}

.recycle-filter .recycle-btn {
    height: 43px;
    padding: 0 17px;
}

.recycle-reset {
    height: 43px;
    padding: 0 15px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    background: linear-gradient(120deg, #F1EDFF, #EAF7FF);
    color: #8579B6;

    border: 1px solid #FFFFFF;
    border-radius: 12px;

    text-decoration: none;
    font-size: 11px;
    font-weight: 800;

    transition: transform .25s ease, box-shadow .25s ease;
}

.recycle-reset:hover {
    transform: translateY(-3px);
    color: #8579B6;
    box-shadow: 0 8px 20px rgba(157,146,215,.15);
}

/* =========================================================
   TABLE
========================================================= */

.recycle-table-wrap {
    position: relative;
    overflow-x: auto;
    border-radius: 17px;
    border: 1px solid #F0ECFA;
    background: rgba(255,255,255,.75);
}

.recycle-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 850px;
}

.recycle-table th {
    position: relative;
    background: linear-gradient(100deg, #EEF7FF, #F7F0FF, #FFF1FA);
    color: #8279A4;

    text-align: left;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .4px;

    padding: 16px 13px;
    white-space: nowrap;
    border-bottom: 1px solid #EAE5F7;
}

.recycle-table td {
    padding: 16px 13px;
    border-bottom: 1px solid #F0EDF7;

    font-size: 11px;
    color: #625A7C;
    vertical-align: middle;

    transition: background .2s ease;
}

.recycle-table tbody tr {
    transition: transform .2s ease;
}

.recycle-table tbody tr:hover td {
    background: linear-gradient(100deg, #F3FAFF, #FBF5FF);
}

.recycle-table tbody tr:last-child td {
    border-bottom: 0;
}

.recycle-code {
    display: inline-block;
    color: #7F75C9;
    font-weight: 800;
    font-size: 11px;
    margin-bottom: 5px;
}

.recycle-date {
    color: #A7A0BC;
    font-size: 10px;
}

.recycle-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
    border: 1px solid rgba(255,255,255,.8);
}

.recycle-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.recycle-menunggu {
    background: linear-gradient(110deg, #FFF2DE, #FFF0F8);
    color: #B77D7D;
}

.recycle-diproses {
    background: linear-gradient(110deg, #E8F2FF, #F0EFFF);
    color: #7A82D0;
}

.recycle-selesai {
    background: linear-gradient(110deg, #E0F8F1, #E8F6FF);
    color: #239D80;
}

/* =========================================================
   ACTION BUTTONS
========================================================= */

.recycle-actions {
    display: flex;
    gap: 6px;
    align-items: center;
}

.recycle-actions form {
    margin: 0;
}

.recycle-actions a,
.recycle-actions button {
    display: inline-flex;
    justify-content: center;
    align-items: center;

    border: 1px solid rgba(255,255,255,.9);
    border-radius: 9px;
    padding: 8px 11px;

    text-decoration: none;
    font: 800 10px 'DM Sans', sans-serif;
    cursor: pointer;

    transition: transform .22s ease, box-shadow .22s ease;
}

.recycle-actions a:hover,
.recycle-actions button:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 15px rgba(150,140,205,.18);
}

.recycle-detail {
    background: linear-gradient(120deg, #DDFBF0, #E6F7FF);
    color: #398D85;
}

.recycle-edit {
    background: linear-gradient(120deg, #E8F6FF, #F0EFFF);
    color: #6D83BD;
}

.recycle-delete {
    background: linear-gradient(120deg, #FFE9ED, #FFF0F8);
    color: #D17899;
}

/* EMPTY TABLE */

.recycle-empty {
    text-align: center;
    padding: 45px 20px !important;
    color: #A19AB9 !important;
    font-size: 12px !important;
}

.recycle-empty::before {
    content: "☁ ✧ ♡ ✧ ☁";
    display: block;
    color: #C5B5F5;
    font-size: 24px;
    margin-bottom: 12px;
}

/* PAGINATION */

.recycle-pagination {
    position: relative;
    margin-top: 20px;
    padding-top: 5px;
}

.recycle-pagination nav {
    display: flex;
    justify-content: center;
}

.recycle-pagination nav div:first-child {
    display: none;
}

.recycle-pagination nav div:last-child {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
}

.recycle-pagination span,
.recycle-pagination a {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-width: 34px;
    height: 34px;
    padding: 0 11px;

    border: 1px solid #EAE5F7;
    border-radius: 10px;

    background: rgba(255,255,255,.9);
    color: #8B81B4;

    text-decoration: none;
    font-size: 11px;
    font-weight: 700;

    transition: transform .2s ease, background .2s ease;
}

.recycle-pagination a:hover {
    transform: translateY(-2px);
    background: #F2ECFF;
}

.recycle-pagination span[aria-current="page"] span {
    background: linear-gradient(120deg, #B8DFFF, #D5C6FF);
    color: #FFFFFF;
    border-color: transparent;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes recycle-fade-up {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes recycle-planet-float {
    0%, 100% {
        transform: translateY(0) rotate(-5deg);
    }
    50% {
        transform: translateY(-15px) rotate(5deg);
    }
}

@keyframes recycle-twinkle {
    0% {
        opacity: .35;
    }
    100% {
        opacity: .95;
    }
}

@keyframes recycle-star-drift {
    0% {
        background-position: 5px 10px, 45px 30px, 85px 75px, 110px 20px;
    }
    100% {
        background-position: 5px 150px, 45px 200px, 85px 225px, 110px 250px;
    }
}

@keyframes recycle-star-spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

/* =========================================================
   RESPONSIVE TABLET
========================================================= */

@media(max-width: 1000px) {
    .recycle-stats {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }

    .recycle-head {
        padding: 28px;
    }

    .recycle-head-planet {
        width: 70px;
        height: 70px;
        margin-right: 20px;
    }

    .recycle-head-planet::before {
        width: 100px;
        height: 24px;
        top: 23px;
        left: -15px;
    }

    .recycle-filter {
        grid-template-columns: minmax(0,1fr) minmax(130px,1fr);
    }

    .recycle-filter-buttons {
        grid-column: 1 / -1;
    }
}

/* =========================================================
   RESPONSIVE MOBILE
========================================================= */

@media(max-width: 600px) {
    .recycle-page {
        gap: 18px;
        padding: 5px 0 25px;
    }

    .recycle-head {
        padding: 24px 20px;
        border-radius: 22px;
        align-items: flex-start;
    }

    .recycle-head h2 {
        font-size: 22px;
    }

    .recycle-head p {
        font-size: 11px;
    }

    .recycle-head-planet {
        display: none;
    }

    .recycle-head::after {
        right: 15px;
        bottom: 12px;
        font-size: 14px;
    }

    .recycle-head .recycle-btn {
        width: 100%;
    }

    .recycle-stats {
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 11px;
    }

    .recycle-stat {
        padding: 18px 14px;
        border-radius: 19px;
    }

    .recycle-stat strong {
        font-size: 20px;
    }

    .recycle-stat small {
        font-size: 9px;
    }

    .recycle-panel {
        padding: 17px 13px;
        border-radius: 21px;
    }

    .recycle-panel h3 {
        font-size: 14px;
    }

    .recycle-filter {
        grid-template-columns: 1fr;
        gap: 10px;
        padding: 13px;
    }

    .recycle-filter-buttons {
        grid-column: auto;
    }

    .recycle-filter-buttons .recycle-btn,
    .recycle-filter-buttons .recycle-reset {
        flex: 1;
    }

    .recycle-table {
        min-width: 850px;
    }

    .recycle-planet-saturn {
        right: -35px;
        opacity: .65;
    }

    .recycle-planet-blue {
        left: -20px;
        opacity: .6;
    }

    .recycle-planet-moon {
        right: -10px;
        opacity: .6;
    }
}

/* ACCESSIBILITY + LOW MOTION */

@media(prefers-reduced-motion: reduce) {
    .recycle-page *,
    .recycle-page *::before,
    .recycle-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="recycle-page">

    {{-- GALAXY DECOR --}}
    <div class="recycle-stars"></div>
    <div class="recycle-planet recycle-planet-saturn"></div>
    <div class="recycle-planet recycle-planet-blue"></div>
    <div class="recycle-planet recycle-planet-moon"></div>

    {{-- HERO HEADER --}}
    <div class="recycle-head">

        <div class="recycle-head-content">

            <div class="recycle-kicker">
                <span>✦</span>
                SIPEKA · Eco Galaxy
            </div>

            <h2>Data Daur Ulang</h2>

            <p>
                Pantau proses pengolahan dan hasil daur ulang sampah.<br>
                Setiap langkah kecil menciptakan bumi yang lebih bersih.
            </p>

        </div>

        <div class="recycle-head-planet"></div>

        <a href="{{ route('admin.daur-ulang.create') }}" class="recycle-btn">
            ✦ + Tambah Daur Ulang
        </a>

    </div>

    {{-- STATISTIK --}}
    <section class="recycle-stats">

        <div class="recycle-stat stat-pink">
            <small>Total Aktivitas</small>
            <strong>{{ number_format($totalRecyclings) }}</strong>
        </div>

        <div class="recycle-stat stat-blue">
            <small>Total Bahan Diolah</small>
            <strong>
                {{ number_format((float)$totalInputWeight,2,',','.') }}
                <small>kg</small>
            </strong>
        </div>

        <div class="recycle-stat stat-purple">
            <small>Total Hasil Daur Ulang</small>
            <strong>
                {{ number_format((float)$totalOutputWeight,2,',','.') }}
                <small>kg</small>
            </strong>
        </div>

        <div class="recycle-stat stat-mint">
            <small>Proses Selesai</small>
            <strong>{{ number_format($completedRecyclings) }}</strong>
        </div>

    </section>

    {{-- PANEL DAFTAR --}}
    <section class="recycle-panel">

        <div class="recycle-panel-heading">

            <div class="recycle-panel-icon">
                ♻
            </div>

            <div>
                <h3>Daftar Aktivitas Daur Ulang</h3>
                <p class="recycle-muted">
                    Catatan bahan yang diproses dan hasil pengolahannya.
                </p>
            </div>

        </div>

        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('admin.daur-ulang.index') }}"
              class="recycle-filter">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode, bahan, hasil, atau petugas..."
            >

            <select name="status">
                <option value="">Semua Status</option>

                @foreach(['menunggu','diproses','selesai'] as $status)
                    <option value="{{ $status }}" @selected(request('status')==$status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <div class="recycle-filter-buttons">

                <button type="submit" class="recycle-btn">
                    ✦ Cari
                </button>

                <a href="{{ route('admin.daur-ulang.index') }}" class="recycle-reset">
                    Reset
                </a>

            </div>

        </form>

        {{-- TABLE --}}
        <div class="recycle-table-wrap">

            <table class="recycle-table">

                <thead>
                    <tr>
                        <th>KODE / TANGGAL</th>
                        <th>BAHAN DIOLAH</th>
                        <th>BERAT MASUK</th>
                        <th>HASIL PENGOLAHAN</th>
                        <th>BERAT HASIL</th>
                        <th>PETUGAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($recyclings as $recycling)

                    <tr>

                        <td>
                            <span class="recycle-code">
                                {{ $recycling->recycling_code }}
                            </span>
                            <br>
                            <span class="recycle-date">
                                {{ $recycling->recycling_date?->format('d M Y') }}
                            </span>
                        </td>

                        <td>
                            {{ $recycling->material_name }}
                        </td>

                        <td>
                            {{ number_format((float)$recycling->input_weight,2,',','.') }} kg
                        </td>

                        <td>
                            {{ $recycling->output_name }}
                        </td>

                        <td>
                            {{ number_format((float)$recycling->output_weight,2,',','.') }} kg
                        </td>

                        <td>
                            {{ $recycling->officer?->name ?? 'Belum ditentukan' }}
                        </td>

                        <td>
                            <span class="recycle-badge recycle-{{ $recycling->status }}">
                                {{ ucfirst($recycling->status) }}
                            </span>
                        </td>

                        <td>

                            <div class="recycle-actions">

                                <a class="recycle-detail"
                                   href="{{ route('admin.daur-ulang.show',$recycling->id) }}">
                                    Detail
                                </a>

                                <a class="recycle-edit"
                                   href="{{ route('admin.daur-ulang.edit',$recycling->id) }}">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.daur-ulang.destroy',$recycling->id) }}"
                                      onsubmit="return confirm('Hapus data daur ulang ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="recycle-delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="recycle-empty">
                            Belum ada aktivitas daur ulang.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="recycle-pagination">
            {{ $recyclings->withQueryString()->links() }}
        </div>

    </section>

</div>

@endsection