<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emma Spa | Belleza y Bienestar</title>
    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --gold: #c9a84c;
            --gold-light: #e8cc80;
            --gold-dark: #9a7a2e;
            --cream: #faf8f4;
            --dark: #0e0d0b;
            --dark2: #1a1815;
            --text: #3a3530;
            --muted: #8a8178;
            --serif: 'Cormorant Garamond', Georgia, serif;
            --sans: 'Jost', sans-serif;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--sans);
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ─── CURSOR ─── */
        .cursor {
            width: 8px; height: 8px;
            background: var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: width .3s, height .3s, background .3s;
        }
        .cursor-ring {
            width: 36px; height: 36px;
            border: 1px solid rgba(201,168,76,.4);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%);
            transition: transform .12s ease-out, width .3s, height .3s, border-color .3s;
        }

        /* ─── NAVBAR ─── */
        nav {
            position: fixed;
            top: 0; width: 100%;
            z-index: 1000;
            padding: 26px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: padding .4s ease, background .4s ease, box-shadow .4s ease;
        }
        nav.scrolled {
            padding: 16px 6%;
            background: rgba(250,248,244,.96);
            backdrop-filter: blur(16px);
            box-shadow: 0 1px 0 rgba(201,168,76,.12);
        }
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .nav-logo img {
            height: 42px;
            width: auto;
            object-fit: contain;
        }
        .nav-logo-text {
            font-family: var(--serif);
            font-size: 24px;
            font-weight: 300;
            color: var(--dark);
            letter-spacing: 2px;
        }
        .nav-logo-text span { color: var(--gold); }

        .nav-links { display: flex; align-items: center; gap: 28px; }
        .nav-links a {
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--text);
            position: relative;
            transition: color .3s;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 0; height: 1px;
            background: var(--gold);
            transition: width .4s ease;
        }
        .nav-links a:hover { color: var(--gold); }
        .nav-links a:hover::after { width: 100%; }

        /* ─── BUTTONS ─── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 32px;
            font-family: var(--sans);
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: color .4s;
            border: none;
            outline: none;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
        }
        .btn-outline::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gold);
            transform: translateX(-101%);
            transition: transform .4s cubic-bezier(.76,0,.24,1);
        }
        .btn-outline:hover { color: var(--dark); }
        .btn-outline:hover::before { transform: translateX(0); }
        .btn-outline span { position: relative; z-index: 1; }

        .btn-solid {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--dark);
        }
        .btn-solid::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--dark2);
            transform: translateX(-101%);
            transition: transform .4s cubic-bezier(.76,0,.24,1);
        }
        .btn-solid:hover { color: white; }
        .btn-solid:hover::before { transform: translateX(0); }
        .btn-solid span { position: relative; z-index: 1; }

        .btn-dark {
            background: var(--dark);
            border: 1px solid rgba(255,255,255,.15);
            color: white;
        }
        .btn-dark::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gold);
            transform: translateX(-101%);
            transition: transform .4s cubic-bezier(.76,0,.24,1);
        }
        .btn-dark:hover { color: var(--dark); }
        .btn-dark:hover::before { transform: translateX(0); }
        .btn-dark span { position: relative; z-index: 1; }

        /* ─── HERO ─── */
        .hero {
            height: 100vh;
            min-height: 700px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: var(--dark);
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 55% 60% at 72% 48%, rgba(201,168,76,.07) 0%, transparent 70%),
                radial-gradient(ellipse 38% 70% at 18% 75%, rgba(201,168,76,.04) 0%, transparent 60%);
        }
        .hero-lines {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(201,168,76,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,168,76,.035) 1px, transparent 1px);
            background-size: 72px 72px;
            animation: gridMove 24s linear infinite;
        }
        @keyframes gridMove {
            from { transform: translateY(0); }
            to { transform: translateY(72px); }
        }
        .hero-content {
            text-align: center;
            position: relative;
            z-index: 2;
            padding: 0 24px;
            max-width: 900px;
        }
        .hero-eyebrow {
            font-family: var(--sans);
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .8s ease .3s forwards;
        }
        .hero-eyebrow::before, .hero-eyebrow::after {
            content: '';
            display: block;
            width: 40px;
            height: 1px;
            background: var(--gold);
            opacity: .4;
        }
        .hero-title {
            font-family: var(--serif);
            font-size: clamp(68px, 11vw, 132px);
            font-weight: 300;
            line-height: .88;
            color: white;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1s ease .5s forwards;
            letter-spacing: -1px;
        }
        .hero-title em {
            font-style: italic;
            color: var(--gold-light);
        }
        .hero-divider {
            width: 1px;
            height: 60px;
            background: linear-gradient(to bottom, transparent, rgba(201,168,76,.4), transparent);
            margin: 0 auto 28px;
            opacity: 0;
            animation: fadeIn .8s ease .75s forwards;
        }
        .hero-subtitle {
            font-size: 13px;
            font-weight: 300;
            letter-spacing: 4px;
            color: rgba(255,255,255,.4);
            margin-bottom: 48px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .8s ease .85s forwards;
            text-transform: uppercase;
        }
        .hero-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .8s ease 1.05s forwards;
        }
        .hero-scroll {
            position: absolute;
            bottom: 40px; left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,.25);
            font-size: 9px;
            letter-spacing: 4px;
            text-transform: uppercase;
            animation: fadeIn 1s ease 1.6s both;
        }
        .scroll-line {
            width: 1px;
            height: 48px;
            background: linear-gradient(to bottom, transparent, var(--gold));
            animation: scrollLine 2.4s ease-in-out infinite;
        }
        @keyframes scrollLine {
            0%   { transform: scaleY(0); transform-origin: top; }
            48%  { transform: scaleY(1); transform-origin: top; }
            50%  { transform: scaleY(1); transform-origin: bottom; }
            100% { transform: scaleY(0); transform-origin: bottom; }
        }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { to { opacity: 1; } }

        /* ─── MARQUEE ─── */
        .marquee-wrap {
            background: var(--gold);
            padding: 15px 0;
            overflow: hidden;
        }
        .marquee-track {
            display: flex;
            animation: marquee 20s linear infinite;
            white-space: nowrap;
        }
        .marquee-item {
            font-family: var(--serif);
            font-size: 14px;
            font-weight: 300;
            font-style: italic;
            color: var(--dark);
            padding: 0 44px;
            border-right: 1px solid rgba(0,0,0,.12);
            flex-shrink: 0;
        }
        .marquee-dot {
            display: inline-block;
            width: 4px; height: 4px;
            background: var(--dark);
            border-radius: 50%;
            opacity: .3;
            vertical-align: middle;
            margin-right: 44px;
        }
        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        /* ─── SECTION BASE ─── */
        section { overflow: hidden; }
        .section-label {
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--gold);
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }
        .section-label::before {
            content: '';
            display: block;
            width: 24px;
            height: 1px;
            background: var(--gold);
        }
        .section-title {
            font-family: var(--serif);
            font-size: clamp(36px, 5.5vw, 58px);
            font-weight: 300;
            line-height: 1.08;
            color: var(--dark);
        }
        .section-title em {
            font-style: italic;
            color: var(--gold);
        }

        /* ─── ABOUT ─── */
        .about {
            padding: 120px 6%;
            background: white;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 90px;
            align-items: center;
        }
        .about-image-wrap {
            position: relative;
        }
        .about-image-frame {
            position: absolute;
            top: -18px; left: -18px;
            right: 18px; bottom: 18px;
            border: 1px solid var(--gold);
            opacity: .25;
            pointer-events: none;
        }
        .about-img {
            width: 100%;
            aspect-ratio: 4/5;
            object-fit: cover;
            display: block;
        }
        .about-badge {
            position: absolute;
            bottom: -24px; right: -24px;
            width: 110px; height: 110px;
            background: var(--gold);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .about-badge-num {
            font-family: var(--serif);
            font-size: 28px;
            font-weight: 300;
            color: var(--dark);
            line-height: 1;
        }
        .about-badge-text {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--dark);
            opacity: .6;
            margin-top: 4px;
            text-align: center;
        }
        .about-text { padding: 10px 0; }
        .about-text p {
            font-size: 16px;
            font-weight: 300;
            line-height: 2;
            color: var(--muted);
            margin-top: 22px;
            margin-bottom: 36px;
        }
        .about-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-top: 44px;
            padding-top: 44px;
            border-top: 1px solid rgba(201,168,76,.15);
        }
        .stat-item { padding-left: 20px; border-left: 2px solid var(--gold); }
        .stat-num {
            font-family: var(--serif);
            font-size: 40px;
            font-weight: 300;
            color: var(--dark);
            line-height: 1;
        }
        .stat-label {
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-top: 6px;
        }

        /* ─── SERVICES ─── */
        .services {
            padding: 120px 6%;
            background: var(--cream);
        }
        .services-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 64px;
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 3px;
        }
        .service-card {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            background: var(--dark);
            display: block;
            text-decoration: none;
        }
        .service-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 35%, rgba(14,13,11,.88) 100%);
            transition: opacity .4s;
        }
        .service-img {
            width: 100%;
            aspect-ratio: 3/4;
            object-fit: cover;
            display: block;
            transition: transform .75s cubic-bezier(.25,.46,.45,.94), filter .5s;
            filter: brightness(.85) saturate(.9);
        }
        .service-card:hover .service-img {
            transform: scale(1.07);
            filter: brightness(.95) saturate(1);
        }
        .service-card-content {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            padding: 36px 30px;
            z-index: 2;
        }
        .service-num {
            font-family: var(--serif);
            font-size: 11px;
            color: var(--gold);
            letter-spacing: 3px;
            display: block;
            margin-bottom: 10px;
        }
        .service-card-title {
            font-family: var(--serif);
            font-size: 26px;
            font-weight: 300;
            color: white;
            line-height: 1.18;
        }
        .service-desc {
            font-size: 13px;
            font-weight: 300;
            color: rgba(255,255,255,.65);
            margin-top: 10px;
            line-height: 1.75;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height .45s ease, opacity .3s ease .1s;
        }
        .service-card:hover .service-desc {
            max-height: 80px;
            opacity: 1;
        }
        .service-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-top: 18px;
            opacity: 0;
            transform: translateX(-8px);
            transition: opacity .3s ease .15s, transform .3s ease .15s;
        }
        .service-cta svg {
            width: 14px; height: 14px;
            transition: transform .3s;
        }
        .service-card:hover .service-cta { opacity: 1; transform: translateX(0); }
        .service-card:hover .service-cta svg { transform: translateX(4px); }

        /* ─── BENEFITS ─── */
        .benefits {
            padding: 120px 6%;
            background: var(--dark);
        }
        .benefits-header { margin-bottom: 64px; }
        .benefits-header .section-title { color: white; }
        .benefits-header .section-label { color: var(--gold); }
        .benefits-header .section-label::before { background: var(--gold); }
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: rgba(255,255,255,.05);
        }
        .benefit-item {
            padding: 48px 32px;
            background: var(--dark);
            border: 1px solid rgba(201,168,76,.08);
            transition: background .4s, border-color .4s;
        }
        .benefit-item:hover {
            background: rgba(201,168,76,.03);
            border-color: rgba(201,168,76,.25);
        }
        .benefit-icon {
            width: 44px; height: 44px;
            border: 1px solid rgba(201,168,76,.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 26px;
            transition: border-color .4s, background .4s;
        }
        .benefit-item:hover .benefit-icon {
            border-color: var(--gold);
            background: rgba(201,168,76,.08);
        }
        .benefit-title {
            font-family: var(--serif);
            font-size: 20px;
            font-weight: 300;
            color: white;
            margin-bottom: 12px;
            line-height: 1.3;
        }
        .benefit-text {
            font-size: 13px;
            font-weight: 300;
            color: rgba(255,255,255,.4);
            line-height: 1.85;
        }
        .benefit-line {
            width: 28px;
            height: 1px;
            background: var(--gold);
            margin-top: 22px;
            opacity: .5;
            transition: width .4s, opacity .4s;
        }
        .benefit-item:hover .benefit-line { width: 54px; opacity: 1; }

        /* ─── PROCESS ─── */
        .process {
            padding: 120px 6%;
            background: white;
        }
        .process-header {
            text-align: center;
            margin-bottom: 80px;
        }
        .process-header .section-label {
            justify-content: center;
        }
        .process-header .section-label::before { display: none; }
        .process-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            position: relative;
        }
        .process-grid::before {
            content: '';
            position: absolute;
            top: 32px; left: 12.5%; right: 12.5%;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold), var(--gold), transparent);
            opacity: .2;
        }
        .process-step {
            padding: 0 28px;
            text-align: center;
        }
        .process-num {
            width: 64px; height: 64px;
            border: 1px solid rgba(201,168,76,.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
            font-family: var(--serif);
            font-size: 22px;
            font-weight: 300;
            color: var(--gold);
            background: white;
            position: relative;
            z-index: 1;
            transition: background .4s, border-color .4s;
        }
        .process-step:hover .process-num {
            background: var(--gold);
            color: var(--dark);
            border-color: var(--gold);
        }
        .process-step-title {
            font-family: var(--serif);
            font-size: 20px;
            font-weight: 300;
            color: var(--dark);
            margin-bottom: 12px;
        }
        .process-step-text {
            font-size: 13px;
            font-weight: 300;
            color: var(--muted);
            line-height: 1.8;
        }

        /* ─── CTA ─── */
        .cta-section {
            padding: 140px 6%;
            background: var(--dark);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 50% 80% at 50% 50%, rgba(201,168,76,.05) 0%, transparent 70%);
            pointer-events: none;
        }
        .cta-section .section-label { justify-content: center; }
        .cta-section .section-label::before { display: none; }
        .cta-section .section-title { color: white; margin-bottom: 22px; }
        .cta-section p {
            font-size: 16px;
            font-weight: 300;
            line-height: 1.9;
            color: rgba(255,255,255,.45);
            max-width: 480px;
            margin: 0 auto 48px;
        }
        .cta-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .cta-fine {
            margin-top: 28px;
            font-size: 11px;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,.2);
        }

        /* ─── FOOTER ─── */
        footer {
            background: #080807;
            padding: 72px 6% 36px;
        }
        .footer-top {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            gap: 64px;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(255,255,255,.05);
            margin-bottom: 36px;
        }
        .footer-brand-name {
            font-family: var(--serif);
            font-size: 34px;
            font-weight: 300;
            color: white;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }
        .footer-brand-name span { color: var(--gold); }
        .footer-brand-tag {
            font-size: 11px;
            font-weight: 300;
            letter-spacing: 3px;
            color: rgba(255,255,255,.22);
            text-transform: uppercase;
            margin-bottom: 28px;
        }
        .footer-col-title {
            font-size: 9px;
            font-weight: 400;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 22px;
        }
        .footer-link {
            display: block;
            font-size: 13px;
            font-weight: 300;
            color: rgba(255,255,255,.38);
            text-decoration: none;
            margin-bottom: 11px;
            transition: color .3s, padding-left .3s;
        }
        .footer-link:hover { color: rgba(255,255,255,.85); padding-left: 6px; }
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer-copy {
            font-size: 12px;
            font-weight: 300;
            color: rgba(255,255,255,.18);
        }

        /* ─── WHATSAPP FLOAT ─── */
        .wa-float {
            position: fixed;
            right: 28px; bottom: 28px;
            width: 54px; height: 54px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            box-shadow: 0 6px 24px rgba(37,211,102,.35);
            transition: transform .3s ease, box-shadow .3s ease;
            z-index: 500;
        }
        .wa-float:hover {
            transform: scale(1.08) rotate(-5deg);
            box-shadow: 0 12px 36px rgba(37,211,102,.45);
        }
        .wa-float svg { width: 26px; height: 26px; fill: white; }

        /* ─── REVEAL ─── */
        .reveal {
            opacity: 0;
            transform: translateY(36px);
            transition: opacity .85s ease, transform .85s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-left {
            opacity: 0;
            transform: translateX(-36px);
            transition: opacity .9s ease, transform .9s ease;
        }
        .reveal-left.visible { opacity: 1; transform: translateX(0); }
        .reveal-right {
            opacity: 0;
            transform: translateX(36px);
            transition: opacity .9s ease, transform .9s ease;
        }
        .reveal-right.visible { opacity: 1; transform: translateX(0); }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 1100px) {
            .benefits-grid { grid-template-columns: 1fr 1fr; }
            .process-grid { grid-template-columns: 1fr 1fr; gap: 48px 0; }
            .process-grid::before { display: none; }
        }
        @media (max-width: 1024px) {
            .about { grid-template-columns: 1fr; gap: 60px; }
            .services-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            nav { padding: 18px 5%; }
            nav.scrolled { padding: 13px 5%; }
            .nav-links { gap: 14px; }
            .services-grid { grid-template-columns: 1fr; }
            .services-header { flex-direction: column; align-items: flex-start; gap: 20px; }
            .benefits-grid { grid-template-columns: 1fr; }
            .process-grid { grid-template-columns: 1fr 1fr; gap: 40px 0; }
            .footer-top { grid-template-columns: 1fr; gap: 40px; }
            .footer-bottom { flex-direction: column; gap: 10px; text-align: center; }
            .hero-title { font-size: clamp(52px, 18vw, 100px); }
            .about-stats { grid-template-columns: 1fr 1fr; }
            .about-badge { display: none; }
            .hero-cta { flex-direction: column; gap: 12px; }
            .cta-buttons { flex-direction: column; }
        }
        @media (max-width: 480px) {
            .process-grid { grid-template-columns: 1fr; }
            .nav-logo-text { display: none; }
        }

        /* ─── LOGO NAVBAR ─── */
        .logo-navbar {
            height: 38px;
            width: auto;
        }
    </style>
