

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <meta name="description" content="METFPA-DEEP - Direction des Établissements d'Enseignement Privés" />
  <title>Bienvenue - METFPA-DEEP</title>

  <link rel="shortcut icon" href="{{ asset('FRONTEND/images/images.png') }}" />

  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Poppins:wght@200;300;400;500;600;700;800&family=Dosis:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  {{-- Bootstrap 5 CSS --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  {{-- Font Awesome --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  {{-- Plugin CSS --}}
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/plugins-css.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/typography.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/shortcodes/shortcodes.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/style.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/responsive.css') }}" />

  <style>
    /* ==========================================
       VARIABLES & BASE
    ========================================== */
      :root {
        --orange:        #ff8000;
        --orange-dark:   #e65c00;
        --orange-light:  #fff4e8;
        --vert:          #1a6b3c;
        --vert-dark:     #145230;
        --vert-light:    #e8f5ee;
        --blanc:         #ffffff;
        --gris-clair:    #f4f6f9;
        --gris-texte:    #555555;
        --noir-titre:    #1a1a2e;
        --shadow-sm:     0 2px 12px rgba(0,0,0,0.06);
        --shadow-md:     0 8px 30px rgba(0,0,0,0.10);
        --shadow-lg:     0 20px 60px rgba(0,0,0,0.14);
        --radius:        12px;
        --radius-lg:     20px;
        --transition:    all 0.35s cubic-bezier(0.4,0,0.2,1);
      }

      *, *::before, *::after { box-sizing: border-box; }

      html { scroll-behavior: smooth; }

      body {
        font-family: 'Poppins', sans-serif;
        color: var(--gris-texte);
        background: var(--blanc);
        overflow-x: hidden;
      }

      h1, h2, h3, h4, h5, h6 {
        font-family: 'Montserrat', sans-serif;
        color: var(--noir-titre);
        font-weight: 700;
      }

      a { text-decoration: none; transition: var(--transition); }
      img { max-width: 100%; height: auto; }

      /* ==========================================
        FLASH INFO BANNER
      ========================================== */
      /* ===== FLASH INFO MODERNE ===== */
      .flash-info-container {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10000;
        background: linear-gradient(135deg, var(--orange-dark) 0%, var(--orange) 100%);
        box-shadow: 0 8px 40px rgba(255,128,0,0.4);

      .flash-info-inner::-webkit-scrollbar {
        display: none;
      }

      .flash-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.2);
        color: #fff;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 8px 20px;
        border-radius: 30px;
        white-space: nowrap;
        flex-shrink: 0;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: 1px solid rgba(255,255,255,0.3);
      }

      .flash-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.2);
        color: #fff;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 8px 20px;
        border-radius: 30px;
        white-space: nowrap;
        flex-shrink: 0;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: 1px solid rgba(255,255,255,0.3);
      }

      .flash-badge i {
        font-size: 12px;
        color: #fff;
      }

      .flash-items {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 15px;
        flex-wrap: wrap;
        overflow-x: visible;
        max-width: none;
        margin: 0;
        flex: 1;
      }

      .flash-info-inner {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 16px 40px;
        gap: 20px;
        flex-wrap: wrap;
        overflow-x: visible;
        min-height: auto;
        max-height: none;
        line-height: 1.4;
      }


      .flash-item {
        display: inline-block;
        align-items: center;
        white-space: normal;
        flex-shrink: 1;
        max-width: none;
        vertical-align: middle;
        flex: 1;
      }

      .flash-dot {
        display: inline-block;
        width: 6px;
        height: 6px;
        background: #fff;
        border-radius: 50%;
        opacity: 0.6;
        flex-shrink: 0;
      }

      .flash-item a,
      .flash-item span {
        color: #fff;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        align-items: center;
        gap: 6px;
        padding: 3px 8px;
        line-height: 1.3;
        white-space: normal;
        max-width: none;
        text-align: center;
        vertical-align: middle;
        width: 100%;
      }

      .flash-item a:hover {
        color: rgba(255,255,255,0.8);
        transform: translateY(-1px);
      }

      .flash-item a i,
      .flash-item span i {
        font-size: 12px;
        color: rgba(255,255,255,0.9);
      }

      .flash-close {
        background: rgba(255,255,255,0.25);
        border: none;
        color: #fff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
        font-size: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      }

      .flash-close:hover {
        background: rgba(255,255,255,0.35);
        transform: scale(1.1) rotate(90deg);
      }

      /* Animation de pulsation pour le badge */
      @keyframes flashPulse {
        0%, 100% { 
          transform: scale(1);
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        50% { 
          transform: scale(1.05);
          box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }
      }

      .flash-badge {
        animation: flashPulse 2s ease-in-out infinite;
        }
      }

      .flash-info-container {
        animation: blink 4s infinite;
      }

      /* Séparateur entre les flash infos */
      .flash-separator {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: rgba(255,255,255,0.6);
        border-radius: 50%;
        margin: 0 8px;
        animation: pulse 2s infinite;
      }

      /* Ajustement du body quand le flash info est présent */
      body.has-flash-info {
        padding-top: 0;
      }

      /* Quand le flash info est présent, pousser le header vers le bas */
      body.has-flash-info #main-header {
        margin-top: 70px;
      }

      /* ==========================================
        HEADER / NAV
      ========================================== */
      #main-header {
        position: sticky;
        top: 0;
        z-index: 9000;
        background: #fff;
        border-bottom: 3px solid var(--orange);
        box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        transition: var(--transition);
      }

      .nav-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        height: 72px;
      }

      .nav-logo img { height: 52px; width: auto; }

      .nav-menu {
        display: flex;
        align-items: center;
        list-style: none;
        margin: 0; padding: 0;
        gap: 4px;
      }

      .nav-menu > li { position: relative; }

      .nav-menu > li > a {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 10px 14px;
        color: var(--noir-titre);
        font-size: 12.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-radius: 6px;
        white-space: nowrap;
      }

      .nav-menu > li > a:hover,
      .nav-menu > li:hover > a {
        color: var(--orange);
        background: var(--orange-light);
      }

      .nav-menu > li > a i { font-size: 10px; transition: transform 0.3s; }
      .nav-menu > li:hover > a i { transform: rotate(180deg); }

      /* Dropdown */
      .dropdown-menu-custom {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        min-width: 220px;
        background: var(--vert);
        border-radius: var(--radius);
        padding: 8px 0;
        box-shadow: var(--shadow-lg);
        border-top: 3px solid var(--orange);
        animation: drop-in 0.2s ease;
        z-index: 1000;
        transition: opacity 0.3s ease, visibility 0.3s ease;
      }

      @keyframes drop-in {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
      }

      .nav-menu > li:hover .dropdown-menu-custom { 
        display: block; 
        opacity: 1;
        visibility: visible;
      }
      
      /* Maintien du sous-menu visible plus longtemps */
      .nav-menu > li {
        position: relative;
      }
      
      .nav-menu > li .dropdown-menu-custom {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
        transform: translateY(-10px);
      }
      
      .nav-menu > li:hover .dropdown-menu-custom {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        transition: opacity 0.3s ease, visibility 0.3s ease;
      }
      
      .dropdown-menu-custom:hover {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
      }
      
      /* Zone de survol étendue pour maintenir le sous-menu */
      .nav-menu > li::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: -30px;
        background: transparent;
        z-index: 999;
      }

      .dropdown-menu-custom a {
        display: block;
        padding: 10px 20px;
        color: rgba(255,255,255,0.85) !important;
        font-size: 13px;
        font-weight: 500;
        transition: var(--transition);
      }

      .dropdown-menu-custom a:hover {
        background: var(--orange);
        color: #fff !important;
        padding-left: 26px;
      }

      .nav-right { display: flex; align-items: center; gap: 10px; }

      .btn-nav-login {
        display: inline-flex; align-items: center; gap: 6px;
        background: var(--vert); color: #fff !important;
        padding: 8px 18px; border-radius: 6px;
        font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px;
        transition: var(--transition);
        white-space: nowrap;
      }

      .btn-nav-login:hover { background: var(--vert-dark); transform: translateY(-1px); }

      /* Mobile toggle */
      .nav-toggle {
        display: none;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
        background: none; border: none; padding: 5px;
      }

      .nav-toggle span {
        display: block; width: 24px; height: 2px;
        background: var(--noir-titre); border-radius: 2px;
        transition: var(--transition);
      }

      /* ==========================================
        HERO CAROUSEL
      ========================================== */
      #hero-section { position: relative; }
      #heroCarousel { position: relative; }

      /* ── Slide container ── */
      .hero-slide {
        position: relative;
        min-height: 640px;
        display: flex !important;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: var(--vert-dark); /* fond de secours pendant le chargement */
      }

      /* ── Image de fond ── */
      .hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover !important;
        background-position: center center !important;
        background-repeat: no-repeat !important;
        /* Zoom léger au démarrage, se résout sur le slide actif */
        transform: scale(1.06);
        transition: transform 7s ease;
        /* Flou pendant le chargement */
        filter: blur(6px);
        opacity: 0;
        transition: transform 7s ease, filter 0.6s ease, opacity 0.6s ease;
      }

      /* Quand l'image est chargée (classe .loaded ajoutée par JS ou en Blade) */
      .hero-bg.loaded {
        filter: blur(0);
        opacity: 1;
      }

      /* Zoom lent sur le slide actif */
      .carousel-item.active .hero-bg {
        transform: scale(1);
      }

      /* ── Overlay dégradé ── */
      .hero-overlay {
        position: absolute; inset: 0;
        background:
          linear-gradient(
            to right,
            rgba(20,82,48,0.82) 0%,
            rgba(26,26,46,0.55) 60%,
            rgba(0,0,0,0.30) 100%
          );
        /* Couche supplémentaire en bas pour lisibilité du texte */
      }

      .hero-overlay::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 180px;
        background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, transparent 100%);
      }

      /* ── Décorations géométriques ── */
      .hero-deco { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }

      .deco-circle {
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.06);
      }

      .deco-1 {
        width: 500px; height: 500px;
        top: -150px; right: -100px;
      }

      .deco-2 {
        width: 300px; height: 300px;
        bottom: -80px; left: -60px;
        border-color: rgba(255,128,0,0.10);
        background: rgba(255,128,0,0.04);
      }

      .deco-line {
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 4px;
        background: linear-gradient(to bottom, transparent, var(--orange), transparent);
        opacity: 0.5;
      }

      /* ── Contenu textuel ── */
      .hero-content {
        position: relative; z-index: 10;
        padding: 80px 20px 100px;
        max-width: 820px;
      }

      /* Animation d'entrée du contenu */
      .carousel-item.active .hero-content {
        animation: hero-content-in 0.75s cubic-bezier(0.4,0,0.2,1) both;
      }

      @keyframes hero-content-in {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
      }

      /* ── Badge ── */
      .hero-badge-wrap {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
      }

      .hero-badge {
        display: inline-flex; align-items: center;
        background: var(--orange);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        padding: 7px 20px;
        border-radius: 30px;
        box-shadow: 0 4px 18px rgba(255,128,0,0.4);
      }

      /* Compteur X / Y */
      .hero-counter {
        display: inline-flex; align-items: center; gap: 4px;
        color: rgba(255,255,255,0.55);
        font-size: 12px; font-weight: 600;
        font-family: 'Montserrat', sans-serif;
      }

      .hero-counter-current { color: #fff; font-size: 16px; font-weight: 800; }

      /* ── Titre ── */
      .hero-title {
        color: #fff;
        font-size: clamp(24px, 3.8vw, 50px);
        font-weight: 900;
        line-height: 1.18;
        margin: 0 0 22px;
        text-shadow: 0 3px 25px rgba(0,0,0,0.45);
        letter-spacing: -0.3px;
      }

      /* ── Description ── */
      .hero-desc {
        color: rgba(255,255,255,0.85);
        font-size: 15px;
        line-height: 1.85;
        max-width: 580px;
        margin: 0 0 40px;
      }

      /* ── Boutons ── */
      .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 40px;
      }

      /* ── Barre de progression ── */
      .hero-progress {
        width: 200px;
        height: 3px;
        background: rgba(255,255,255,0.18);
        border-radius: 2px;
        overflow: hidden;
      }

      .hero-progress-bar {
        height: 100%;
        width: 0%;
        background: var(--orange);
        border-radius: 2px;
      }

      .hero-progress-bar.running {
        animation: progress-fill 5.5s linear forwards;
      }

      @keyframes progress-fill {
        from { width: 0%; }
        to   { width: 100%; }
      }

      /* ── Boutons nav (prev/next) ── */
      .hero-prev,
      .hero-next {
        width: auto !important;
        height: auto !important;
        top: 50%;
        bottom: auto;
        transform: translateY(-50%);
        opacity: 1;
      }

      .hero-prev { left: 20px; }
      .hero-next { right: 20px; }

      .hero-nav-btn {
        display: flex; align-items: center; justify-content: center;
        width: 48px; height: 48px;
        background: rgba(255,255,255,0.12);
        border: 1.5px solid rgba(255,255,255,0.22);
        border-radius: 50%;
        color: #fff;
        font-size: 15px;
        transition: var(--transition);
        backdrop-filter: blur(10px);
      }

      .hero-prev:hover .hero-nav-btn,
      .hero-next:hover .hero-nav-btn {
        background: var(--orange);
        border-color: var(--orange);
        transform: scale(1.12);
        box-shadow: 0 6px 20px rgba(255,128,0,0.45);
      }

      /* ── Indicateurs (points) ── */
      .hero-indicators {
        bottom: 28px !important;
        gap: 8px;
        margin: 0 !important;
      }

      .hero-indicators button {
        width: 10px !important;
        height: 10px !important;
        border-radius: 50% !important;
        background: rgba(255,255,255,0.4) !important;
        border: none !important;
        padding: 0 !important;
        transition: var(--transition) !important;
        opacity: 1 !important;
      }

      .hero-indicators button.active {
        background: var(--orange) !important;
        width: 30px !important;
        border-radius: 5px !important;
      }

      /* ==========================================
        TICKER BAR
      ========================================== */
      .ticker-bar {
        background: var(--vert);
        padding: 9px 0;
        overflow: hidden;
        border-bottom: 2px solid var(--orange);
        display: flex;
        align-items: center;
      }

      .ticker-label {
        flex-shrink: 0;
        background: var(--orange);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 4px 16px;
        margin-right: 0;
        white-space: nowrap;
      }

      .ticker-track { overflow: hidden; flex: 1; }

      .ticker-inner {
        display: inline-flex;
        white-space: nowrap;
        animation: ticker-move 40s linear infinite;
      }

      .ticker-inner span {
        color: rgba(255,255,255,0.9);
        font-size: 13px;
        font-weight: 500;
        padding: 0 40px 0 0;
      }

      .ticker-inner span::before {
        content: '●';
        color: var(--orange);
        margin-right: 12px;
        font-size: 8px;
      }

      @keyframes ticker-move {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
      }

      /* ==========================================
        SECTION BASE
      ========================================== */
      .section-ptb { padding: 80px 0; }
      .section-pt  { padding-top: 80px; }
      .section-pb  { padding-bottom: 80px; }
      .section-bg  { background: var(--gris-clair); }

      .section-head { text-align: center; margin-bottom: 55px; }

      .section-head .s-tag {
        display: inline-block;
        color: var(--orange);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 12px;
        position: relative;
      }

      .section-head .s-tag::before,
      .section-head .s-tag::after {
        content: '';
        display: inline-block;
        width: 25px; height: 1px;
        background: var(--orange);
        vertical-align: middle;
        margin: 0 10px;
        opacity: 0.6;
      }

      .section-head h2 {
        font-size: clamp(22px, 3vw, 32px);
        font-weight: 900;
        margin: 0 0 16px;
        color: var(--noir-titre);
      }

      .section-head .s-bar {
        width: 55px; height: 4px;
        background: linear-gradient(90deg, var(--orange), var(--vert));
        border-radius: 2px;
        margin: 0 auto 18px;
      }

      .section-head p {
        color: #888;
        font-size: 14px;
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.8;
      }

      /* ==========================================
        BOUTONS
      ========================================== */
      .btn-primary-custom {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--orange); color: #fff !important;
        border: 2px solid var(--orange);
        padding: 13px 30px; border-radius: 6px;
        font-weight: 700; font-size: 13px;
        text-transform: uppercase; letter-spacing: 1px;
        transition: var(--transition);
      }

      .btn-primary-custom:hover {
        background: var(--orange-dark);
        border-color: var(--orange-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255,128,0,0.35);
      }

      .btn-ghost-white {
        display: inline-flex; align-items: center; gap: 8px;
        background: transparent; color: #fff !important;
        border: 2px solid rgba(255,255,255,0.5);
        padding: 13px 30px; border-radius: 6px;
        font-weight: 700; font-size: 13px;
        text-transform: uppercase; letter-spacing: 1px;
        transition: var(--transition);
        backdrop-filter: blur(4px);
      }

      .btn-ghost-white:hover {
        background: var(--orange);
        border-color: var(--orange);
      }

      .btn-outline-green {
        display: inline-flex; align-items: center; gap: 8px;
        background: transparent; color: var(--vert) !important;
        border: 2px solid var(--vert);
        padding: 10px 24px; border-radius: 6px;
        font-weight: 700; font-size: 12px;
        text-transform: uppercase; letter-spacing: 1px;
        transition: var(--transition);
      }

      .btn-outline-green:hover {
        background: var(--vert);
        color: #fff !important;
        transform: translateY(-2px);
      }

      /* ==========================================
        STATS BAR
      ========================================== */
      .stats-bar {
        background: linear-gradient(135deg, var(--vert-dark) 0%, var(--vert) 100%);
        padding: 40px 0;
        position: relative;
        overflow: hidden;
      }

      .stats-bar::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='20' cy='20' r='8'/%3E%3C/g%3E%3C/svg%3E");
      }

      .stat-item { text-align: center; position: relative; padding: 10px 0; }

      .stat-item + .stat-item::before {
        content: '';
        position: absolute; left: 0; top: 20%; bottom: 20%;
        width: 1px;
        background: rgba(255,255,255,0.15);
      }

      .stat-num {
        display: block;
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 900;
        color: var(--orange);
        font-family: 'Montserrat', sans-serif;
        line-height: 1;
        margin-bottom: 6px;
      }

      .stat-label {
        font-size: 12px;
        color: rgba(255,255,255,0.75);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 600;
      }

      /* ==========================================
        DOCUMENTS SECTION
      ========================================== */
      .doc-card {
        background: #fff;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--orange);
        transition: var(--transition);
        margin-bottom: 24px;
        position: relative;
      }

      .doc-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-left-color: var(--vert);
      }

      .doc-card-inner {
        display: flex;
        align-items: center;
        gap: 24px;
        padding: 28px 30px;
        flex-wrap: wrap;
      }

      .doc-icon-wrap {
        flex-shrink: 0;
        width: 70px;
        text-align: center;
        padding-right: 24px;
        border-right: 2px solid #f0f0f0;
      }

      .doc-icon-circle {
        width: 60px; height: 60px;
        background: linear-gradient(135deg, var(--orange), var(--vert));
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 10px;
        box-shadow: 0 6px 18px rgba(255,128,0,0.28);
        transition: var(--transition);
      }

      .doc-card:hover .doc-icon-circle {
        transform: scale(1.08) rotate(5deg);
      }

      .doc-icon-circle i { color: #fff; font-size: 22px; }

      .doc-date {
        color: #888;
        font-size: 11px;
        font-weight: 600;
        text-align: center;
      }

      .doc-body { flex: 1; min-width: 180px; }

      .doc-body h3 {
        font-size: 18px;
        font-weight: 800;
        color: var(--noir-titre);
        margin: 0 0 8px;
        line-height: 1.35;
      }

      .doc-body p {
        color: #777;
        font-size: 13.5px;
        line-height: 1.65;
        margin: 0;
      }

      .doc-actions { flex-shrink: 0; text-align: center; }

      .btn-download {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, var(--orange), var(--orange-dark));
        color: #fff !important;
        padding: 13px 22px; border-radius: 8px;
        font-weight: 700; font-size: 13px;
        transition: var(--transition);
        box-shadow: 0 5px 18px rgba(255,128,0,0.3);
        white-space: nowrap;
      }

      .btn-download:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(255,128,0,0.45);
      }

      .btn-preview {
        display: inline-flex; align-items: center; gap: 6px;
        color: var(--vert);
        font-size: 12px; font-weight: 600;
        margin-top: 8px;
        padding: 4px 0;
        border-bottom: 1px dashed transparent;
        transition: var(--transition);
      }

      .btn-preview:hover {
        color: var(--vert-dark);
        border-bottom-color: var(--vert);
      }

      .doc-meta {
        color: #aaa;
        font-size: 11px;
        margin-top: 6px;
      }

      .doc-meta i { color: var(--orange); margin-right: 4px; }

      .badge-new {
        position: absolute; top: 14px; right: 14px;
        background: linear-gradient(135deg, #ff4444, #cc0000);
        color: #fff; font-size: 9px; font-weight: 800;
        padding: 4px 12px; border-radius: 20px;
        text-transform: uppercase; letter-spacing: 1.5px;
        animation: pulse-badge 2s infinite;
      }

      .doc-empty {
        background: #fff;
        border-radius: var(--radius-lg);
        padding: 80px 40px;
        text-align: center;
        box-shadow: var(--shadow-sm);
      }

      .doc-empty-icon {
        width: 90px; height: 90px;
        background: var(--gris-clair);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 25px;
      }

      .doc-empty-icon i { color: #d0d0d0; font-size: 40px; }

      /* Pagination */
      .pagination .page-link { color: var(--vert); border-color: #e0e0e0; border-radius: 6px; margin: 0 2px; font-weight: 600; font-size: 13px; }
      .pagination .page-item.active .page-link { background: var(--vert); border-color: var(--vert); color: #fff; }
      .pagination .page-link:hover { background: var(--vert-light); color: var(--vert-dark); }

      /* ==========================================
        ACTION BAND
      ========================================== */
      .action-band {
        background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%);
        padding: 60px 0;
        border-top: 4px solid var(--orange);
        position: relative;
        overflow: hidden;
      }

      .action-band::before {
        content: '';
        position: absolute; right: -80px; top: -80px;
        width: 300px; height: 300px;
        border-radius: 50%;
        background: rgba(255,128,0,0.08);
      }

      .action-band::after {
        content: '';
        position: absolute; left: -60px; bottom: -60px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
      }

      .action-band-content { position: relative; z-index: 1; }

      /* ==========================================
        FOOTER
      ========================================== */
      .site-footer {
        background: var(--noir-titre);
        border-top: 4px solid var(--orange);
        padding: 60px 0 0;
      }

      .footer-logo img { height: 54px; margin-bottom: 18px; }

      .footer-desc {
        color: rgba(255,255,255,0.55);
        font-size: 13px;
        line-height: 1.85;
        margin-bottom: 24px;
      }

      .footer-social { display: flex; gap: 10px; margin-top: 4px; }

      .social-btn {
        width: 36px; height: 36px;
        border-radius: 8px;
        background: rgba(255,255,255,0.07);
        color: rgba(255,255,255,0.6) !important;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
        transition: var(--transition);
        border: 1px solid rgba(255,255,255,0.08);
      }

      .social-btn:hover {
        background: var(--orange);
        color: #fff !important;
        transform: translateY(-3px);
      }

      .footer-heading {
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 22px;
        position: relative;
        padding-bottom: 12px;
      }

      .footer-heading::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0;
        width: 30px; height: 2px;
        background: var(--orange);
        border-radius: 2px;
      }

      .footer-links { list-style: none; margin: 0; padding: 0; }

      .footer-links li { margin-bottom: 9px; }

      .footer-links a {
        color: rgba(255,255,255,0.5);
        font-size: 13px;
        font-weight: 500;
        display: flex; align-items: center; gap: 8px;
        transition: var(--transition);
      }

      .footer-links a::before {
        content: '';
        width: 5px; height: 5px;
        border-radius: 50%;
        background: rgba(255,128,0,0.4);
        flex-shrink: 0;
        transition: var(--transition);
      }

      .footer-links a:hover {
        color: var(--orange);
        padding-left: 4px;
      }

      .footer-links a:hover::before { background: var(--orange); }

      .footer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
      }

      .footer-contact-item .icon {
        width: 32px; height: 32px;
        background: rgba(255,128,0,0.12);
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
      }

      .footer-contact-item .icon i { color: var(--orange); font-size: 13px; }

      .footer-contact-item .info { font-size: 13px; line-height: 1.5; }

      .footer-contact-item .info a,
      .footer-contact-item .info span { color: rgba(255,255,255,0.55); }

      .footer-contact-item .info a:hover { color: var(--orange); }

      .footer-bottom {
        margin-top: 50px;
        border-top: 1px solid rgba(255,255,255,0.07);
        padding: 18px 0;
      }

      .footer-bottom p {
        color: rgba(255,255,255,0.3);
        font-size: 12px;
        margin: 0;
        text-align: center;
      }

      .footer-bottom a { color: var(--orange); }

      /* ==========================================
        BACK TO TOP
      ========================================== */
      #back-top {
        position: fixed;
        bottom: 28px; right: 28px;
        z-index: 8000;
        opacity: 0; pointer-events: none;
        transition: var(--transition);
      }

      #back-top.visible { opacity: 1; pointer-events: auto; }

      #back-top a {
        display: flex; align-items: center; justify-content: center;
        width: 44px; height: 44px;
        background: var(--orange); color: #fff !important;
        border-radius: 50%;
        font-size: 16px;
        box-shadow: 0 6px 20px rgba(255,128,0,0.4);
        transition: var(--transition);
      }

      #back-top a:hover {
        background: var(--vert);
        transform: translateY(-3px);
      }

      /* ==========================================
        RESPONSIVE
      ========================================== */
      @media (max-width: 991px) {
        .nav-menu { display: none; }
        .nav-toggle { display: flex; }

        .nav-menu.mobile-open {
          display: flex;
          flex-direction: column;
          position: fixed;
          top: 72px; left: 0; right: 0;
          background: #fff;
          padding: 20px;
          box-shadow: var(--shadow-lg);
          z-index: 8999;
          max-height: calc(100vh - 72px);
          overflow-y: auto;
          gap: 0;
        }

        .nav-menu.mobile-open > li > a {
          padding: 12px 16px;
          border-radius: 6px;
          border-bottom: 1px solid #f0f0f0;
        }

        .dropdown-menu-custom {
          position: static;
          box-shadow: none;
          border-radius: 0;
          margin-left: 20px;
          border-top: none;
          border-left: 2px solid var(--orange);
          background: var(--vert-light) !important;
          padding: 6px 0;
        }

        .dropdown-menu-custom a {
          color: var(--vert) !important;
          font-size: 12px;
          padding: 8px 16px;
        }

        .dropdown-menu-custom a:hover {
          background: var(--orange);
          color: #fff !important;
        }

        body.has-flash #main-header { margin-top: 56px; }

        .doc-card-inner { flex-direction: column; align-items: flex-start; }
        .doc-icon-wrap { border-right: none; border-bottom: 2px solid #f0f0f0; padding-right: 0; padding-bottom: 16px; width: 100%; display: flex; align-items: center; gap: 14px; }
        .doc-icon-circle { margin: 0; }

        /* Carousel mobile */
        .hero-slide { min-height: 500px; }
        .hero-content { padding: 60px 16px 90px; }
        .hero-title { font-size: clamp(20px, 5vw, 32px); }
        .hero-desc { font-size: 13.5px; }
        .hero-prev { left: 10px; }
        .hero-next { right: 10px; }
        .hero-nav-btn { width: 38px; height: 38px; font-size: 12px; }
        .deco-1 { width: 300px; height: 300px; top: -80px; right: -60px; }

        .stats-bar .stat-item + .stat-item::before { display: none; }
      }

      @media (max-width: 575px) {
        .nav-wrapper { padding: 0 16px; }
        .hero-slide { min-height: 420px; }
        .section-ptb { padding: 55px 0; }
        .hero-actions { flex-direction: column; align-items: center; }
      }

      /* ==========================================
        PRELOADER
      ========================================== */
      #preloader {
        position: fixed; inset: 0; z-index: 99999;
        background: #fff;
        display: flex; align-items: center; justify-content: center;
        transition: opacity 0.4s ease, visibility 0.4s ease;
      }

      #preloader.hidden { opacity: 0; visibility: hidden; }

      .preloader-inner {
        text-align: center;
      }

      .preloader-spinner {
        width: 48px; height: 48px;
        border: 4px solid var(--orange-light);
        border-top-color: var(--orange);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto 16px;
      }

      @keyframes spin { to { transform: rotate(360deg); } }

      .preloader-logo { height: 48px; }
  </style>
