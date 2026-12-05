@extends('layouts.app')

@section('title', 'Tugas Pengangkutan')
@section('page-title', 'Tugas Pengangkutan')

@section('content')

<style>
/* =========================================================
   SIPEKA GALAXY LIGHT 3D - TRANSPORT DISPATCH
   Lavender | Purple | Baby Blue | Cyan | Cosmic White
========================================================= */

.petugas-dispatch {
    --purple: #7957E8;
    --purple2: #A58AF5;
    --blue: #65AEF5;
    --cyan: #70D9F3;
    --pink: #E5B9FA;
    --text: #35265F;
    --muted: #8D87A8;

    color: var(--text);
    display: grid;
    gap: 24px;
    position: relative;
    isolation: isolate;
    animation: galaxyEnter .8s ease both;
}

@keyframes galaxyEnter {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}

/* COSMIC BACKGROUND */
.petugas-dispatch::before,
.petugas-dispatch::after {
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    border-radius: 50%;
    filter: blur(65px);
    z-index: -1;
    pointer-events: none;
}

.petugas-dispatch::before {
    left: -180px;
    top: 5%;
    background: radial-gradient(circle, rgba(178,148,255,.2), transparent 70%);
    animation: cosmicAura 16s ease-in-out infinite alternate;
}

.petugas-dispatch::after {
    right: -180px;
    bottom: 0;
    background: radial-gradient(circle, rgba(95,211,248,.18), transparent 70%);
    animation: cosmicAura 19s ease-in-out infinite alternate-reverse;
}

@keyframes cosmicAura {
    from { transform: translate(0,0) scale(1); }
    to { transform: translate(70px,-50px) scale(1.2); }
}

/* HEADER GALAXY */
.pd-header {
    position: relative;
    overflow: hidden;
    min-height: 300px;
    padding: 38px;
    border-radius: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    isolation: isolate;
    background:
        radial-gradient(circle at 85% 15%, rgba(255,255,255,.4), transparent 30%),
        linear-gradient(115deg, #7E68E9 0%, #7999F2 48%, #72CBE8 100%);
    border: 1px solid rgba(255,255,255,.85);
    box-shadow:
        0 25px 60px rgba(116,117,225,.2),
        0 5px 20px rgba(103,174,245,.12),
        inset 0 1px 0 rgba(255,255,255,.85);
    transform-style: preserve-3d;
}

.pd-header::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: .75;
    pointer-events: none;
    background-image:
        radial-gradient(2px 2px at 12% 20%, white 99%, transparent),
        radial-gradient(3px 3px at 35% 70%, white 99%, transparent),
        radial-gradient(2px 2px at 55% 30%, #E9DDFF 99%, transparent),
        radial-gradient(3px 3px at 75% 60%, white 99%, transparent),
        radial-gradient(2px 2px at 90% 25%, #E5F8FF 99%, transparent),
        radial-gradient(2px 2px at 20% 85%, white 99%, transparent);
    background-size: 260px 220px;
    animation: starDrift 35s linear infinite;
}

@keyframes starDrift {
    from { background-position: 0 0; }
    to { background-position: 260px 220px; }
}

.pd-header-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
    transform: translateZ(35px);
}

.pd-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    margin-bottom: 20px;
    border-radius: 30px;
    color: white;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 2px;
    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.4);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.3);
    backdrop-filter: blur(15px);
}

.pd-eyebrow::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #73F8D1;
    box-shadow: 0 0 15px #73F8D1;
    animation: dotPulse 1.8s infinite;
}

@keyframes dotPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: .45; transform: scale(.7); }
}

.pd-header h2 {
    color: white;
    font-size: clamp(30px, 4vw, 46px);
    line-height: 1.17;
    font-weight: 950;
    letter-spacing: -1.5px;
    margin: 0 0 18px;
    text-shadow: 0 5px 20px rgba(79,72,180,.15);
}

