@extends('layouts.app')

@section('title', 'Dashboard SIPEKA')
@section('page-title', 'Dashboard SIPEKA')

@section('content')

<style>
    .public-dashboard {
        font-family: 'DM Sans', sans-serif;
        color: #302c45;
        position: relative;
        isolation: isolate;
        padding-bottom: 25px;
        background:
            radial-gradient(ellipse at 0% 10%, rgba(255,190,220,.20), transparent 30%),
            radial-gradient(ellipse at 100% 35%, rgba(150,200,255,.20), transparent 30%),
            radial-gradient(ellipse at 40% 100%, rgba(190,170,255,.16), transparent 35%);
    }

    .public-dashboard * {
        box-sizing: border-box;
    }

    /* WELCOME BANNER */
    .welcome-card {
        background: linear-gradient(125deg, #6751D8 0%, #8871F7 38%, #6DCFE0 72%, #FF91C4 115%);
        background-size: 180% 180%;
        border: 1px solid rgba(255,255,255,.65);
        border-radius: 28px;
        padding: 32px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
        isolation: isolate;
        box-shadow:
            0 9px 0 rgba(107,86,205,.12),
            0 22px 40px rgba(104,83,208,.20),
            inset 0 2px 0 rgba(255,255,255,.45);
        transform-style: preserve-3d;
        animation: publicBannerFloat 7s ease-in-out infinite,
                   publicGradient 16s ease infinite;
    }

    .welcome-card:before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        right: -55px;
        top: -125px;
        border: 22px solid rgba(255,255,255,.17);
        box-shadow:
            0 0 0 16px rgba(255,255,255,.06),
            0 0 0 38px rgba(255,255,255,.035);
        animation: publicRing 30s linear infinite;
        z-index: -1;
    }

    .welcome-card:after {
        content: "✦  ✧  ✨";
        white-space: pre;
        position: absolute;
        right: 7%;
        bottom: 8%;
        font-size: 28px;
        letter-spacing: 9px;
        color: rgba(255,255,255,.38);
        text-shadow: 0 7px 22px rgba(255,255,255,.25);
        animation: publicSparkle 5s ease-in-out infinite;
        pointer-events: none;
    }

    .welcome-card > div:first-child {
        position: relative;
        z-index: 2;
        transform: translateZ(20px);
    }

    .welcome-card h2 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 27px;
        font-weight: 900;
        margin: 0 0 12px;
        color: white;
        text-shadow: 0 5px 15px rgba(48,35,119,.25);
    }

    .welcome-card p {
        margin: 0;
        line-height: 1.8;
        color: #eeeaff;
        max-width: 550px;
        font-size: 13px;
    }

    .welcome-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(145deg, rgba(255,255,255,.30), rgba(255,255,255,.10));
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        flex-shrink: 0;
        box-shadow:
            0 10px 22px rgba(50,35,130,.17),
            inset 0 1px 0 rgba(255,255,255,.5);
        backdrop-filter: blur(12px);
        transform: translateZ(30px);
        animation: publicIconFloat 6s ease-in-out infinite;
    }

    /* SECTION HEADING */
    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 28px 0 17px;
    }

    .section-heading h3 {
        margin: 0;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 19px;
        font-weight: 900;
        color: #302c45;
    }

    .section-heading p {
        margin: 5px 0 0;
        font-size: 12px;
        color: #88849a;
    }

    /* STATISTICS */
    .public-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .public-stat {
        background: linear-gradient(145deg, #FFFFFF, #F2EDFF);
        border: 1px solid rgba(220,215,249,.95);
        border-radius: 22px;
        padding: 22px;
        position: relative;
        overflow: hidden;
        transform-style: preserve-3d;
        box-shadow:
            0 7px 0 #E6E1F7,
            0 15px 26px rgba(81,67,148,.10),
            inset 0 1px 0 #FFFFFF;
        transition: transform .35s, box-shadow .35s;
        animation: publicCardFloat 8s ease-in-out infinite;
    }

    .public-stat:nth-child(2) {
        background: linear-gradient(145deg, #FFFFFF, #E9FBF6);
        animation-delay: -2s;
    }

    .public-stat:nth-child(3) {
        background: linear-gradient(145deg, #FFFFFF, #FFF0F7);
        animation-delay: -4s;
    }

    .public-stat:nth-child(4) {
        background: linear-gradient(145deg, #FFFFFF, #FFF5E8);
        animation-delay: -3s;
    }

    .public-stat:after {
        content: "";
        position: absolute;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        right: -35px;
        bottom: -45px;
        background: linear-gradient(135deg, rgba(255,184,220,.27), rgba(133,190,255,.20));
        pointer-events: none;
    }

    .public-stat:hover {
        transform: translateY(-8px) rotateX(3deg) rotateY(-3deg) scale(1.025);
        box-shadow:
            0 10px 0 #E4DEF8,
            0 24px 36px rgba(81,67,148,.19);
    }

    .stat-icon {
        width: 47px;
        height: 47px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 16px;
        box-shadow: 0 5px 0 rgba(70,55,130,.09), inset 0 1px 0 rgba(255,255,255,.7);
        transform: translateZ(20px);
        animation: publicIconFloat 5s ease-in-out infinite;
    }

    .stat-purple {
        background: linear-gradient(145deg, #E8DEFF, #CFC0FF);
    }

    .stat-blue {
        background: linear-gradient(145deg, #DDF1FF, #B7DFFF);
    }

    .stat-green {
        background: linear-gradient(145deg, #DDFBF0, #B3F0DA);
    }

    .stat-orange {
        background: linear-gradient(145deg, #FFF1DD, #FFDDB0);
    }

    .public-stat h4 {
        margin: 0;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 24px;
        font-weight: 900;
        color: #302c45;
        position: relative;
        z-index: 1;
    }

    .public-stat span {
        display: block;
        font-size: 11px;
        color: #88849a;
        margin-top: 7px;
        line-height: 1.6;
        position: relative;
        z-index: 1;
    }

    /* FEATURE CARDS */
    .public-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .public-feature {
        background: linear-gradient(145deg, #FFFFFF, #F2EDFF);
        border: 1px solid #E7E0F8;
        border-radius: 22px;
        padding: 23px;
        cursor: pointer;
        transition: transform .35s, box-shadow .35s, border-color .35s;
        text-align: left;
        width: 100%;
        color: #302c45;
        position: relative;
        overflow: hidden;
        box-shadow:
            0 6px 0 #E8E2F7,
            0 13px 22px rgba(70,55,130,.08),
            inset 0 1px 0 #fff;
        transform-style: preserve-3d;
    }

    .public-feature:nth-child(2) {
        background: linear-gradient(145deg, #FFFFFF, #EAF7FF);
        border-color: #D9ECFA;
        box-shadow: 0 6px 0 #DCEBF7, 0 13px 22px rgba(70,55,130,.08);
    }

    .public-feature:nth-child(3) {
        background: linear-gradient(145deg, #FFFFFF, #E9FBF6);
        border-color: #D9F3E8;
        box-shadow: 0 6px 0 #D9EFE5, 0 13px 22px rgba(70,55,130,.08);
    }

    .public-feature:nth-child(4) {
        background: linear-gradient(145deg, #FFFFFF, #FFF0F7);
        border-color: #F5DDEC;
        box-shadow: 0 6px 0 #F3DDEA, 0 13px 22px rgba(70,55,130,.08);
    }

    .public-feature:nth-child(5) {
        background: linear-gradient(145deg, #FFFFFF, #FFF5E8);
        border-color: #F5E5D0;
        box-shadow: 0 6px 0 #F0E2D2, 0 13px 22px rgba(70,55,130,.08);
    }

    .public-feature:nth-child(6) {
        background: linear-gradient(145deg, #FFFFFF, #F0F1FF);
        border-color: #E1E3F8;
        box-shadow: 0 6px 0 #E1E2F4, 0 13px 22px rgba(70,55,130,.08);
    }

    .public-feature:hover {
        transform: translateY(-8px) rotateX(2deg) scale(1.02);
        box-shadow: 0 10px 0 #DED5F8, 0 22px 28px rgba(80,65,145,.16);
        border-color: #C8BAFF;
    }

    .feature-icon {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        background: linear-gradient(145deg, #E8DEFF, #CFC0FF);
        margin-bottom: 16px;
        box-shadow: 0 5px 0 rgba(70,55,130,.09), inset 0 1px 0 rgba(255,255,255,.7);
        animation: publicIconFloat 6s ease-in-out infinite;
    }

    .public-feature:nth-child(2) .feature-icon {
        background: linear-gradient(145deg, #DDF1FF, #B7DFFF);
    }

    .public-feature:nth-child(3) .feature-icon {
        background: linear-gradient(145deg, #DDFBF0, #B3F0DA);
    }

    .public-feature:nth-child(4) .feature-icon {
        background: linear-gradient(145deg, #FFE1F0, #FFC0DE);
    }

    .public-feature:nth-child(5) .feature-icon {
        background: linear-gradient(145deg, #FFF1DD, #FFDDB0);
    }

    .public-feature:nth-child(6) .feature-icon {
        background: linear-gradient(145deg, #E3E8FF, #C8D0FF);
    }

    .public-feature h4 {
        font-size: 15px;
        font-weight: 900;
        margin: 0 0 9px;
        color: #302c45;
        position: relative;
        z-index: 1;
    }

    .public-feature p {
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
        color: #88849a;
        position: relative;
        z-index: 1;
    }

    .feature-arrow {
        display: block;
        text-align: right;
        color: #7866c9;
        margin-top: 15px;
        font-size: 18px;
        font-weight: 900;
        transition: transform .3s;
    }

    .public-feature:hover .feature-arrow {
        transform: translateX(5px);
    }

    /* INFORMATION CARD */
    .public-info-card {
        margin-top: 28px;
        background: linear-gradient(145deg, #FFF7FC 0%, #F2F0FF 45%, #EAF7FF 100%);
        border: 1px solid rgba(222,218,247,.9);
        border-radius: 24px;
        padding: 25px;
        box-shadow:
            0 7px 0 #EAE5F8,
            0 16px 28px rgba(79,65,143,.09),
            inset 0 1px 0 #fff;
        animation: publicPanelFloat 10s ease-in-out infinite;
    }

    .public-info-card h3 {
        margin: 0 0 12px;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 18px;
        font-weight: 900;
        color: #39334F;
    }

    .public-info-card p {
        margin: 0;
        font-size: 13px;
        color: #88849a;
        line-height: 1.8;
    }

    .public-info-items {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-top: 20px;
    }

    .public-info-item {
        padding: 17px;
        background: linear-gradient(145deg, #F0EBFF, #E5F5FF);
        border: 1px solid #E7E1F7;
        border-radius: 17px;
        font-size: 12px;
        font-weight: 800;
        color: #39334F;
        box-shadow: 0 5px 0 rgba(80,65,145,.08);
        transition: transform .3s, box-shadow .3s;
    }

    .public-info-item:nth-child(2) {
        background: linear-gradient(145deg, #E5FBF5, #E5F5FF);
        border-color: #D9F0E9;
    }

    .public-info-item:nth-child(3) {
        background: linear-gradient(145deg, #FFF0F7, #F0EBFF);
        border-color: #F1DDED;
    }

    .public-info-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 0 rgba(80,65,145,.1);
    }

    .public-info-item span {
        display: block;
        font-size: 11px;
        color: #88849a;
        margin-top: 7px;
        font-weight: 400;
    }

    /* POPUP LOGIN */
    .sipeka-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(30,25,50,.55);
        backdrop-filter: blur(7px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .sipeka-modal-overlay.active {
        display: flex;
    }

    .sipeka-modal {
        background: linear-gradient(145deg, #FFFFFF, #F5F1FF);
        width: 100%;
        max-width: 420px;
        border: 1px solid #E6DFFC;
        border-radius: 25px;
        padding: 32px;
        text-align: center;
        box-shadow: 0 20px 70px rgba(0,0,0,.2), 0 7px 0 #E7DFF8;
        animation: modalAppear .3s cubic-bezier(.2,.8,.2,1);
    }

    @keyframes modalAppear {
        from {
            opacity: 0;
            transform: translateY(15px) scale(.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-icon {
        width: 75px;
        height: 75px;
        background: linear-gradient(145deg, #E8DEFF, #CFC0FF);
        border-radius: 22px;
        margin: 0 auto 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 35px;
        box-shadow: 0 6px 0 #DED5F8;
    }

    .sipeka-modal h3 {
        font-size: 22px;
        font-weight: 900;
        margin: 0 0 12px;
        color: #302c45;
    }

    .sipeka-modal p {
        font-size: 13px;
        color: #88849a;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .modal-buttons {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .modal-btn {
        display: block;
        text-decoration: none;
        border: none;
        border-radius: 14px;
        padding: 14px;
        font-weight: 800;
        font-size: 14px;
        cursor: pointer;
        transition: transform .25s, box-shadow .25s, background .25s;
    }

    .modal-btn:hover {
        transform: translateY(-3px);
    }

    .modal-login {
        color: white;
        background: linear-gradient(100deg, #8067F5, #A17CF6);
        box-shadow: 0 5px 0 #DED5F8;
    }

    .modal-login:hover {
        background: linear-gradient(100deg, #6D54E5, #9068EB);
        color: white;
        box-shadow: 0 8px 0 #DED5F8;
    }

    .modal-register {
        color: #6d5ac7;
        background: linear-gradient(100deg, #EEE9FF, #E4F1FF);
        box-shadow: 0 5px 0 #E1DDF3;
    }

    .modal-register:hover {
        background: linear-gradient(100deg, #E1D9FF, #D8EAFE);
        color: #5946b0;
    }

    .modal-close {
        color: #77738a;
        background: #F4F2F8;
    }

    .modal-close:hover {
        background: #EAE6F4;
    }

    /* RESPONSIVE */
    @media(max-width: 1100px) {
        .public-stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .public-feature-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .welcome-card {
            padding: 23px;
            border-radius: 23px;
        }

        .welcome-card h2 {
            font-size: 22px;
        }

        .welcome-card p {
            font-size: 12px;
        }

        .welcome-icon {
            display: none;
        }

        .public-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .public-feature-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .public-stat {
            padding: 16px;
            border-radius: 19px;
        }

        .public-stat h4 {
            font-size: 19px;
        }

        .public-stat span {
            font-size: 10px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            font-size: 21px;
        }

        .public-feature {
            padding: 16px;
            border-radius: 19px;
        }

        .public-feature h4 {
            font-size: 13px;
        }

        .public-feature p {
            font-size: 10px;
        }

        .feature-icon {
            width: 43px;
            height: 43px;
            font-size: 22px;
        }

        .public-info-card {
            padding: 19px;
            border-radius: 21px;
        }

        .public-info-items {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .sipeka-modal {
            padding: 25px;
        }
    }

    @keyframes publicBannerFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }

    @keyframes publicGradient {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @keyframes publicCardFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    @keyframes publicPanelFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-2px); }
    }

    @keyframes publicIconFloat {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(-2px) rotate(-3deg); }
    }

    @keyframes publicRing {
        to { transform: rotate(360deg); }
    }

    @keyframes publicSparkle {
        0%, 100% { opacity: .35; transform: translateY(0) scale(.95); }
        50% { opacity: .7; transform: translateY(-5px) scale(1.05); }
    }

    @media(prefers-reduced-motion: reduce) {
        .public-dashboard *,
        .public-dashboard:before,
        .public-dashboard:after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* ===== SIPEKA ULTRA WOW AURORA EDITION ===== */
    .public-dashboard {
        --wow-purple:#7657ff;
        --wow-pink:#ff4fb8;
        --wow-cyan:#28d9f4;
        --wow-green:#43e6b0;
        --wow-orange:#ffb347;
        color:#211b42;
        background:
            radial-gradient(ellipse at 8% 3%, rgba(255,79,184,.18), transparent 27%),
            radial-gradient(ellipse at 92% 18%, rgba(40,217,244,.19), transparent 28%),
            radial-gradient(ellipse at 50% 55%, rgba(118,87,255,.13), transparent 36%),
            radial-gradient(ellipse at 12% 90%, rgba(67,230,176,.15), transparent 30%),
            linear-gradient(135deg,#f7f5ff,#f0f8ff 45%,#fff3fb);
        padding:8px 2px 32px;
    }

    .welcome-card {
        background:linear-gradient(115deg,#4817c9 0%,#7954ff 24%,#1dbde8 57%,#ff4fb8 100%);
        background-size:260% 260%;
        border:1px solid rgba(255,255,255,.7);
        border-radius:30px;
        box-shadow:0 12px 0 rgba(89,53,193,.13),0 28px 55px rgba(93,66,205,.28),inset 0 2px 0 rgba(255,255,255,.55);
        animation:auroraFlow 9s ease infinite,welcomeLevitate 6s ease-in-out infinite;
    }

    .welcome-card:before {
        width:300px;height:300px;right:-85px;top:-155px;
        border:26px solid rgba(255,255,255,.22);
        box-shadow:0 0 0 18px rgba(255,255,255,.08),0 0 0 48px rgba(255,255,255,.045);
        animation:orbitAura 22s linear infinite;
    }

    .welcome-card:after {
        content:"✦  ✧  ✨  ◈";font-size:34px;letter-spacing:12px;
        color:rgba(255,255,255,.7);text-shadow:0 0 18px rgba(255,255,255,.8);
        animation:starPulse 3s ease-in-out infinite;
    }

    .welcome-card h2 {font-size:clamp(25px,3vw,34px);letter-spacing:-.7px;text-shadow:0 4px 22px rgba(25,10,95,.35);}
    .welcome-card p {font-size:14px;color:rgba(255,255,255,.9);}

    .welcome-icon {
        background:linear-gradient(145deg,rgba(255,255,255,.42),rgba(255,255,255,.12));
        border:1px solid rgba(255,255,255,.55);border-radius:30px;
        box-shadow:0 15px 30px rgba(37,20,110,.25),inset 0 2px 0 rgba(255,255,255,.6),0 0 35px rgba(255,255,255,.18);
        animation:iconBop 4s ease-in-out infinite;
    }

    .section-heading h3 {color:#282044;font-size:21px;letter-spacing:-.4px;}
    .section-heading p {color:#817b9d;}

    .public-stat-grid {gap:20px;}

    .public-stat {
        border:1px solid rgba(255,255,255,.95);border-radius:25px;
        box-shadow:0 8px 0 rgba(105,83,180,.12),0 18px 34px rgba(64,50,135,.12),inset 0 2px 0 rgba(255,255,255,.95);
        transition:transform .45s cubic-bezier(.2,.8,.2,1),box-shadow .45s,border-color .3s;
        animation:cardEntrance .75s both,cardBreath 7s ease-in-out infinite;
    }

    .public-stat:nth-child(1){background:linear-gradient(140deg,#fff 0%,#eee6ff 55%,#dcd0ff 100%);}
    .public-stat:nth-child(2){background:linear-gradient(140deg,#fff 0%,#e1faff 55%,#c6f1ff 100%);}
    .public-stat:nth-child(3){background:linear-gradient(140deg,#fff 0%,#e2fff4 55%,#c3f6e5 100%);}
    .public-stat:nth-child(4){background:linear-gradient(140deg,#fff 0%,#fff0df 55%,#ffe0b5 100%);}
    .public-stat:nth-child(2){animation-delay:.12s,-2s;}
    .public-stat:nth-child(3){animation-delay:.24s,-4s;}
    .public-stat:nth-child(4){animation-delay:.36s,-1s;}

    .public-stat:after {
        width:145px;height:145px;right:-48px;bottom:-58px;
        background:radial-gradient(circle,rgba(255,255,255,.7),rgba(255,255,255,0) 70%);
    }

    .public-stat:hover {
        transform:translateY(-11px) rotateX(6deg) rotateY(-5deg) scale(1.035);
        box-shadow:0 12px 0 rgba(105,83,180,.13),0 30px 45px rgba(64,50,135,.22),0 0 24px rgba(118,87,255,.13);
        border-color:#fff;
    }

    .stat-icon {
        border:1px solid rgba(255,255,255,.9);
        box-shadow:0 7px 0 rgba(70,55,130,.1),0 10px 20px rgba(90,70,160,.12),inset 0 2px 0 #fff;
    }

    .stat-purple {background:linear-gradient(135deg,#c8b4ff,#865cff);}
    .stat-blue {background:linear-gradient(135deg,#a8f0ff,#35bde9);}
    .stat-green {background:linear-gradient(135deg,#a6ffe0,#25d5a2);}
    .stat-orange {background:linear-gradient(135deg,#ffe0a0,#ff9d43);}

    .public-stat h4 {font-size:27px;color:#292044;text-shadow:0 2px 0 rgba(255,255,255,.65);}
    .public-stat span {color:#706b8a;font-weight:600;}

    .public-feature-grid {gap:20px;}

    .public-feature {
        border:1px solid rgba(255,255,255,.95);border-radius:25px;
        box-shadow:0 8px 0 rgba(105,83,180,.12),0 18px 34px rgba(64,50,135,.12),inset 0 2px 0 rgba(255,255,255,.95);
        transition:transform .45s cubic-bezier(.2,.8,.2,1),box-shadow .45s,border-color .3s;
        animation:cardEntrance .8s both;
        position:relative;
    }

    .public-feature:before {
        content:"";position:absolute;inset:0;left:-130%;width:70%;
        background:linear-gradient(110deg,transparent,rgba(255,255,255,.65),transparent);
        transform:skewX(-20deg);transition:left .7s;pointer-events:none;
    }

    .public-feature:hover:before {left:150%;}
    .public-feature:nth-child(1){background:linear-gradient(140deg,#fff,#eee6ff 72%,#dcd0ff);}
    .public-feature:nth-child(2){background:linear-gradient(140deg,#fff,#e1faff 72%,#c6f1ff);}
    .public-feature:nth-child(3){background:linear-gradient(140deg,#fff,#e2fff4 72%,#c3f6e5);}
    .public-feature:nth-child(4){background:linear-gradient(140deg,#fff,#ffe4f3 72%,#ffc6e5);}
    .public-feature:nth-child(5){background:linear-gradient(140deg,#fff,#fff0df 72%,#ffe0b5);}
    .public-feature:nth-child(6){background:linear-gradient(140deg,#fff,#e5eaff 72%,#cbd4ff);}
    .public-feature:nth-child(2){animation-delay:.08s;}
    .public-feature:nth-child(3){animation-delay:.16s;}
    .public-feature:nth-child(4){animation-delay:.24s;}
    .public-feature:nth-child(5){animation-delay:.32s;}
    .public-feature:nth-child(6){animation-delay:.4s;}

    .public-feature:hover {
        transform:translateY(-12px) rotateX(5deg) rotateY(-4deg) scale(1.035);
        box-shadow:0 12px 0 rgba(105,83,180,.15),0 30px 48px rgba(64,50,135,.22),0 0 25px rgba(255,79,184,.13);
    }

    .feature-icon {
        border:1px solid rgba(255,255,255,.9);
        box-shadow:0 7px 0 rgba(70,55,130,.1),0 10px 20px rgba(90,70,160,.12),inset 0 2px 0 #fff;
        transition:transform .35s;
    }

    .public-feature:hover .feature-icon {transform:translateY(-5px) rotate(-8deg) scale(1.12);}
    .public-feature:nth-child(1) .feature-icon{background:linear-gradient(135deg,#c8b4ff,#865cff);}
    .public-feature:nth-child(2) .feature-icon{background:linear-gradient(135deg,#a8f0ff,#35bde9);}
    .public-feature:nth-child(3) .feature-icon{background:linear-gradient(135deg,#a6ffe0,#25d5a2);}
    .public-feature:nth-child(4) .feature-icon{background:linear-gradient(135deg,#ffc6e5,#ff62b7);}
    .public-feature:nth-child(5) .feature-icon{background:linear-gradient(135deg,#ffe0a0,#ff9d43);}
    .public-feature:nth-child(6) .feature-icon{background:linear-gradient(135deg,#cbd4ff,#777cff);}
    .public-feature h4 {font-size:16px;color:#292044;}
    .public-feature p {color:#706b8a;}
    .feature-arrow {color:#7657ff;font-size:22px;}

    .public-info-card {
        background:linear-gradient(125deg,#fff0fa 0%,#f0eaff 35%,#e6faff 70%,#e6fff5 100%);
        border:1px solid rgba(255,255,255,.95);border-radius:27px;
        box-shadow:0 9px 0 rgba(105,83,180,.12),0 22px 38px rgba(64,50,135,.13),inset 0 2px 0 #fff;
        position:relative;overflow:hidden;
    }

    .public-info-card:after {
        content:"✧";position:absolute;right:25px;top:8px;font-size:75px;
        color:rgba(118,87,255,.12);animation:starPulse 4s infinite;pointer-events:none;
    }

    .public-info-card h3 {color:#292044;font-size:21px;}
    .public-info-card p {color:#706b8a;}

    .public-info-item {
        border:1px solid rgba(255,255,255,.9);
        box-shadow:0 6px 0 rgba(105,83,180,.1),0 12px 20px rgba(64,50,135,.08),inset 0 1px 0 #fff;
    }

    .sipeka-modal {
        background:linear-gradient(145deg,#fff 0%,#f3eaff 45%,#e6faff 100%);
        border:1px solid rgba(255,255,255,.95);
        box-shadow:0 25px 90px rgba(34,18,90,.35),0 8px 0 #dcd2ff,inset 0 2px 0 #fff;
    }

    .modal-icon {
        background:linear-gradient(135deg,#c8b4ff,#865cff 55%,#35bde9);
        color:#fff;
        box-shadow:0 8px 0 #d8cef9,0 15px 28px rgba(118,87,255,.25),inset 0 2px 0 rgba(255,255,255,.7);
        animation:iconBop 4s ease-in-out infinite;
    }

    .modal-login {
        background:linear-gradient(110deg,#6b42f5,#b64cff 55%,#23bfe9);
        box-shadow:0 6px 0 #d6c9ff,0 12px 22px rgba(118,87,255,.2);
    }

    .modal-login:hover {background:linear-gradient(110deg,#5830df,#a53be9 55%,#12a9d6);}
    .modal-register {background:linear-gradient(110deg,#ffe1f3,#e4eaff,#d9f8ff);}

    @keyframes auroraFlow {
        0%,100%{background-position:0% 50%;}
        50%{background-position:100% 50%;}
    }

    @keyframes welcomeLevitate {
        0%,100%{transform:translateY(0);}
        50%{transform:translateY(-5px);}
    }

    @keyframes orbitAura {to{transform:rotate(360deg);}}

    @keyframes starPulse {
        0%,100%{opacity:.48;transform:scale(.96) translateY(0);}
        50%{opacity:1;transform:scale(1.08) translateY(-6px);}
    }

    @keyframes iconBop {
        0%,100%{transform:translateY(0) rotate(0deg);}
        50%{transform:translateY(-5px) rotate(4deg);}
    }

    @keyframes cardEntrance {
        from{opacity:0;transform:translateY(22px) scale(.96);}
        to{opacity:1;transform:translateY(0) scale(1);}
    }

    @keyframes cardBreath {
        0%,100%{filter:saturate(1);}
        50%{filter:saturate(1.08);}
    }

    @media(max-width:600px) {
        .welcome-card {animation:auroraFlow 9s ease infinite;}
        .public-stat h4 {font-size:21px;}
        .public-feature h4 {font-size:13px;}
    }

    @media(prefers-reduced-motion:reduce) {
        .public-dashboard * {animation:none!important;transition:none!important;}
    }
</style>

<div class="public-dashboard">

    {{-- WELCOME --}}
    <div class="welcome-card">
        <div>
            <h2>Selamat Datang di SIPEKA! </h2>

            <p>
                Sistem Informasi Pengelolaan Sampah.
                Pantau pengelolaan sampah, proses pengangkutan,
                dan berbagai kegiatan pengelolaan lingkungan
                melalui satu sistem terpadu.
            </p>
        </div>

        <div class="welcome-icon">♻️</div>
    </div>

    {{-- STATISTIK --}}
    <div class="section-heading">
        <div>
            <h3>Ringkasan SIPEKA</h3>
            <p>Informasi umum pengelolaan sampah</p>
        </div>
    </div>

    <div class="public-stat-grid">

        <div class="public-stat">
            <div class="stat-icon stat-purple">♻️</div>
            <h4>SIPEKA</h4>
            <span>Sistem Pengelolaan Sampah</span>
        </div>

        <div class="public-stat">
            <div class="stat-icon stat-blue">📋</div>
            <h4>Terintegrasi</h4>
            <span>Pencatatan data sampah</span>
        </div>

        <div class="public-stat">
            <div class="stat-icon stat-green">🚛</div>
            <h4>Terpantau</h4>
            <span>Proses pengangkutan</span>
        </div>

        <div class="public-stat">
            <div class="stat-icon stat-orange">🌱</div>
            <h4>Berkelanjutan</h4>
            <span>Pengelolaan lingkungan</span>
        </div>

    </div>

    {{-- FITUR --}}
    <div class="section-heading">
        <div>
            <h3>Jelajahi Fitur SIPEKA</h3>
            <p>Pilih fitur yang ingin kamu akses</p>
        </div>
    </div>

    <div class="public-feature-grid">

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">📊</div>
            <h4>Data Sampah</h4>
            <p>Pencatatan, pemantauan, dan pengelolaan data sampah.</p>
            <span class="feature-arrow"></span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">🚛</div>
            <h4>Pengangkutan</h4>
            <p>Informasi proses dan jadwal pengangkutan sampah.</p>
            <span class="feature-arrow"></span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">🗂️</div>
            <h4>Pemilahan Sampah</h4>
            <p>Pengelolaan sampah berdasarkan kategori dan jenisnya.</p>
            <span class="feature-arrow"></span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">🌱</div>
            <h4>Daur Ulang</h4>
            <p>Pengelolaan dan pemanfaatan sampah menjadi produk baru.</p>
            <span class="feature-arrow"></span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">📈</div>
            <h4>Laporan</h4>
            <p>Rekapitulasi dan laporan pengelolaan sampah.</p>
            <span class="feature-arrow"></span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">👥</div>
            <h4>Manajemen Petugas</h4>
            <p>Informasi pengelolaan dan administrasi petugas.</p>
            <span class="feature-arrow"></span>
        </button>

    </div>

    {{-- INFORMASI --}}
    <div class="public-info-card">
        <h3>Pengelolaan Sampah Lebih Terarah ♻️</h3>

        <p>
            SIPEKA membantu mendukung proses pengelolaan sampah melalui
            pencatatan data, pemantauan kegiatan, pengangkutan, serta
            penyusunan laporan secara terstruktur.
        </p>

        <div class="public-info-items">
            <div class="public-info-item">
                📋 Pencatatan Terstruktur
                <span>Data lebih mudah dikelola</span>
            </div>

            <div class="public-info-item">
                🚛 Pemantauan Kegiatan
                <span>Proses lebih terorganisir</span>
            </div>

            <div class="public-info-item">
                📈 Informasi Terintegrasi
                <span>Mendukung evaluasi pengelolaan</span>
            </div>
        </div>
    </div>

</div>

{{-- MODAL LOGIN / DAFTAR --}}
<div class="sipeka-modal-overlay" id="sipekaGuestModal">

    <div class="sipeka-modal">

        <div class="modal-icon">🔐</div>

        <h3>Akses Fitur SIPEKA</h3>

        <p>
            Untuk mengakses fitur ini, silakan login terlebih dahulu
            atau daftar akun baru jika kamu belum memiliki akun.
        </p>

        <div class="modal-buttons">

            <a href="{{ route('login') }}" class="modal-btn modal-login">
                Login Sekarang
            </a>

            <a href="{{ route('register') }}" class="modal-btn modal-register">
                Daftar Akun
            </a>

            <button type="button" class="modal-btn modal-close" id="closeSipekaModal">
                Nanti Saja
            </button>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('sipekaGuestModal');
        const closeButton = document.getElementById('closeSipekaModal');

        // Klik kartu fitur
        document.querySelectorAll('.guest-feature').forEach(function (feature) {
            feature.addEventListener('click', function () {
                modal.classList.add('active');
            });
        });

        // Tutup popup
        closeButton.addEventListener('click', function () {
            modal.classList.remove('active');
        });

        // Klik area luar popup
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.classList.remove('active');
            }
        });

        // ESC untuk menutup popup
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                modal.classList.remove('active');
            }
        });

        // Intercept link fitur navbar saat pengunjung belum login
        document.addEventListener('click', function (event) {

            const link = event.target.closest('a');

            if (!link) return;

            const href = link.getAttribute('href');

            if (!href) return;

            // Jangan intercept login, daftar, logout, atau halaman utama
            if (
                href.includes('/login') ||
                href.includes('/register') ||
                href.includes('/logout') ||
                href === '/' ||
                href === '#'
            ) {
                return;
            }

            // Link navbar fitur internal yang memerlukan login
            const protectedPrefixes = [
                '/admin',
                '/petugas',
                '/data-sampah',
                '/pengangkutan',
                '/pemilahan',
                '/daur-ulang',
                '/laporan',
                '/manajemen-petugas'
            ];

            const isProtectedFeature = protectedPrefixes.some(function (prefix) {
                return href.startsWith(prefix);
            });

            if (isProtectedFeature) {
                event.preventDefault();
                modal.classList.add('active');
            }

        });

    });
</script>

@endsection