</head>
<body>

    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- NAVBAR -->
    <nav id="navbar">
        <a href="/" class="nav-logo">
            <img src="/images/Logo.jpg" alt="Emma Spa" class="logo-navbar">
            <span class="nav-logo-text">Emma <span>spa</span></span>
        </a>
        <div class="nav-links">
            <a href="#about">Nosotros</a>
            <a href="#services">Servicios</a>
            <a href="#process">Proceso</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline"><span>Mi Panel</span></a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline"><span>Iniciar sesión</span></a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-solid"><span>Registrarse</span></a>
                @endif
            @endauth
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-lines"></div>
        <div class="hero-content">
            <span class="hero-eyebrow">Bienvenida a tu espacio</span>
            <h1 class="hero-title">Emma<br><em>Spa</em></h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">Belleza · Bienestar · Confianza</p>
            <div class="hero-cta">
                <a href="{{ route('register') }}" class="btn btn-solid"><span>Reservar mi cita</span></a>
                <a href="#services" class="btn btn-outline"><span>Ver servicios</span></a>
            </div>
        </div>
        <div class="hero-scroll">
            <div class="scroll-line"></div>
            Scroll
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="marquee-wrap">
        <div class="marquee-track" id="marquee">
            <span class="marquee-item">Uñas Artísticas</span>
            <span class="marquee-item">Extensión de Pestañas</span>
            <span class="marquee-item">Diseños Premium</span>
            <span class="marquee-item">Manicure & Pedicure</span>
            <span class="marquee-item">Tratamientos Especiales</span>
            <span class="marquee-item">Uñas Artísticas</span>
            <span class="marquee-item">Extensión de Pestañas</span>
            <span class="marquee-item">Diseños Premium</span>
            <span class="marquee-item">Manicure & Pedicure</span>
            <span class="marquee-item">Tratamientos Especiales</span>
        </div>
    </div>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="about-image-wrap reveal-left">
            <div class="about-image-frame"></div>
            <img src="/images/Logo.jpg" alt="Emma Spa" class="about-img">
            <div class="about-badge">
                <div class="about-badge-num">5★</div>
                <div class="about-badge-text">Calificación</div>
            </div>
        </div>
        <div class="about-text reveal-right">
            <span class="section-label">Sobre nosotros</span>
            <h2 class="section-title">Tu belleza es<br>nuestra <em>prioridad</em></h2>
            <p>En Emma Spa nos especializamos en brindarte experiencias únicas de belleza y bienestar. Nuestro objetivo es que te sientas segura, cómoda y radiante mediante tratamientos profesionales de uñas, pestañas y cuidado personal.</p>
            <a href="{{ route('register') }}" class="btn btn-outline"><span>Crear mi cuenta y reservar</span></a>
            <div class="about-stats">
                <div class="stat-item">
                    <div class="stat-num">500+</div>
                    <div class="stat-label">Clientas felices</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">3+</div>
                    <div class="stat-label">Años de experiencia</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">100%</div>
                    <div class="stat-label">Productos seguros</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">∞</div>
                    <div class="stat-label">Diseños disponibles</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services" id="services">
        <div class="services-header">
            <div class="reveal">
                <span class="section-label">Lo que ofrecemos</span>
                <h2 class="section-title">Nuestros<br><em>Servicios</em></h2>
            </div>
            <a href="{{ route('login') }}" class="btn btn-outline reveal"><span>Ver catálogo completo</span></a>
        </div>
        <div class="services-grid">
            <a href="{{ route('login') }}" class="service-card reveal">
                <img src="/images/uñas.PNG" alt="Uñas Artísticas" class="service-img">
                <div class="service-card-content">
                    <span class="service-num">01</span>
                    <h3 class="service-card-title">Uñas<br>Artísticas</h3>
                    <p class="service-desc">Diseños modernos, elegantes y completamente personalizados para cada clienta.</p>
                    <span class="service-cta">
                        Reservar
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                    </span>
                </div>
            </a>
            <a href="{{ route('login') }}" class="service-card reveal" style="transition-delay:.1s">
                <img src="/images/pestañas.PNG" alt="Extensión de Pestañas" class="service-img">
                <div class="service-card-content">
                    <span class="service-num">02</span>
                    <h3 class="service-card-title">Extensión de<br>Pestañas</h3>
                    <p class="service-desc">Extensiones con volumen profesional que realzan tu mirada naturalmente.</p>
                    <span class="service-cta">
                        Reservar
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                    </span>
                </div>
            </a>
            <a href="{{ route('login') }}" class="service-card reveal" style="transition-delay:.2s">
                <img src="/images/premium.PNG" alt="Diseños Premium" class="service-img">
                <div class="service-card-content">
                    <span class="service-num">03</span>
                    <h3 class="service-card-title">Diseños<br>Premium</h3>
                    <p class="service-desc">Trabajos exclusivos y únicos, creados especialmente para ti.</p>
                    <span class="service-cta">
                        Reservar
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                    </span>
                </div>
            </a>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="process" id="process">
        <div class="process-header reveal">
            <span class="section-label">Cómo funciona</span>
            <h2 class="section-title">Tu cita en<br><em>4 pasos</em></h2>
        </div>
        <div class="process-grid">
            <div class="process-step reveal">
                <div class="process-num">01</div>
                <div class="process-step-title">Crea tu cuenta</div>
                <p class="process-step-text">Regístrate gratis en minutos y accede a todos nuestros servicios.</p>
            </div>
            <div class="process-step reveal" style="transition-delay:.1s">
                <div class="process-num">02</div>
                <div class="process-step-title">Elige el servicio</div>
                <p class="process-step-text">Explora nuestro catálogo y selecciona el tratamiento que deseas.</p>
            </div>
            <div class="process-step reveal" style="transition-delay:.2s">
                <div class="process-num">03</div>
                <div class="process-step-title">Reserva tu horario</div>
                <p class="process-step-text">Escoge el día y la hora que mejor se adapte a tu agenda.</p>
            </div>
            <div class="process-step reveal" style="transition-delay:.3s">
                <div class="process-num">04</div>
                <div class="process-step-title">¡Lúcete!</div>
                <p class="process-step-text">Llega, relájate y déjanos hacer el resto. Tu belleza nos inspira.</p>
            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="benefits">
        <div class="benefits-header reveal">
            <span class="section-label">Por qué elegirnos</span>
            <h2 class="section-title">¿Por qué Emma <em>Spa</em>?</h2>
        </div>
        <div class="benefits-grid">
            <div class="benefit-item reveal">
                <div class="benefit-icon">💅</div>
                <div class="benefit-title">Atención Personalizada</div>
                <p class="benefit-text">Cada clienta recibe un trato único, diseñado según sus gustos y necesidades.</p>
                <div class="benefit-line"></div>
            </div>
            <div class="benefit-item reveal" style="transition-delay:.1s">
                <div class="benefit-icon">✨</div>
                <div class="benefit-title">Productos de Calidad</div>
                <p class="benefit-text">Usamos únicamente productos premium certificados, completamente seguros para ti.</p>
                <div class="benefit-line"></div>
            </div>
            <div class="benefit-item reveal" style="transition-delay:.2s">
                <div class="benefit-icon">👩‍💼</div>
                <div class="benefit-title">Profesionales Capacitadas</div>
                <p class="benefit-text">Nuestro equipo está en constante formación para ofrecerte lo mejor.</p>
                <div class="benefit-line"></div>
            </div>
            <div class="benefit-item reveal" style="transition-delay:.3s">
                <div class="benefit-icon">❤️</div>
                <div class="benefit-title">Ambiente Relajante</div>
                <p class="benefit-text">Un espacio pensado para que te sientas cómoda, segura y en paz.</p>
                <div class="benefit-line"></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="reveal">
            <span class="section-label">Reserva ahora</span>
            <h2 class="section-title">Reserva tu cita<br><em>hoy mismo</em></h2>
            <p>Descubre una experiencia de belleza diseñada especialmente para ti. Crea tu cuenta y agenda tu próxima visita en minutos.</p>
            <div class="cta-buttons">
                <a href="{{ route('register') }}" class="btn btn-solid"><span>Crear cuenta gratis</span></a>
                <a href="{{ route('login') }}" class="btn btn-dark"><span>Ya tengo cuenta</span></a>
            </div>
            <p class="cta-fine">Sin costos de registro · Cancela cuando quieras</p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-top">
            <div>
                <div class="footer-brand-name">Emma <span>Spa</span></div>
                <div class="footer-brand-tag">Belleza · Bienestar · Confianza</div>
            </div>
            <div>
                <div class="footer-col-title">Servicios</div>
                <a href="{{ route('login') }}" class="footer-link">Uñas Artísticas</a>
                <a href="{{ route('login') }}" class="footer-link">Extensión de Pestañas</a>
                <a href="{{ route('login') }}" class="footer-link">Diseños Premium</a>
                <a href="{{ route('login') }}" class="footer-link">Manicure & Pedicure</a>
            </div>
            <div>
                <div class="footer-col-title">Acceso</div>
                <a href="{{ route('login') }}" class="footer-link">Iniciar sesión</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="footer-link">Crear cuenta</a>
                @endif
                <a href="#about" class="footer-link">Nosotros</a>
                <a href="#services" class="footer-link">Servicios</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">© {{ date('Y') }} Emma Spa. Todos los derechos reservados.</span>
            <span class="footer-copy">Hecho con cuidado en Colombia 🇨🇴</span>
        </div>
    </footer>

    <!-- WHATSAPP FLOAT -->
    <a href="https://wa.me/573219281720" target="_blank" class="wa-float" title="Escríbenos por WhatsApp">
        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 3C9.373 3 4 8.373 4 15c0 2.385.668 4.61 1.832 6.51L4 29l7.698-1.812A12.93 12.93 0 0016 28c6.627 0 12-5.373 12-12S22.627 3 16 3zm6.406 16.684c-.27.756-1.57 1.444-2.156 1.534-.552.085-1.245.12-2.008-.126-.464-.148-1.06-.346-1.822-.678-3.208-1.382-5.3-4.6-5.46-4.81-.16-.21-1.3-1.73-1.3-3.3s.82-2.34 1.11-2.66c.29-.32.63-.4.84-.4l.6.01c.19.01.45-.07.7.54l.9 2.18c.07.18.12.39.01.6l-.33.54-.5.57c-.17.18-.35.37-.15.73.2.35.89 1.47 1.91 2.38 1.31 1.17 2.41 1.53 2.76 1.7.35.17.55.14.75-.08l.72-.84c.2-.24.4-.18.66-.1l2.1.99c.31.14.51.21.58.32.07.11.07.65-.2 1.41z"/>
        </svg>
    </a>

    <script>
        // Cursor
        const cursor = document.getElementById('cursor');
        const ring = document.getElementById('cursorRing');
        let mx = 0, my = 0, rx = 0, ry = 0;
        document.addEventListener('mousemove', e => {
            mx = e.clientX; my = e.clientY;
            cursor.style.left = mx + 'px';
            cursor.style.top = my + 'px';
        });
        (function animRing() {
            rx += (mx - rx) * .12;
            ry += (my - ry) * .12;
            ring.style.left = rx + 'px';
            ring.style.top = ry + 'px';
            requestAnimationFrame(animRing);
        })();
        document.querySelectorAll('a, button, .service-card, .benefit-item, .process-step').forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursor.style.width = '14px'; cursor.style.height = '14px';
                ring.style.width = '50px'; ring.style.height = '50px';
                ring.style.borderColor = 'rgba(201,168,76,.6)';
            });
            el.addEventListener('mouseleave', () => {
                cursor.style.width = '8px'; cursor.style.height = '8px';
                ring.style.width = '36px'; ring.style.height = '36px';
                ring.style.borderColor = 'rgba(201,168,76,.4)';
            });
        });

        // Navbar scroll
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        }, { passive: true });

        // Scroll reveal
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => observer.observe(el));

        // Marquee clone for seamless loop
        const track = document.getElementById('marquee');
        if (track) {
            track.innerHTML += track.innerHTML;
        }
    </script>

</body>
</html>