</head>

<body>

{{-- ===== PRELOADER ===== --}}
<div id="preloader">
  <div class="preloader-inner">
    <div class="preloader-spinner"></div>
    <img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" class="preloader-logo">
  </div>
</div>

{{-- ===== FLASH INFO (commun à toutes les pages) ===== --}}
@include('partials.flash-info')

{{-- ===== HEADER ===== --}}
<header id="main-header">
  <div class="nav-wrapper">
    
    <a href="/" class="nav-logo">
      <img src="{{ asset('frontend/images/LOGODEEP.png') }}" alt="METFPA-DEEP">
    </a>

    {{-- Nav desktop --}}
    <ul class="nav-menu" id="navMenu">
      <li><a href="/">Accueil</a></li>
      <li>
        <a href="javascript:void(0)">À propos <i class="fa fa-angle-down"></i></a>
        <ul class="dropdown-menu-custom">
          <li><a href="{{ route('missions.index') }}"><i class="fa fa-bullseye me-2"></i>Nos missions</a></li>
          <li><a href="{{ route('organisation.index') }}"><i class="fa fa-sitemap me-2"></i>Organisation de la DEEP</a></li>
        </ul>
      </li>
      <li>
        <a href="javascript:void(0)">Nos activités <i class="fa fa-angle-down"></i></a>
        <ul class="dropdown-menu-custom">
          <li><a href="{{ route('cncsep.index') }}"><i class="fa fa-gavel me-2"></i>CNCSEP</a></li>
          <li><a href="{{ route('autorisations.index') }}"><i class="fa fa-file-signature me-2"></i>Autorisations d'exercer</a></li>
          <li><a href="#"><i class="fa fa-plane me-2"></i>Autorisations de sortie</a></li>
          <!-- <li><a href="#"><i class="fa fa-check-circle me-2"></i>Authentification bulletins</a></li> -->
        </ul>
      </li>
      <li>
        <a href="javascript:void(0)">Annuaire <i class="fa fa-angle-down"></i></a>
        <ul class="dropdown-menu-custom">
          <li><a href="{{ route('annuaire.etablissements') }}"><i class="fa fa-school me-2"></i>Nos établissements</a></li>
          <li><a href="{{ route('annuaire.classement') }}"><i class="fa fa-trophy me-2"></i>Classement</a></li>
          <li><a href="{{ route('annuaire.liste-dr') }}"><i class="fa fa-map-marker-alt me-2"></i>Liste des DR</a></li>
        </ul>
      </li>
      <li><a href="javascript:void(0)">Parents / Élèves</a></li>
      <li><a href="javascript:void(0)">Espace Promoteurs</a></li>
      <li><a href="javascript:void(0)">Espace Postulant</a></li>
    </ul>

    {{-- Right buttons + mobile toggle --}}
    <div class="nav-right">
      <a href="#" class="btn-nav-login d-none d-lg-inline-flex">
        <i class="fa fa-user"></i> Connexion
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<!-- {{-- ===== BANDEAU DÉFILANT ===== --}}
<div class="ticker-wrap">
  <span class="ticker-label"><i class="fa fa-bullhorn"></i> &nbsp;Infos</span>
  <span class="ticker-content">
    @foreach($messages_deroulant as $msg)
      &nbsp;&nbsp;&nbsp;✦&nbsp;&nbsp;&nbsp; {{ $msg->message ?? '' }}
    @endforeach
    &nbsp;&nbsp;&nbsp;✦&nbsp;&nbsp;&nbsp; Bienvenue sur la plateforme officielle de la DEEP — METFPA &nbsp;&nbsp;&nbsp;
  </span>