.pd-header p {
    max-width: 600px;
    color: rgba(255,255,255,.94);
    font-size: 13px;
    line-height: 1.9;
    margin: 0;
}

.pd-date {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 22px;
    padding: 12px 17px;
    border-radius: 30px;
    color: white;
    font-size: 11px;
    font-weight: 850;
    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.4);
    backdrop-filter: blur(15px);
}

.pd-header-icon {
    width: 250px;
    height: 250px;
    position: relative;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    perspective: 800px;
    transform-style: preserve-3d;
}

/* PLANET */
.pd-planet {
    width: 135px;
    height: 135px;
    position: relative;
    z-index: 3;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
        radial-gradient(circle at 30% 23%, #FFFFFF 0%, #F2E8FF 20%, #C9B7F9 45%, #91B6F8 75%, #72CBE7 100%);
    box-shadow:
        inset -18px -18px 30px rgba(91,96,190,.25),
        inset 12px 12px 25px rgba(255,255,255,.95),
        0 0 40px rgba(255,255,255,.5),
        0 0 80px rgba(177,155,255,.5);
    transform-style: preserve-3d;
    animation: planetHover 4s ease-in-out infinite;
}

.pd-planet::before {
    content: "";
    position: absolute;
    inset: 12px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.45);
    box-shadow: inset 0 0 20px rgba(255,255,255,.4);
}

.pd-planet span {
    position: relative;
    z-index: 5;
    font-size: 48px;
    filter: drop-shadow(0 6px 12px rgba(70,80,170,.25));
    animation: planetIcon 3s ease-in-out infinite;
}

@keyframes planetHover {
    0%, 100% { transform: translateY(0) rotate(-5deg); }
    50% { transform: translateY(-15px) rotate(5deg); }
}

@keyframes planetIcon {
    0%, 100% { transform: translateZ(15px) scale(1); }
    50% { transform: translateZ(35px) scale(1.12); }
}

/* ORBIT */
.pd-orbit {
    position: absolute;
    width: 235px;
    height: 90px;
    border: 3px solid rgba(255,255,255,.8);
    border-radius: 50%;
    transform: rotate(-28deg);
    box-shadow: 0 0 15px rgba(255,255,255,.3);
    animation: orbitRotate 9s linear infinite;
}

.pd-orbit.orbit-two {
    width: 215px;
    height: 100px;
    border-color: rgba(230,215,255,.85);
    animation: orbitRotateTwo 12s linear infinite;
}

.pd-orbit.orbit-three {
    width: 180px;
    height: 70px;
    border-color: rgba(119,239,255,.8);
    animation: orbitRotate 15s linear infinite reverse;
}

@keyframes orbitRotate {
    from { transform: rotate(-28deg); }
    to { transform: rotate(332deg); }
}

@keyframes orbitRotateTwo {
    from { transform: rotate(48deg); }
    to { transform: rotate(408deg); }
}

.pd-spark {
    position: absolute;
    color: white;
    font-size: 27px;
    text-shadow: 0 0 18px white;
    animation: sparkFloat 3s ease-in-out infinite;
}

.pd-spark.one {
    right: 5px;
    top: 15px;
}

.pd-spark.two {
    left: 5px;
    bottom: 15px;
    font-size: 20px;
    animation-delay: -1.5s;
}

@keyframes sparkFloat {
    0%, 100% { transform: translateY(0) scale(.8); opacity: .65; }
    50% { transform: translateY(-12px) scale(1.2); opacity: 1; }
}

/* SUMMARY CARDS */
.pd-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
    perspective: 1200px;
}

.pd-summary-card {
    position: relative;
    overflow: hidden;
    padding: 22px;
    border-radius: 22px;
    background: linear-gradient(145deg, rgba(255,255,255,.98), rgba(248,246,255,.95));
    border: 1px solid rgba(167,139,250,.25);
    box-shadow: 0 15px 40px rgba(116,87,200,.09), inset 0 1px 0 white;
    transform-style: preserve-3d;
    animation: cardFloat 7s ease-in-out infinite;
    transition: .4s cubic-bezier(.2,.8,.2,1);
}