</div> -->

{{-- ===== CAROUSEL HERO ===== --}}
<!-- <section style="position:relative; overflow:hidden;">
  <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      @foreach($carrousels as $carrousel)
        <div class="carousel-item {{ $loop->first ? 'active' : '' }}" data-bs-interval="5000">
          <div class="slider-parallax typer-banner business bg-overlay-black-50 jarallax"
               data-speed="0.6"
               data-img-src="{{ asset('uploads/' . $carrousel->image_url) }}"
               style="min-height:600px;">
            <div class="slider-content-middle">
              <div class="container">
                <div class="row">
                  <div class="col-lg-12 col-md-12">
                    <div class="slider-content text-center">
                      <h1 class="text-white" style="font-size:38px; font-weight:800; line-height:1.3;">
                        {{ $carrousel->titre ?? '' }}
                      </h1>
                      <p class="text-white" style="font-size:16px; opacity:0.9; max-width:600px; margin:20px auto 0;">
                        {{ $carrousel->description ?? '' }}
                      </p>
                      <div style="display:flex; gap:15px; justify-content:center; flex-wrap:wrap; margin-top:35px;">
                        <a class="btn-orange" href="#">Découvrir <i class="fa fa-arrow-right"></i></a>
                        <a class="btn-outline-white" href="#">En savoir plus</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span><span class="visually-hidden">Précédent</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span><span class="visually-hidden">Suivant</span>
    </button>
    <div class="carousel-indicators">
      @foreach($carrousels as $carrousel)
        <button type="button" data-bs-target="#carouselExampleInterval"
                data-bs-slide-to="{{ $loop->index }}"
                class="{{ $loop->first ? 'active' : '' }}"></button>
      @endforeach
    </div>
  </div>
</section> -->



<section class="page-section-ptb" style="background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%); position: relative; overflow: hidden;">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <div class="page-header-content">
          <span class="s-label">
            <i class="fa fa-trophy me-2"></i> Annuaire
          </span>
          <h1 style="color: #fff; font-size: clamp(28px, 4vw, 42px); font-weight: 900; margin: 20px 0 30px;">
           Organisation de la DEEP 
          </h1>
          <p style="color: rgba(255,255,255,0.85); font-size: 16px; max-width: 600px; margin: 0 auto 40px; line-height: 1.8;">
             <!-- Découvrez l'ensemble des services et missions assurés par la DEEP -->
          </p>
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center" style="background: rgba(255,255,255,0.1); border-radius: 30px; padding: 12px 25px;">
                <li class="breadcrumb-item"><a href="/" style="color: rgba(255,255,255,0.8);"><i class="fa fa-home me-1"></i> Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('organisation.index') }}" style="color: rgba(255,255,255,0.8);">Organisation de la DEEP</a></li>
                <!-- <li class="breadcrumb-item active" style="color: #fff;">Documents</li> -->
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  {{-- Décorations géométriques --}}
  <div class="hero-deco" aria-hidden="true" style="position: absolute; inset: 0; pointer-events: none; overflow: hidden;">
    <span class="deco-circle" style="position: absolute; border-radius: 50%; border: 1px solid rgba(255,255,255,0.06); width: 400px; height: 400px; top: -100px; right: -100px;"></span>
    <span class="deco-circle" style="position: absolute; border-radius: 50%; border-color: rgba(255,128,0,0.10); background: rgba(255,128,0,0.04); width: 250px; height: 250px; bottom: -60px; left: -60px;"></span>
  </div>