.pd-summary-card:nth-child(2) { animation-delay: -1.5s; }
.pd-summary-card:nth-child(3) { animation-delay: -3s; }
.pd-summary-card:nth-child(4) { animation-delay: -4.5s; }

@keyframes cardFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}

.pd-summary-card:hover {
    transform: translateY(-10px) rotateX(3deg) rotateY(-2deg);
    border-color: rgba(121,87,232,.4);
    box-shadow: 0 28px 55px rgba(116,87,200,.16), 0 0 30px rgba(103,174,245,.13);
}

.pd-summary-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #9272F5, #69B6F8, #7CE0F1, #D7B3FC);
    background-size: 200% 100%;
    animation: gradientFlow 5s linear infinite;
}

@keyframes gradientFlow {
    from { background-position: 0 0; }
    to { background-position: 200% 0; }
}

.pd-summary-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pd-summary-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    font-size: 22px;
    color: white;
    box-shadow: 0 10px 25px rgba(121,87,232,.2);
    transform: translateZ(20px);
    transition: .4s ease;
}

.pd-summary-card:hover .pd-summary-icon {
    transform: translateZ(35px) rotate(-8deg) scale(1.1);
}

.pd-purple { background: linear-gradient(135deg, #9275F1, #6C89F0); }
.pd-orange { background: linear-gradient(135deg, #F5C879, #E8A842); }
.pd-blue { background: linear-gradient(135deg, #7DD3FC, #5B9EF4); }
.pd-green { background: linear-gradient(135deg, #79E4C6, #36B99B); }

.pd-summary-card small {
    display: block;
    color: #858198;
    font-size: 11px;
    margin-top: 17px;
}

.pd-summary-card h3 {
    font-size: 28px;
    font-weight: 950;
    margin: 5px 0 0;
    background: linear-gradient(90deg, #7957E8, #48A9DF);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

/* MAIN CONTENT */
.pd-main {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 270px;
    gap: 20px;
    align-items: start;
    perspective: 1200px;
}

.pd-task-section,
.pd-side-panel {
    position: relative;
    overflow: hidden;
    background: linear-gradient(145deg, rgba(255,255,255,.98), rgba(248,246,255,.95));
    border: 1px solid rgba(167,139,250,.25);
    border-radius: 25px;
    padding: 24px;
    box-shadow: 0 15px 40px rgba(116,87,200,.08), inset 0 1px 0 white;
    transform-style: preserve-3d;
    transition: .4s ease;
}

.pd-task-section:hover,
.pd-side-panel:hover {
    box-shadow: 0 22px 45px rgba(116,87,200,.13), 0 0 25px rgba(103,174,245,.1);
    border-color: rgba(121,87,232,.3);
}

.pd-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.pd-section-heading h3 {
    font-size: 18px;
    font-weight: 950;
    margin: 0 0 7px;
    color: #44316F;
}

.pd-section-heading p {
    font-size: 11px;
    color: #9993AD;
    margin: 0;
    line-height: 1.6;
}

.pd-count {
    padding: 10px 15px;
    background: linear-gradient(120deg, #F0E9FF, #E6F7FF);
    color: #7957E8;
    border: 1px solid rgba(167,139,250,.25);
    border-radius: 30px;
    font-size: 10px;
    font-weight: 900;
    white-space: nowrap;
    box-shadow: 0 7px 20px rgba(121,87,232,.08);
}

/* FILTER */
.pd-filter {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr auto;
    gap: 9px;
    margin-bottom: 20px;
}

.pd-filter input,
.pd-filter select {
    width: 100%;
    height: 42px;
    border: 1px solid #E5DFF5;
    border-radius: 11px;
    padding: 0 12px;
    color: #39354E;
    background: rgba(255,255,255,.9);
    font-family: inherit;
    font-size: 11px;
    min-width: 0;
    transition: .3s ease;
}

.pd-filter input:focus,
.pd-filter select:focus {
    outline: none;
    border-color: #9272F5;
    box-shadow: 0 0 0 4px rgba(146,114,245,.12);
}

.pd-filter button {
    border: 0;
    border-radius: 11px;
    padding: 0 16px;
    background: linear-gradient(120deg, #7957E8, #65AEF5);
    color: white;
    font-size: 11px;
    font-weight: 900;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(121,87,232,.2);
    transition: .3s ease;
}

.pd-filter button:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(121,87,232,.3);
}

.pd-reset {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 12px;
    border-radius: 11px;
    background: linear-gradient(120deg, #F0E9FF, #E6F7FF);
    color: #625D75;
    text-decoration: none;
    font-size: 11px;
    font-weight: 800;
    transition: .3s ease;
}

.pd-reset:hover {
    transform: translateY(-3px);
    color: #7957E8;
}

/* TASK LIST */
.pd-task-list {
    display: grid;
    gap: 17px;
    perspective: 1200px;
}

.pd-task {
    position: relative;
    border: 1px solid rgba(167,139,250,.22);
    border-radius: 20px;
    overflow: hidden;
    background: linear-gradient(145deg, #FFFFFF, #FAF9FF);
    box-shadow: 0 10px 25px rgba(116,87,200,.05);
    transform-style: preserve-3d;
    animation: taskFloat 8s ease-in-out infinite;
    transition: .4s cubic-bezier(.2,.8,.2,1);
}

.pd-task:nth-child(even) { animation-delay: -4s; }

@keyframes taskFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-3px); }
}

.pd-task:hover {
    transform: translateY(-8px) rotateX(1.5deg);
    border-color: rgba(121,87,232,.4);
    box-shadow: 0 22px 45px rgba(116,87,200,.13), 0 0 25px rgba(103,174,245,.1);
}

.pd-task-accent {
    height: 5px;
    background: linear-gradient(90deg, #9272F5, #69B6F8, #7CE0F1);
    background-size: 200% 100%;
    animation: gradientFlow 5s linear infinite;
}

.pd-task[data-status="dijadwalkan"] .pd-task-accent {
    background: linear-gradient(90deg, #F5C879, #E8A842, #FFE2A6);
}

.pd-task[data-status="dalam_perjalanan"] .pd-task-accent {
    background: linear-gradient(90deg, #9272F5, #69B6F8, #7CE0F1);
}

.pd-task[data-status="selesai"] .pd-task-accent {
    background: linear-gradient(90deg, #79E4C6, #36B99B, #B5F7E4);
}

.pd-task-body {
    padding: 20px;
    transform-style: preserve-3d;
}

.pd-task-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.pd-code {
    color: #7957E8;
    font-size: 12px;
    font-weight: 950;
}

.pd-task-date {
    color: #9993AD;
    font-size: 10px;
    margin-left: 8px;
}

.pd-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 900;
    border: 1px solid transparent;
}

.pd-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 8px currentColor;
}

.pd-status-dijadwalkan {
    background: linear-gradient(120deg, #FFF3D9, #FFF9E9);
    color: #A66B00;
    border-color: #F8E4B8;
}

.pd-status-dalam_perjalanan {
    background: linear-gradient(120deg, #EEE7FF, #E4F7FF);
    color: #6650D9;
    border-color: #E0D7FC;
}

.pd-status-selesai {
    background: linear-gradient(120deg, #DDF8F0, #E9FFF8);
    color: #16866D;
    border-color: #C5F1E3;
}

/* ROUTE */
.pd-route {
    display: grid;
    grid-template-columns: minmax(0,1fr) 55px minmax(0,1fr);
    align-items: center;
    gap: 10px;
    padding: 22px 5px;
}

.pd-route-label {
    display: block;
    font-size: 9px;
    color: #9993AD;
    margin-bottom: 7px;
    text-transform: uppercase;
    letter-spacing: .8px;
    font-weight: 800;
}

.pd-route-place {
    font-size: 13px;
    font-weight: 850;
    color: #39354E;
    overflow-wrap: anywhere;
    line-height: 1.6;
}

.pd-route-arrow {
    display: grid;
    place-items: center;
    color: #7957E8;
    font-size: 20px;
    position: relative;
    animation: arrowPulse 2s ease-in-out infinite;
}

.pd-route-arrow::before {
    content: "";
    position: absolute;
    width: 100%;
    border-top: 1px dashed #B9A5FF;
}

.pd-route-arrow span {
    position: relative;
    background: white;
    padding: 0 7px;
}

@keyframes arrowPulse {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(5px); }
}

/* TASK INFO */
.pd-task-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    background: linear-gradient(120deg, #F7F3FF, #F0FAFF);
    border: 1px solid rgba(167,139,250,.15);
    border-radius: 15px;
    padding: 15px;
}

.pd-info-item {
    min-width: 0;
    padding: 11px;
    border-radius: 11px;
    background: rgba(255,255,255,.75);
    border: 1px solid rgba(167,139,250,.12);
    transition: .3s ease;
}

.pd-info-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(121,87,232,.08);
    border-color: rgba(121,87,232,.25);
}

.pd-info-item small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    margin-bottom: 7px;
}

.pd-info-item strong {
    display: block;
    color: #39354E;
    font-size: 11px;
    overflow-wrap: anywhere;
    line-height: 1.5;
}

/* TASK FOOTER */
.pd-task-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 17px;
}

.pd-waste-type {
    font-size: 11px;
    color: #77738D;
}

.pd-waste-type strong {
    color: #7957E8;
    font-weight: 900;
}

.pd-task-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.pd-task-actions form {
    margin: 0;
}

.pd-detail-btn,
.pd-update-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 37px;
    padding: 9px 14px;
    border-radius: 10px;
    text-decoration: none;
    border: 0;
    font-family: inherit;
    font-size: 10px;
    font-weight: 900;
    cursor: pointer;
    transition: .3s ease;
}

.pd-detail-btn {
    color: #7957E8;
    background: linear-gradient(120deg, #F0E9FF, #E6F7FF);
    border: 1px solid rgba(167,139,250,.2);
}

.pd-detail-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(121,87,232,.12);
    color: #6242D5;
}

.pd-update-btn {
    color: white;
    background: linear-gradient(120deg, #7957E8, #65AEF5);
    box-shadow: 0 8px 20px rgba(121,87,232,.2);
}

.pd-update-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(121,87,232,.3);
    color: white;
}

/* SIDE PANEL */
.pd-side-panel {
    display: grid;
    gap: 19px;
}

.pd-side-heading {
    font-size: 17px;
    font-weight: 950;
    margin: 0;
    color: #44316F;
}

.pd-progress-item {
    display: flex;
    align-items: center;
    gap: 12px;
    transition: .3s ease;
}

.pd-progress-item:hover {
    transform: translateX(5px);
}

.pd-progress-icon {
    width: 43px;
    height: 43px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    font-size: 18px;
    box-shadow: 0 7px 17px rgba(121,87,232,.08);
}

.pd-progress-info {
    flex: 1;
    min-width: 0;
}

.pd-progress-info strong {
    display: block;
    font-size: 11px;
    color: #44316F;
}

.pd-progress-info small {
    display: block;
    font-size: 10px;
    color: #9993AD;
    margin-top: 4px;
    line-height: 1.5;
}

.pd-side-divider {
    height: 1px;
    background: linear-gradient(90deg, rgba(167,139,250,.25), rgba(103,216,245,.2));
}

.pd-tip {
    background: linear-gradient(135deg, #F5F3FC, #F0FAFF);
    border: 1px solid rgba(167,139,250,.15);
    border-radius: 15px;
    padding: 17px;
    transition: .3s ease;
}

.pd-tip:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(121,87,232,.08);
}

.pd-tip strong {
    display: block;
    color: #7957E8;
    font-size: 11px;
    margin-bottom: 8px;
}

.pd-tip p {
    color: #77718E;
    font-size: 10px;
    line-height: 1.8;
    margin: 0;
}

.pd-tip b {
    color: #44316F;
}

/* EMPTY STATE */
.pd-empty {
    padding: 45px 20px;
    text-align: center;
    border: 1px dashed #DCD6EC;
    border-radius: 18px;
    background: linear-gradient(135deg, #FCFBFE, #F4FAFF);
}

.pd-empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 15px;
    display: grid;
    place-items: center;
    border-radius: 20px;
    background: linear-gradient(135deg, #9275F1, #6C89F0);
    color: white;
    font-size: 28px;
    box-shadow: 0 12px 25px rgba(121,87,232,.2);
    animation: planetHover 4s ease-in-out infinite;
}

.pd-empty h4 {
    margin: 0 0 8px;
    font-size: 15px;
    font-weight: 950;
    color: #44316F;
}

.pd-empty p {
    color: #9993AD;
    font-size: 11px;
    margin: 0;
    line-height: 1.7;
}

.pd-pagination {
    margin-top: 20px;
    overflow-x: auto;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .pd-main {
        grid-template-columns: 1fr;
    }

    .pd-side-panel {
        grid-template-columns: repeat(2, 1fr);
    }

    .pd-side-heading {
        grid-column: 1 / -1;
    }
}

@media(max-width: 850px) {
    .pd-header {
        padding: 28px;
    }

    .pd-header-icon {
        width: 210px;
        height: 210px;
    }

    .pd-planet {
        width: 115px;
        height: 115px;
    }

    .pd-orbit {
        width: 195px;
        height: 75px;
    }

    .pd-orbit.orbit-two {
        width: 180px;
        height: 85px;
    }

    .pd-orbit.orbit-three {
        width: 150px;
        height: 60px;
    }

    .pd-summary {
        grid-template-columns: repeat(2, 1fr);
    }

    .pd-filter {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width: 650px) {
    .pd-header {
        flex-direction: column;
        align-items: flex-start;
        padding: 25px;
        border-radius: 23px;
    }

    .pd-header-icon {
        align-self: center;
    }

    .pd-header h2 {
        font-size: 31px;
    }

    .pd-task-section,
    .pd-side-panel {
        padding: 18px;
    }

    .pd-side-panel {
        grid-template-columns: 1fr;
    }

    .pd-side-heading {
        grid-column: auto;
    }

    .pd-task-body {
        padding: 16px;
    }

    .pd-task-info {
        grid-template-columns: 1fr 1fr;
    }

    .pd-task-footer {
        align-items: flex-start;
    }

    .pd-task-actions {
        width: 100%;
    }

    .pd-task-actions form,
    .pd-update-btn,
    .pd-detail-btn {
        flex: 1;
    }
}

@media(max-width: 430px) {
    .pd-summary-card {
        padding: 16px;
    }

    .pd-summary-card h3 {
        font-size: 24px;
    }

    .pd-filter {
        grid-template-columns: 1fr;
    }

    .pd-route {
        grid-template-columns: minmax(0,1fr) 30px minmax(0,1fr);
        gap: 4px;
    }

    .pd-route-place {
        font-size: 10px;
    }

    .pd-route-label {
        font-size: 8px;
    }

    .pd-task-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .pd-task-actions form {
        width: 100%;
    }
}

/* REDUCE MOTION ACCESSIBILITY */
@media(prefers-reduced-motion: reduce) {
    .petugas-dispatch *,
    .petugas-dispatch *::before,
    .petugas-dispatch *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>

<div class="petugas-dispatch">

    {{-- HEADER GALAXY --}}
    <section class="pd-header">
        <div class="pd-header-content">
            <div class="pd-eyebrow">SIPEKA • FIELD OPERATIONS</div>

            <h2>Papan Tugas<br>Pengangkutan ✦</h2>

            <p>
                Semua jadwal pengangkutan yang ditugaskan kepadamu
                tersedia di sini. Pantau rute dan perbarui progres
                perjalanan sesuai aktivitas lapangan.
            </p>

            <div class="pd-date">
                ◷ {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        {{-- PLANET 3D --}}
        <div class="pd-header-icon">
            <div class="pd-orbit"></div>
            <div class="pd-orbit orbit-two"></div>
            <div class="pd-orbit orbit-three"></div>

            <div class="pd-planet">
                <span>🚛</span>
            </div>

            <div class="pd-spark one">✦</div>
            <div class="pd-spark two">✧</div>
        </div>
    </section>

    {{-- RINGKASAN TUGAS --}}
    <section class="pd-summary">

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-purple">▰</span>
            </div>
            <small>Total Tugas</small>
            <h3>{{ number_format($totalTransports) }}</h3>
        </div>

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-orange">◷</span>
            </div>
            <small>Menunggu Jadwal</small>
            <h3>{{ number_format($scheduledTransports) }}</h3>
        </div>

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-blue">➜</span>
            </div>
            <small>Dalam Perjalanan</small>
            <h3>{{ number_format($ongoingTransports) }}</h3>
        </div>

        <div class="pd-summary-card">
            <div class="pd-summary-top">
                <span class="pd-summary-icon pd-green">✓</span>
            </div>
            <small>Tugas Selesai</small>
            <h3>{{ number_format($completedTransports) }}</h3>
        </div>

    </section>

    {{-- KONTEN --}}
    <div class="pd-main">

        {{-- DAFTAR TUGAS --}}
        <section class="pd-task-section">

            <div class="pd-section-heading">
                <div>
                    <h3>Daftar Tugas Lapangan</h3>
                    <p>Jadwal pengangkutan yang ditugaskan kepadamu.</p>
                </div>

                <span class="pd-count">
                    {{ $transports->total() }} Tugas
                </span>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('petugas.transport.index') }}" method="GET">
                <div class="pd-filter">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode, lokasi, kendaraan..."
                    >

                    <select name="type">
                        <option value="">Semua Jenis</option>
                        <option value="organik" {{ request('type') == 'organik' ? 'selected' : '' }}>Organik</option>
                        <option value="anorganik" {{ request('type') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                        <option value="residu" {{ request('type') == 'residu' ? 'selected' : '' }}>Residu</option>
                    </select>

                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="dijadwalkan" {{ request('status') == 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                        <option value="dalam_perjalanan" {{ request('status') == 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>

                    <div style="display:flex;gap:5px;">
                        <button type="submit">Cari</button>
                        <a href="{{ route('petugas.transport.index') }}" class="pd-reset">Reset</a>
                    </div>

                </div>
            </form>

            {{-- KARTU TUGAS --}}
            <div class="pd-task-list">

                @forelse($transports as $transport)

                    <article class="pd-task" data-status="{{ $transport->status }}">

                        <div class="pd-task-accent"></div>

                        <div class="pd-task-body">

                            <div class="pd-task-top">
                                <div>
                                    <span class="pd-code">
                                        {{ $transport->transport_code }}
                                    </span>

                                    <span class="pd-task-date">
                                        {{ $transport->transport_date?->format('d M Y') ?? '-' }}
                                    </span>
                                </div>

                                <span class="pd-status pd-status-{{ $transport->status }}">
                                    {{ ucwords(str_replace('_', ' ', $transport->status)) }}
                                </span>
                            </div>

                            {{-- RUTE --}}
            <div class="pd-route">

                <div>
                    <span class="pd-route-label">Lokasi Asal</span>
                    <div class="pd-route-place">
                        {{ $transport->origin }}
                    </div>
                </div>

                <div class="pd-route-arrow">
                    <span>➜</span>
                </div>

                <div>
                    <span class="pd-route-label">Lokasi Tujuan</span>
                    <div class="pd-route-place">
                        {{ $transport->destination }}
                    </div>
                </div>

            </div>

            {{-- INFORMASI --}}
            <div class="pd-task-info">

                <div class="pd-info-item">
                    <small>Kendaraan</small>
                    <strong>{{ $transport->vehicle_number }}</strong>
                </div>

                <div class="pd-info-item">
                    <small>Nama Sopir</small>
                    <strong>{{ $transport->driver_name }}</strong>
                </div>

                <div class="pd-info-item">
                    <small>Berat Sampah</small>
                    <strong>{{ number_format((float) $transport->weight, 2, ',', '.') }} kg</strong>
                </div>

            </div>

            <div class="pd-task-footer">

                <div class="pd-waste-type">
                    Jenis sampah:
                    <strong>{{ ucfirst($transport->waste_type) }}</strong>
                </div>

                <div class="pd-task-actions">

                    <a
                        href="{{ route('petugas.transport.show', $transport->id) }}"
                        class="pd-detail-btn"
                    >
                        Lihat Detail
                    </a>

                    @if($transport->status !== 'selesai')
                        <form
                            action="{{ route('petugas.transport.status', $transport->id) }}"
                            method="POST"
                            onsubmit="return confirm('Perbarui status pengangkutan ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="{{ $transport->status === 'dijadwalkan' ? 'dalam_perjalanan' : 'selesai' }}"
                            >

                            <button type="submit" class="pd-update-btn">
                                {{ $transport->status === 'dijadwalkan' ? 'Mulai Perjalanan' : 'Selesaikan Tugas' }}
                            </button>
                        </form>
                    @endif

                </div>

            </div>

                        </div>

                    </article>

                @empty

                    <div class="pd-empty">
                        <div class="pd-empty-icon">▰</div>

                        <h4>Belum Ada Tugas Pengangkutan</h4>

                        <p>
                            Belum ada jadwal pengangkutan yang ditugaskan
                            kepadamu. Tugas baru akan muncul setelah Admin
                            memberikan penugasan.
                        </p>
                    </div>

                @endforelse

            </div>

            <div class="pd-pagination">
                {{ $transports->withQueryString()->links() }}
            </div>

        </section>

        {{-- PANEL SAMPING --}}
        <aside class="pd-side-panel">

            <h3 class="pd-side-heading">Progres Pekerjaan</h3>

            <div class="pd-progress-item">
                <div class="pd-progress-icon pd-orange">◷</div>
                <div class="pd-progress-info">
                    <strong>Menunggu Jadwal</strong>
                    <small>{{ $scheduledTransports }} tugas belum dimulai</small>
                </div>
            </div>

            <div class="pd-side-divider"></div>

            <div class="pd-progress-item">
                <div class="pd-progress-icon pd-blue">➜</div>
                <div class="pd-progress-info">
                    <strong>Dalam Perjalanan</strong>
                    <small>{{ $ongoingTransports }} tugas sedang berjalan</small>
                </div>
            </div>

            <div class="pd-side-divider"></div>

            <div class="pd-progress-item">
                <div class="pd-progress-icon pd-green">✓</div>
                <div class="pd-progress-info">
                    <strong>Selesai</strong>
                    <small>{{ $completedTransports }} tugas telah diselesaikan</small>
                </div>
            </div>

            <div class="pd-side-divider"></div>

            <div class="pd-tip">
                <strong>✦ Informasi Petugas</strong>
                <p>
                    Periksa kembali lokasi asal, tujuan, kendaraan,
                    dan jenis sampah sebelum memulai perjalanan.
                    Pastikan status diperbarui setelah pekerjaan selesai.
                </p>
            </div>

            <div class="pd-tip">
                <strong>⚖ Total Berat Tugas</strong>
                <p>
                    Akumulasi berat pengangkutan yang ditugaskan:
                    <b>{{ number_format((float) $totalWeight, 2, ',', '.') }} kg</b>.
                </p>
            </div>

        </aside>

    </div>

</div>

@endsection