</section>










{{-- ===== BANNIÈRE PARALLAX ===== --}}
<!-- <section class="page-section-ptb bg-overlay-black-70 jarallax" data-speed="0.6" data-img-src="frontend/images/bg/02.jpg">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mt-80 mb-80 position-relative">
        <small style="color:var(--orange);letter-spacing:4px;text-transform:uppercase;font-size:11px;font-weight:700;">Plateforme officielle</small>
        <h2 class="text-white fw-6" style="font-size:32px;margin:15px 0 12px;">METFPA-DEEP — Au service de l'enseignement privé</h2>
        <p class="text-white" style="opacity:0.85;max-width:550px;margin:0 auto 30px;">
          Gestion, suivi et évaluation des établissements d'enseignement privés de Côte d'Ivoire
        </p>
        <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;">
          <a class="btn-orange" href="#">Nos établissements <i class="fa fa-arrow-right"></i></a>
          <a class="btn-outline-white" href="#">En savoir plus</a>
        </div>
      </div>
    </div>
  </div>
</section> -->







<!-- ===== DIRECTION PRINCIPALE ===== -->
<!-- <section class="page-section-ptb bg-light">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="section-header">
          <span class="s-label">Direction</span>
          <h2>{{ $organisation['direction']['titre'] }}</h2>
          <div class="s-divider"></div>
        </div>
      </div>
    </div>
    
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div style="background:#fff;padding:40px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.1);">
          <h4 style="color:var(--noir-titre);font-size:22px;font-weight:700;margin:0 0 20px;">
            {{ $organisation['direction']['titre'] }}
          </h4>
          <p style="color:#666;font-size:16px;line-height:1.6;margin:0 0 25px;">
            {{ $organisation['direction']['description'] }}
          </p>
          <div style="display:flex;gap:30px;flex-wrap:wrap;">
            <div>
              <strong style="color:var(--orange);">Directeur:</strong><br>
              <span style="color:#333;">{{ $organisation['direction']['directeur'] }}</span>
            </div>
            <div>
              <strong style="color:var(--orange);">Contact:</strong><br>
              <span style="color:#333;">{{ $organisation['direction']['contact'] }}</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div style="position:relative;overflow:hidden;border-radius:15px;box-shadow:0 15px 40px rgba(0,0,0,0.15);">
          <img src="https://picsum.photos/seed/deep-direction/600/400.jpg" 
               alt="Direction DEEP"
               style="width:100%;height:400px;object-fit:cover;transition:transform 0.3s ease;"
               onmouseover="this.style.transform='scale(1.05)'"
               onmouseout="this.style.transform='scale(1)'">
          <div style="position:absolute;top:20px;right:20px;background:rgba(255,128,0,0.9);color:#fff;padding:8px 16px;border-radius:20px;font-weight:600;font-size:12px;">
            <i class="fa fa-building"></i> Siège Principal
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->














<!-- <section class="institutionnel-section py-5" style="background: #ffffff; padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="inst-image-wrapper" style="position: relative; padding-right: 20px;">
                    <img src="{{ asset('assets/images/institutionnel-deep.jpg') }}" 
                         alt="Direction DEEP" 
                         class="img-fluid" 
                         style="border-radius: 20px; box-shadow: 20px 20px 0px 0px var(--vert-light);">
                    
                    {{-- Badge d'expérience ou de certification --}}
                    <div class="exp-badge" style="position: absolute; bottom: -20px; right: 40px; background: var(--orange); color: #fff; padding: 20px; border-radius: 15px; text-align: center; min-width: 150px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <span style="display: block; font-size: 24px; font-weight: 800;">METFPA</span>
                        <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Excellence & Rigueur</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="inst-content" style="padding-left: 30px;">
                    <span class="s-label" style="color: var(--orange); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px;">Notre Vision</span>
                    <h2 style="font-size: 32px; font-weight: 800; color: #1a202c; margin-top: 10px; margin-bottom: 25px; line-height: 1.2;">
                        Piloter l'Excellence de l'Enseignement Technique Privé
                    </h2>
                    
                    <div style="width: 50px; height: 3px; background: var(--vert); margin-bottom: 25px;"></div>

                    <p style="color: #4a5568; font-size: 16px; line-height: 1.8; margin-bottom: 20px; text-align: justify;">
                        La <strong>Direction des Établissements d'Enseignement Privés (DEEP)</strong>, 
                        sous la tutelle du METFPA, est l'organe moteur de la régulation et de la promotion 
                        de la formation professionnelle en Côte d'Ivoire. Notre mission est d'assurer un 
                        cadre éducatif normé, performant et en adéquation avec les besoins du marché de l'emploi.
                    </p>

                    <p style="color: #4a5568; font-size: 16px; line-height: 1.8; margin-bottom: 30px; text-align: justify;">
                        À travers la digitalisation de nos services et un accompagnement constant des promoteurs, nous œuvrons pour que chaque établissement privé devienne un véritable pôle de compétences au service du développement socio-économique national.
                    </p>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fa fa-check-circle" style="color: var(--vert); font-size: 18px;"></i>
                                <span style="font-weight: 600; color: #1a202c;">Conformité aux Normes</span>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fa fa-check-circle" style="color: var(--vert); font-size: 18px;"></i>
                                <span style="font-weight: 600; color: #1a202c;">Innovation Pédagogique</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section> -->













{{-- ===== SECTION INSTITUTIONNELLE PREMIUM ===== --}}
<!-- <section class="deep-premium-section" style="background: #ffffff; padding: 120px 0; position: relative; overflow: hidden;">
    
    {{-- Filigrane d'arrière-plan discret (Le logo DEEP ou METFPA très clair) --}}
    <div class="bg-watermark" style="position: absolute; bottom: -50px; right: -50px; opacity: 0.03; transform: rotate(-15deg); pointer-events: none;">
        <img src="{{ asset('assets/images/logo-deep-watermark.png') }}" alt="" style="width: 400px; height: auto;">
    </div>

    <div class="container">
        <div class="row align-items-center">
            
            {{-- ====== COLONNE IMAGE (Visuel Dynamique) ====== --}}
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="inst-visual-group" style="position: relative; padding-right: 30px;">
                    
                    {{-- Cadre décoratif arrière --}}
                    <div class="deco-frame" style="position: absolute; top: -30px; left: -30px; width: 100%; height: 100%; border: 2px solid var(--vert-light); border-radius: 24px; z-index: 1;"></div>

                    {{-- Image Principale (Image de réunion ou d'atelier technique moderne) --}}
                    <div class="main-image-wrapper" style="position: relative; z-index: 2; border-radius: 24px; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.12); transition: transform 0.4s ease;">
                        <img src="{{ asset('assets/images/institutionnel-deep-premium.jpg') }}" 
                             alt="Direction DEEP - METFPA" 
                             class="img-fluid" 
                             style="width: 100%; height: auto; object-fit: cover; display: block;">
                        
                        {{-- Overlay de gradient subtil sur l'image --}}
                        <div class="image-overlay" style="position: absolute; inset: 0; background: linear-gradient(360deg, rgba(26, 107, 60, 0.2) 0%, transparent 50%);"></div>
                    </div>

                    {{-- Carte d'Expérience Flottante (Interactive) --}}
                    <div class="experience-card" style="position: absolute; bottom: -35px; right: -15px; background: #ffffff; padding: 25px; border-radius: 18px; box-shadow: 0 15px 40px rgba(0,0,0,0.15); z-index: 3; display: flex; align-items: center; gap: 15px; border-left: 5px solid var(--orange); transition: transform 0.3s ease, box-shadow 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.box-shadow='0 20px 50px rgba(0,0,0,0.2)';"
                         onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.box-shadow='0 15px 40px rgba(0,0,0,0.15)';"
                    >
                        <div class="icon-box" style="width: 55px; height: 55px; background: var(--orange-light); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-handshake-o" style="color: var(--orange); font-size: 26px;"></i>
                        </div>
                        <div class="text-box">
                            <span style="display: block; font-size: 11px; text-transform: uppercase; color: #718096; letter-spacing: 1.5px; font-weight: 600;">Partenaire Stratégique</span>
                            <span style="display: block; font-size: 20px; font-weight: 800; color: #1a202c; line-height: 1.2;">Réforme <br> <span style="color: var(--vert);">Pro-Compétence</span></span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ====== COLONNE TEXTE (Contenu Raffiné) ====== --}}
            <div class="col-lg-6">
                <div class="inst-content-premium" style="padding-left: 40px;">
                    
                    {{-- Surligneur de section moderne --}}
                    <div class="s-label-wrapper" style="display: inline-flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                        <div style="width: 30px; height: 2px; background: var(--orange);"></div>
                        <span class="s-label" style="color: var(--orange); font-weight: 800; text-transform: uppercase; letter-spacing: 3px; font-size: 12px;">Édito de la Direction</span>
                    </div>

                    {{-- Titre avec accentuation de mot --}}
                    <h2 style="font-size: 42px; font-weight: 900; color: #1a202c; margin-top: 0; margin-bottom: 35px; line-height: 1.15; letter-spacing: -1px;">
                        L'Engagement <span style="position: relative; color: var(--vert);">Durable
                            <svg style="position: absolute; bottom: -10px; left: 0; width: 100%; height: 12px;" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 25 0, 50 5 T 100 5" stroke="var(--vert-light)" stroke-width="3" fill="none"/></svg>
                        </span> <br> pour une Formation d'Avenir.
                    </h2>
                    
                    {{-- Citation d'accroche institutionnelle --}}
                    <div class="ins-quote" style="border-left: 3px solid var(--vert); padding-left: 20px; margin-bottom: 30px; background: #f9fafb; padding: 20px 25px; border-radius: 0 12px 12px 0;">
                        <p style="color: #4a5568; font-size: 16px; line-height: 1.7; font-style: italic; margin: 0;">
                            "Notre vocation est de transformer chaque établissement d'enseignement privé en un pilier de l'employabilité et de l'innovation pédagogique, en parfaite synergie avec les ambitions nationales du METFPA."
                        </p>
                    </div>

                    {{-- Texte principal --}}
                    <p style="color: #64748b; font-size: 15px; line-height: 1.8; margin-bottom: 35px; text-align: justify;">
                        Au cœur de la stratégie nationale, la **DEEP** assure la régulation, l'accompagnement et la certification des acteurs privés de la formation technique. Nous œuvrons pour un modèle éducatif rigoureux, inclusif et moderne, garantissant des compétences de pointe pour la jeunesse ivoirienne.
                    </p>

                    {{-- Liste de valeurs (Cards Modernes) --}}
                    <div class="row valeurs-grid">
                        <div class="col-sm-6 mb-3">
                            <div class="valeur-item" style="display: flex; align-items: center; gap: 15px; background: #ffffff; padding: 15px; border-radius: 12px; border: 1px solid #edf2f7; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                                <div class="val-icon" style="width: 40px; height: 40px; background: var(--vert-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa fa-shield" style="color: var(--vert); font-size: 18px;"></i>
                                </div>
                                <span style="font-weight: 700; color: #2d3748; font-size: 14px;">Conformité & Standard</span>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="valeur-item" style="display: flex; align-items: center; gap: 15px; background: #ffffff; padding: 15px; border-radius: 12px; border: 1px solid #edf2f7; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                                <div class="val-icon" style="width: 40px; height: 40px; background: var(--orange-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa fa-rocket" style="color: var(--orange); font-size: 18px;"></i>
                                </div>
                                <span style="font-weight: 700; color: #2d3748; font-size: 14px;">Innovation & Modernité</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section> -->





{{-- 1. On ouvre le PHP --}}
@php
    /* Commentaire PHP standard */
    $org = $organisationDB ?? ($organisations->first() ?? null);
@endphp {{-- 2. ON FERME BIEN LE PHP ICI --}}

{{-- 3. Maintenant on peut ouvrir le HTML sans erreur --}}
@if($org)
<section class="deep-premium-section" ...>
    {{-- Le reste de ton code HTML --}}
</section>
@endif

@if($org)
<section class="deep-premium-section" style="background: #ffffff; padding: 100px 0; position: relative; overflow: hidden;">

    {{-- Filigrane --}}
    <div style="position: absolute; bottom: -50px; right: -50px; opacity: 0.03; transform: rotate(-15deg); pointer-events: none;">
        <img src="{{ asset('assets/images/logo-deep-watermark.png') }}" alt="" style="width: 400px;">
    </div>

    <div class="container">
        <div class="row align-items-center">

            <!-- {{-- ====== COLONNE IMAGE ====== --}} -->
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div style="position: relative; padding-right: 20px; padding-bottom: 40px;">

                    <!-- {{-- Cadre décoratif --}} -->
                    <div style="position: absolute; top: -20px; left: -20px; right: 20px; bottom: 20px; border: 2px solid #e1f5ee; border-radius: 20px; z-index: 1; pointer-events: none;"></div>

                    <!-- {{-- Image principale --}} -->
                    <div style="position: relative; z-index: 2; border-radius: 20px; overflow: hidden; aspect-ratio: 4/3; box-shadow: 0 20px 50px rgba(0,0,0,0.12);">
                        @if($org->image) <!-- {{ asset('uploads/' . $carrousel->image_url) }} -->
                            <img src="{{ asset('uploads/' . $org->image) }}"
                                 alt="{{ $org->titre }}"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        @else
                            <div style="width:100%;height:100%;background:#e1f5ee;display:flex;align-items:center;justify-content:center;">
                                <i class="fa fa-image" style="font-size:48px;color:#9FE1CB;"></i>
                            </div>
                        @endif
                        <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(26,107,60,0.18) 0%, transparent 55%);"></div>
                    </div>

                    <!-- {{-- Carte flottante --}} -->
                    <div style="position: absolute; bottom: -20px; right: 0; background: #ffffff; padding: 18px 22px; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.13); z-index: 3; display: flex; align-items: center; gap: 14px; border-left: 4px solid var(--orange);"
                         onmouseover="this.style.transform='translateY(-4px)'"
                         onmouseout="this.style.transform='translateY(0)'">
                        <div style="width: 48px; height: 48px; background: var(--orange-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa fa-handshake-o" style="color: var(--orange); font-size: 22px;"></i>
                        </div>
                        <div>
                            <span style="display: block; font-size: 10px; text-transform: uppercase; color: #888; letter-spacing: 1.5px; font-weight: 700;">Partenaire Stratégique</span>
                            <span style="display: block; font-size: 16px; font-weight: 800; color: #1a202c; line-height: 1.2;">Réforme <span style="color: var(--vert);">Pro-Compétence</span></span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- {{-- ====== COLONNE TEXTE ====== --}} -->
            <div class="col-lg-6">
                <div style="padding-left: 40px;">

                    <!-- {{-- Label section --}} -->
                    <div style="display: inline-flex; align-items: center; gap: 10px; margin-bottom: 14px;">
                        <div style="width: 28px; height: 2px; background: var(--orange);"></div>
                        <span style="color: var(--orange); font-weight: 800; text-transform: uppercase; letter-spacing: 3px; font-size: 11px;">
                          Édito de la Direction
                        </span>
                    </div>

                    <!-- {{-- Titre DYNAMIQUE --}} -->
                    <h2 style="font-size: 38px; font-weight: 900; color: #1a202c; margin: 0 0 20px; line-height: 1.15; letter-spacing: -0.5px;">
                        {!! $org->titre !!}
                    </h2>

                    <!-- {{-- Statistiques rapides --}} -->
                    <div style="display: flex; gap: 24px; margin-bottom: 26px; padding-bottom: 26px; border-bottom: 1px solid #edf2f7;">
                        <div style="text-align: center;">
                            <div style="font-size: 26px; font-weight: 900; color: var(--vert); line-height: 1;">+2 400</div>
                            <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px;">
                              Établissements
                            </div>
                        </div>
                        <div style="width: 1px; background: #edf2f7;"></div>
                        <div style="text-align: center;">
                            <div style="font-size: 26px; font-weight: 900; color: var(--vert); line-height: 1;">14</div>
                            <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px;">Directions rég.</div>
                        </div>
                        <div style="width: 1px; background: #edf2f7;"></div>
                        <div style="text-align: center;">
                            <div style="font-size: 26px; font-weight: 900; color: var(--vert); line-height: 1;">30+</div>
                            <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px;">Ans d'expérience</div>
                        </div>
                    </div>

                    <!-- {{-- Citation DYNAMIQUE --}} -->
                    <div style="border-left: 3px solid var(--vert); padding: 18px 22px; margin-bottom: 24px; background: #f9fafb; border-radius: 0 10px 10px 0;">
                        <p style="color: #4a5568; font-size: 15px; line-height: 1.75; font-style: italic; margin: 0;">
                            {{ $org->sous_titre }}
                        </p>
                    </div>

                    <!-- {{-- Texte principal DYNAMIQUE --}} -->
                    <p style="color: #64748b; font-size: 14px; line-height: 1.85; margin-bottom: 28px; text-align: justify;">
                        {!! nl2br(e($org->text_instit)) !!}
                    </p>

                    <!-- {{-- Valeurs (4 cards) --}} -->
                    <div class="row g-3">
                        <div class="col-6">
                            <div style="display: flex; align-items: center; gap: 12px; background: #fff; padding: 14px; border-radius: 12px; border: 1px solid #edf2f7; transition: box-shadow .2s;"
                                 onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.07)'"
                                 onmouseout="this.style.boxShadow='none'">
                                <div style="width: 38px; height: 38px; background: var(--vert-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa fa-shield" style="color: var(--vert); font-size: 16px;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #2d3748; font-size: 13px;">Conformité & Standard</div>
                                    <div style="font-size: 11px; color: #94a3b8;">Normes nationales</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="display: flex; align-items: center; gap: 12px; background: #fff; padding: 14px; border-radius: 12px; border: 1px solid #edf2f7; transition: box-shadow .2s;"
                                 onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.07)'"
                                 onmouseout="this.style.boxShadow='none'">
                                <div style="width: 38px; height: 38px; background: var(--orange-light); border-radius: 8px; 
                                display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa fa-rocket" style="color: var(--orange); font-size: 16px;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #2d3748; font-size: 13px;">Innovation & Modernité</div>
                                    <div style="font-size: 11px; color: #94a3b8;">Pédagogie avancée</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="display: flex; align-items: center; gap: 12px; background: #fff; padding: 14px; border-radius: 12px; border: 1px solid #edf2f7; transition: box-shadow .2s;"
                                 onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.07)'"
                                 onmouseout="this.style.boxShadow='none'">
                                <div style="width: 38px; height: 38px; background: var(--vert-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa fa-graduation-cap" style="color: var(--vert); font-size: 16px;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #2d3748; font-size: 13px;">Excellence & Qualité</div>
                                    <div style="font-size: 11px; color: #94a3b8;">Certification rigoureuse</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="display: flex; align-items: center; gap: 12px; background: #fff; padding: 14px; border-radius: 12px; border: 1px solid #edf2f7; transition: box-shadow .2s;"
                                 onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.07)'"
                                 onmouseout="this.style.boxShadow='none'">
                                <div style="width: 38px; height: 38px; background: var(--orange-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa fa-users" style="color: var(--orange); font-size: 16px;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #2d3748; font-size: 13px;">Partenariat & Synergie</div>
                                    <div style="font-size: 11px; color: #94a3b8;">Réseau national</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endif









































{{-- ===== ACTION BAND ===== --}}
<section class="action-band">
  <div class="container">
    <div class="row align-items-center action-band-content">
      <div class="col-lg-8 mb-3 mb-lg-0">
        <h3 style="color:#fff;font-size:22px;font-weight:800;margin:0 0 8px;">
          <strong style="color:var(--orange);">METFPA-DEEP :</strong> La plateforme officielle de gestion des établissements privés
        </h3>
        <p style="color:rgba(255,255,255,0.75);font-size:14px;margin:0;line-height:1.7;">
          Suivis, évaluations, agréments et annuaire des établissements d'enseignement privés sur l'ensemble du territoire national.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="#" class="btn-ghost-white">
          <i class="fa fa-arrow-right"></i> Découvrir la DEEP
        </a>
      </div>
    </div>
  </div>
</section>

{{-- ===== FOOTER ===== --}}

{{-- ===== FOOTER ===== --}}
<footer class="site-footer">
  <div class="container">
    <div class="row g-5">

      {{-- Col 1 : Logo + desc + social --}}
      <div class="col-lg-4 col-md-6">
        <div class="footer-logo">
          <img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" style="height: 50px; width: auto;">
        </div>
        <p class="footer-desc">
          La Direction des Établissements d'Enseignement Privés assure le suivi, le contrôle et l'évaluation des établissements privés sur l'ensemble du territoire national.
        </p>
        <div class="footer-social">
          @include('partials.reseaux-sociaux', ['classe' => 'social-btn'])
        </div>
      </div>

      {{-- Col 2 : Navigation --}}
      <div class="col-lg-2 col-md-6 col-sm-6">
        <h6 class="footer-heading">Navigation</h6>
        <ul class="footer-links">
          <li><a href="/">Accueil</a></li>
          <li><a href="{{ route('missions.index') }}">À propos</a></li>
          <li><a href="{{ route('cncsep.index') }}">Nos activités</a></li>
          <li><a href="{{ route('annuaire.etablissements') }}">Annuaire</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>

      {{-- Col 3 : Liens utiles --}}
      <div class="col-lg-2 col-md-6 col-sm-6">
        <h6 class="footer-heading">Liens utiles</h6>
        <ul class="footer-links">
          <li><a href="#">Espace Promoteurs</a></li>
          <li><a href="#">Espace Postulant</a></li>
          <li><a href="#">Parents / Élèves</a></li>
          <li><a href="#">Classements</a></li>
          <li><a href="#">Médiathèque</a></li>
        </ul>
      </div>

      {{-- Col 4 : Contact --}}
      <div class="col-lg-4 col-md-6">
        <h6 class="footer-heading">Nous contacter</h6>
        @foreach($parametres as $parametre)
          @if($parametre->localisation)
            <div class="footer-contact-item">
              <div class="icon"><i class="fa fa-map-marker-alt"></i></div>
              <div class="info"><span>{{ $parametre->localisation }}</span></div>
            </div>
          @endif
          @if($parametre->telephone)
            <div class="footer-contact-item">
              <div class="icon"><i class="fa fa-phone"></i></div>
              <div class="info"><a href="tel:{{ $parametre->telephone }}">{{ $parametre->telephone }}</a></div>
            </div>
          @endif
          @if($parametre->email)
            <div class="footer-contact-item">
              <div class="icon"><i class="fa fa-envelope"></i></div>
              <div class="info"><a href="mailto:{{ $parametre->email }}">{{ $parametre->email }}</a></div>
            </div>
          @endif
        @endforeach
      </div>

    </div>

    {{-- Footer bottom --}}
    <div class="footer-bottom">
      <p>
        &copy; <span id="year"></span>
        <a href="/">METFPA-DEEP</a> — Tous droits réservés.
        Direction des Établissements d'Enseignement Privés.
      </p>
    </div>
  </div>
</footer>

{{-- Back to top --}}
<div id="back-top">
  <a href="#" title="Retour en haut"><i class="fa fa-angle-up"></i></a>
</div>

{{-- ==========================================
     SCRIPTS
========================================== --}}

{{-- jQuery (doit être chargé avant les plugins) --}}
<script src="{{ asset('frontend/js/jquery-3.6.0.min.js') }}"></script>

{{-- Bootstrap 5 JS (après jQuery) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

{{-- Plugins spécifiques au thème --}}
<script src="{{ asset('frontend/js/plugins-jquery.js') }}"></script>
<script>
  var plugin_path = "{{ asset('frontend/js/') }}/";
</script>
<script src="{{ asset('frontend/js/custom.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

  /* ===== PRELOADER ===== */
  const preloader = document.getElementById('preloader');
  window.addEventListener('load', function () {
    setTimeout(() => { preloader && preloader.classList.add('hidden'); }, 300);
  });
  // Fallback : masquer le preloader après 3s maximum
  setTimeout(() => { preloader && preloader.classList.add('hidden'); }, 3000);

  /* ===== ANNEE FOOTER ===== */
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  /* ===== HERO CAROUSEL Bootstrap 5 ===== */
  const carouselEl = document.getElementById('heroCarousel');
  if (carouselEl) {
    // Détruire instance existante si plugins-jquery.js en a créé une
    const existing = bootstrap.Carousel.getInstance(carouselEl);
    if (existing) existing.dispose();

    const carousel = new bootstrap.Carousel(carouselEl, {
      interval: 5500,
      ride: 'carousel',
      wrap: true,
      touch: true
    });

    /*
     * Préchargement des images de fond.
     * On lit le background-image de chaque .hero-bg et on crée un
     * objet Image() pour forcer le téléchargement avant affichage.
     */
    carouselEl.querySelectorAll('.hero-bg').forEach(function (bg) {
      const style = bg.style.backgroundImage;
      if (!style || style === 'none') {
        bg.classList.add('loaded');
        return;
      }
      // Extraire l'URL entre url('...')
      const match = style.match(/url\(['"]?(.+?)['"]?\)/);
      if (!match) { bg.classList.add('loaded'); return; }

      const url = match[1];
      const img = new Image();
      img.onload  = () => bg.classList.add('loaded');
      img.onerror = () => bg.classList.add('loaded'); // afficher quand même
      img.src = url;
    });

    /* ── Barre de progression : réinitialiser à chaque changement ── */
    const resetProgress = function () {
      carouselEl.querySelectorAll('.hero-progress-bar').forEach(function (bar) {
        bar.classList.remove('running');
        // Forcer le reflow pour redémarrer l'animation CSS
        void bar.offsetWidth;
      });
    };

    const startProgress = function (slideEl) {
      const bar = slideEl.querySelector('.hero-progress-bar');
      if (bar) {
        bar.classList.add('running');
      }
    };

    // Au slide suivant
    carouselEl.addEventListener('slide.bs.carousel', function () {
      resetProgress();
    });

    carouselEl.addEventListener('slid.bs.carousel', function (e) {
      startProgress(e.relatedTarget);
    });

    // Démarrer sur le premier slide
    const firstSlide = carouselEl.querySelector('.carousel-item.active');
    if (firstSlide) startProgress(firstSlide);

    console.log('[DEEP] Carousel initialisé avec', carouselEl.querySelectorAll('.carousel-item').length, 'slides.');
  }

  /* ===== NAVIGATION MOBILE ===== */
  const toggle = document.getElementById('navToggle');
  const menu   = document.getElementById('navMenu');

  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      menu.classList.toggle('mobile-open');
      const spans = toggle.querySelectorAll('span');
      if (menu.classList.contains('mobile-open')) {
        spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        spans[0].style.transform = '';
        spans[1].style.opacity = '';
        spans[2].style.transform = '';
      }
    });

    // Fermer si clic extérieur
    document.addEventListener('click', function (e) {
      if (!toggle.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove('mobile-open');
        toggle.querySelectorAll('span').forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
      }
    });

    // Ouvrir/fermer les sous-menus en mobile
    menu.querySelectorAll('.nav-menu > li > a').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth < 992) {
          const dropdown = this.parentElement.querySelector('.dropdown-menu-custom');
          if (dropdown) {
            e.preventDefault();
            const isOpen = dropdown.style.display === 'block';
            // Fermer tous les autres
            menu.querySelectorAll('.dropdown-menu-custom').forEach(d => d.style.display = '');
            dropdown.style.display = isOpen ? '' : 'block';
          }
        }
      });
    });
  }

  /* ===== FLASH INFO ===== */
  window.closeFlash = function () {
    const fl  = document.getElementById('flashInfo');
    const hdr = document.getElementById('main-header');
    if (!fl) return;
    fl.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
    fl.style.opacity = '0';
    fl.style.transform = 'translateY(-100%)';
    setTimeout(function () {
      fl.remove();
      document.body.classList.remove('has-flash');
      if (hdr) { hdr.style.transition = 'margin-top 0.35s ease'; hdr.style.marginTop = '0'; }
    }, 350);
  };

  // Auto-dismiss flash après 12s
  setTimeout(function () {
    if (document.getElementById('flashInfo')) closeFlash();
  }, 12000);

  /* ===== BACK TO TOP ===== */
  const backTop = document.getElementById('back-top');
  window.addEventListener('scroll', function () {
    backTop && backTop.classList.toggle('visible', window.scrollY > 400);
  });

  if (backTop) {
    backTop.querySelector('a').addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ===== COMPTEURS ANIMÉS (stats) ===== */
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const formatNum = n => n >= 1000 ? (n / 1000).toFixed(0) + 'K+' : n + '+';

    const animateCounter = el => {
      const target   = parseInt(el.getAttribute('data-count'), 10);
      const duration = 1800;
      const step     = target / (duration / 16);
      let current    = 0;
      const timer = setInterval(() => {
        current += step;
        if (current >= target) { current = target; clearInterval(timer); }
        el.textContent = formatNum(Math.floor(current));
      }, 16);
    };

    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          animateCounter(e.target);
          observer.unobserve(e.target);
        }
      });
    }, { threshold: 0.4 });

    counters.forEach(c => observer.observe(c));
  }

  /* ===== HEADER SCROLL ===== */
  const header = document.getElementById('main-header');
  window.addEventListener('scroll', function () {
    if (header) {
      header.style.boxShadow = window.scrollY > 50
        ? '0 4px 25px rgba(0,0,0,0.14)'
        : '0 2px 20px rgba(0,0,0,0.08)';
    }
  });

});
</script>

</body>
</html>
 